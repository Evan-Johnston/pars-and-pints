'use strict';

/**
 * js/order.js
 * Client-side ordering logic for order.php
 *
 * Flow: Browse → Customize (modal) → Cart → Checkout → Confirmation
 * - Fetches catalog from api/catalog.php (variation IDs + modifier options)
 * - Manages cart state in memory (modifier-aware composite keys)
 * - Initialises Square Web Payments SDK lazily on checkout
 * - Submits order to api/order.php
 */

// ── State ─────────────────────────────────────────────────────────────────────
let catalog      = [];   // [{ name, items: [{id, name, description, variations, modifiers}] }]
let activeCatIdx = 0;
let cart         = [];   // [{ key, variation_id, name, variation, price, modifiers, qty }]
let sqPayments   = null;
let sqCard       = null; // Square card payment object (lazy init)
let sqGiftCard   = null; // Square gift card payment object (lazy init)
let activePaymentMethod = 'card';
let splitPaymentState = null; // { order_id, payment_ids, amount_due, total }
let _modalItem   = null;
let _modalQty    = 1;

// ── DOM refs ──────────────────────────────────────────────────────────────────
const $ = id => document.getElementById(id);

const stepBrowse   = $('step-browse');
const stepCheckout = $('step-checkout');
const stepConfirm  = $('step-confirm');

const catList        = $('cat-list');
const itemGrid       = $('item-grid');
const currentCatName = $('current-cat-name');

const cartBadge     = $('cart-badge');
const cartEmpty     = $('cart-empty');
const cartListEl    = $('cart-list');
const cartTotalRow  = $('cart-total-row');
const cartTotalEl   = $('cart-total');
const cartActions   = $('cart-actions');

const mobileCartBar   = $('mobile-cart-bar');
const mobileCartCount = $('mobile-cart-count');
const mobileCartTotal = $('mobile-cart-total');

const summaryList  = $('summary-list');
const summarySubtotal = $('summary-subtotal');
const summaryTax = $('summary-tax');
const summaryDiscountRow = $('summary-discount-row');
const summaryDiscount = $('summary-discount');
const summaryTotal = $('summary-total');
const payTotal     = $('pay-total');
const discountCode = $('discount-code');

const checkoutForm  = $('checkout-form');
const checkoutError = $('checkout-error');
const sqCardError   = $('sq-card-error');
const sqGiftCardError = $('sq-gift-card-error');
const btnPay        = $('btn-pay');
const btnPayLabel   = $('btn-pay-label');
const btnPaySpinner = $('btn-pay-spinner');

const confirmName    = $('confirm-name');
const confirmOrderId = $('confirm-order-id');
const confirmReceipt = $('confirm-receipt');
let estimateSeq = 0;
let latestEstimate = null;

// ── Step navigation ───────────────────────────────────────────────────────────
function showStep(name) {
  stepBrowse.hidden   = name !== 'browse';
  stepCheckout.hidden = name !== 'checkout';
  stepConfirm.hidden  = name !== 'confirm';
  window.scrollTo({ top: 0, behavior: 'smooth' });
}

// ── Formatters ────────────────────────────────────────────────────────────────
function fmtCents(cents) {
  const d = cents / 100;
  return '$' + (Number.isInteger(d) ? d.toFixed(0) : d.toFixed(2));
}

function cartTotal() {
  return cart.reduce((sum, i) => sum + i.price * i.qty, 0);
}

function cartCount() {
  return cart.reduce((n, i) => n + i.qty, 0);
}

function escHtml(str) {
  return String(str)
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;');
}

function cartItemKey(variationId, modifiers) {
  const ids = (modifiers || []).map(m => m.id).sort().join(',');
  return variationId + (ids ? ':' + ids : '');
}

