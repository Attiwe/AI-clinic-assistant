<?php

namespace App\Http\Controllers;

use App\Models\ClinicMedicine;
use App\Models\ClinicSale;
use App\Models\ClinicSaleItem;
use App\Models\Patient;
use App\Models\Transaction;
use App\Services\AccountingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ClinicSaleController extends Controller
{
    public function __construct(
        protected AccountingService $accountingService
    ) {}

    /**
     * Display the sales history.
     */
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', ClinicSale::class);

        $period = $request->input('period', 'month');
        $search = $request->input('search', '');

        $doctorId = auth()->id();

        $query = ClinicSale::where('doctor_id', $doctorId)
            ->with(['patient', 'items.medicine'])
            ->orderByDesc('sold_at');

        // Filter by period
        match ($period) {
            'today' => $query->whereDate('sold_at', today()),
            'week' => $query->whereBetween('sold_at', [now()->startOfWeek(), now()->endOfWeek()]),
            'month' => $query->whereMonth('sold_at', now()->month)->whereYear('sold_at', now()->year),
            default => null,
        };

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('invoice_number', 'LIKE', "%{$search}%")
                    ->orWhereHas('patient', fn ($pq) => $pq->where('name', 'LIKE', "%{$search}%"));
            });
        }

        $sales = $query->paginate(8)->withQueryString();

        // Stats for the full period
        $statsQuery = ClinicSale::where('doctor_id', $doctorId);
        match ($period) {
            'today' => $statsQuery->whereDate('sold_at', today()),
            'week' => $statsQuery->whereBetween('sold_at', [now()->startOfWeek(), now()->endOfWeek()]),
            'month' => $statsQuery->whereMonth('sold_at', now()->month)->whereYear('sold_at', now()->year),
            default => null,
        };

        $stats = [
            'total_invoices' => $statsQuery->count(),
            'total_revenue' => $statsQuery->sum(DB::raw('total_amount - discount')),
            'total_items_sold' => ClinicSaleItem::whereHas('sale', function ($q) use ($period, $doctorId) {
                $q->where('doctor_id', $doctorId);
                match ($period) {
                    'today' => $q->whereDate('sold_at', today()),
                    'week' => $q->whereBetween('sold_at', [now()->startOfWeek(), now()->endOfWeek()]),
                    'month' => $q->whereMonth('sold_at', now()->month)->whereYear('sold_at', now()->year),
                    default => null,
                };
            })->sum('quantity'),
        ];

        return view('clinic-sales.index', compact('sales', 'stats', 'period', 'search'));
    }

    /**
     * Show the new sale form.
     */
    public function create(Request $request): View
    {
        Gate::authorize('create', ClinicSale::class);

        // Pre-fill patient if passed
        $patient = null;
        if ($request->has('patient_id')) {
            $patient = Patient::find($request->input('patient_id'));
        }

        $patients = Patient::where('doctor_id', auth()->id())->orderBy('name')->get(['id', 'name', 'phone']);
        $invoiceNumber = ClinicSale::generateInvoiceNumber();

        return view('clinic-sales.create', compact('patients', 'invoiceNumber', 'patient'));
    }

    /**
     * Store a new sale and deduct stock.
     */
    public function store(Request $request): RedirectResponse
    {
        Gate::authorize('create', ClinicSale::class);

        $validated = $request->validate([
            'patient_id' => 'nullable|exists:patients,id',
            'notes' => 'nullable|string|max:1000',
            'discount' => 'nullable|numeric|min:0',
            'paid_amount' => 'required|numeric|min:0',
            'items' => 'required|array|min:1',
            'items.*.medicine_id' => 'required|exists:clinic_medicines,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.unit_price' => 'required|numeric|min:0',
        ]);

        DB::beginTransaction();
        try {
            $totalAmount = 0;
            $itemsData = [];

            foreach ($validated['items'] as $item) {
                $medicine = ClinicMedicine::lockForUpdate()->findOrFail($item['medicine_id']);

                if ($medicine->stock_quantity < $item['quantity']) {
                    DB::rollBack();

                    return back()->withErrors([
                        'items' => "المخزون غير كافٍ للدواء: {$medicine->name}. المتاح: {$medicine->stock_quantity}",
                    ])->withInput();
                }

                $subtotal = $item['quantity'] * $item['unit_price'];
                $totalAmount += $subtotal;

                $itemsData[] = [
                    'medicine_id' => $item['medicine_id'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'subtotal' => $subtotal,
                ];

                // Deduct stock
                $medicine->decrement('stock_quantity', $item['quantity']);
            }

            $sale = ClinicSale::create([
                'doctor_id' => auth()->id(),
                'branch_id' => current_branch_id(),
                'patient_id' => $validated['patient_id'] ?? null,
                'total_amount' => $totalAmount,
                'discount' => $validated['discount'] ?? 0,
                'paid_amount' => $validated['paid_amount'],
                'notes' => $validated['notes'] ?? null,
                'sold_at' => now(),
            ]);

            $sale->items()->createMany($itemsData);

            DB::commit();

            // Record in accounting
            $this->accountingService->recordSaleIncome($sale);
        } catch (\Throwable $e) {
            DB::rollBack();
            throw $e;
        }

        return redirect()->route('clinic-sales.show', $sale)
            ->with('success', "تم إتمام البيع بنجاح — فاتورة رقم {$sale->invoice_number}");
    }

    /**
     * Display a single sale invoice.
     */
    public function show(ClinicSale $clinicSale): View
    {
        Gate::authorize('view', $clinicSale);

        $clinicSale->load(['patient', 'doctor', 'items.medicine']);

        return view('clinic-sales.show', ['sale' => $clinicSale]);
    }

    /**
     * Show the edit sale form.
     */
    public function edit(ClinicSale $clinicSale): View
    {
        Gate::authorize('update', $clinicSale);

        $clinicSale->load(['patient', 'items.medicine']);

        $patients = Patient::where('doctor_id', auth()->id())->orderBy('name')->get(['id', 'name', 'phone']);

        $saleItems = $clinicSale->items->map(fn ($item) => [
            'medicine_id' => $item->medicine_id,
            'name' => $item->medicine?->name ?? 'دواء محذوف',
            'unit' => $item->medicine?->unit ?? '',
            'price' => (float) $item->unit_price,
            'qty' => (int) $item->quantity,
            'maxQty' => ($item->medicine?->stock_quantity ?? 0) + $item->quantity,
            'barcode' => $item->medicine?->barcode ?? '',
            'image_url' => $item->medicine?->image_path ? asset('storage/'.$item->medicine->image_path) : null,
        ]);

        return view('clinic-sales.edit', compact('clinicSale', 'patients', 'saleItems'));
    }

    /**
     * Update an existing sale and adjust stock.
     */
    public function update(Request $request, ClinicSale $clinicSale): RedirectResponse
    {
        Gate::authorize('update', $clinicSale);

        $validated = $request->validate([
            'patient_id' => 'nullable|exists:patients,id',
            'notes' => 'nullable|string|max:1000',
            'discount' => 'nullable|numeric|min:0',
            'paid_amount' => 'required|numeric|min:0',
            'items' => 'required|array|min:1',
            'items.*.medicine_id' => 'required|exists:clinic_medicines,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.unit_price' => 'required|numeric|min:0',
        ]);

        DB::beginTransaction();
        try {
            // Restore stock of all old items first
            $oldItems = $clinicSale->items()->get();
            foreach ($oldItems as $item) {
                if ($item->medicine) {
                    $item->medicine->increment('stock_quantity', $item->quantity);
                }
            }

            $totalAmount = 0;
            $itemsData = [];

            foreach ($validated['items'] as $item) {
                $medicine = ClinicMedicine::lockForUpdate()->findOrFail($item['medicine_id']);

                if ($medicine->stock_quantity < $item['quantity']) {
                    DB::rollBack();

                    return back()->withErrors([
                        'items' => "المخزون غير كافٍ للدواء: {$medicine->name}. المتاح: {$medicine->stock_quantity}",
                    ])->withInput();
                }

                $subtotal = $item['quantity'] * $item['unit_price'];
                $totalAmount += $subtotal;

                $itemsData[] = [
                    'medicine_id' => $item['medicine_id'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'subtotal' => $subtotal,
                ];

                // Deduct stock
                $medicine->decrement('stock_quantity', $item['quantity']);
            }

            $clinicSale->update([
                'patient_id' => $validated['patient_id'] ?? null,
                'total_amount' => $totalAmount,
                'discount' => $validated['discount'] ?? 0,
                'paid_amount' => $validated['paid_amount'],
                'notes' => $validated['notes'] ?? null,
            ]);

            // Replace old items with new items
            $clinicSale->items()->delete();
            $clinicSale->items()->createMany($itemsData);

            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            throw $e;
        }

        return redirect()->route('clinic-sales.show', $clinicSale)
            ->with('success', 'تم تعديل الفاتورة وتعديل المخزون بنجاح.');
    }

    /**
     * Delete an existing sale and restore stock.
     */
    public function destroy(ClinicSale $clinicSale): RedirectResponse
    {
        Gate::authorize('delete', $clinicSale);

        DB::beginTransaction();
        try {
            foreach ($clinicSale->items as $item) {
                if ($item->medicine) {
                    $item->medicine->increment('stock_quantity', $item->quantity);
                }
            }

            $clinicSale->delete();

            DB::commit();

            // Record reversal in accounting
            $saleTransaction = Transaction::withoutGlobalScopes()
                ->where('reference_type', ClinicSale::class)
                ->where('reference_id', $clinicSale->id)
                ->first();
            if ($saleTransaction) {
                $this->accountingService->reverseTransaction($saleTransaction);
            }
        } catch (\Throwable $e) {
            DB::rollBack();
            throw $e;
        }

        return redirect()->route('clinic-sales.index')
            ->with('success', 'تم حذف الفاتورة وإرجاع الأدوية للمخزون بنجاح.');
    }
}
