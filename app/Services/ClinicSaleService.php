<?php

namespace App\Services;

use App\Models\ClinicMedicine;
use App\Models\ClinicSale;
use App\Models\Transaction;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ClinicSaleService
{
    public function __construct(
        protected AccountingService $accountingService
    ) {}

    /**
     * Create a clinic sale.
     *
     * @throws ValidationException
     */
    public function createSale(array $validated, int $doctorId, ?int $branchId): ClinicSale
    {
        return DB::transaction(function () use ($validated, $doctorId, $branchId) {
            $totalAmount = 0;
            $itemsData = [];

            foreach ($validated['items'] as $item) {
                $medicine = ClinicMedicine::lockForUpdate()->findOrFail($item['medicine_id']);

                if ($medicine->stock_quantity < $item['quantity']) {
                    throw ValidationException::withMessages([
                        'items' => "المخزون غير كافٍ للدواء: {$medicine->name}. المتاح: {$medicine->stock_quantity}",
                    ]);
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
                'doctor_id' => $doctorId,
                'branch_id' => $branchId,
                'patient_id' => $validated['patient_id'] ?? null,
                'total_amount' => $totalAmount,
                'discount' => $validated['discount'] ?? 0,
                'paid_amount' => $validated['paid_amount'],
                'notes' => $validated['notes'] ?? null,
                'sold_at' => now(),
            ]);

            $sale->items()->createMany($itemsData);

            // Record in accounting
            $this->accountingService->recordSaleIncome($sale);

            return $sale;
        });
    }

    /**
     * Update a clinic sale.
     *
     * @throws ValidationException
     */
    public function updateSale(ClinicSale $sale, array $validated): ClinicSale
    {
        return DB::transaction(function () use ($sale, $validated) {
            // Restore stock of all old items first
            $oldItems = $sale->items()->get();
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
                    throw ValidationException::withMessages([
                        'items' => "المخزون غير كافٍ للدواء: {$medicine->name}. المتاح: {$medicine->stock_quantity}",
                    ]);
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

            $sale->update([
                'patient_id' => $validated['patient_id'] ?? null,
                'total_amount' => $totalAmount,
                'discount' => $validated['discount'] ?? 0,
                'paid_amount' => $validated['paid_amount'],
                'notes' => $validated['notes'] ?? null,
            ]);

            // Replace old items with new items
            $sale->items()->delete();
            $sale->items()->createMany($itemsData);

            return $sale;
        });
    }

    /**
     * Delete a clinic sale.
     */
    public function deleteSale(ClinicSale $sale): void
    {
        DB::transaction(function () use ($sale) {
            foreach ($sale->items as $item) {
                if ($item->medicine) {
                    $item->medicine->increment('stock_quantity', $item->quantity);
                }
            }

            $sale->delete();

            // Record reversal in accounting
            $saleTransaction = Transaction::withoutGlobalScopes()
                ->where('reference_type', ClinicSale::class)
                ->where('reference_id', $sale->id)
                ->first();
            if ($saleTransaction) {
                $this->accountingService->reverseTransaction($saleTransaction);
            }
        });
    }
}