// ── Cart UI ───────────────────────────────────────────────────────────────────
function updateCartUI() {
  const total = cartTotal();
  const count = cartCount();
  const hasItems = count > 0;

  // Badge
  cartBadge.textContent = count;
  cartBadge.hidden = !hasItems;

  // Panel state
  cartEmpty.hidden    = hasItems;
  cartListEl.hidden   = !hasItems;
  cartTotalRow.hidden = !hasItems;
  cartActions.hidden  = !hasItems;
  cartTotalEl.textContent = fmtCents(total);

  // Mobile bar
  mobileCartBar.hidden = !hasItems;
  mobileCartCount.textContent = `${count} item${count !== 1 ? 's' : ''}`;
  mobileCartTotal.textContent = fmtCents(total);

  // Rebuild cart list
  cartListEl.innerHTML = '';
  for (const item of cart) {
    const modLine = item.modifiers && item.modifiers.length
      ? `<span class="cart-item-mods">${item.modifiers.map(m => escHtml(m.name)).join(' &bull; ')}</span>`
      : '';
    const li = document.createElement('li');
    li.className = 'cart-item';
    li.innerHTML = `
      <div class="cart-item-info">
        <span class="cart-item-name">${escHtml(item.name)}</span>
        ${item.variation !== 'Regular' ? `<span class="cart-item-variant">${escHtml(item.variation)}</span>` : ''}
        ${modLine}
        <span class="cart-item-price">${fmtCents(item.price * item.qty)}</span>
      </div>
      <div class="cart-item-qty">
        <button class="qty-btn" data-key="${escHtml(item.key)}" data-action="dec" aria-label="Remove one">−</button>
        <span class="qty-value">${item.qty}</span>
        <button class="qty-btn" data-key="${escHtml(item.key)}" data-action="inc" aria-label="Add one">+</button>
      </div>`;
    cartListEl.appendChild(li);
  }

  // Quantity button events
  cartListEl.querySelectorAll('.qty-btn').forEach(btn => {
    btn.addEventListener('click', () => {
      const idx = cart.findIndex(i => i.key === btn.dataset.key);
      if (idx === -1) return;
      if (btn.dataset.action === 'inc') {
        cart[idx].qty++;
      } else {
        cart[idx].qty--;
        if (cart[idx].qty <= 0) cart.splice(idx, 1);
      }
      updateCartUI();
      refreshItemBadges();
    });
  });

  // Checkout summary & pay button total
  payTotal.textContent     = fmtCents(total);
  summarySubtotal.textContent = fmtCents(total);
  summaryTax.textContent = fmtCents(0);
  summaryDiscountRow.hidden = true;
  summaryTotal.textContent = fmtCents(total);
  rebuildSummary();
  if (!stepCheckout.hidden && !splitPaymentState) refreshOrderEstimate();
}

function rebuildSummary() {
  summaryList.innerHTML = '';
  for (const item of cart) {
    const modSuffix = item.modifiers && item.modifiers.length
      ? ` <em>(${item.modifiers.map(m => escHtml(m.name)).join(', ')})</em>`
      : '';
    const li = document.createElement('li');
    li.className = 'summary-item';
    li.innerHTML = `
      <span>${item.qty}&times; ${escHtml(item.name)}${item.variation !== 'Regular' ? ` <em>(${escHtml(item.variation)})</em>` : ''}${modSuffix}</span>
      <span>${fmtCents(item.price * item.qty)}</span>`;
    summaryList.appendChild(li);
  }
}

// ── Cart actions ──────────────────────────────────────────────────────────────
function addToCart(variationId, itemName, variationName, price, modifiers) {
  const key      = cartItemKey(variationId, modifiers);
  const existing = cart.find(i => i.key === key);
  if (existing) {
    existing.qty++;
  } else {
    cart.push({ key, variation_id: variationId, name: itemName, variation: variationName, price, modifiers: modifiers || [], qty: 1 });
  }
  updateCartUI();
  refreshItemBadges();
}

// Update qty badge on item cards
function refreshItemBadges() {
  document.querySelectorAll('[data-var-id]').forEach(card => {
    const badge = card.querySelector('.item-cart-count');
    if (!badge) return;
    const qty = cart.filter(i => i.variation_id === card.dataset.varId).reduce((s, i) => s + i.qty, 0);
    badge.textContent = qty ? `×${qty}` : '';
    badge.hidden      = !qty;
  });
}

