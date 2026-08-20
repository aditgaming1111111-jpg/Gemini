/**
 * POS Interactive Script (Vanilla JS)
 * Section 4, 5, 6, 7, 8, 43 PRD
 */
let cart = [];

function addToCart(product) {
    if (product.stock <= 0) {
        alert('Stok tidak mencukupi.');
        return;
    }

    const existing = cart.find(item => item.id === product.id);
    if (existing) {
        if (existing.qty + 1 > product.stock) {
            alert('Stok tidak mencukupi.');
            return;
        }
        existing.qty += 1;
        existing.subtotal = existing.qty * existing.price;
    } else {
        cart.push({
            id: product.id,
            sku: product.sku,
            name: product.name,
            price: parseFloat(product.selling_price),
            stock: product.stock,
            qty: 1,
            subtotal: parseFloat(product.selling_price)
        });
    }
    renderCart();
}

function updateQty(productId, newQty) {
    const item = cart.find(i => i.id === productId);
    if (!item) return;

    newQty = parseInt(newQty);
    if (isNaN(newQty) || newQty <= 0) {
        removeFromCart(productId);
        return;
    }

    if (newQty > item.stock) {
        alert('Stok tidak mencukupi.');
        renderCart();
        return;
    }

    item.qty = newQty;
    item.subtotal = item.qty * item.price;
    renderCart();
}

function removeFromCart(productId) {
    cart = cart.filter(i => i.id !== productId);
    renderCart();
}

function renderCart() {
    const container = document.getElementById('cart-items-list');
    if (!container) return;

    if (cart.length === 0) {
        container.innerHTML = '<div class="text-center py-12 text-xs text-neutral-400">Keranjang masih kosong</div>';
        updateTotals();
        return;
    }

    let html = '';
    cart.forEach(item => {
        html += `
            <div class="flex items-center justify-between py-2.5 border-b border-neutral-100 text-xs">
                <div class="flex-1 pr-2">
                    <div class="font-medium text-neutral-900 line-clamp-1">${item.name}</div>
                    <div class="text-[11px] text-neutral-500">${formatRupiah(item.price)} &times; ${item.qty}</div>
                </div>
                <div class="flex items-center gap-2">
                    <input type="number" min="1" max="${item.stock}" value="${item.qty}" onchange="updateQty(${item.id}, this.value)" class="w-12 px-1.5 py-1 text-center text-xs border border-neutral-300 rounded">
                    <span class="font-semibold text-neutral-900 w-20 text-right">${formatRupiah(item.subtotal)}</span>
                    <button type="button" onclick="removeFromCart(${item.id})" class="text-neutral-400 hover:text-red-600 p-1">&times;</button>
                </div>
            </div>
        `;
    });
    container.innerHTML = html;
    updateTotals();
}

function updateTotals() {
    const subtotal = cart.reduce((acc, item) => acc + item.subtotal, 0);
    const discountInput = document.getElementById('discount-input');
    const discount = discountInput ? parseFloat(discountInput.value) || 0 : 0;
    const total = Math.max(0, subtotal - discount);

    const paymentInput = document.getElementById('payment-input');
    const payment = paymentInput ? parseFloat(paymentInput.value) || 0 : 0;
    const change = Math.max(0, payment - total);

    document.getElementById('pos-subtotal').innerText = formatRupiah(subtotal);
    document.getElementById('pos-total').innerText = formatRupiah(total);
    document.getElementById('pos-change').innerText = formatRupiah(change);

    const btnPay = document.getElementById('btn-process-payment');
    if (btnPay) {
        btnPay.disabled = (cart.length === 0 || payment < total);
    }
}
