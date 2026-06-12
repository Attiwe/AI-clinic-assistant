<?php

namespace App\Http\Controllers;

use App\Models\ClinicMedicine;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ClinicMedicineController extends Controller
{
    /**
     * Display the medicines inventory page.
     */
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', ClinicMedicine::class);

        $search = $request->input('search', '');
        $filter = $request->input('filter', 'all');

        $query = ClinicMedicine::query();

        if ($search) {
            $query->search($search);
        }

        if ($filter === 'low_stock') {
            $query->lowStock();
        } elseif ($filter === 'active') {
            $query->active();
        } elseif ($filter === 'out_of_stock') {
            $query->where('stock_quantity', 0);
        }

        $medicines = $query->orderBy('name')->paginate(8)->withQueryString();

        $stats = [
            'total' => ClinicMedicine::count(),
            'active' => ClinicMedicine::active()->count(),
            'low_stock' => ClinicMedicine::lowStock()->count(),
            'out_of_stock' => ClinicMedicine::where('stock_quantity', 0)->count(),
            'total_value' => ClinicMedicine::selectRaw('SUM(stock_quantity * selling_price) as total')->value('total') ?? 0,
        ];

        return view('clinic-medicines.index', compact('medicines', 'stats', 'search', 'filter'));
    }

    /**
     * Show the form for creating a new medicine.
     */
    public function create(): View
    {
        Gate::authorize('create', ClinicMedicine::class);

        return view('clinic-medicines.create');
    }

    /**
     * Store a newly created medicine.
     */
    public function store(Request $request): RedirectResponse
    {
        Gate::authorize('create', ClinicMedicine::class);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'barcode' => 'nullable|string|max:100',
            'description' => 'nullable|string|max:1000',
            'unit' => 'required|string|max:50',
            'purchase_price' => 'required|numeric|min:0',
            'selling_price' => 'required|numeric|min:0',
            'stock_quantity' => 'required|integer|min:0',
            'low_stock_threshold' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('clinic-medicines', 'public');
        }

        ClinicMedicine::create([
            ...$validated,
            'low_stock_threshold' => $request->input('low_stock_threshold') !== null && $request->input('low_stock_threshold') !== ''
                ? (int) $request->input('low_stock_threshold')
                : 10,
            'image_path' => $imagePath,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('clinic-medicines.index')
            ->with('success', 'تم إضافة الدواء بنجاح.');
    }

    /**
     * Show the form for editing the specified medicine.
     */
    public function edit(ClinicMedicine $clinicMedicine): View
    {
        Gate::authorize('update', $clinicMedicine);

        return view('clinic-medicines.edit', compact('clinicMedicine'));
    }

    /**
     * Update the specified medicine.
     */
    public function update(Request $request, ClinicMedicine $clinicMedicine): RedirectResponse
    {
        Gate::authorize('update', $clinicMedicine);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'barcode' => 'nullable|string|max:100',
            'description' => 'nullable|string|max:1000',
            'unit' => 'required|string|max:50',
            'purchase_price' => 'required|numeric|min:0',
            'selling_price' => 'required|numeric|min:0',
            'stock_quantity' => 'required|integer|min:0',
            'low_stock_threshold' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        if ($request->hasFile('image')) {
            if ($clinicMedicine->image_path) {
                Storage::disk('public')->delete($clinicMedicine->image_path);
            }
            $validated['image_path'] = $request->file('image')->store('clinic-medicines', 'public');
        }

        $clinicMedicine->update([
            ...$validated,
            'low_stock_threshold' => $request->input('low_stock_threshold') !== null && $request->input('low_stock_threshold') !== ''
                ? (int) $request->input('low_stock_threshold')
                : 10,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('clinic-medicines.index')
            ->with('success', 'تم تحديث بيانات الدواء بنجاح.');
    }

    /**
     * Remove the specified medicine.
     */
    public function destroy(ClinicMedicine $clinicMedicine): RedirectResponse
    {
        Gate::authorize('delete', $clinicMedicine);

        if ($clinicMedicine->image_path) {
            Storage::disk('public')->delete($clinicMedicine->image_path);
        }

        $clinicMedicine->delete();

        return redirect()->route('clinic-medicines.index')
            ->with('success', 'تم حذف الدواء بنجاح.');
    }

    /**
     * AJAX search for medicines (used in the sale invoice form).
     */
    public function search(Request $request): JsonResponse
    {
        $term = $request->input('q', '');

        $medicines = ClinicMedicine::active()
            ->when($term, fn ($q) => $q->search($term))
            ->where('stock_quantity', '>', 0)
            ->orderBy('name')
            ->limit(10)
            ->get(['id', 'name', 'barcode', 'selling_price', 'unit', 'stock_quantity', 'image_path']);

        return response()->json($medicines->map(fn ($m) => [
            'id' => $m->id,
            'name' => $m->name,
            'barcode' => $m->barcode,
            'selling_price' => (float) $m->selling_price,
            'unit' => $m->unit,
            'stock_quantity' => $m->stock_quantity,
            'image_url' => $m->image_path ? asset('storage/'.$m->image_path) : null,
        ]));
    }

    /**
     * Lookup medicine by barcode (AJAX).
     */
    public function lookupBarcode(Request $request): JsonResponse
    {
        $barcode = $request->input('barcode', '');

        $medicine = ClinicMedicine::active()
            ->where('barcode', $barcode)
            ->first(['id', 'name', 'barcode', 'selling_price', 'unit', 'stock_quantity', 'image_path']);

        if (! $medicine) {
            return response()->json(['found' => false]);
        }

        return response()->json([
            'found' => true,
            'id' => $medicine->id,
            'name' => $medicine->name,
            'barcode' => $medicine->barcode,
            'selling_price' => (float) $medicine->selling_price,
            'unit' => $medicine->unit,
            'stock_quantity' => $medicine->stock_quantity,
            'image_url' => $medicine->image_path ? asset('storage/'.$medicine->image_path) : null,
        ]);
    }
}