// ── Item customization modal ──────────────────────────────────────────────────
function injectModal() {
  if (document.getElementById('item-modal')) return;
  const el = document.createElement('div');
  el.id = 'item-modal';
  el.className = 'item-modal-overlay';
  el.setAttribute('role', 'dialog');
  el.setAttribute('aria-modal', 'true');
  el.hidden = true;
  el.innerHTML = `
    <div class="item-modal-box">
      <button class="item-modal-close" aria-label="Close">&times;</button>
      <img class="item-modal-img" src="" alt="" hidden />
      <div class="item-modal-scroll">
        <h3 class="item-modal-name"></h3>
        <p class="item-modal-desc"></p>
        <div class="item-modal-var-section"></div>
        <div class="item-modal-modifiers"></div>
      </div>
      <div class="item-modal-footer">
        <div class="item-modal-qty-row">
          <button class="qty-btn modal-qty-dec" aria-label="Decrease">−</button>
          <span class="modal-qty-val">1</span>
          <button class="qty-btn modal-qty-inc" aria-label="Increase">+</button>
        </div>
        <button class="btn-modal-add">Add to Order &mdash; <span class="modal-total-price"></span></button>
      </div>
    </div>`;
  document.body.appendChild(el);
  el.addEventListener('click', e => { if (e.target === el) closeItemModal(); });
  el.querySelector('.item-modal-close').addEventListener('click', closeItemModal);
  el.querySelector('.modal-qty-dec').addEventListener('click', () => changeModalQty(-1));
  el.querySelector('.modal-qty-inc').addEventListener('click', () => changeModalQty(1));
  el.querySelector('.btn-modal-add').addEventListener('click', confirmModalAdd);
  document.addEventListener('keydown', e => { if (e.key === 'Escape') closeItemModal(); });
}

function openItemModal(item) {
  _modalItem = item;
  _modalQty  = 1;
  const modal = document.getElementById('item-modal');
  modal.querySelector('.item-modal-name').textContent = item.name;
  // Image
  const imgEl = modal.querySelector('.item-modal-img');
  if (item.image_url) {
    imgEl.src    = item.image_url;
    imgEl.alt    = item.name;
    imgEl.hidden = false;
  } else {
    imgEl.hidden = true;
    imgEl.src    = '';
  }
  const descEl = modal.querySelector('.item-modal-desc');
  descEl.textContent = item.description || '';
  descEl.hidden      = !item.description;
  modal.querySelector('.modal-qty-val').textContent = '1';

  // Variation selector (multiple price tiers)
  const varSection = modal.querySelector('.item-modal-var-section');
  varSection.innerHTML = '';
  if (item.variations.length > 1) {
    const lbl = document.createElement('p');
    lbl.className   = 'modal-group-label';
    lbl.textContent = 'Size / Option';
    varSection.appendChild(lbl);
    item.variations.forEach((v, i) => {
      const row = document.createElement('label');
      row.className = 'modal-choice-row';
      row.innerHTML = `
        <input type="radio" name="modal-variation" value="${escHtml(v.id)}"
               data-price="${v.price}" data-name="${escHtml(v.name)}" ${i === 0 ? 'checked' : ''} />
        <span>${escHtml(v.name)}</span><em>${v.price_formatted}</em>`;
      varSection.appendChild(row);
    });
    varSection.querySelectorAll('input').forEach(r => r.addEventListener('change', updateModalTotal));
  }

  // Modifier groups
  const modContainer = modal.querySelector('.item-modal-modifiers');
  modContainer.innerHTML = '';
  (item.modifiers || []).forEach(group => {
    const fieldset  = document.createElement('fieldset');
    fieldset.className = 'modal-modifier-group';
    const inputType = group.selection_type === 'MULTIPLE' ? 'checkbox' : 'radio';
    const groupName = `mod-${group.name.replace(/\s+/g, '-').toLowerCase()}`;
    const legend    = document.createElement('legend');
    legend.className   = 'modal-group-label';
    legend.textContent = group.name;
    fieldset.appendChild(legend);
    group.choices.forEach((c, i) => {
      const priceTag = c.price > 0 ? `<em> +${fmtCents(c.price)}</em>` : '';
      const row = document.createElement('label');
      row.className = 'modal-choice-row';
      row.innerHTML = `
        <input type="${inputType}" name="${groupName}" value="${escHtml(c.id)}"
               data-name="${escHtml(c.name)}" data-price="${c.price}"
               ${inputType === 'radio' && i === 0 ? 'checked' : ''} />
        <span>${escHtml(c.name)}</span>${priceTag}`;
      fieldset.appendChild(row);
    });
    fieldset.querySelectorAll('input').forEach(inp => inp.addEventListener('change', updateModalTotal));
    modContainer.appendChild(fieldset);
  });

  updateModalTotal();
  modal.hidden = false;
  document.body.classList.add('modal-open');
}

function closeItemModal() {
  const modal = document.getElementById('item-modal');
  if (modal) modal.hidden = true;
  document.body.classList.remove('modal-open');
  _modalItem = null;
}

