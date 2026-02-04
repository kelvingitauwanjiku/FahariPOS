@extends('layouts.app')

@section('title', 'Edit Purchase Return: ' . $purchaseReturn->reference_no)

@section('content')
<div class="page-content">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            {{-- Changed header text to Edit --}}
            <h4 class="mb-0"><i class="bx bx-edit me-2"></i>Edit Purchase Return: {{ $purchaseReturn->reference_no }}</h4>
        </div>
        <div class="card-body">
            {{-- Modern error card (shows server validation errors in a neat card) --}}
            @if ($errors->any())
                <div class="mb-3">
                    <div class="card border-danger shadow-sm">
                        <div class="card-body p-3">
                            <div class="d-flex align-items-start">
                                <div class="me-3">
                                    <i class="bx bx-error text-danger" style="font-size:28px;"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="mb-1 text-danger">Please fix the following errors</h6>
                                    <ul class="mb-0" style="line-height:1.6;">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            {{-- Form action, method spoofing, and population --}}
            <form action="{{ route('purchase-returns.update', $purchaseReturn->id) }}" method="POST" enctype="multipart/form-data" id="purchaseReturnForm">
                @csrf
                @method('PUT') {{-- Required for Laravel Update --}}

                {{-- Hidden total that Laravel expects --}}
                <input type="hidden" name="total_return_amount" id="totalReturnAmount" value="{{ old('total_return_amount', number_format($purchaseReturn->total_return_amount, 2, '.', '')) }}">

                {{-- Purchase & Supplier Details --}}
                <h5 class="mb-3 text-primary border-bottom pb-2 pt-2"><i class="bx bx-receipt me-2"></i>Return Details</h5>
                <div class="row mb-3">
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold">Original Purchase <span class="text-danger">*</span></label>
                        {{-- The original purchase should typically not be changed on edit, but we'll include it for display --}}
                        <input type="hidden" name="purchase_id" value="{{ $purchaseReturn->purchase_id }}">
                        <input type="text" class="form-control" value="{{ $purchaseReturn->purchase->reference_no }} - {{ $purchaseReturn->purchase->supplier->company_name ?? $purchaseReturn->purchase->supplier->name }} (Total: {{ number_format($purchaseReturn->purchase->grand_total, 2) }})" readonly>
                        {{-- Kept the dropdown structure hidden for reference/consistency but locked it for edit form --}}
                        <select name="purchase_id" class="form-select" id="purchaseSelect" style="display:none;" disabled>
                            <option value="{{ $purchaseReturn->purchase_id }}" selected
                                data-supplier-id="{{ $purchaseReturn->purchase->supplier_id }}"
                                data-warehouse-id="{{ $purchaseReturn->purchase->warehouse_id ?? '' }}"
                                data-total-amount="{{ number_format($purchaseReturn->purchase->grand_total, 2, '.', '') }}">
                                {{ $purchaseReturn->purchase->reference_no }} - {{ $purchaseReturn->purchase->supplier->company_name ?? $purchaseReturn->purchase->supplier->name }} (Total: {{ number_format($purchaseReturn->purchase->grand_total, 2) }})
                            </option>
                        </select>
                        @error('purchase_id') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold">Supplier</label>
                        <input type="hidden" name="supplier_id" id="selectedSupplierId" value="{{ old('supplier_id', $purchaseReturn->supplier_id) }}">
                        {{-- Pre-populate supplier --}}
                        <input type="text" id="displaySupplier" class="form-control" readonly value="{{ $purchaseReturn->supplier->company_name ?? $purchaseReturn->supplier->name }}">
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold">Return Date <span class="text-danger">*</span></label>
                        {{-- Pre-populate date --}}
                        <input type="date" name="return_date" class="form-control @error('return_date') is-invalid @enderror" value="{{ old('return_date', $purchaseReturn->return_date) }}" required>
                        @error('return_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                {{-- Dynamic Warehouse Field --}}
                <div class="row mb-4">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Warehouse</label>
                        <select name="warehouse_id" class="form-select @error('warehouse_id') is-invalid @enderror" id="warehouseSelect">
                            <option value="">Select Warehouse (Optional)</option>
                            @foreach($warehouses as $warehouse)
                                {{-- Select the warehouse --}}
                                <option value="{{ $warehouse->id }}" {{ old('warehouse_id', $purchaseReturn->warehouse_id) == $warehouse->id ? 'selected' : '' }}>{{ $warehouse->name }}</option>
                            @endforeach
                        </select>
                        @error('warehouse_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Reason</label>
                        {{-- Pre-populate reason --}}
                        <input type="text" name="reason" class="form-control" placeholder="Reason for return" value="{{ old('reason', $purchaseReturn->reason) }}">
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-12">
                        <label class="form-label fw-bold">Notes</label>
                        {{-- Pre-populate notes --}}
                        <textarea name="notes" class="form-control" rows="3">{{ old('notes', $purchaseReturn->notes) }}</textarea>
                    </div>
                </div>

                <hr>

                {{-- RETURN ITEMS - Now pre-populated from $purchaseReturnItems --}}
                <h5 class="mb-3 text-primary border-bottom pb-2 pt-2"><i class="bx bx-package me-2"></i>Return Items</h5>
                {{-- No placeholder needed as items are loaded --}}

                <div class="table-responsive mb-4" id="itemsTableContainer"> {{-- Display set to block, as items are pre-loaded --}}
                    <table class="table table-bordered align-middle" id="returnItemsTable">
                        <thead class="table-light">
                            <tr>
                                <th style="min-width:250px">Product</th>
                                <th style="width:100px">Qty to Return <span class="text-danger">*</span></th>
                                <th style="width:120px">Unit Price <span class="text-danger">*</span></th>
                                <th style="width:120px">Reason</th>
                                <th class="text-end" style="width:140px">Subtotal</th>
                                <th style="width:80px">Action</th>
                            </tr>
                        </thead>
                        <tbody id="returnItemRows">
                            {{-- Pre-loaded Rows Go Here - assuming $purchaseReturnItems is passed --}}
                            {{-- This loop loads the existing items for editing --}}
                            @foreach($purchaseReturn->items as $i => $item)
                                <tr class="return-item-row">
                                    <td>
                                        <div class="d-flex align-items-center">
                                            {{-- Use the existing item's ID in the name for updates --}}
                                            <input type="hidden" name="items[{{ $i }}][id]" value="{{ $item->id }}">
                                            <input type="hidden" name="items[{{ $i }}][product_id]" value="{{ $item->product_id }}">
                                            <input type="hidden" name="items[{{ $i }}][purchase_item_id]" value="{{ $item->purchase_item_id }}">
                                            <div>
                                                <span class="fw-bold">{{ $item->product->name ?? 'N/A' }}{{ $item->product->sku ? ' (' . $item->product->sku . ')' : '' }}</span>
                                                @if($item->product->image_url ?? false)
                                                    <div><img src="{{ $item->product->image_url }}" alt="Preview" style="max-width:50px; max-height:50px; object-fit:contain; border:1px solid #ddd; padding:2px; border-radius:4px; margin-top:6px;"></div>
                                                @endif
                                                {{-- Max available qty is usually passed from the controller, e.g. $item->max_qty --}}
                                                <div><small class="text-muted">Max: {{ $item->purchaseItem->quantity_remaining ?? $item->quantity + $item->quantity_returned_earlier_by_purchase_item }}</small></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <input type="number" name="items[{{ $i }}][quantity]"
                                               class="form-control form-control-sm qty text-end"
                                               value="{{ old("items.$i.quantity", number_format($item->quantity, 2, '.', '')) }}"
                                               min="0.01"
                                               max="{{ $item->purchaseItem->quantity_remaining ?? $item->quantity + $item->quantity_returned_earlier_by_purchase_item }}" {{-- This max logic needs to be accurate to prevent over-returning --}}
                                               step="0.01" required>
                                    </td>
                                    <td>
                                        <input type="number" name="items[{{ $i }}][unit_price]"
                                               class="form-control form-control-sm unitPrice text-end"
                                               value="{{ old("items.$i.unit_price", number_format($item->unit_price, 2, '.', '')) }}"
                                               min="0" step="0.01" required>
                                    </td>
                                    <td>
                                        <input type="text" name="items[{{ $i }}][reason]"
                                               class="form-control form-control-sm itemReason"
                                               placeholder="Optional"
                                               value="{{ old("items.$i.reason", $item->reason) }}">
                                    </td>
                                    {{-- Subtotal will be calculated by JS on load --}}
                                    <td class="text-end align-middle subtotal fw-bold">0.00</td>
                                    <td class="text-center align-middle">
                                        {{-- Add data-item-id to the button to handle deletion logic in the controller (soft delete/detach) --}}
                                        <button type="button" class="btn btn-danger btn-sm removeReturnItem" title="Remove Item" data-item-id="{{ $item->id ?? 'new' }}"><i class="bx bx-trash"></i></button>
                                    </td>
                                </tr>
                            @endforeach
                            {{-- A placeholder row for adding *new* items if the controller allows returning more items than the original return --}}
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="4" class="text-end bg-primary text-white align-middle"><strong>Total Return:</strong></td>
                                {{-- Display total will be updated by JS --}}
                                <td class="text-end bg-primary text-white align-middle"><strong id="displayReturnTotal">{{ number_format($purchaseReturn->total_return_amount, 2) }}</strong></td>
                                <td class="text-center align-middle"></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <hr>

                {{-- INITIAL REFUND PAYMENT --}}
                <h5 class="mb-3 text-primary border-bottom pb-2 pt-2"><i class="bx bx-credit-card me-2"></i>Initial Refund (Optional)</h5>
                <div class="row mb-4">
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold">Amount</label>
                        {{-- Pre-populate refund amount --}}
                        <input type="number" name="total_refunded" id="totalRefunded" class="form-control" value="{{ old('total_refunded', number_format($purchaseReturn->total_refunded, 2, '.', '')) }}" min="0" step="0.01">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold">Payment Method</label>
                        <select name="initial_payment_method_id" class="form-select">
                            <option value="">Select Method</option>
                            @foreach ($paymentMethods as $method)
                                {{-- Select the payment method --}}
                                <option value="{{ $method->id }}" {{ old('initial_payment_method_id', $purchaseReturn->initial_payment_method_id) == $method->id ? 'selected' : '' }}>{{ $method->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold">Reference</label>
                        {{-- Pre-populate reference --}}
                        <input type="text" name="initial_payment_reference" class="form-control" placeholder="Payment Reference" value="{{ old('initial_payment_reference', $purchaseReturn->initial_payment_reference) }}">
                    </div>
                </div>

                <div class="text-end">
                    <button type="submit" class="btn btn-success px-4"><i class="bx bx-save me-2"></i>Update Return</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Include SweetAlert2 for toasts & improved alerts --}}
<link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

{{-- jQuery --}}
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
$(document).ready(function() {
    const Toast = Swal.mixin({
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        showCloseButton: true,
        timerProgressBar: true,
        timer: 3500,
        customClass: { popup: 'shadow' }
    });

    // Show flash messages (if any) via toasts
    @if (session('success'))
        Toast.fire({ icon: 'success', title: @json(session('success')) });
    @endif

    @if (session('error'))
        Toast.fire({ icon: 'error', title: @json(session('error')) });
    @endif

    // If there were server-side validation errors, show a subtle toast too:
    @if ($errors->any())
        Toast.fire({ icon: 'error', title: 'There are validation errors — please review the highlighted list.' });
    @endif

    // Utility: format numbers to 2 decimals (keeps as string)
    const formatNumber = num => parseFloat(num || 0).toFixed(2);

    // --- helper: reindex rows so Laravel receives items[0] .. items[N]
    function reindexRows() {
        $('#returnItemRows tr.return-item-row').each(function(index) {
            const $row = $(this);
            // In EDIT, we need the item ID for existing items
            $row.find('input[name^="items["][name$="[id]"]').attr('name', `items[${index}][id]`);
            $row.find('input[name^="items["][name$="[product_id]"]').attr('name', `items[${index}][product_id]`);
            $row.find('input[name^="items["][name$="[purchase_item_id]"]').attr('name', `items[${index}][purchase_item_id]`);
            $row.find('input[name^="items["][name$="[quantity]"]').attr('name', `items[${index}][quantity]`);
            $row.find('input[name^="items["][name$="[unit_price]"]').attr('name', `items[${index}][unit_price]`);
            $row.find('input[name^="items["][name$="[reason]"]').attr('name', `items[${index}][reason]`);
        });
    }

    // calculate a single row subtotal and display it
    function calculateItemSubtotal($row) {
        const qty = parseFloat($row.find('.qty').val()) || 0;
        const price = parseFloat($row.find('.unitPrice').val()) || 0;
        const subtotal = qty * price;
        $row.find('.subtotal').text(formatNumber(subtotal));
        // inline validation indicator for qty
        showInlineQtyValidation($row, qty, parseFloat($row.find('.qty').attr('max')||0));
        return subtotal;
    }

    // inline validation messages for quantity (non-blocking)
    function showInlineQtyValidation($row, qty, maxQty) {
        // remove any previous small text
        $row.find('.qtyHelp').remove();
        if (qty <= 0) {
            $row.find('.qty').addClass('is-invalid');
            $row.find('td').eq(1).append(`<div class="form-text text-danger qtyHelp">Quantity must be at least 0.01</div>`);
        } else if (maxQty > 0 && qty > maxQty) {
            $row.find('.qty').addClass('is-invalid');
            $row.find('td').eq(1).append(`<div class="form-text text-danger qtyHelp">Cannot exceed max ${maxQty}</div>`);
        } else {
            $row.find('.qty').removeClass('is-invalid');
        }
    }

    // calculate overall total, update hidden input and display
    function calculateReturnTotal() {
        let total = 0;
        $('#returnItemRows tr.return-item-row').each(function() {
            total += calculateItemSubtotal($(this));
        });
        $('#displayReturnTotal').text(formatNumber(total));
        $('#totalReturnAmount').val(formatNumber(total));
        return total;
    }

    // reset items UI - KEPT, but only used in case of re-loading items/manual reset.
    function resetItemsUI() {
        $('#returnItemRows').empty();
        $('#itemsPlaceholder').hide(); // Hide placeholder in Edit view
        $('#itemsTableContainer').show();
        calculateReturnTotal();
    }

    // The purchaseSelect change event is typically not used in an Edit view
    // because the purchase is already tied to the return.
    // We'll keep a minimal version in case of dynamic item *addition* later,
    // but the initial load is done via Blade/PHP above.

    // If the original logic is intended to allow changing the source purchase
    // or adding more items from the original purchase, the logic below would be needed:

    // $('#purchaseSelect').change(function() { ... logic to re-fetch/load items ... });

    // In an edit view, you might want a button to "Add more items" from the original purchase
    // and use the AJAX function for that, but we'll remove the full 'change' event to prevent unexpected resets.


    // change handlers for qty & price
    $('#returnItemsTable').on('input', '.qty, .unitPrice', function() {
        const $input = $(this);
        const maxQty = parseFloat($input.attr('max')) || 0;
        const currentQty = parseFloat($input.val()) || 0;

        // Note: The max value for an item on edit is its current returned quantity
        // PLUS the remaining quantity on the original purchase item.
        // This max should be passed correctly from the controller.

        if (maxQty > 0 && currentQty > maxQty) {
            // non-blocking toast + clamp
            Toast.fire({ icon: 'warning', title: `Quantity cannot exceed the maximum: ${maxQty}` });
            $input.val(maxQty);
        }

        calculateReturnTotal();
    });

    // remove row
    $('#returnItemsTable').on('click', '.removeReturnItem', function() {
        const $row = $(this).closest('tr');
        const itemId = $(this).data('item-id'); // Get the item ID

        // OPTIONAL: If item is an existing record (has an ID), you might want to
        // add a hidden input to mark it for deletion in the controller.
        if (itemId && itemId !== 'new') {
             // Append a hidden field to mark this item for deletion in the controller
             // This is a common pattern for "many-to-many" or "has-many" sync operations
             $('#purchaseReturnForm').append(`<input type="hidden" name="items_to_delete[]" value="${itemId}">`);
        }

        $row.remove();
        reindexRows();
        calculateReturnTotal();

        // Removed the complex UI reset logic from the end of the `create` file,
        // as it's less likely to be needed in the edit view.
    });

    // On form submit ensure total >= 0.01 and at least one item row exists
    $('#purchaseReturnForm').on('submit', function(e) {
        const total = parseFloat($('#totalReturnAmount').val()) || 0;
        const rowCount = $('#returnItemRows tr.return-item-row').length;

        if (rowCount === 0) {
            e.preventDefault();
            Toast.fire({ icon: 'warning', title: 'Please include at least one item in the return.' });
            return false;
        }

        // Ensure every row has a positive quantity >= 0.01
        let invalidRow = null;
        $('#returnItemRows tr.return-item-row').each(function() {
            const $row = $(this);
            const qty = parseFloat($row.find('.qty').val()) || 0;
            const maxQty = parseFloat($row.find('.qty').attr('max')) || 0;

            if (qty < 0.01) {
                invalidRow = {reason: 'qty', row: $row, message: 'Quantity must be at least 0.01'};
                return false; // break each loop
            }
            if (maxQty > 0 && qty > maxQty) {
                invalidRow = {reason: 'qty_max', row: $row, message: `Quantity cannot exceed max ${maxQty}`};
                return false; // break each loop
            }
        });

        if (invalidRow) {
            e.preventDefault();
            // highlight the problem and show toast
            invalidRow.row.find('.qty').addClass('is-invalid').focus();
            Toast.fire({ icon: 'error', title: invalidRow.message });
            return false;
        }

        if (total < 0.01) {
            e.preventDefault();
            Toast.fire({ icon: 'warning', title: 'Total return amount must be at least 0.01. Please enter quantities/prices for items to return.' });
            return false;
        }

        // final reindex (safety)
        reindexRows();
        // ensure totalReturnAmount is up to date
        calculateReturnTotal();
        // Show a saving toast (optional) and allow form to submit normally
        Toast.fire({ icon: 'info', title: 'Updating return...' });
        return true;
    });

    // initial total calc (necessary for pre-loaded items)
    calculateReturnTotal();
});
</script>
@endsection
