<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreClinicSaleRequest;
use App\Models\ClinicSale;
use App\Models\ClinicSaleItem;
use App\Models\Patient;
use App\Services\ClinicSaleService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ClinicSaleController extends Controller
{
    public function __construct(
        protected ClinicSaleService $clinicSaleService
    ) {}

    /**
     * Display the sales history.
     */
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', ClinicSale::class);

        $period = $request->input('period', 'month');
        $search = $request->input('search', '');

        $doctorId = current_actor_doctor_id();
        $branchId = current_branch_id();

        $query = ClinicSale::where('doctor_id', $doctorId)
            ->where('branch_id', $branchId)
            ->forPeriod($period)
            ->with(['patient', 'items.medicine'])
            ->orderByDesc('sold_at');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('invoice_number', 'LIKE', "%{$search}%")
                    ->orWhereHas('patient', fn ($pq) => $pq->where('name', 'LIKE', "%{$search}%"));
            });
        }

        $sales = $query->paginate(8)->withQueryString();

        // Stats for the full period
        $statsQuery = ClinicSale::where('doctor_id', $doctorId)
            ->where('branch_id', $branchId)
            ->forPeriod($period);

        $stats = [
            'total_invoices' => $statsQuery->count(),
            'total_revenue' => $statsQuery->sum(DB::raw('total_amount - discount')),
            'total_items_sold' => ClinicSaleItem::whereHas('sale', function ($q) use ($period, $doctorId, $branchId) {
                $q->where('doctor_id', $doctorId)
                    ->where('branch_id', $branchId)
                    ->forPeriod($period);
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

        $patients = Patient::where('doctor_id', current_actor_doctor_id())->orderBy('name')->get(['id', 'name', 'phone']);
        $invoiceNumber = ClinicSale::generateInvoiceNumber();

        return view('clinic-sales.create', compact('patients', 'invoiceNumber', 'patient'));
    }

    /**
     * Store a new sale and deduct stock.
     */
    public function store(StoreClinicSaleRequest $request): RedirectResponse
    {
        Gate::authorize('create', ClinicSale::class);

        $validated = $request->validated();

        $sale = $this->clinicSaleService->createSale($validated, current_actor_doctor_id(), current_branch_id());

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

        $patients = Patient::where('doctor_id', current_actor_doctor_id())->orderBy('name')->get(['id', 'name', 'phone']);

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
    public function update(StoreClinicSaleRequest $request, ClinicSale $clinicSale): RedirectResponse
    {
        Gate::authorize('update', $clinicSale);

        $validated = $request->validated();

        $this->clinicSaleService->updateSale($clinicSale, $validated);

        return redirect()->route('clinic-sales.show', $clinicSale)
            ->with('success', 'تم تعديل الفاتورة وتعديل المخزون بنجاح.');
    }

    /**
     * Delete an existing sale and restore stock.
     */
    public function destroy(ClinicSale $clinicSale): RedirectResponse
    {
        Gate::authorize('delete', $clinicSale);

        $this->clinicSaleService->deleteSale($clinicSale);

        return redirect()->route('clinic-sales.index')
            ->with('success', 'تم حذف الفاتورة وإرجاع الأدوية للمخزون بنجاح.');
    }
}