function changeModalQty(delta) {
  _modalQty = Math.max(1, _modalQty + delta);
  document.querySelector('.modal-qty-val').textContent = _modalQty;
  updateModalTotal();
}

function getModalVariation() {
  const modal   = document.getElementById('item-modal');
  const checked = modal.querySelector('input[name="modal-variation"]:checked');
  if (checked) return { id: checked.value, name: checked.dataset.name, price: parseInt(checked.dataset.price, 10) };
  const v = _modalItem.variations[0];
  return { id: v.id, name: v.name, price: v.price };
}

function getModalModifiers() {
  const modal  = document.getElementById('item-modal');
  const chosen = [];
  modal.querySelectorAll('.item-modal-modifiers input:checked').forEach(inp => {
    chosen.push({ id: inp.value, name: inp.dataset.name, price: parseInt(inp.dataset.price, 10) });
  });
  return chosen;
}

function updateModalTotal() {
  const variation = getModalVariation();
  const mods      = getModalModifiers();
  const modExtra  = mods.reduce((s, m) => s + m.price, 0);
  document.querySelector('.modal-total-price').textContent = fmtCents((variation.price + modExtra) * _modalQty);
}

function confirmModalAdd() {
  if (!_modalItem) return;
  const variation = getModalVariation();
  const mods      = getModalModifiers();
  const modExtra  = mods.reduce((s, m) => s + m.price, 0);
  const unitPrice = variation.price + modExtra;
  for (let i = 0; i < _modalQty; i++) {
    addToCart(variation.id, _modalItem.name, variation.name, unitPrice, mods);
  }
  closeItemModal();
}

// ── Catalog rendering ─────────────────────────────────────────────────────────
function renderCategories() {
  catList.innerHTML = '';
  catalog.forEach((cat, idx) => {
    const btn = document.createElement('button');
    btn.className = 'cat-btn' + (idx === activeCatIdx ? ' active' : '');
    btn.textContent = cat.name;
    btn.addEventListener('click', () => {
      activeCatIdx = idx;
      document.querySelectorAll('.cat-btn').forEach(b => b.classList.remove('active'));
      btn.classList.add('active');
      renderItems(cat);
      // On mobile, scroll items into view
      if (window.innerWidth <= 860) {
        document.querySelector('.order-items-area')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
      }
    });
    catList.appendChild(btn);
  });
}

function renderItems(cat) {
  currentCatName.textContent = cat.name;
  itemGrid.innerHTML = '';

  for (const item of cat.items) {
    const isAvailable = item.available !== false && item.variations.length > 0;
    if (!isAvailable) {
      const card = document.createElement('div');
      card.className = 'item-card item-card--unavailable';
      card.innerHTML = `
        <div class="item-card-body">
          <div class="item-card-info">
            <h4 class="item-card-name">${escHtml(item.name)}</h4>
            ${item.description ? `<p class="item-card-desc">${escHtml(item.description)}</p>` : ''}
          </div>
          <div class="item-card-footer">
            <span class="item-card-price">Unavailable</span>
            <span class="item-unavailable-badge">Sold out</span>
          </div>
        </div>`;
      itemGrid.appendChild(card);
      continue;
    }

    const firstVar   = item.variations[0];
    const hasSizes   = item.variations.length > 1;
    const priceLabel = hasSizes
      ? `${item.variations[0].price_formatted} &ndash; ${item.variations[item.variations.length - 1].price_formatted}`
      : firstVar.price_formatted;

    const card = document.createElement('div');
    card.className     = 'item-card item-card--clickable';
    card.dataset.varId = firstVar.id;
    card.setAttribute('role', 'button');
    card.setAttribute('tabindex', '0');

    card.innerHTML = `
      <div class="item-card-body">
        <div class="item-card-info">
          <h4 class="item-card-name">${escHtml(item.name)}</h4>
          ${item.description ? `<p class="item-card-desc">${escHtml(item.description)}</p>` : ''}
        </div>
        <div class="item-card-footer">
          <span class="item-card-price">${priceLabel}</span>
          <button class="btn-add-cart" aria-label="Customize and add ${escHtml(item.name)}">
            + Add <span class="item-cart-count" hidden></span>
          </button>
        </div>
      </div>`;

    const open = () => openItemModal(item);
    card.querySelector('.btn-add-cart').addEventListener('click', e => { e.stopPropagation(); open(); });
    card.addEventListener('click', open);
    card.addEventListener('keydown', e => { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); open(); } });
    itemGrid.appendChild(card);
  }

  refreshItemBadges();
}

