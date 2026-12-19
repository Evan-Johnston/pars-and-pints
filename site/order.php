<?php
declare(strict_types=1);

/**
 * order.php — Pars & Pints Online Ordering
 *
 * ─────────────────────────────────────────────────────────────────
 *  BEFORE GOING LIVE: Set your Square Application ID below.
 *  Find it at: https://developer.squareup.com/apps
 *  Click your app → Credentials tab → "Application ID"
 *  It starts with  sq0idp-
 * ─────────────────────────────────────────────────────────────────
 */
define('SQ_APPLICATION_ID', 'sq0idp-3tWg6I97uYt3sWDT9SW0yQ');
define('SQ_LOCATION_ID',    'LDXGPJP9X92MJ');
define('DOORDASH_URL',      'https://www.doordash.com/store/pars-and-pints-southaven-46100399/110848746/?event_type=autocomplete&pickup=false');

header('Cache-Control: no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
header('Expires: 0');

$page_key         = 'menu';
$page_path        = '/order';
$page_title       = 'Menu & Online Ordering | Pars & Pints Southaven, MS';
$page_description = 'Order food and drinks online from Pars & Pints in Southaven, MS. Bar bites, pints and cocktails to enjoy with TrackMan indoor golf.';
$page_body_class  = 'order-page';
$page_head_extra  = <<<'HTML'
  <link rel="stylesheet" href="/css/order.css?v=20261217" />
  <!-- Square Web Payments SDK (production) -->
  <script src="https://web.squarecdn.com/v1/square.js"></script>
HTML;
ob_start(); ?>
  <!-- Square config injected server-side (Application ID is a public key, safe here) -->
  <script>
    window.SQ_CONFIG = {
      applicationId: '<?= htmlspecialchars(SQ_APPLICATION_ID, ENT_QUOTES, 'UTF-8') ?>',
      locationId:    '<?= htmlspecialchars(SQ_LOCATION_ID,    ENT_QUOTES, 'UTF-8') ?>',
    };
  </script>
<?php
$page_footer_extra = ob_get_clean();
$page_scripts      = ['/js/order.js'];
include __DIR__ . '/includes/head.php';
?>


  <!-- ── Page Header ─────────────────────────────────────────────── -->
  <header class="order-header">
    <div class="container">
      <div class="section-label center">Online Ordering</div>
      <h1 class="order-header-title">Order Online</h1>
      <p class="order-header-sub">Add to cart &amp; pay securely &mdash; we'll have it ready.</p>
      <div class="order-header-actions" aria-label="Ordering options">
        <a href="<?= htmlspecialchars(DOORDASH_URL, ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener" class="btn btn-primary btn-doordash">
          <span>Order on</span>
          <img src="/assets/logos/doordash-logo.svg" alt="DoorDash" class="doordash-logo" />
        </a>
      </div>
    </div>
  </header>

  <!-- ═══════════════════════════════════════════════════════════════
       STEP 1 — BROWSE & CART
       ═══════════════════════════════════════════════════════════════ -->
  <div id="step-browse" class="order-step order-step--browse">
    <div class="order-layout">

      <!-- Category sidebar -->
      <nav class="order-cat-nav" aria-label="Menu categories">
        <div id="cat-list" class="cat-list">
          <div class="cat-skeleton">
            <span></span><span></span><span></span><span></span><span></span>
          </div>
        </div>
      </nav>

      <!-- Item grid -->
      <section class="order-items-area">
        <div class="items-area-header">
          <h2 id="current-cat-name" class="current-cat-name">&nbsp;</h2>
        </div>
        <div id="item-grid" class="item-grid">
          <p class="items-loading">Loading menu&hellip;</p>
        </div>
      </section>

      <!-- Cart panel (desktop) -->
      <aside class="order-cart-panel" aria-label="Your order">
        <div class="cart-panel-inner">
          <div class="cart-panel-head">
            <h3 class="cart-panel-title">Your Order</h3>
            <span class="cart-count-badge" id="cart-badge" hidden>0</span>
          </div>

          <div id="cart-empty" class="cart-empty">
            <p>Your cart is empty.</p>
            <p class="cart-empty-hint">Add items from the menu to get started.</p>
          </div>

          <ul id="cart-list" class="cart-list" hidden></ul>

          <div id="cart-total-row" class="cart-total-row" hidden>
            <span>Total</span>
            <strong id="cart-total">$0.00</strong>
          </div>

          <div id="cart-actions" class="cart-actions" hidden>
            <button id="btn-checkout" class="btn btn-primary btn-full">
              Checkout &raquo;
            </button>
          </div>
        </div>
      </aside>

    </div><!-- /.order-layout -->

    <!-- Mobile cart bar (fixed bottom) -->
    <div id="mobile-cart-bar" class="mobile-cart-bar" hidden>
      <div class="mobile-cart-info">
        <span id="mobile-cart-count" class="mobile-cart-count">0 items</span>
        <span id="mobile-cart-total" class="mobile-cart-total">$0.00</span>
      </div>
      <button id="btn-mobile-checkout" class="btn btn-primary">Order &raquo;</button>
    </div>
  </div><!-- /#step-browse -->


  <!-- ═══════════════════════════════════════════════════════════════
       STEP 2 — CHECKOUT
       ═══════════════════════════════════════════════════════════════ -->
  <div id="step-checkout" class="order-step order-step--checkout" hidden>
    <div class="container">

      <button class="btn-back" id="btn-back-browse">&larr; Back to Menu</button>

      <div class="checkout-layout">

        <!-- Customer + Payment form -->
        <section class="checkout-form-area">
          <h2 class="checkout-section-title">Your Details</h2>

          <form id="checkout-form" novalidate>
            <div class="form-group">
              <label for="cust-name">Name <span class="req" aria-hidden="true">*</span></label>
              <input type="text" id="cust-name" name="name"
                autocomplete="name" required
                placeholder="Your name" />
            </div>
            <div class="form-row">
              <div class="form-group">
                <label for="cust-email">Email</label>
                <input type="email" id="cust-email" name="email"
                  autocomplete="email"
                  placeholder="Receipt sent here (optional)" />
              </div>
              <div class="form-group">
                <label for="cust-phone">Phone</label>
                <input type="tel" id="cust-phone" name="phone"
                  autocomplete="tel"
                  placeholder="Optional" />
              </div>
            </div>

            <h2 class="checkout-section-title" style="margin-top:2rem">Payment</h2>
            <p class="checkout-secure-note">
              <svg viewBox="0 0 16 16" fill="currentColor" width="14" height="14" aria-hidden="true"><path d="M8 1a4 4 0 0 1 4 4v1h.5A1.5 1.5 0 0 1 14 7.5v6A1.5 1.5 0 0 1 12.5 15h-9A1.5 1.5 0 0 1 2 13.5v-6A1.5 1.5 0 0 1 3.5 6H4V5a4 4 0 0 1 4-4zm0 1a3 3 0 0 0-3 3v1h6V5a3 3 0 0 0-3-3z"/></svg>
              Secure payment powered by Square
            </p>
            <div class="payment-method-tabs" role="tablist" aria-label="Payment method">
              <button type="button" class="payment-method-tab active" id="pay-method-card" data-payment-method="card" aria-pressed="true">
                Card
              </button>
              <button type="button" class="payment-method-tab" id="pay-method-gift-card" data-payment-method="gift-card" aria-pressed="false">
                Gift Card
              </button>
            </div>

            <div class="form-group payment-entry" id="card-payment-entry">
              <label>Card Details <span class="req" aria-hidden="true">*</span></label>
              <div id="sq-card" class="sq-payment-container"></div>
              <p id="sq-card-error" class="field-error" hidden></p>
            </div>
            <div class="form-group payment-entry" id="gift-card-payment-entry" hidden>
              <label>Gift Card <span class="req" aria-hidden="true">*</span></label>
              <div id="sq-gift-card" class="sq-payment-container"></div>
              <p id="sq-gift-card-error" class="field-error" hidden></p>
            </div>

            <p id="free-order-note" class="free-order-note" hidden>Your discount covers the whole order, so there's nothing to pay. Just place your order.</p>

            <p id="checkout-error" class="checkout-error" hidden></p>

            <button type="submit" id="btn-pay" class="btn btn-primary btn-full btn-pay">
              <span id="btn-pay-label">Pay <span id="pay-total">$0.00</span></span>
              <span id="btn-pay-spinner" class="pay-spinner" hidden aria-hidden="true"></span>
            </button>
          </form>
        </section>

        <!-- Order summary -->
        <aside class="checkout-summary">
          <h3 class="checkout-section-title">Order Summary</h3>
          <ul id="summary-list" class="summary-list"></ul>
          <div class="discount-code-box">
            <label for="discount-code">Discount Code</label>
            <input type="text" id="discount-code" name="discount_code" autocomplete="off" placeholder="Optional" />
            <p class="discount-code-note">Enter a promo code and we&rsquo;ll apply it to your total.</p>
          </div>
          <div class="summary-money-row">
            <span>Subtotal</span>
            <strong id="summary-subtotal">$0.00</strong>
          </div>
          <div class="summary-money-row" id="summary-discount-row" hidden>
            <span>Discount</span>
            <strong id="summary-discount">-$0.00</strong>
          </div>
          <div class="summary-money-row">
            <span>Tax</span>
            <strong id="summary-tax">$0.00</strong>
          </div>
          <div class="summary-total-row">
            <span>Total</span>
            <strong id="summary-total">$0.00</strong>
          </div>
        </aside>

      </div><!-- /.checkout-layout -->
    </div>
  </div><!-- /#step-checkout -->


  <!-- ═══════════════════════════════════════════════════════════════
       STEP 3 — CONFIRMATION
       ═══════════════════════════════════════════════════════════════ -->
  <div id="step-confirm" class="order-step order-step--confirm" hidden>
    <div class="container">
      <div class="confirm-card">
        <div class="confirm-icon" aria-hidden="true">✓</div>
        <h2 class="confirm-title">Order Placed!</h2>
        <p class="confirm-sub">Thanks, <strong id="confirm-name"></strong>! We're preparing your order now.</p>
        <div class="confirm-details">
          <p class="confirm-order-num">Order #<strong id="confirm-order-id"></strong></p>
          <a id="confirm-receipt" href="#" target="_blank" rel="noopener" class="btn btn-outline" hidden>
            View Receipt &raquo;
          </a>
        </div>
        <a href="/" class="btn btn-ghost">Back to Home</a>
      </div>
    </div>
  </div><!-- /#step-confirm -->


  <!-- ── Footer ──────────────────────────────────────────────────── -->
<?php include __DIR__ . '/includes/footer.php'; ?>
