<?php

namespace App\Helpers;

use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Models\PurchasePayment;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class PurchaseHelper
{
    public static function createPurchase(
        int $supplierId,
        ?int $warehouseId,
        array $items,
        array $payments = [],
        ?string $notes = null,
        ?int $createdBy = null,
        ?string $status = 'pending'
    ): Purchase {
        return DB::transaction(function () use ($supplierId, $warehouseId, $items, $payments, $notes, $createdBy, $status) {

            $invoice_No = 'INV-' . now()->format('Ymd') . '-' . strtoupper(Str::random(5));
            $reference_No = 'REF-' . now()->format('YmdHis') . '-' . strtoupper(Str::random(5));

            $purchase = Purchase::create([
                'supplier_id' => $supplierId,
                'warehouse_id' => $warehouseId,
                'invoice_no' => $invoice_No,
                'reference_no' => $reference_No,
                'purchase_date' => now(),
                'status' => $status ?? 'pending',
                'paid_amount' => 0,
                'total_amount' => 0,
                'due_amount' => 0,
                'notes' => $notes,
                'created_by' => $createdBy,
            ]);

            foreach ($items as $item) {
                $purchaseItem = PurchaseItem::create([
                    'purchase_id' => $purchase->id,
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'discount' => $item['discount'] ?? 0,
                    'tax' => $item['tax'] ?? 0,
                    'total_price' => 0,
                ]);
            }

            foreach ($payments as $payment) {
                PurchasePayment::create([
                    'purchase_id' => $purchase->id,
                    'amount' => $payment['amount'],
                    'payment_method_id' => $payment['payment_method_id'] ?? 1,
                    'date' => $payment['date'] ?? now(),
                    'reference' => $payment['reference'] ?? null,
                    'created_by' => $createdBy,
                ]);
            }

            $purchase->refresh()->calculateTotals(false, false);

            return $purchase;
        });
    }

    public static function updatePurchase(
        Purchase $purchase,
        array $items = [],
        array $payments = [],
        ?string $notes = null,
        ?int $updatedBy = null,
        ?string $status = null
    ): Purchase {
        return DB::transaction(function () use ($purchase, $items, $payments, $notes, $updatedBy, $status) {

            if ($notes !== null) {
                $purchase->notes = $notes;
            }
            if ($updatedBy !== null) {
                $purchase->updated_by = $updatedBy;
            }
            if ($status !== null) {
                $purchase->status = $status;
            }
            $purchase->saveQuietly();

            // Item Synchronization (Update/Create/Delete)
            $requestedProductIds = collect($items)->pluck('product_id')->toArray();

            $purchase->items()
                ->whereNotIn('product_id', $requestedProductIds)
                ->delete();

            foreach ($items as $item) {
                PurchaseItem::updateOrCreate(
                    [
                        'purchase_id' => $purchase->id,
                        'product_id' => $item['product_id'],
                    ],
                    [
                        'quantity' => $item['quantity'],
                        'unit_price' => $item['unit_price'],
                        'discount' => $item['discount'] ?? 0,
                        'tax' => $item['tax'] ?? 0,
                    ]
                );
            }

            // Payment Synchronization (Update/Create/Delete)
            $requestedPaymentIds = collect($payments)->pluck('id')->filter()->toArray();

            $purchase->payments()
                ->whereNotIn('id', $requestedPaymentIds)
                ->delete();

            foreach ($payments as $payment) {
                if (!empty($payment['id'])) {
                    PurchasePayment::where('id', $payment['id'])
                        ->update([
                            'amount' => $payment['amount'],
                            'payment_method_id' => $payment['payment_method_id'] ?? 1,
                            'date' => $payment['date'] ?? now(),
                            'reference' => $payment['reference'] ?? null,
                            'updated_by' => $updatedBy,
                        ]);
                } else {
                    PurchasePayment::create([
                        'purchase_id' => $purchase->id,
                        'amount' => $payment['amount'],
                        'payment_method_id' => $payment['payment_method_id'] ?? 1,
                        'date' => $payment['date'] ?? now(),
                        'reference' => $payment['reference'] ?? null,
                        'created_by' => $updatedBy,
                    ]);
                }
            }

            $purchase->refresh()->calculateTotals(false, false);

            return $purchase;
        });
    }

    public static function deletePurchase(Purchase $purchase): void
    {
        DB::transaction(function () use ($purchase) {
            $purchase->payments()->delete();

            $purchase->items()->delete();

            $purchase->delete();
        });
    }

    public static function generateInvoiceNo(): string
    {
        return 'INV-' . now()->format('Ymd') . '-' . strtoupper(Str::random(5));
    }
}