// ── Catalog fetch ─────────────────────────────────────────────────────────────
async function loadCatalog() {
  try {
    const res  = await fetch(`api/catalog.php?t=${Date.now()}`, { cache: 'no-store' });
    if (!res.ok) throw new Error(`HTTP ${res.status}`);
    const data = await res.json();
    if (!data.categories?.length) throw new Error('Empty catalog');

    catalog = data.categories;
    renderCategories();
    renderItems(catalog[0]);
  } catch {
    catList.innerHTML = '<p class="cat-error">Menu unavailable.<br />Call <a href="tel:6627336363">(662) 733-6363</a> to order.</p>';
    itemGrid.innerHTML = '';
  }
}

// ── Square payments (lazy init on checkout) ───────────────────────────────────
function getSquarePayments() {
  const { applicationId, locationId } = window.SQ_CONFIG || {};

  if (!applicationId || applicationId === 'YOUR_SQUARE_APPLICATION_ID') {
    throw new Error('Payment is not configured yet. Please call (662) 733-6363 to complete your order.');
  }

  if (!sqPayments) {
    sqPayments = Square.payments(applicationId, locationId);
  }

  return sqPayments;
}

function currentEstimatePayload() {
  return {
    line_items: cart.map(i => ({
      variation_id: i.variation_id,
      quantity: i.qty,
      modifiers: i.modifiers,
    })),
    discount_code: discountCode ? discountCode.value.trim() : '',
  };
}

function applyEstimateTotals(estimate) {
  latestEstimate = estimate;
  summarySubtotal.textContent = fmtCents(estimate.subtotal || cartTotal());
  summaryTax.textContent = fmtCents(estimate.tax || 0);
  summaryDiscount.textContent = '-' + fmtCents(estimate.discount || 0);
  summaryDiscountRow.hidden = !(estimate.discount > 0);
  // ?? not ||: a 100% discount makes the total 0, and 0 is a real total
  const total = estimate.total ?? cartTotal();
  summaryTotal.textContent = fmtCents(total);
  payTotal.textContent = fmtCents(total);
  updateFreeOrderUI();
}

// True when a discount covers the whole order, so there is nothing to charge
function isFreeOrder() {
  return !splitPaymentState && !!latestEstimate && latestEstimate.total === 0 && latestEstimate.discount > 0;
}

// Free orders don't need card details: hide the payment fields and relabel the button
function updateFreeOrderUI() {
  const free = isFreeOrder();
  document.querySelectorAll('.payment-method-tabs, .payment-entry, .checkout-secure-note').forEach(el => {
    el.style.display = free ? 'none' : '';
  });
  const note = $('free-order-note');
  if (note) note.hidden = !free;
  payTotal.style.display = free ? 'none' : '';
  if (!splitPaymentState && btnPayLabel.firstChild) btnPayLabel.firstChild.nodeValue = free ? 'Place Order' : 'Pay ';
  if (free) btnPay.disabled = false;
}

// Forget the last estimate (bad code, changed cart) so an old $0 total can't linger
function clearEstimate() {
  latestEstimate = null;
  const total = cartTotal();
  summaryDiscountRow.hidden = true;
  summaryTotal.textContent = fmtCents(total);
  payTotal.textContent = fmtCents(total);
  updateFreeOrderUI();
}

// Inline feedback under the discount code box
const discountNote = document.querySelector('.discount-code-note');
const DISCOUNT_NOTE_DEFAULT = 'Enter a promo code and we\u2019ll apply it to your total.';
if (discountNote) discountNote.textContent = DISCOUNT_NOTE_DEFAULT;
function setDiscountStatus(state, text) {
  if (!discountNote) return;
  discountNote.classList.toggle('is-ok', state === 'ok');
  discountNote.classList.toggle('is-error', state === 'error');
  discountNote.textContent = text || DISCOUNT_NOTE_DEFAULT;
}

