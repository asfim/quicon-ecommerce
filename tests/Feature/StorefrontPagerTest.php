<?php

use Illuminate\Pagination\LengthAwarePaginator;

test('the storefront pager shows one set of page links', function () {
    $paginator = new LengthAwarePaginator(range(1, 10), 25, 10, 2, ['path' => '/account/orders']);

    $html = (string) $paginator->links('frontend.partials.pager');

    expect($html)->toContain('Page 2 of 3')
        ->toContain('/account/orders?page=1')
        ->toContain('/account/orders?page=3')
        ->not->toContain('page-link');
});
