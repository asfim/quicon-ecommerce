<?php

test('checkout page renders the form and the hooks the cart script needs', function () {
    $response = $this->get('/checkout')->assertSuccessful()->assertSee('Secure Checkout');

    foreach (['checkout-form', 'chk_guest_name', 'chk_guest_phone', 'chk_guest_address', 'checkout-items-list', 'checkout-coupon-input', 'checkout-total', 'checkout-submit-btn', 'checkout-empty-state'] as $id) {
        $response->assertSee('id="'.$id.'"', false);
    }
});