async function refreshOrderEstimate({ showErrors = false } = {}) {
  if (!cart.length || splitPaymentState) return true;
  const seq = ++estimateSeq;

  try {
    const r = await fetch('api/order-estimate.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(currentEstimatePayload()),
    });
    const result = await r.json();
    if (seq !== estimateSeq) return true;
    if (!result.success) {
      clearEstimate();
      const msg = result.error || 'Could not calculate tax';
      if (/discount/i.test(msg)) setDiscountStatus('error', 'That code isn\u2019t valid. Check the spelling or ask our staff.');
      throw new Error(msg);
    }
    applyEstimateTotals(result);
    if (discountCode && discountCode.value.trim()) {
      if (result.discount > 0) setDiscountStatus('ok', 'Code applied: -' + fmtCents(result.discount));
      else setDiscountStatus('error', 'This code doesn\u2019t apply to the items in your cart.');
    } else {
      setDiscountStatus('', '');
    }
    if (showErrors) checkoutError.hidden = true;
    return true;
  } catch (err) {
    if (showErrors) {
      showCheckoutError((err && err.message) || 'Could not calculate tax. Please try again.');
    }
    return false;
  }
}

function debounce(fn, delay) {
  let timer = null;
  return (...args) => {
    clearTimeout(timer);
    timer = setTimeout(() => fn(...args), delay);
  };
}

async function initSquareCard() {
  if (sqCard) return;

  try {
    const payments = getSquarePayments();
    sqCard = await payments.card({
      style: {
        '.input-container': { borderRadius: '8px' },
      },
    });
    await sqCard.attach('#sq-card');
  } catch (err) {
    sqCardError.textContent = err.message || 'Could not load payment form. Refresh and try again.';
    sqCardError.hidden = false;
    btnPay.disabled = !isFreeOrder();
  }
}

async function initSquareGiftCard() {
  if (sqGiftCard) return;

  try {
    const payments = getSquarePayments();
    sqGiftCard = await payments.giftCard({
      style: {
        '.input-container': { borderRadius: '8px' },
      },
    });
    await sqGiftCard.attach('#sq-gift-card');
  } catch (err) {
    sqGiftCardError.textContent = err.message || 'Could not load gift card form. Refresh and try again.';
    sqGiftCardError.hidden = false;
    btnPay.disabled = !isFreeOrder();
  }
}

function setPaymentMethod(method) {
  if (splitPaymentState && method !== 'card') {
    setCheckoutNotice(`Gift card applied. Please pay the remaining ${fmtCents(splitPaymentState.amount_due)} with a card.`);
    return;
  }

  activePaymentMethod = method;
  document.querySelectorAll('[data-payment-method]').forEach(btn => {
    const isActive = btn.dataset.paymentMethod === method;
    btn.classList.toggle('active', isActive);
    btn.setAttribute('aria-pressed', isActive ? 'true' : 'false');
  });

  $('card-payment-entry').hidden = method !== 'card';
  $('gift-card-payment-entry').hidden = method !== 'gift-card';
  sqCardError.hidden = true;
  sqGiftCardError.hidden = true;
  checkoutError.hidden = true;
  btnPay.disabled = false;

  if (method === 'gift-card') {
    initSquareGiftCard();
    return;
  }

  initSquareCard();
}

// ── Go to checkout ────────────────────────────────────────────────────────────
function goToCheckout() {
  if (cart.length === 0) return;
  rebuildSummary();
  payTotal.textContent = fmtCents(cartTotal());
  showStep('checkout');
  setPaymentMethod(activePaymentMethod);
  refreshOrderEstimate({ showErrors: true });
}

// ── Payment form submit ───────────────────────────────────────────────────────
function setPayLoading(loading) {
  btnPay.disabled       = loading;
  btnPayLabel.hidden    = loading;
  btnPaySpinner.hidden  = !loading;
}

function showCheckoutError(msg) {
  checkoutError.textContent = msg;
  checkoutError.hidden = false;
  setPayLoading(false);
}

function setCheckoutNotice(msg) {
  checkoutError.textContent = msg;
  checkoutError.hidden = false;
  setPayLoading(false);
}

function applySplitPaymentState(result) {
  splitPaymentState = {
    order_id: result.order_id,
    payment_ids: result.payment_ids || [],
    amount_due: result.amount_due,
    total: result.total,
  };

  setPaymentMethod('card');
  payTotal.textContent = fmtCents(splitPaymentState.amount_due);
  summaryTotal.textContent = fmtCents(splitPaymentState.amount_due);
  if (btnPayLabel.firstChild) btnPayLabel.firstChild.nodeValue = 'Pay remaining ';
  setCheckoutNotice(result.message || `Gift card applied. Please pay the remaining ${fmtCents(splitPaymentState.amount_due)} with a card.`);
}

