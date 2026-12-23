@extends('layouts.app')

@section('title', 'Secure Checkout')

@section('content')
<div class="qbco-page">
    <header class="qbco-head">
        <ol class="qbco-steps" aria-label="Checkout steps">
            <li class="is-done"><a href="{{ route('cart') }}"><span>&#10003;</span> Shopping Bag</a></li>
            <li class="is-current" aria-current="step"><span>2</span> Delivery</li>
            <li><span>3</span> Confirmed</li>
        </ol>
        <h1>Secure Checkout</h1>
        <p>Please fill in your delivery details to complete the order.</p>
    </header>

    <div class="qbco-wrap">
        <!-- Global Error Alert -->
        <div id="checkout-global-error" class="hidden qbco-alert" role="alert"></div>

        <!-- CHECKOUT FORM -->
        <form id="qc-checkout-order" method="POST" action="{{ route('order.store') }}" novalidate>
            @csrf
            <div class="qbco-layout">
                <div class="qbco-main">
                    <section class="qbco-card">
                        <h2 class="qbco-title"><span>1</span> Delivery Information</h2>

                        <div class="qbco-row">
                            <div class="checkout-field-group">
                                <label for="chk_guest_name" class="qbco-label">Full Name *</label>
                                <input type="text" id="chk_guest_name" name="customer_name" value="{{ auth()->user()?->name ?? '' }}" class="qbco-input" placeholder="e.g. Nusrat Jahan" autocomplete="name">
                                <span id="err-name" class="hidden checkout-error-msg qbco-error"></span>
                            </div>
                            <div class="checkout-field-group">
                                <label for="chk_guest_phone" class="qbco-label">Phone Number *</label>
                                <input type="tel" id="chk_guest_phone" name="customer_phone" class="qbco-input" placeholder="017XXXXXXXX" autocomplete="tel" inputmode="tel">
                                <span id="err-phone" class="hidden checkout-error-msg qbco-error"></span>
                            </div>
                        </div>

                        <div class="checkout-field-group">
                            <label for="chk_guest_city" class="qbco-label">City / District *</label>
                            <select id="chk_guest_city" name="city" class="qbco-input">
                                <option value="Dhaka">Inside Dhaka (৳60 / Free if eligible)</option>
                                <option value="Outside Dhaka">Outside Dhaka (৳120 / Free if eligible)</option>
                            </select>
                        </div>

                        <div class="checkout-field-group">
                            <label for="chk_guest_address" class="qbco-label">Complete Address *</label>
                            <textarea id="chk_guest_address" name="customer_address" rows="3" class="qbco-input" placeholder="House number, Street, Area..." autocomplete="street-address"></textarea>
                            <span id="err-address" class="hidden checkout-error-msg qbco-error"></span>
                        </div>

                        <div class="checkout-field-group">
                            <label for="chk_order_notes" class="qbco-label">Order Notes (Optional)</label>
                            <textarea id="chk_order_notes" name="order_notes" rows="2" class="qbco-input" placeholder="Special instructions for delivery..."></textarea>
                        </div>
                    </section>

                    <section class="qbco-card checkout-field-group">
                        <h2 class="qbco-title"><span>2</span> Payment Method</h2>
                        <label class="qbco-pay">
                            <input type="radio" name="payment_method" value="cod" checked>
                            <span class="qbco-pay-text">
                                <strong>Cash on Delivery (COD)</strong>
                                <small>Pay with cash upon delivery.</small>
                            </span>
                            <span class="qbco-pay-icon" aria-hidden="true">৳</span>
                        </label>
                    </section>
                </div>

                <aside class="qbco-side">
                    <div class="qbco-card qbco-summary">
                        <h2 class="qbco-title">Order Summary</h2>

                        <div id="checkout-free-shipping-banner" class="hidden qbco-free">🎉 You unlocked Free Delivery on this order!</div>

                        <!-- Cart Items -->
                        <div id="checkout-restricted-items" class="qb-lock-list" role="alert" hidden></div>

                        <div id="checkout-items-list" class="qbco-items custom-scroll"></div>

                        <div class="qbco-coupon">
                            <input type="text" id="checkout-coupon-input" placeholder="Promo / Coupon Code" class="qbco-input" aria-label="Coupon code">
                            <button type="button" id="checkout-apply-coupon">Apply</button>
                        </div>
                        <p id="checkout-coupon-msg" class="hidden text-[10px] font-bold mt-1.5"></p>

                        <div class="qbco-totals">
                            <div><span>Subtotal</span><span id="checkout-subtotal" class="font-bold text-stone-900">৳0</span></div>
                            <div id="checkout-discount-row" class="hidden flex justify-between text-emerald-700">
                                <span>Discount (<span id="checkout-coupon-label"></span>)</span>
                                <span id="checkout-discount" class="font-bold">-৳0</span>
                            </div>
                            <div><span>Shipping Charge</span><span id="checkout-shipping" class="font-bold text-emerald-600 uppercase tracking-wider">🚚 FREE</span></div>
                            <div class="qbco-total"><span>Total</span><span id="checkout-total">৳0</span></div>
                        </div>

                        <button type="submit" id="qc-order-confirm" class="qbco-confirm">Confirm Order (COD)</button>
                        <p class="qbco-terms">By placing this order, you agree to our terms &amp; conditions.</p>

                        <ul class="qbco-trust">
                            <li>Cash On Delivery</li>
                            <li>Easy Size Exchange</li>
                            <li>Nationwide Shipping</li>
                        </ul>
                    </div>
                </aside>
            </div>
        </form>

        <!-- EMPTY BAG FALLBACK -->
        <div id="checkout-empty-state" class="hidden qbco-card qbco-empty">
            <h2>Your shopping bag is empty</h2>
            <p>Looks like you haven't added anything to your cart yet.</p>
            <a href="{{ route('shop') }}" class="qbco-submit">Continue Shopping</a>
        </div>
    </div>
</div>
@endsection

@push('tracking')
<script>
    window.MARVIQUE_PAGE_TRACKING = {
        page: 'checkout',
        pvEventId: @json('pv_chk_' . uniqid() . '_' . time()),
        icEventId: @json('ic_' . uniqid() . '_' . time())
    };
</script>
@endpush
