/* eslint-disable no-undef */

const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';

function formatMoney(amount) {
  const num = Number(amount);
  if (Number.isNaN(num)) return '0.00';
  return num.toFixed(2);
}

function recalcCartTotals() {
  const grandTotalEl = document.getElementById('cart-grand-total');
  if (!grandTotalEl) return;

  let total = 0;
  document.querySelectorAll('.cart-line').forEach((row) => {
    const unitPrice = Number(row.dataset.unitPrice || 0);
    const qtyInput = row.querySelector('input.cart-qty');
    const qty = Number(qtyInput?.value || 0);

    const lineSubtotal = unitPrice * qty;
    const lineSubtotalEl = row.querySelector('.line-subtotal');
    if (lineSubtotalEl) lineSubtotalEl.textContent = formatMoney(lineSubtotal);

    total += lineSubtotal;
  });

  grandTotalEl.textContent = formatMoney(total);
}

function updateCartBadge(cartCount) {
  const badge = document.getElementById('cart-badge');
  if (badge) badge.textContent = cartCount ?? 0;
}

function updateCartItemsCount(cartCount) {
  const countEl = document.getElementById('cart-items-count');
  if (countEl) countEl.textContent = cartCount ?? 0;
}

async function addToCart(button) {
  const url = button.dataset.addToCartUrl;
  const productId = button.dataset.productId;
  if (!url || !productId) return;

  const qtySelector = button.dataset.qtySelector;
  let quantity = Number(button.dataset.productQty || 1);

  if (qtySelector) {
    const qtyEl = document.querySelector(qtySelector);
    if (qtyEl) quantity = Number(qtyEl.value || 1);
  }

  if (!Number.isFinite(quantity) || quantity < 1) quantity = 1;

  const res = await fetch(url, {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
      'X-CSRF-TOKEN': csrfToken,
      Accept: 'application/json',
    },
    body: JSON.stringify({ product_id: productId, quantity }),
  });

  if (!res.ok) {
    alert('Failed to add item to cart.');
    return;
  }

  const data = await res.json().catch(() => ({}));
  if (typeof data.cart_count === 'number') {
    updateCartBadge(data.cart_count);
  }

  const redirectUrl = button.dataset.redirect;
  if (redirectUrl) {
    window.location.href = redirectUrl;
  }
}

function attachAddToCartHandlers() {
  document.querySelectorAll('[data-add-to-cart]').forEach((btn) => {
    btn.addEventListener('click', (e) => {
      // If this button is inside a <form>, allow normal submit (more robust).
      const form = btn.closest('form');
      if (form || btn.type === 'submit') return;

      // Otherwise, use JS fetch for smoother UX.
      e.preventDefault();
      addToCart(btn);
    });
  });
}

async function removeFromCart(button) {
  const url = button.dataset.removeUrl;
  const productId = button.dataset.productId;
  if (!url || !productId) return;

  // Remove from UI immediately.
  const row = document.querySelector(`.cart-line[data-product-id="${productId}"]`);
  if (row) row.remove();
  recalcCartTotals();

  // Persist in backend.
  await fetch(url, {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
      'X-CSRF-TOKEN': csrfToken,
      Accept: 'application/json',
    },
    body: JSON.stringify({ product_id: productId }),
  }).then(async (res) => {
    if (!res.ok) throw new Error('Remove failed');
    const data = await res.json().catch(() => ({}));
    if (typeof data.cart_count === 'number') {
      updateCartBadge(data.cart_count);
      updateCartItemsCount(data.cart_count);
    }
  }).catch(() => {
    // If the backend fails, user can refresh to resync cart.
  });
}

function attachCartInteractivity() {
  // Update totals when quantity changes.
  document.querySelectorAll('input.cart-qty').forEach((input) => {
    input.addEventListener('input', () => recalcCartTotals());
  });

  // Remove buttons (dynamic + persisted).
  document.querySelectorAll('.cart-remove').forEach((btn) => {
    btn.addEventListener('click', (e) => {
      // If this is inside a <form>, allow submit (robust fallback).
      const form = btn.closest('form');
      if (form || btn.type === 'submit') return;

      // Otherwise, keep UI in sync via fetch.
      e.preventDefault();
      removeFromCart(btn);
    });
  });

  recalcCartTotals();
}

// Boot
document.addEventListener('DOMContentLoaded', () => {
  attachAddToCartHandlers();
  attachCartInteractivity();
});

