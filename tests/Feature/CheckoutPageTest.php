<?php

test('checkout page renders the form and the hooks the cart script needs', function () {
    $response = $this->get('/checkout')->assertSuccessful()->assertSee('Secure Checkout');

    foreach (['qc-checkout-order', 'chk_guest_name', 'chk_guest_phone', 'chk_guest_address', 'checkout-items-list', 'checkout-coupon-input', 'checkout-total', 'qc-order-confirm', 'checkout-empty-state'] as $id) {
        $response->assertSee('id="'.$id.'"', false);
    }
});
