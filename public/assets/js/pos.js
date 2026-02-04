document.addEventListener("DOMContentLoaded", () => {
    const CURRENCY = 'Ksh';
    let cart = [];
    let heldSales = [];

    const cartListEl = document.getElementById('cartList');
    const itemCountEl = document.getElementById('itemCount');
    const subtotalTextEl = document.getElementById('subtotalText');
    const discountTextEl = document.getElementById('discountText');
    const taxTextEl = document.getElementById('taxText');
    const totalTextEl = document.getElementById('totalText');
    const cartScanInput = document.getElementById('cartScanInput');

    let globalDiscount = 0; // %
    let globalTax = 0; // %

    const formatCurrency = val => `${CURRENCY} ${Number(val).toFixed(2)}`;
    const playSound = file => { const audio = new Audio(file); audio.play().catch(() => {}); };
    const focusScanInput = () => cartScanInput?.focus();

    const calculateTotals = () => {
        let totalItems = 0, subtotal = 0, totalDiscount = 0, totalTax = 0;

        cart.forEach(item => {
            totalItems += item.quantity;
            const itemSubtotal = item.price * item.quantity;
            const discount = item.discount ? (itemSubtotal * item.discount)/100 : 0;
            const tax = item.tax ? ((itemSubtotal - discount) * item.tax)/100 : 0;
            subtotal += itemSubtotal;
            totalDiscount += discount;
            totalTax += tax;
        });

        const globalDiscountAmount = (subtotal - totalDiscount) * (globalDiscount/100);
        const globalTaxAmount = ((subtotal - totalDiscount + totalTax) * globalTax)/100;
        const grandTotal = subtotal - totalDiscount - globalDiscountAmount + totalTax + globalTaxAmount;

        itemCountEl.textContent = `${cart.length} (${totalItems})`;
        subtotalTextEl.textContent = formatCurrency(subtotal);
        discountTextEl.textContent = formatCurrency(totalDiscount + globalDiscountAmount);
        taxTextEl.textContent = formatCurrency(totalTax + globalTaxAmount);
        totalTextEl.textContent = formatCurrency(grandTotal);

        return { subtotal, totalDiscount: totalDiscount + globalDiscountAmount, totalTax: totalTax + globalTaxAmount, grandTotal };
    };

    const renderCart = () => {
        cartListEl.innerHTML = '';
        if (!cart.length) {
            cartListEl.innerHTML = '<tr><td colspan="6" class="empty-cart-message">No items in cart</td></tr>';
            calculateTotals();
            focusScanInput();
            return;
        }

        cart.forEach((item, index) => {
            const row = document.createElement('tr');
            row.innerHTML = `
                <td>${item.name}</td>
                <td>${formatCurrency(item.price)}</td>
                <td>
                    <div class="cart-qty-control">
                        <button class="qty-decrease" data-index="${index}">-</button>
                        <input type="number" class="qty-input" data-index="${index}" value="${item.quantity}" min="1">
                        <button class="qty-increase" data-index="${index}">+</button>
                    </div>
                </td>
                <td>${item.discount || 0}%</td>
                <td>${item.tax || 0}%</td>
                <td>${formatCurrency((item.price * item.quantity) - ((item.price * item.quantity * item.discount)/100) + ((item.price * item.quantity - (item.price * item.quantity * item.discount)/100) * (item.tax||0)/100))}</td>
            `;
            cartListEl.appendChild(row);
        });
        calculateTotals();
        focusScanInput();
    };

    const addItemToCart = product => {
        const existing = cart.find(i => i.id == product.id);
        if (existing) existing.quantity++;
        else cart.push({ ...product, quantity: 1 });
        renderCart();
        playSound('/sounds/add-item.mp3');
    };

    const updateItemQuantity = (index, qty) => {
        cart[index].quantity = qty;
        renderCart();
    };

    // -------------------------------
    // Product Click via Event Delegation
    // -------------------------------
    document.body.addEventListener('click', e => {
        const card = e.target.closest('.product-card-wrapper');
        if (!card) return;
        const product = {
            id: card.dataset.id,
            name: card.dataset.name,
            price: parseFloat(card.dataset.price),
            discount: parseFloat(card.dataset.discount) || 0,
            tax: parseFloat(card.dataset.tax) || 0
        };
        addItemToCart(product);
    });

    // -------------------------------
    // Cart Qty Controls
    // -------------------------------
    cartListEl.addEventListener('click', e => {
        const index = e.target.dataset.index ? parseInt(e.target.dataset.index) : null;
        if (index === null) return;

        if (e.target.classList.contains('qty-decrease') && cart[index].quantity > 1) cart[index].quantity--;
        if (e.target.classList.contains('qty-increase')) cart[index].quantity++;
        renderCart();
    });

    cartListEl.addEventListener('change', e => {
        if (e.target.classList.contains('qty-input')) {
            const index = parseInt(e.target.dataset.index);
            const qty = parseInt(e.target.value);
            if (qty > 0) updateItemQuantity(index, qty);
        }
    });

    renderCart();
});
