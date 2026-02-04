@extends('layouts.app')

@section('title', 'Front Office POS')

@section('content')
    @php $CURRENCY = 'Ksh'; @endphp

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <style>
        /* --------------------------------- */
        /* SalePro POS Style Replication */
        /* --------------------------------- */

        /* Overall Layout */
        .pos-layout {
            height: calc(100vh - 56px);
            /* Full height minus header */
            display: flex;
            flex-direction: column;
            background-color: #f7f7f7;
            /* Light background for the overall app */
        }

        /* Top Header Bar */
        .pos-header {
            background-color: #fff;
            padding: 10px 20px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, .05);
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .pos-header .control-group {
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .pos-header .form-control,
        .pos-header .form-select {
            height: 35px;
            font-size: 0.9rem;
        }

        /* Main Content Area */
        .pos-main-content {
            flex: 1;
            display: flex;
            padding: 10px;
            overflow: hidden;
        }

        /* Left Panel: Cart & Checkout (Approx 40%) */
        .cart-panel {
            flex-basis: 40%;
            min-width: 450px;
            background: #fff;
            display: flex;
            flex-direction: column;
            border-radius: 8px;
            overflow: hidden;
            margin-right: 10px;
        }

        /* Search/Scan Bar in Left Panel */
        .cart-search-bar {
            padding: 10px;
            border-bottom: 1px solid #eee;
        }

        /* Cart Table Container */
        .cart-table-container {
            flex: 1;
            /* Allows the table to scroll */
            overflow-y: auto;
        }

        .cart-table {
            width: 100%;
            border-collapse: collapse;
        }

        .cart-table th {
            background-color: #f8f8f8;
            padding: 10px;
            text-align: left;
            font-weight: 600;
            font-size: 0.9rem;
            border-bottom: 2px solid #ddd;
        }

        .cart-table td {
            padding: 8px 10px;
            border-bottom: 1px solid #eee;
            vertical-align: middle;
            font-size: 0.9rem;
        }

        .cart-qty-control {
            display: flex;
            align-items: center;
            gap: 3px;
            width: 100px;
        }

        .cart-qty-control button {
            width: 25px;
            height: 25px;
            padding: 0;
            font-size: 1rem;
            line-height: 1;
        }

        .cart-item-name {
            font-weight: 600;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            max-width: 150px;
        }

        .empty-cart-message {
            text-align: center;
            padding: 40px;
            color: #999;
        }

        /* Totals Block (Bottom Left) */
        .pos-totals {
            padding: 10px;
            border-top: 1px solid #ddd;
            background: #fcfcfc;
        }

        .pos-totals .row {
            --bs-gutter-x: 0.5rem;
        }

        .totals-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 8px;
            margin-bottom: 10px;
        }

        .totals-item {
            background-color: #e9ecef;
            padding: 5px 10px;
            border-radius: 4px;
            font-size: 0.9rem;
            display: flex;
            justify-content: space-between;
        }

        .grand-total-box {
            background-color: #4f46e5;
            color: white;
            padding: 10px;
            border-radius: 4px;
            font-size: 1.5rem;
            text-align: center;
            font-weight: bold;
        }

        /* Right Panel: Products (Approx 60%) */
        .products-panel {
            flex: 1;
            background: #fff;
            border-radius: 8px;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        .product-tabs {
            display: flex;
            justify-content: flex-end;
            gap: 5px;
            padding: 10px;
            border-bottom: 1px solid #eee;
        }

        .product-tabs .btn {
            font-weight: 600;
            min-width: 100px;
            color: #fff;
        }

        .tab-category {
            background-color: #6a1b9a;
        }

        .tab-brand {
            background-color: #00bcd4;
        }

        .tab-featured {
            background-color: #f44336;
        }

        .product-grid-container {
            flex: 1;
            overflow-y: auto;
            padding: 10px;
        }

        .product-card {
            cursor: pointer;
            border: 1px solid #eee;
            padding: 10px;
            text-align: center;
            transition: transform .1s;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .product-card:hover {
            transform: scale(1.03);
            box-shadow: 0 4px 8px rgba(0, 0, 0, .1);
        }

        .product-img {
            height: 80px;
            object-fit: contain;
            margin-bottom: 5px;
        }

        .product-details {
            font-size: 0.8rem;
        }

        .product-name {
            font-weight: 600;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        /* Footer Action Buttons */
        .pos-footer-actions {
            background-color: #212529;
            /* Dark footer as in reference */
            padding: 10px;
            display: flex;
            justify-content: space-around;
            gap: 5px;
        }

        .action-btn {
            flex: 1;
            padding: 10px 0;
            font-size: 0.85rem;
            font-weight: 600;
            color: white;
            border: none;
            border-radius: 4px;
            transition: background-color 0.2s;
        }

        .action-btn.btn-card {
            background-color: #007bff;
        }

        .action-btn.btn-cash {
            background-color: #28a745;
        }

        .action-btn.btn-multi {
            background-color: #ffc107;
            color: #333;
        }

        .action-btn.btn-deposit {
            background-color: #6c757d;
        }

        .action-btn.btn-cancel {
            background-color: #dc3545;
        }

        /* Generic styles for the other buttons */
        .action-btn:hover {
            opacity: 0.9;
        }

        /* Custom Input Styles for Search in Cart */
        #cartScanInput::placeholder {
            color: #888;
        }
    </style>

    {{-- TOP HEADER BAR --}}
    <div class="pos-header">
        <div class="control-group">
            <i class="bx bx-calendar fs-5"></i>
            <span class="fw-semibold">{{ date('D-m-Y') }}</span>
        </div>
        <div class="control-group">
            <i class="bx bx-store-alt fs-5"></i>
            <select class="form-select form-select-sm">
                @foreach ($warehouses as $w)
                    <option value="{{ $w->id }}">{{ $w->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="control-group">
            <i class="bx bx-user fs-5"></i>
            <select class="form-select form-select-sm">
                <option>John Watson (The Solutio)</option>
            </select>
        </div>
        <div class="control-group flex-grow-1" style="max-width:300px">
            <i class="bx bx-group fs-5"></i>
            <select id="customerSelect" class="form-select form-select-sm">
                <option value="">Walk-in Customer</option>
                @foreach ($customers as $c)
                    <option value="{{ $c->id }}">{{ $c->full_name }} {{ $c->phone ? '(' . $c->phone . ')' : '' }}</option>
                @endforeach
            </select>
            <button class="btn btn-sm btn-primary"><i class="bx bx-plus"></i></button>
        </div>
        <div class="ms-auto control-group">
            <button class="btn btn-sm btn-outline-secondary"><i class="bx bx-cog"></i> Admin</button>
        </div>
    </div>

    <div class="pos-layout">
        <div class="pos-main-content">

            {{-- LEFT PANEL: CART & CHECKOUT --}}
            <div class="cart-panel">

                {{-- Search/Scan Bar --}}
                <div class="cart-search-bar">
                    <input id="cartScanInput" class="form-control" placeholder="Scan/Search product by name/code/IMEI">
                </div>

                {{-- Cart Item Table --}}
                <div id="cartTableContainer" class="cart-table-container">
                    <table class="cart-table">
                        <thead>
                            <tr>
                                <th style="width: 40%;">Product</th>
                                <th style="width: 15%;">Price</th>
                                <th style="width: 25%;">Quantity</th>
                                <th style="width: 20%;">SubTotal</th>
                            </tr>
                        </thead>
                        <tbody id="cartList">
                            {{-- Items will be rendered here by JS --}}
                            <tr>
                                <td colspan="4" class="empty-cart-message">No items added to cart</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                {{-- Totals Block --}}
                <div class="pos-totals">
                    <div class="totals-grid">
                        <div class="totals-item"><span>Items</span> <strong id="itemCount">0 (0)</strong></div>
                        <div class="totals-item"><span>Total</span> <strong id="subtotalText">{{ $CURRENCY }} 0.00</strong></div>
                        <div class="totals-item"><span>Coupon</span> <strong>{{ $CURRENCY }} 0.00</strong></div>
                        <div class="totals-item"><span>Discount</span> <strong id="discountText">{{ $CURRENCY }} 0.00</strong></div>
                        <div class="totals-item"><span>Tax</span> <strong id="taxText">{{ $CURRENCY }} 0.00</strong></div>
                        <div class="totals-item"><span>Shipping</span> <strong>{{ $CURRENCY }} 0.00</strong></div>
                    </div>
                    <div class="grand-total-box">
                        Grand Total <span id="totalText">{{ $CURRENCY }} 0.00</span>
                    </div>
                </div>

            </div>

            {{-- RIGHT PANEL: CATEGORIES & PRODUCTS --}}
            <div class="products-panel">

                <div class="product-tabs">
                    <button id="tabCategory" class="btn btn-sm tab-category">Category</button>
                    <button id="tabBrand" class="btn btn-sm tab-brand">Brand</button>
                    <button id="tabFeatured" class="btn btn-sm tab-featured">Featured</button>
                </div>

                <div id="productGridContainer" class="product-grid-container">
                    {{-- Category Pill Filter (hidden but functional) --}}
                    <div id="categories" class="mb-3 d-flex flex-wrap gap-2">
                        <button class="btn btn-sm btn-outline-primary category-btn active" data-cat="">All</button>
                        @foreach ($categories as $cat)
                            <button class="btn btn-sm btn-outline-primary category-btn"
                                data-cat="{{ strtolower($cat->name) }}">{{ $cat->name }}</button>
                        @endforeach
                    </div>

                    {{-- Product Grid --}}
                    <div id="productGrid" class="row g-2">
                        @foreach ($products as $p)
                            <div class="col-4 col-md-3 col-lg-2 product-card-wrapper" data-id="{{ $p->id }}"
                                data-name="{{ strtolower($p->name) }}" data-sku="{{ $p->sku ?? '' }}"
                                data-barcode="{{ $p->barcode ?? '' }}"
                                data-category="{{ strtolower(optional($p->category)->name) }}"
                                data-price="{{ number_format($p->selling_price ?? ($p->price ?? 0), 2, '.', '') }}">
                                <div class="product-card">
                                    <img class="product-img" src="{{ $p->image_url ?? 'https://via.placeholder.com/150' }}"
                                        alt="{{ $p->name }}">
                                    <div class="product-details">
                                        <div class="product-name" title="{{ $p->name }}">{{ $p->name }}</div>
                                        <div class="small text-muted">[{{ $p->sku ?? 'N/A' }}]</div>
                                        <div class="fw-bold text-success">{{ $CURRENCY }} {{ number_format($p->selling_price ?? ($p->price ?? 0), 2) }}</div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

        </div>

        {{-- BOTTOM FOOTER ACTION BUTTONS --}}
        <div class="pos-footer-actions">
            <button class="action-btn btn-card" data-action="card"><i class='bx bx-credit-card-alt'></i> Card</button>
            <button id="btnCash" class="action-btn btn-cash" data-action="cash"><i class='bx bx-money'></i> Cash</button>
            <button class="action-btn" data-action="razorpay" style="background-color:#4a0072;"><i
                    class='bx bx-bolt-circle'></i> Razorpay</button>
            <button class="action-btn btn-multi" data-action="multiple"><i class='bx bx-detail'></i> Multiple
                Payment</button>
            <button class="action-btn" data-action="installment" style="background-color:#e65100;"><i
                    class='bx bx-time'></i> Installment</button>
            <button class="action-btn" data-action="deposit" style="background-color:#00acc1;"><i
                    class='bx bx-wallet'></i> Deposit</button>
            <button class="action-btn" data-action="points" style="background-color:#3f51b5;"><i
                    class='bx bx-diamond'></i> Points</button>
            <button class="action-btn" data-action="more" style="background-color:#607d8b;"><i
                    class='bx bx-dots-horizontal-rounded'></i> More</button>
            <button id="btnHold" class="action-btn btn-deposit" data-action="draft"><i class='bx bx-file'></i>
                Draft</button>
            <button id="btnClearCart" class="action-btn btn-cancel" data-action="cancel"><i class='bx bx-x'></i>
                Cancel</button>
            <button id="btnHoldsList" class="action-btn" data-action="recent" style="background-color:#1e88e5;"><i
                    class='bx bx-history'></i> Held Sales</button>
        </div>
    </div>

    {{-- PAYMENT MODAL (Amount entry) --}}
    <div class="modal fade" id="paymentModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Complete Payment</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-2 d-flex justify-content-between">
                        <div>Total Payable</div>
                        <div id="modalTotal" class="fw-bold">{{ $CURRENCY }} 0.00</div>
                    </div>

                    <div class="mb-2">
                        <label class="form-label">Payment Method</label>
                        <select id="paymentMethod" class="form-select">
                            @foreach ($paymentMethods as $pm)
                                <option value="{{ $pm->id }}">{{ $pm->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-2">
                        <label class="form-label">Amount Tendered</label>
                        <input id="amountTendered" type="number" class="form-control" placeholder="0.00">
                    </div>

                    <div id="changeBox" class="alert alert-info d-none">Change: <strong id="changeAmt">0.00</strong>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <!-- IMPORTANT: this opens the confirmation modal -->
                    <button id="openConfirmBtn" class="btn btn-primary">Continue to Confirm</button>
                </div>
            </div>
        </div>
    </div>

    {{-- PAYMENT CONFIRMATION MODAL (final confirm before POST) --}}
    <div class="modal fade" id="paymentConfirmModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Confirm Payment</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-2">
                        <div><strong>Grand Total:</strong> <span id="confirmTotal">{{ $CURRENCY }} 0.00</span></div>
                        <div><strong>Amount Tendered:</strong> <span id="confirmTendered">{{ $CURRENCY }} 0.00</span></div>
                        <div><strong>Change / Remaining:</strong> <span id="confirmChange">{{ $CURRENCY }} 0.00</span></div>
                        <div class="mt-2 text-muted small">Payment Method: <span id="confirmMethod"></span></div>
                        <div class="mt-2 text-muted small">Customer: <span id="confirmCustomer"></span></div>
                    </div>
                    <div class="alert alert-warning small">Please confirm the payment details before completing the sale.</div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Back</button>
                    <button id="confirmPaymentBtn" class="btn btn-success">Confirm & Complete</button>
                </div>
            </div>
        </div>
    </div>

    {{-- HELD / DRAFTED SALES MODAL --}}
    <div class="modal fade" id="holdsModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Held Sales (Drafts)</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-0">
                    <div id="holdsListContainer" class="table-responsive">
                        <table class="table mb-0">
                            <thead>
                                <tr>
                                    <th>Invoice</th>
                                    <th>Items</th>
                                    <th>Created</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody id="holdsListBody">
                                <tr><td colspan="4" class="text-center p-4">Loading...</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer">
                    <button id="refreshHoldsBtn" class="btn btn-sm btn-outline-primary">Refresh</button>
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    {{-- CONFIGURATION AND SCRIPTS --}}
    <script>
        const CURRENCY = '{{ $CURRENCY }}';
        const CSRF_TOKEN = '{{ csrf_token() }}';
        const POS_HOLD_ENDPOINT = '{{ route('pos.hold') ?? '/pos/hold' }}';
        const POS_HOLD_LIST_ENDPOINT = '{{ route('pos.hold.list') ?? '/pos/hold-list' }}';
        const POS_CHECKOUT_ENDPOINT = '{{ route('pos.checkout') ?? '/pos/checkout' }}';
        const FIRST_WAREHOUSE_ID = '{{ $warehouses->first()?->id ?? 1 }}';
    </script>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        /* ------------------------------
        POS Client Engine (Adapted for your template)
        --------------------------------*/
        document.addEventListener('DOMContentLoaded', function() {
            // Defensive element getters (won't throw if missing)
            const el = id => document.getElementById(id);

            // Collect products from DOM (server-rendered)
            const productEls = document.querySelectorAll('.product-card-wrapper');
            const products = Array.from(productEls).map(el => ({
                id: Number(el.dataset.id),
                name: el.querySelector('.product-name')?.innerText?.trim() || el.dataset.name || '',
                sku: el.dataset.sku || '',
                barcode: el.dataset.barcode || '',
                category: el.dataset.category || '',
                price: Number(el.dataset.price) || 0,
                el: el
            }));

            // State
            let cart = []; // items: {id,name,price,qty,total,discount,notes}

            // DOM Refs (safe)
            const productGrid = document.getElementById('productGrid');
            const cartScanInput = el('cartScanInput');
            const categoryBtns = document.querySelectorAll('.category-btn');
            const cartList = el('cartList');
            const itemCount = el('itemCount');
            const subtotalText = el('subtotalText');
            const discountText = el('discountText');
            const taxText = el('taxText');
            const totalText = el('totalText');
            const modalTotalText = el('modalTotal');
            const amountTenderedInput = el('amountTendered');
            const changeBox = el('changeBox');
            const changeAmt = el('changeAmt');
            const btnHold = el('btnHold');
            const btnCash = el('btnCash');
            const btnClearCart = el('btnClearCart');
            const btnHoldsList = el('btnHoldsList');
            const paymentModalEl = el('paymentModal');
            const paymentModal = paymentModalEl ? new bootstrap.Modal(paymentModalEl) : null;
            const paymentConfirmModalEl = el('paymentConfirmModal');
            const paymentConfirmModal = paymentConfirmModalEl ? new bootstrap.Modal(paymentConfirmModalEl) : null;
            const holdsModalEl = el('holdsModal');
            const holdsModal = holdsModalEl ? new bootstrap.Modal(holdsModalEl) : null;

            const openConfirmBtn = el('openConfirmBtn');
            const confirmTotal = el('confirmTotal');
            const confirmTendered = el('confirmTendered');
            const confirmChange = el('confirmChange');
            const confirmMethod = el('confirmMethod');
            const confirmCustomer = el('confirmCustomer');
            const confirmPaymentBtn = el('confirmPaymentBtn');
            const paymentMethodSelect = el('paymentMethod');
            const holdsListBody = el('holdsListBody');
            const refreshHoldsBtn = el('refreshHoldsBtn');

            // Helpers
            const showToast = (msg, type = 'success', timer = 1500) => {
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: type,
                    title: msg,
                    showConfirmButton: false,
                    timer
                });
            };

            const showError = (title, text) => {
                Swal.fire({ icon: 'error', title, text });
            };

            const escapeHtml = (unsafe) => {
                if (typeof unsafe !== 'string') return '';
                return unsafe.replace(/&/g, "&amp;").replace(/</g, "&lt;").replace(/>/g, "&gt;").replace(/"/g,
                    "&quot;").replace(/'/g, "&#039;");
            };

            function findProduct(id) {
                return products.find(p => p.id === Number(id));
            }

            // --- CART OPERATIONS ---
            function addToCart(product, qty = 1) {
                if (!product) return;
                const existing = cart.find(i => i.id === product.id);
                if (existing) {
                    existing.qty = Number((existing.qty + qty).toFixed(2));
                    existing.total = Number((existing.price * existing.qty - (existing.discount || 0)).toFixed(2));
                } else {
                    const item = {
                        id: product.id,
                        name: product.name,
                        price: Number(product.price),
                        qty: Number(qty),
                        discount: 0,
                        notes: '',
                        total: Number((product.price * qty).toFixed(2))
                    };
                    cart.push(item);
                }
                renderCart();
                showToast('Item added', 'success', 900);
            }

            function changeQty(id, delta) {
                const item = cart.find(i => i.id === id);
                if (!item) return;

                if (delta < 0 && item.qty <= 1) {
                    removeFromCart(id);
                    return;
                }

                item.qty = Math.max(0.01, Number((item.qty + delta).toFixed(2)));
                if (item.qty <= 0) {
                    removeFromCart(id);
                    return;
                }
                item.total = Number((item.price * item.qty - (item.discount || 0)).toFixed(2));
                renderCart();
            }

            function removeFromCart(id) {
                const idx = cart.findIndex(i => i.id === id);
                if (idx === -1) return;
                cart.splice(idx, 1);
                renderCart();
                showToast('Item removed', 'info');
            }

            function clearCart() {
                cart = [];
                renderCart();
            }

            function renderCart() {
                if (!cartList) return;
                cartList.innerHTML = '';
                if (cart.length === 0) {
                    cartList.innerHTML =
                        '<tr><td colspan="4" class="empty-cart-message">No items added to cart</td></tr>';
                } else {
                    cart.forEach(item => {
                        const row = document.createElement('tr');
                        row.dataset.itemId = item.id;

                        row.innerHTML = `
                    <td><div class="cart-item-name">${escapeHtml(item.name)}</div></td>
                    <td>${CURRENCY} ${item.price.toFixed(2)}</td>
                    <td>
                        <div class="cart-qty-control">
                            <button class="btn btn-sm btn-outline-danger" data-action="decrease" data-id="${item.id}">-</button>
                            <input type="number" class="form-control form-control-sm text-center" value="${item.qty}" min="0.01" step="0.01" style="width:70px;" data-id="${item.id}" data-action="qty-input">
                            <button class="btn btn-sm btn-outline-success" data-action="increase" data-id="${item.id}">+</button>
                        </div>
                    </td>
                    <td>
                        <div style="display:flex; align-items:center; justify-content:space-between;">
                            <div><strong>${CURRENCY} ${item.total.toFixed(2)}</strong></div>
                            <div>
                                <button class="btn btn-sm btn-danger p-1" data-action="remove" data-id="${item.id}" title="Remove"><i class="bx bx-trash"></i></button>
                            </div>
                        </div>
                    </td>
                `;
                        cartList.appendChild(row);
                    });
                }
                updateTotals();
            }

            // Delegation: +/- and remove buttons
            if (cartList) {
                cartList.addEventListener('click', (e) => {
                    const btn = e.target.closest('button');
                    if (!btn) return;
                    const action = btn.dataset.action;
                    const id = Number(btn.dataset.id);

                    if (action === 'increase') changeQty(id, 1);
                    if (action === 'decrease') changeQty(id, -1);
                    if (action === 'remove') removeFromCart(id);
                });

                cartList.addEventListener('change', (e) => {
                    if (e.target.dataset.action === 'qty-input') {
                        const id = Number(e.target.dataset.id);
                        const newQty = parseFloat(e.target.value);
                        const item = cart.find(i => i.id === id);

                        if (item && !isNaN(newQty) && newQty > 0) {
                            item.qty = Number(newQty.toFixed(2));
                            item.total = Number((item.price * item.qty - (item.discount || 0)).toFixed(2));
                            renderCart();
                        } else if (item) {
                            e.target.value = item.qty;
                        }
                    }
                });
            }

            // Totals calculation
            function updateTotals() {
                if (!itemCount || !subtotalText || !discountText || !taxText || !totalText || !modalTotalText) return;
                let subtotal = 0;
                let discount = 0;
                let totalQty = 0;
                const TAX_RATE = 0.16;

                cart.forEach(i => {
                    subtotal += i.price * i.qty;
                    discount += (i.discount || 0);
                    totalQty += i.qty;
                });

                const taxableAmount = Math.max(0, subtotal - discount);
                const tax = taxableAmount * TAX_RATE;
                const total = taxableAmount + tax;

                itemCount.innerText = `${cart.length} (${Math.round(totalQty)})`;
                subtotalText.innerText = `${CURRENCY} ${subtotal.toFixed(2)}`;
                discountText.innerText = `${CURRENCY} ${discount.toFixed(2)}`;
                taxText.innerText = `${CURRENCY} ${tax.toFixed(2)}`;
                totalText.innerText = `${CURRENCY} ${total.toFixed(2)}`;
                modalTotalText.innerText = `${CURRENCY} ${total.toFixed(2)}`;

                // default amount tendered if empty or less
                if (amountTenderedInput) {
                    const amtVal = Number(amountTenderedInput.value) || 0;
                    if (!amtVal || amtVal < total) {
                        amountTenderedInput.value = total.toFixed(2);
                    }
                }
                updateChangeDue();
            }

            // Change due UI
            function updateChangeDue() {
                if (!changeBox || !changeAmt || !amountTenderedInput || !totalText) return;
                const amt = Number(amountTenderedInput.value) || 0;
                const total = Number(totalText.innerText.replace(CURRENCY + ' ', '').replace(/,/g, ''));
                const change = amt - total;

                if (change >= 0) {
                    changeBox.classList.remove('d-none', 'alert-danger');
                    changeBox.classList.add('alert-success');
                    changeAmt.innerText = change.toFixed(2);
                } else if (change < 0 && amt > 0) {
                    changeBox.classList.remove('d-none', 'alert-success');
                    changeBox.classList.add('alert-danger');
                    changeAmt.innerText = (-change).toFixed(2) + ' (Remaining)';
                } else {
                    changeBox.classList.add('d-none');
                }
            }

            if (amountTenderedInput) amountTenderedInput.addEventListener('input', updateChangeDue);

            // Add-to-cart: click product
            document.querySelectorAll('.product-card-wrapper').forEach(wrapper => {
                wrapper.addEventListener('click', () => {
                    const id = Number(wrapper.dataset.id);
                    const product = findProduct(id);
                    if (product) addToCart(product, 1);
                });
            });

            // Search input debounced
            let searchTimer = null;
            if (cartScanInput) {
                cartScanInput.addEventListener('input', (e) => {
                    clearTimeout(searchTimer);
                    searchTimer = setTimeout(() => filterProducts(e.target.value), 200);
                });

                // Barcode scan (enter)
                cartScanInput.addEventListener('keydown', (e) => {
                    if (e.key === 'Enter') {
                        const code = cartScanInput.value.trim();
                        cartScanInput.value = '';
                        if (!code) return;
                        const found = products.find(p => p.barcode === code || p.sku === code || String(p.id) === code);
                        if (found) addToCart(found, 1);
                        else showToast('Product not found or unknown barcode', 'error');
                    }
                });
            }

            function filterProducts(q) {
                const term = (q || '').toLowerCase().trim();
                const currentCat = document.querySelector('.category-btn.active')?.dataset.cat || '';

                document.querySelectorAll('.product-card-wrapper').forEach(w => {
                    const name = (w.dataset.name || '').toLowerCase();
                    const visibleName = (w.querySelector('.product-name')?.innerText || '').toLowerCase();
                    const sku = (w.dataset.sku || '').toLowerCase();
                    const barcode = (w.dataset.barcode || '').toLowerCase();
                    const c = (w.dataset.category || '').toLowerCase();

                    const isCategoryMatch = !currentCat || c === currentCat;
                    const isSearchMatch = (!term || visibleName.includes(term) || name.includes(term) || sku.includes(term) || barcode.includes(term));

                    w.style.display = (isCategoryMatch && isSearchMatch) ? 'block' : 'none';
                });
            }

            // Category buttons
            categoryBtns.forEach(btn => {
                btn.addEventListener('click', () => {
                    categoryBtns.forEach(b => b.classList.remove('active'));
                    btn.classList.add('active');
                    filterProducts(cartScanInput?.value || '');
                });
            });

            // Cash button: open payment modal
            if (btnCash) {
                btnCash.addEventListener('click', () => {
                    if (cart.length === 0) return showToast('Cart empty', 'info');

                    // Select a default payment method if available (id 1)
                    if (paymentMethodSelect) {
                        const pmOpt = paymentMethodSelect.querySelector('option[value="1"]');
                        if (pmOpt) paymentMethodSelect.value = '1';
                        else paymentMethodSelect.value = paymentMethodSelect.querySelector('option')?.value || '';
                    }

                    updateChangeDue();
                    if (paymentModal) paymentModal.show();
                });
            }

            // Hold (draft) button
            if (btnHold) {
                btnHold.addEventListener('click', () => {
                    if (cart.length === 0) return showToast('Cart empty', 'info');

                    // disable while sending
                    btnHold.disabled = true;

                    fetch(POS_HOLD_ENDPOINT, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': CSRF_TOKEN
                        },
                        body: JSON.stringify({
                            cart: cart.map(i => ({
                                id: i.id,
                                qty: i.qty,
                                price: i.price,
                                discount: i.discount
                            })),
                            customer_id: document.getElementById('customerSelect')?.value || null,
                            warehouse_id: FIRST_WAREHOUSE_ID
                        })
                    }).then(async r => {
                        btnHold.disabled = false;
                        let json;
                        try { json = await r.json(); } catch (e) { json = null; }
                        if (!r.ok) {
                            showError('Hold failed', json?.message || 'Server error');
                            return;
                        }
                        if (json && json.success) {
                            clearCart();
                            if (paymentModal) paymentModal.hide();
                            showToast(json.message || 'Sale drafted', 'success');
                        } else {
                            showToast(json?.message || 'Draft failed', 'error');
                        }
                    }).catch(() => {
                        btnHold.disabled = false;
                        showToast('Draft failed', 'error');
                    });
                });
            }

            // Clear cart
            if (btnClearCart) {
                btnClearCart.addEventListener('click', () => {
                    if (cart.length === 0) return;
                    Swal.fire({
                        title: 'Cancel Sale?',
                        text: 'Are you sure you want to clear the cart?',
                        icon: 'warning',
                        showCancelButton: true
                    }).then(res => {
                        if (res.isConfirmed) {
                            clearCart();
                            showToast('Cart cleared', 'info');
                        }
                    });
                });
            }

            // --- HOLDS (Drafts) LIST ---
            async function loadHolds() {
                if (!holdsListBody) return;
                holdsListBody.innerHTML = '<tr><td colspan="4" class="text-center p-4">Loading...</td></tr>';
                try {
                    const res = await fetch(POS_HOLD_LIST_ENDPOINT, {
                        headers: { 'X-CSRF-TOKEN': CSRF_TOKEN }
                    });
                    if (!res.ok) {
                        holdsListBody.innerHTML = '<tr><td colspan="4" class="text-center p-4">Failed to load held sales</td></tr>';
                        return;
                    }
                    const json = await res.json();
                    if (!Array.isArray(json) || json.length === 0) {
                        holdsListBody.innerHTML = '<tr><td colspan="4" class="text-center p-4">No held sales</td></tr>';
                        return;
                    }

                    // Render rows
                    holdsListBody.innerHTML = '';
                    json.forEach(sale => {
                        const row = document.createElement('tr');
                        const itemsCount = sale.items?.length || 0;
                        const created = new Date(sale.created_at || sale.sale_date || sale.createdAt || Date.now()).toLocaleString();
                        row.innerHTML = `
                            <td>${escapeHtml(sale.invoice_no || 'HOLD')}</td>
                            <td>${itemsCount}</td>
                            <td>${escapeHtml(created)}</td>
                            <td>
                                <button class="btn btn-sm btn-primary load-hold-btn" data-id="${sale.id}">Load</button>
                                <button class="btn btn-sm btn-outline-danger ms-1 remove-hold-btn" data-id="${sale.id}">Delete</button>
                            </td>
                        `;
                        holdsListBody.appendChild(row);
                    });
                } catch (e) {
                    console.error(e);
                    holdsListBody.innerHTML = '<tr><td colspan="4" class="text-center p-4">Error loading held sales</td></tr>';
                }
            }

            // Open holds modal
            if (btnHoldsList) {
                btnHoldsList.addEventListener('click', () => {
                    if (holdsModal) {
                        holdsModal.show();
                        loadHolds();
                    }
                });
            }

            // Delegate click inside holds list to handle load/delete
            if (holdsListBody) {
                holdsListBody.addEventListener('click', async (e) => {
                    const btn = e.target.closest('button');
                    if (!btn) return;
                    const id = btn.dataset.id;
                    if (btn.classList.contains('load-hold-btn')) {
                        // load hold: get hold details and populate cart
                        try {
                            btn.disabled = true;
                            const res = await fetch(`${POS_HOLD_LIST_ENDPOINT}/${id}`, { headers: { 'X-CSRF-TOKEN': CSRF_TOKEN } });
                            if (!res.ok) {
                                showToast('Failed to load hold', 'error');
                                btn.disabled = false;
                                return;
                            }
                            const sale = await res.json();
                            // sale expected to have items with product info and quantity/unit_price
                            if (!sale || !Array.isArray(sale.items)) {
                                showToast('Invalid hold data', 'error');
                                btn.disabled = false;
                                return;
                            }

                            // Clear current cart and populate
                            cart = [];
                            sale.items.forEach(it => {
                                // Support different property names
                                const productId = it.product_id ?? it.product?.id ?? it.productId ?? null;
                                const productName = it.product?.name ?? it.name ?? `Item ${productId}`;
                                const unit_price = it.unit_price ?? it.unit_price ?? it.unit_price ?? it.unitPrice ?? it.price ?? 0;
                                const quantity = it.quantity ?? it.qty ?? it.qty ?? 1;

                                cart.push({
                                    id: Number(productId),
                                    name: productName,
                                    price: Number(unit_price),
                                    qty: Number(quantity),
                                    discount: it.discount ?? 0,
                                    notes: '',
                                    total: Number((unit_price * quantity).toFixed(2))
                                });
                            });

                            renderCart();
                            if (holdsModal) holdsModal.hide();
                            showToast('Held sale loaded', 'success');
                        } catch (err) {
                            console.error(err);
                            showToast('Error loading held sale', 'error');
                        } finally {
                            btn.disabled = false;
                        }
                    } else if (btn.classList.contains('remove-hold-btn')) {
                        // Delete hold (optimistic UI) - backend endpoint not provided in your controller,
                        // if you have /pos/hold-delete or similar implement it; here we'll attempt DELETE to /pos/hold/{id}
                        const confirmed = await Swal.fire({
                            title: 'Delete held sale?',
                            text: 'This will remove the draft permanently.',
                            icon: 'warning',
                            showCancelButton: true
                        });

                        if (!confirmed.isConfirmed) return;

                        try {
                            btn.disabled = true;
                            const res = await fetch(`${POS_HOLD_ENDPOINT}/${id}`, {
                                method: 'DELETE',
                                headers: { 'X-CSRF-TOKEN': CSRF_TOKEN }
                            });
                            const json = await res.json();
                            if (res.ok && json.success) {
                                showToast(json.message || 'Deleted', 'success');
                                // refresh list
                                loadHolds();
                            } else {
                                showToast(json?.message || 'Delete failed', 'error');
                            }
                        } catch (err) {
                            console.error(err);
                            showToast('Delete failed', 'error');
                        } finally {
                            btn.disabled = false;
                        }
                    }
                });
            }

            if (refreshHoldsBtn) {
                refreshHoldsBtn.addEventListener('click', loadHolds);
            }

            // --- PAYMENT FLOW ---
            if (openConfirmBtn) {
                openConfirmBtn.addEventListener('click', () => {
                    const total = Number(totalText.innerText.replace(CURRENCY + ' ', '').replace(/,/g, '')) || 0;
                    const tendered = Number(amountTenderedInput?.value) || 0;
                    const changeVal = (tendered - total) || 0;

                    if (confirmTotal) confirmTotal.innerText = `${CURRENCY} ${Number(total).toFixed(2)}`;
                    if (confirmTendered) confirmTendered.innerText = `${CURRENCY} ${tendered.toFixed(2)}`;
                    if (confirmChange) confirmChange.innerText = `${CURRENCY} ${changeVal.toFixed(2)}`;
                    if (confirmMethod) confirmMethod.innerText = paymentMethodSelect?.options[paymentMethodSelect.selectedIndex]?.text || 'N/A';
                    if (confirmCustomer) confirmCustomer.innerText = document.getElementById('customerSelect')?.options[document.getElementById('customerSelect').selectedIndex]?.text || 'Walk-in Customer';

                    if (paymentModal) paymentModal.hide();
                    if (paymentConfirmModal) paymentConfirmModal.show();
                });
            }

            if (confirmPaymentBtn) {
                confirmPaymentBtn.addEventListener('click', async () => {
                    const amt = Number(amountTenderedInput?.value) || 0;
                    const total = Number(totalText.innerText.replace(CURRENCY + ' ', '').replace(/,/g, '')) || 0;
                    const paymentMethod = paymentMethodSelect?.value;
                    const customerId = document.getElementById('customerSelect')?.value || null;
                    const warehouseId = FIRST_WAREHOUSE_ID;

                    if (total === 0) {
                        Swal.fire({ icon: 'warning', title: 'Empty Cart', text: 'Please add items to cart before checkout.' });
                        if (paymentConfirmModal) paymentConfirmModal.hide();
                        return;
                    }

                    if (amt < total) {
                        Swal.fire({ icon: 'warning', title: 'Insufficient amount', text: 'Amount tendered is less than total.' });
                        return;
                    }

                    confirmPaymentBtn.disabled = true;
                    Swal.showLoading();

                    const payload = {
                        cart: cart.map(i => ({
                            id: i.id,
                            qty: i.qty,
                            price: i.price,
                            discount: i.discount || 0,
                            notes: i.notes || ''
                        })),
                        payment: {
                            amount: amt,
                            payment_method_id: paymentMethod
                        },
                        customer_id: customerId,
                        warehouse_id: warehouseId
                    };

                    try {
                        const res = await fetch(POS_CHECKOUT_ENDPOINT, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': CSRF_TOKEN
                            },
                            body: JSON.stringify(payload),
                        });

                        let json;
                        try { json = await res.json(); } catch (e) { json = null; }

                        Swal.close();
                        confirmPaymentBtn.disabled = false;

                        if (!res.ok) {
                            showError('Checkout failed', json?.message || 'Server error');
                            return;
                        }

                        if (json && json.success) {
                            showToast(json.message || 'Sale completed', 'success', 1800);
                            clearCart();
                            if (paymentConfirmModal) paymentConfirmModal.hide();

                            // Open/redirect to print URL if backend provided it
                            if (json.redirectTo) window.open(json.redirectTo, '_blank');
                            else if (json.print_url) window.open(json.print_url, '_blank');
                        } else {
                            showToast(json?.message || 'Checkout failed', 'error', 2500);
                        }
                    } catch (e) {
                        console.error(e);
                        Swal.close();
                        showToast('Checkout error', 'error', 2500);
                        confirmPaymentBtn.disabled = false;
                    }
                });
            }

            // Initial render
            renderCart();
        });
    </script>
@endsection