checkoutForm.addEventListener('submit', async e => {
  e.preventDefault();
  checkoutError.hidden = true;
  sqCardError.hidden   = true;
  sqGiftCardError.hidden = true;

  const name  = $('cust-name').value.trim();
  const email = $('cust-email').value.trim();
  const phone = $('cust-phone').value.trim();

  if (!name) {
    $('cust-name').focus();
    $('cust-name').setCustomValidity('Name is required');
    checkoutForm.reportValidity();
    return;
  }
  $('cust-name').setCustomValidity('');

  const paymentSource = activePaymentMethod === 'gift-card' ? sqGiftCard : sqCard;
  const paymentLabel = activePaymentMethod === 'gift-card' ? 'Gift card' : 'Payment';
  const isCompletingSplit = !!splitPaymentState;

  if (!isCompletingSplit) {
    const estimateReady = await refreshOrderEstimate({ showErrors: true });
    if (!estimateReady) return;
  }

  const freeOrder = isFreeOrder();

  if (!freeOrder && !paymentSource) {
    showCheckoutError('Payment form not ready. Please refresh and try again.');
    return;
  }

  setPayLoading(true);

  // Tokenise the active Square payment method.
  // Free orders skip this: there is nothing to charge.
  let tokenResult = { status: 'OK', token: '' };
  if (!freeOrder) {
    try {
      tokenResult = await paymentSource.tokenize();
    } catch (err) {
      showCheckoutError(paymentLabel + ' error: ' + err.message);
      return;
    }
  }

  if (tokenResult.status !== 'OK') {
    const errs = tokenResult.errors?.map(e => e.message).join(', ') || paymentLabel + ' declined';
    showCheckoutError(errs);
    return;
  }

  // POST to api/order.php
  let result;
  try {
    const r = await fetch('api/order.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(isCompletingSplit ? {
        action: 'complete_split',
        source_id: tokenResult.token,
        payment_method: 'card',
        order_id: splitPaymentState.order_id,
        payment_ids: splitPaymentState.payment_ids,
        amount_due: splitPaymentState.amount_due,
        customer: { name, email, phone },
      } : {
        source_id:  tokenResult.token,
        payment_method: activePaymentMethod,
        line_items: cart.map(i => ({
          variation_id: i.variation_id,
          quantity:     i.qty,
          name:         i.name,
          price:        i.price,
          modifiers:    i.modifiers,
        })),
        customer: { name, email, phone },
        discount_code: discountCode ? discountCode.value.trim() : '',
      }),
    });
    result = await r.json();
  } catch {
    showCheckoutError('Network error. Please try again or call (662) 733-6363.');
    return;
  }

  if (result.partial_payment) {
    applySplitPaymentState(result);
    return;
  }

  if (!result.success) {
    showCheckoutError(result.error || 'Payment failed. Please try again.');
    return;
  }

  // ── Success ──────────────────────────────────────────────────────
  confirmName.textContent    = name;
  confirmOrderId.textContent = result.order_id;
  if (result.receipt_url) {
    confirmReceipt.href   = result.receipt_url;
    confirmReceipt.hidden = false;
  }
  cart = [];
  splitPaymentState = null;
  latestEstimate = null;
  if (discountCode) discountCode.value = '';
  setDiscountStatus('', '');
  setPayLoading(false);
  updateFreeOrderUI();
  if (btnPayLabel.firstChild) btnPayLabel.firstChild.nodeValue = 'Pay ';
  updateCartUI();
  showStep('confirm');
});

// ── Button wiring ─────────────────────────────────────────────────────────────
$('btn-checkout').addEventListener('click', goToCheckout);
$('btn-mobile-checkout').addEventListener('click', goToCheckout);
$('btn-back-browse').addEventListener('click', () => showStep('browse'));
document.querySelectorAll('[data-payment-method]').forEach(btn => {
  btn.addEventListener('click', () => setPaymentMethod(btn.dataset.paymentMethod));
});
if (discountCode) {
  discountCode.addEventListener('input', debounce(() => refreshOrderEstimate(), 350));
  discountCode.addEventListener('blur', () => refreshOrderEstimate({ showErrors: !!discountCode.value.trim() }));
}

// ── Boot ──────────────────────────────────────────────────────────────────────
document.addEventListener('DOMContentLoaded', () => {
  injectModal();
  loadCatalog();
});
