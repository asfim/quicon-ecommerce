/**
 * Marvique Storefront UI Interactions — Integrated with Laravel Backend Routes
 */
(function () {
    'use strict';

    const CFG = window.STOREFRONT_CONFIG || {
        csrfToken: document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
        searchUrl: '/products/search-api',
        cartUrl: '/cart',
        checkoutUrl: '/checkout',
        shopUrl: '/shop',
        orderStoreUrl: '/order/place',
        couponApplyUrl: '/coupon/apply',
    };

    const CART_STORAGE_KEY = 'marvique_cart_v1';
    const UTM_STORAGE_KEY = 'marvique_utm_v1';
    const MKT = CFG.marketing || {};

    // ------------------------------------------
    // 0. Real-Time Meta Pixel + CAPI + DataLayer + BizMation Engine
    // ------------------------------------------
    function getCookie(name) {
        const match = document.cookie.match(new RegExp('(^| )' + name + '=([^;]+)'));
        return match ? decodeURIComponent(match[2]) : null;
    }

    function ensureFbc() {
        const params = new URLSearchParams(window.location.search);
        const fbclid = params.get('fbclid');
        if (fbclid && !getCookie('_fbc')) {
            const val = 'fb.1.' + Date.now() + '.' + fbclid;
            document.cookie = '_fbc=' + val + '; path=/; max-age=' + 90 * 86400 + '; SameSite=Lax';
            return val;
        }
        return getCookie('_fbc');
    }

    function normalizeBdPhone11(raw) {
        const banglaMap = { '০': '0', '১': '1', '২': '2', '৩': '3', '৪': '4', '৫': '5', '৬': '6', '৭': '7', '৮': '8', '৯': '9' };
        const ascii = String(raw || '').replace(/[০-৯]/g, (m) => banglaMap[m] || m);
        let digits = ascii.replace(/\D/g, '');
        if (digits.startsWith('008801') && digits.length === 15) {
            digits = digits.substring(4);
        } else if (digits.startsWith('88001') && digits.length === 14) {
            digits = digits.substring(3);
        } else if (digits.startsWith('8801') && digits.length === 13) {
            digits = digits.substring(2);
        } else if (digits.startsWith('1') && digits.length === 10) {
            digits = '0' + digits;
        }
        return /^01[3-9]\d{8}$/.test(digits) ? digits : null;
    }

    function initMetaPixel(advancedMatching) {
        if (!MKT.pixelEnabled || !MKT.pixelId) return;
        if (typeof window.fbq === 'undefined') {
            !(function (f, b, e, v, n, t, s) {
                if (f.fbq) return;
                n = f.fbq = function () {
                    n.callMethod ? n.callMethod.apply(n, arguments) : n.queue.push(arguments);
                };
                if (!f._fbq) f._fbq = n;
                n.push = n;
                n.loaded = !0;
                n.version = '2.0';
                n.queue = [];
                t = b.createElement(e);
                t.async = !0;
                t.src = v;
                s = b.getElementsByTagName(e)[0];
                s.parentNode.insertBefore(t, s);
            })(window, document, 'script', 'https://connect.facebook.net/en_US/fbevents.js');
        }
        // Stop Meta from guessing events from button clicks (e.g. counting the order button as a Purchase).
        if (!window.__marviquePixelAutoConfigOff) {
            window.__marviquePixelAutoConfigOff = true;
            window.fbq('set', 'autoConfig', false, MKT.pixelId);
        }
        if (advancedMatching) {
            window.fbq('init', MKT.pixelId, advancedMatching);
        } else if (!window.__marviquePixelInited) {
            window.__marviquePixelInited = true;
            window.fbq('init', MKT.pixelId);
        }
    }

    function trackEvent(eventName, eventId, customData, options) {
        const opts = options || {};
        const isCustom = Boolean(opts.isCustom);
        const dlEventName = opts.dlEventName || null;
        const dlEcommerce = opts.dlEcommerce || null;
        const customerData = opts.customerData || {};
        const dlUserData = opts.dlUserData || null;

        if (MKT.pixelEnabled && MKT.pixelId && typeof window.fbq === 'function') {
            window.fbq(isCustom ? 'trackCustom' : 'track', eventName, customData || {}, { eventID: eventId });
        }

        if (MKT.dlEnabled && dlEventName) {
            window.dataLayer = window.dataLayer || [];
            window.dataLayer.push({ ecommerce: null });
            const dlPayload = {
                event: dlEventName,
                event_id: eventId,
                ecommerce: dlEcommerce,
            };
            if (dlUserData) {
                dlPayload.user_data = dlUserData;
            }
            window.dataLayer.push(dlPayload);
        }

        if (MKT.capiEnabled && MKT.capiUrl && MKT.pixelId && !opts.serverSent) {
            fetch(MKT.capiUrl, {
                method: 'POST',
                keepalive: true,
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': CFG.csrfToken,
                    Accept: 'application/json',
                },
                body: JSON.stringify({
                    event_name: eventName,
                    event_id: eventId,
                    custom_data: customData || {},
                    customer_data: customerData,
                    fbp: getCookie('_fbp'),
                    fbc: ensureFbc(),
                    source_url: window.location.href,
                }),
            }).catch(() => {});
        }
    }

    function trackAddToCart(itemId, itemName, itemCategory, unitPrice, qty) {
        const price = Number(unitPrice || 0);
        const quantity = Math.max(1, Number(qty || 1));
        const totalVal = Number((price * quantity).toFixed(2));
        const atcId = 'atc_' + itemId + '_' + Date.now() + '_' + Math.floor(Math.random() * 1000);

        trackEvent(
            'AddToCart',
            atcId,
            {
                content_name: itemName,
                content_category: itemCategory || "Women's Footwear",
                content_ids: [String(itemId)],
                content_type: 'product',
                contents: [{ id: String(itemId), quantity: quantity, item_price: price }],
                value: totalVal,
                currency: 'BDT',
                num_items: quantity,
            },
            {
                dlEventName: 'add_to_cart',
                dlEcommerce: {
                    currency: 'BDT',
                    value: totalVal,
                    items: [
                        {
                            item_id: String(itemId),
                            item_name: itemName,
                            item_category: itemCategory || "Women's Footwear",
                            price: price,
                            quantity: quantity,
                        },
                    ],
                },
            }
        );
    }

    function buildCartTrackingPayload(cart) {
        const contentIds = [];
        const contents = [];
        const dlItems = [];
        let value = 0;
        let numItems = 0;

        cart.forEach((item) => {
            const id = String(item.id);
            const qty = Math.max(1, Number(item.quantity || 1));
            const price = Number(item.price || 0);
            if (!contentIds.includes(id)) contentIds.push(id);
            contents.push({ id: id, quantity: qty, item_price: price });
            dlItems.push({ item_id: id, item_name: item.name, price: price, quantity: qty });
            value += price * qty;
            numItems += qty;
        });

        return { contentIds, contents, dlItems, value: Number(value.toFixed(2)), numItems };
    }

    function initPageMarketingTracking() {
        const pageData = window.MARVIQUE_PAGE_TRACKING;
        if (!pageData) {
            initMetaPixel();
            return;
        }

        if (pageData.page === 'order_success' && pageData.customerInfo) {
            const c = pageData.customerInfo;
            initMetaPixel({
                ph: c.phone || undefined,
                fn: c.fn || undefined,
                ln: c.ln || undefined,
                ct: c.city || undefined,
                em: c.email || undefined,
                country: 'bd',
                external_id: c.external_id || undefined,
            });
        } else {
            initMetaPixel();
        }

        setTimeout(() => {
            if (pageData.page === 'home') {
                trackEvent('PageView', pageData.pvEventId, {});
            } else if (pageData.page === 'shop' || pageData.page === 'category') {
                trackEvent('PageView', pageData.pvEventId, {});
                if (pageData.contentIds && pageData.contentIds.length) {
                    trackEvent(
                        'ViewCategory',
                        pageData.listEventId,
                        {
                            content_category: pageData.listName || 'Collection',
                            content_ids: pageData.contentIds,
                            content_type: 'product',
                        },
                        {
                            isCustom: true,
                            dlEventName: 'view_item_list',
                            dlEcommerce: {
                                item_list_name: pageData.listName || 'Collection',
                                items: pageData.dlItems || [],
                            },
                        }
                    );
                }
            } else if (pageData.page === 'product' && pageData.product) {
                const p = pageData.product;
                trackEvent('PageView', pageData.pvEventId, {});
                trackEvent(
                    'ViewContent',
                    pageData.vcEventId,
                    {
                        content_name: p.name,
                        content_category: p.category,
                        content_ids: [String(p.id)],
                        content_type: 'product',
                        contents: [{ id: String(p.id), quantity: 1, item_price: Number(p.price) }],
                        value: Number(p.price),
                        currency: 'BDT',
                    },
                    {
                        dlEventName: 'view_item',
                        dlEcommerce: {
                            currency: 'BDT',
                            value: Number(p.price),
                            items: [
                                {
                                    item_id: String(p.id),
                                    item_name: p.name,
                                    item_category: p.category,
                                    price: Number(p.price),
                                    quantity: 1,
                                },
                            ],
                        },
                    }
                );
            } else if (pageData.page === 'cart') {
                trackEvent('PageView', pageData.pvEventId, {});
                const cart = getCart();
                if (cart.length) {
                    const summary = buildCartTrackingPayload(cart);
                    trackEvent(
                        'ViewCart',
                        pageData.vcEventId,
                        {
                            content_ids: summary.contentIds,
                            content_type: 'product',
                            contents: summary.contents,
                            value: summary.value,
                            currency: 'BDT',
                            num_items: summary.numItems,
                        },
                        {
                            isCustom: true,
                            dlEventName: 'view_cart',
                            dlEcommerce: {
                                currency: 'BDT',
                                value: summary.value,
                                items: summary.dlItems,
                            },
                        }
                    );
                }
            } else if (pageData.page === 'checkout') {
                trackEvent('PageView', pageData.pvEventId, {});
                const cart = getCart();
                if (cart.length) {
                    const summary = buildCartTrackingPayload(cart);
                    trackEvent(
                        'InitiateCheckout',
                        pageData.icEventId,
                        {
                            content_ids: summary.contentIds,
                            content_type: 'product',
                            contents: summary.contents,
                            value: summary.value,
                            currency: 'BDT',
                            num_items: summary.numItems,
                        },
                        {
                            dlEventName: 'begin_checkout',
                            dlEcommerce: {
                                currency: 'BDT',
                                value: summary.value,
                                items: summary.dlItems,
                            },
                        }
                    );
                }
            } else if (pageData.page === 'order_success' && pageData.orderData) {
                const o = pageData.orderData;
                const c = pageData.customerInfo || {};
                trackEvent('PageView', pageData.pvEventId, {}, { customerData: c });

                // The server decides: once per order, and only when it is COD or paid.
                if (!pageData.trackPurchase) return;

                const storageKey = 'marvique_purchased_' + o.orderNumber;
                let alreadyTracked = false;
                try {
                    alreadyTracked = localStorage.getItem(storageKey) === '1';
                } catch (e) {}
                if (alreadyTracked) return;
                try {
                    localStorage.setItem(storageKey, '1');
                } catch (e) {}

                trackEvent(
                    'Purchase',
                    pageData.purchaseEventId,
                    {
                        order_id: o.orderNumber,
                        content_name: o.contentName,
                        content_ids: o.contentIds,
                        content_type: 'product',
                        contents: o.contents,
                        value: Number(o.value),
                        currency: 'BDT',
                        num_items: Number(o.numItems),
                    },
                    {
                        serverSent: true,
                        dlEventName: 'purchase',
                        dlUserData: {
                            customer_name: c.name,
                            first_name: c.fn,
                            last_name: c.ln,
                            phone_number: c.phone,
                            email: c.email,
                            address: {
                                street: c.address,
                                city: c.city,
                                country: 'BD',
                            },
                        },
                        dlEcommerce: {
                            transaction_id: o.orderNumber,
                            value: Number(o.value),
                            shipping: Number(o.shipping),
                            currency: 'BDT',
                            payment_type: o.paymentMethod,
                            items: o.dlItems,
                        },
                    }
                );
            }
        }, 300);
    }

    function formatBdt(amount) {
        return '৳' + Number(amount || 0).toLocaleString('en-US', { maximumFractionDigits: 0 });
    }

    function escapeHtml(str) {
        return String(str ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function captureUtmParams() {
        try {
            const params = new URLSearchParams(window.location.search);
            const keys = ['utm_source', 'utm_medium', 'utm_campaign', 'utm_content'];
            const found = {};
            let hasAny = false;
            keys.forEach((k) => {
                const v = params.get(k);
                if (v) {
                    found[k] = v;
                    hasAny = true;
                }
            });
            if (hasAny) {
                sessionStorage.setItem(UTM_STORAGE_KEY, JSON.stringify(found));
            }
        } catch (e) {}
    }

    function getUtmParams() {
        try {
            return JSON.parse(sessionStorage.getItem(UTM_STORAGE_KEY) || '{}') || {};
        } catch (e) {
            return {};
        }
    }

    function getCart() {
        try {
            const raw = localStorage.getItem(CART_STORAGE_KEY);
            if (!raw) return [];
            const parsed = JSON.parse(raw);
            return Array.isArray(parsed) ? parsed : [];
        } catch (e) {
            return [];
        }
    }

    function saveCart(items) {
        try {
            localStorage.setItem(CART_STORAGE_KEY, JSON.stringify(items));
        } catch (e) {}
        updateCartBadges();
        renderMiniCart();
        window.dispatchEvent(new CustomEvent('marvique:cart-updated'));
    }

    function addToCartItem(item, replaceExisting) {
        const cart = getCart();
        const attrKey = item.attributes
            ? Object.entries(item.attributes).map(([k, v]) => `${k}:${v}`).sort().join('|')
            : '';
        const key = attrKey ? `${item.id}-${attrKey}` : String(item.id);
        const existingIdx = cart.findIndex((c) => c.key === key);

        if (existingIdx > -1) {
            if (replaceExisting) {
                cart[existingIdx].quantity = Math.max(1, Number(item.quantity || 1));
            } else {
                cart[existingIdx].quantity += Math.max(1, Number(item.quantity || 1));
            }
            cart[existingIdx].price = Number(item.price || cart[existingIdx].price);
            cart[existingIdx].originalPrice = Number(item.originalPrice || item.price || cart[existingIdx].price);
        } else {
            cart.push({
                key: key,
                id: Number(item.id),
                name: item.name,
                price: Number(item.price || 0),
                originalPrice: Number(item.originalPrice || item.price || 0),
                quantity: Math.max(1, Number(item.quantity || 1)),
                image: item.image || '',
                attributes: item.attributes || {},
                freeShipping: Boolean(item.freeShipping),
            });
        }
        saveCart(cart);
        return cart;
    }

    function updateCartBadges() {
        const cart = getCart();
        const count = cart.reduce((sum, item) => sum + Math.max(1, Number(item.quantity || 1)), 0);
        document.querySelectorAll('[data-cart-badge]').forEach((badge) => {
            badge.textContent = String(count);
            badge.classList.toggle('hidden', count <= 0);
        });
    }

    function renderMiniCart() {
        const itemsEl = document.getElementById('sh-cart-items');
        const footerEl = document.getElementById('sh-cart-footer');
        const countPill = document.getElementById('sh-cart-count-pill');
        const subtotalEl = document.getElementById('sh-cart-subtotal');
        if (!itemsEl) return;

        const cart = getCart();
        const totalQty = cart.reduce((sum, item) => sum + Math.max(1, Number(item.quantity || 1)), 0);
        const subtotal = cart.reduce((sum, item) => sum + Number(item.price || 0) * Math.max(1, Number(item.quantity || 1)), 0);

        if (countPill) countPill.textContent = String(totalQty);
        if (subtotalEl) subtotalEl.textContent = formatBdt(subtotal);

        if (cart.length === 0) {
            if (footerEl) footerEl.classList.add('hidden');
            itemsEl.innerHTML =
                `<div class="sh-cart-empty">` +
                `<div class="sh-cart-empty-text">Your shopping bag is empty.</div>` +
                `<a href="${escapeHtml(CFG.shopUrl || '/shop')}" class="sh-view-all-btn" style="max-width:210px;margin:0 auto;">Explore Collection</a>` +
                `</div>`;
            return;
        }

        if (footerEl) footerEl.classList.remove('hidden');

        itemsEl.innerHTML = cart
            .map((item, idx) => {
                const qty = Math.max(1, Number(item.quantity || 1));
                const lineTotal = Number(item.price || 0) * qty;
                const attrsText = item.attributes && typeof item.attributes === 'object'
                    ? Object.entries(item.attributes)
                          .map(([k, v]) => `${k}: ${v}`)
                          .join(' · ')
                    : '';

                return (
                    `<div class="sh-cart-item">` +
                    `<img src="${escapeHtml(item.image || '/frontend/images/quicon-shoe-default.jpg')}" alt="${escapeHtml(item.name)}" class="sh-cart-item-img">` +
                    `<div class="sh-cart-item-info">` +
                    `<div class="sh-cart-item-name">${escapeHtml(item.name)}</div>` +
                    (attrsText ? `<div class="sh-cart-item-attrs">${escapeHtml(attrsText)}</div>` : '') +
                    `<div class="sh-cart-item-meta">` +
                    `<div class="sh-cart-qty-box">` +
                    `<button type="button" class="sh-cart-qty-btn" data-mini-cart-dec="${idx}" aria-label="Decrease quantity">&minus;</button>` +
                    `<span class="sh-cart-qty-val">${qty}</span>` +
                    `<button type="button" class="sh-cart-qty-btn" data-mini-cart-inc="${idx}" aria-label="Increase quantity">+</button>` +
                    `</div>` +
                    `<span class="sh-cart-item-price">${formatBdt(lineTotal)}</span>` +
                    `</div>` +
                    `</div>` +
                    `<button type="button" class="sh-cart-remove-btn" data-mini-cart-remove="${idx}" aria-label="Remove item" title="Remove">` +
                    `<svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>` +
                    `</button>` +
                    `</div>`
                );
            })
            .join('');
    }

    function initMiniCartDropdown() {
        const wrap = document.getElementById('sh-cart-wrap');
        const toggleBtn = document.getElementById('sh-cart-toggle');
        const dropdown = document.getElementById('sh-cart-dropdown');
        const closeBtn = document.getElementById('sh-cart-close');
        if (!wrap || !toggleBtn || !dropdown) return;

        const setOpen = (open) => {
            dropdown.classList.toggle('hidden', !open);
            toggleBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
            if (open) {
                renderMiniCart();
            }
        };

        toggleBtn.addEventListener('click', (e) => {
            e.preventDefault();
            e.stopPropagation();
            const isCurrentlyHidden = dropdown.classList.contains('hidden');
            setOpen(isCurrentlyHidden);
        });

        if (closeBtn) {
            closeBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                setOpen(false);
            });
        }

        // Prevent clicks inside the dropdown (remove / qty / scroll) from ever collapsing it
        dropdown.addEventListener('click', (e) => {
            e.stopPropagation();

            const removeBtn = e.target.closest('[data-mini-cart-remove]');
            if (removeBtn) {
                const idx = parseInt(removeBtn.dataset.miniCartRemove, 10);
                const cart = getCart();
                if (!Number.isNaN(idx) && idx >= 0 && idx < cart.length) {
                    cart.splice(idx, 1);
                    saveCart(cart);
                }
                return;
            }

            const decBtn = e.target.closest('[data-mini-cart-dec]');
            if (decBtn) {
                const idx = parseInt(decBtn.dataset.miniCartDec, 10);
                const cart = getCart();
                if (!Number.isNaN(idx) && cart[idx]) {
                    if (Number(cart[idx].quantity || 1) > 1) {
                        cart[idx].quantity = Number(cart[idx].quantity) - 1;
                    } else {
                        cart.splice(idx, 1);
                    }
                    saveCart(cart);
                }
                return;
            }

            const incBtn = e.target.closest('[data-mini-cart-inc]');
            if (incBtn) {
                const idx = parseInt(incBtn.dataset.miniCartInc, 10);
                const cart = getCart();
                if (!Number.isNaN(idx) && cart[idx]) {
                    cart[idx].quantity = Number(cart[idx].quantity || 1) + 1;
                    saveCart(cart);
                }
            }
        });

        document.addEventListener('click', (e) => {
            if (!dropdown.classList.contains('hidden') && !wrap.contains(e.target)) {
                setOpen(false);
            }
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && !dropdown.classList.contains('hidden')) {
                setOpen(false);
            }
        });

        renderMiniCart();
    }

    function showToast(message) {
        const existing = document.getElementById('storefront-toast');
        if (existing) existing.remove();

        const toast = document.createElement('div');
        toast.id = 'storefront-toast';
        toast.className = 'fixed bottom-5 right-5 text-white px-6 py-4 z-50 flex items-center text-xs font-bold uppercase tracking-widest shadow-xl rounded-sm';
        toast.style.backgroundColor = '#1B1412';
        toast.style.borderLeft = '4px solid #CB1D4E';
        toast.innerHTML =
            '<svg class="w-5 h-5 mr-3" style="color:#F47C9E;" fill="none" stroke="currentColor" viewBox="0 0 24 24">' +
            '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>' +
            '<span></span>';
        toast.querySelector('span').textContent = message;
        document.body.appendChild(toast);

        setTimeout(() => {
            toast.remove();
        }, 3000);
    }

    // ------------------------------------------
    // Product re-order locks (6 hours after a successful order).
    // The server decides; remaining time comes from the server clock, never the device clock.
    // ------------------------------------------
    const PRODUCT_LOCK_MESSAGE = 'You have already ordered this product. You can order it again after 6 hours.';
    const productLocks = new Map(); // productId -> { productName, endsAt, message }

    function applyProductLocks(locks) {
        (locks || []).forEach((lock) => {
            const productId = Number(lock.product_id);
            const remainingSeconds = Number(lock.remaining_seconds || 0);
            if (!productId) return;
            if (remainingSeconds <= 0) {
                productLocks.delete(productId);
                return;
            }
            productLocks.set(productId, {
                productName: lock.product_name || '',
                endsAt: Date.now() + remainingSeconds * 1000,
                message: lock.message || PRODUCT_LOCK_MESSAGE,
            });
        });
    }

    function fetchProductLocks(productIds, phone) {
        const ids = [...new Set((productIds || []).map(Number).filter(Boolean))];
        if (!ids.length || !CFG.productLocksUrl) return Promise.resolve([]);

        return fetch(CFG.productLocksUrl, {
            method: 'POST',
            credentials: 'same-origin',
            headers: {
                'Content-Type': 'application/json',
                Accept: 'application/json',
                'X-CSRF-TOKEN': CFG.csrfToken,
            },
            body: JSON.stringify({ product_ids: ids, phone: phone || null }),
        })
            .then((res) => (res.ok ? res.json() : null))
            .then((data) => {
                if (!data) return [];
                ids.forEach((id) => productLocks.delete(id));
                applyProductLocks(data.locks);
                return data.locks || [];
            })
            .catch(() => []);
    }

    function getProductLock(productId) {
        const id = Number(productId);
        const lock = productLocks.get(id);
        if (!lock) return null;
        if (lock.endsAt <= Date.now()) {
            productLocks.delete(id);
            return null;
        }
        return lock;
    }

    function formatLockRemaining(ms) {
        const total = Math.max(0, Math.ceil(ms / 1000));
        const pad = (n) => String(n).padStart(2, '0');
        return `${Math.floor(total / 3600)}h ${pad(Math.floor((total % 3600) / 60))}m ${pad(total % 60)}s`;
    }

    function productLockNoticeHtml(productId, options) {
        const lock = getProductLock(productId);
        if (!lock) return '';
        const opts = options || {};
        const name = opts.productName || lock.productName;
        return `
            <div class="qb-lock-notice">
                ${name ? `<strong>${escapeHtml(name)} — temporarily unavailable</strong>` : ''}
                <p>${escapeHtml(lock.message)}</p>
                <span class="qb-lock-timer">⏳ Available again in <span data-lock-countdown="${Number(productId)}">${formatLockRemaining(lock.endsAt - Date.now())}</span></span>
                ${opts.removeKey ? `<div><button type="button" class="qb-lock-remove" data-lock-remove="${escapeHtml(opts.removeKey)}">Remove from bag</button></div>` : ''}
            </div>
        `;
    }

    function removeCartItemByKey(key) {
        saveCart(getCart().filter((item) => String(item.key) !== String(key)));
    }

    let productLockTickerStarted = false;
    function startProductLockCountdowns() {
        if (productLockTickerStarted) return;
        productLockTickerStarted = true;

        document.addEventListener('click', (e) => {
            const btn = e.target.closest('[data-lock-remove]');
            if (!btn) return;
            removeCartItemByKey(btn.dataset.lockRemove);
            showToast('Removed from bag');
        });

        setInterval(() => {
            let anyExpired = false;
            document.querySelectorAll('[data-lock-countdown]').forEach((el) => {
                const lock = getProductLock(el.dataset.lockCountdown);
                if (!lock) {
                    anyExpired = true;
                    el.textContent = formatLockRemaining(0);
                    return;
                }
                el.textContent = formatLockRemaining(lock.endsAt - Date.now());
            });
            if (anyExpired) {
                window.dispatchEvent(new CustomEvent('quicon:product-locks-changed'));
            }
        }, 1000);
    }

    // ------------------------------------------
    // 1. Mobile Navigation Drawer & Live Search
    // ------------------------------------------
    function initNavbar() {
        const mobileDrawer = document.getElementById('mobile-menu-drawer');
        const openBtn = document.querySelector('[data-open-mobile-menu]');
        const closeBtns = document.querySelectorAll('[data-close-mobile-menu]');

        if (mobileDrawer && openBtn) {
            openBtn.addEventListener('click', () => {
                mobileDrawer.classList.remove('hidden');
                document.body.style.overflow = 'hidden';
            });
            closeBtns.forEach((btn) => {
                btn.addEventListener('click', () => {
                    mobileDrawer.classList.add('hidden');
                    document.body.style.overflow = '';
                });
            });
        }

        // Live Search backed by Laravel /products/search-api
        document.querySelectorAll('[data-live-search]').forEach((wrapper) => {
            const input = wrapper.querySelector('input');
            const triggerBtn = wrapper.querySelector('[data-search-trigger]');
            const dropdown = wrapper.querySelector('[data-search-results]');
            if (!input || !dropdown) return;

            let debounceTimer = null;
            let activeRequestId = 0;

            function performSearch() {
                const q = input.value.trim();
                if (q.length < 1) {
                    dropdown.classList.add('hidden');
                    return;
                }

                const reqId = ++activeRequestId;
                dropdown.innerHTML = '<div style="padding:18px;text-align:center;font-size:11px;font-weight:700;letter-spacing:0.14em;text-transform:uppercase;color:#737373;">Searching...</div>';
                dropdown.classList.remove('hidden');

                fetch(`${CFG.searchUrl}?q=${encodeURIComponent(q)}`, {
                    headers: { Accept: 'application/json' },
                })
                    .then((res) => (res.ok ? res.json() : []))
                    .then((matches) => {
                        if (reqId !== activeRequestId) return;
                        if (!Array.isArray(matches) || matches.length === 0) {
                            dropdown.innerHTML = '<div style="padding:22px 16px;text-align:center;font-size:11px;font-weight:700;letter-spacing:0.14em;text-transform:uppercase;color:#737373;">No products found</div>';
                        } else {
                            dropdown.innerHTML = matches
                                .map(
                                    (p) =>
                                        `<a href="${escapeHtml(p.url)}" style="display:flex;align-items:center;gap:12px;padding:11px 14px;border-bottom:1px solid #f5f5f4;text-decoration:none;transition:background 0.15s;" onmouseover="this.style.background='#FDF2F5'" onmouseout="this.style.background='#fff'">` +
                                        `<img src="${escapeHtml(p.image)}" alt="${escapeHtml(p.name)}" style="width:44px;height:52px;object-fit:cover;border-radius:8px;background:#f5f5f4;flex-shrink:0;">` +
                                        `<div style="flex:1;min-width:0;">` +
                                        `<div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:0.1em;color:#776862;">${escapeHtml(p.category || 'Collection')}</div>` +
                                        `<div style="font-size:14px;font-weight:700;color:#1B1412;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;margin-top:2px;">${escapeHtml(p.name)}</div>` +
                                        `<div style="font-size:14px;font-weight:800;color:#CB1D4E;margin-top:2px;">৳${escapeHtml(p.formatted_price || p.price)}</div>` +
                                        `</div></a>`
                                )
                                .join('');
                        }
                        dropdown.classList.remove('hidden');
                    })
                    .catch(() => {
                        dropdown.classList.add('hidden');
                    });
            }

            input.addEventListener('input', () => {
                clearTimeout(debounceTimer);
                debounceTimer = setTimeout(performSearch, 180);
            });
            input.addEventListener('focus', () => {
                if (input.value.trim().length >= 1) {
                    performSearch();
                }
            });
            input.addEventListener('keydown', (e) => {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    performSearch();
                } else if (e.key === 'Escape') {
                    dropdown.classList.add('hidden');
                }
            });
            if (triggerBtn) {
                triggerBtn.addEventListener('click', () => {
                    input.focus();
                    if (input.value.trim().length >= 1) {
                        performSearch();
                    }
                });
            }
            document.addEventListener('click', (e) => {
                if (!wrapper.contains(e.target)) {
                    dropdown.classList.add('hidden');
                }
            });
        });

        // Quick Add Buttons on Home / Shop / Category
        document.querySelectorAll('[data-quick-add]').forEach((btn) => {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                e.stopPropagation();
                const item = {
                    id: btn.dataset.productId,
                    name: btn.dataset.productName || 'Product',
                    price: Number(btn.dataset.productPrice || 0),
                    originalPrice: Number(btn.dataset.productOriginalPrice || btn.dataset.productPrice || 0),
                    image: btn.dataset.productImage || '',
                    quantity: 1,
                    freeShipping: btn.dataset.freeShipping === 'true',
                };
                addToCartItem(item, false);
                trackAddToCart(item.id, item.name, btn.dataset.productCategory || "Women's Footwear", item.price, 1);
                showToast('Added to bag: ' + item.name);
            });
        });
    }

    // ------------------------------------------
    // 2. Home Page Category Tabs & Newsletter
    // ------------------------------------------
    function initHomePage() {
        const tabButtons = document.querySelectorAll('[data-home-tab]');
        const cards = document.querySelectorAll('[data-home-product]');
        if (tabButtons.length && cards.length) {
            tabButtons.forEach((btn) => {
                btn.addEventListener('click', () => {
                    const selected = btn.dataset.homeTab;
                    tabButtons.forEach((b) => {
                        const active = b === btn;
                        b.classList.toggle('border-amber-500', active);
                        b.classList.toggle('text-slate-900', active);
                        b.classList.toggle('border-transparent', !active);
                        b.classList.toggle('text-slate-400', !active);
                    });

                    cards.forEach((card) => {
                        const cat = card.dataset.category || '';
                        const visible = selected === 'all' || cat === selected;
                        card.classList.toggle('hidden', !visible);
                    });
                });
            });
        }

        const newsletterForm = document.getElementById('newsletter-form');
        if (newsletterForm) {
            const status = document.querySelector('[data-newsletter-status]');
            const button = newsletterForm.querySelector('button[type="submit"]');

            newsletterForm.addEventListener('submit', (e) => {
                e.preventDefault();
                button.disabled = true;

                fetch(newsletterForm.action, {
                    method: 'POST',
                    headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                    body: new FormData(newsletterForm),
                })
                    .then((response) => response.json().catch(() => ({})).then((data) => ({ response, data })))
                    .then(({ response, data }) => {
                        if (!response.ok) {
                            const fieldError = data.errors && data.errors.email ? data.errors.email[0] : null;
                            status.textContent = response.status === 429
                                ? 'Too many tries. Please wait a minute and try again.'
                                : (fieldError || 'Could not subscribe. Please refresh the page and try again.');
                            return;
                        }
                        newsletterForm.reset();
                        status.textContent = data.message;
                        showToast(data.message);
                    })
                    .catch(() => {
                        status.textContent = 'Could not subscribe. Please check your connection and try again.';
                    })
                    .finally(() => {
                        button.disabled = false;
                    });
            });
        }

        // Dynamic N-Slide QuiconBD Editorial Footwear Showcase
        // Supports clickable Next-Look preview card, look dots, prev/next buttons, progress bar, touch swipe, and gentle auto-play pausing on hover.
        const heroSection = document.getElementById('mv-hero-section');
        const heroStage = document.getElementById('mv-hero-stage');
        const heroSlides = Array.from(document.querySelectorAll('#mv-hero-deck [data-hero-slide]'));
        const lookDots = Array.from(document.querySelectorAll('[data-hero-look]'));
        const prevBtn = document.querySelector('[data-hero-prev]');
        const nextBtn = document.querySelector('[data-hero-next]');
        const nextPreviewBtn = document.querySelector('[data-hero-next-preview]');
        const nextPreviewImg = document.querySelector('[data-hero-next-img]');
        const nextPreviewNum = document.querySelector('[data-hero-next-num]');
        const progressBar = document.querySelector('[data-hero-progress]');

        if (heroSection && heroSlides.length > 1) {
            const totalSlides = heroSlides.length;
            let currentIndex = 0;
            let autoTimer = null;

            const restartProgressBar = () => {
                if (!progressBar) return;
                progressBar.classList.remove('is-animating');
                void progressBar.offsetWidth;
                progressBar.classList.add('is-animating');
            };

            const updateHeroSlides = (targetIdx) => {
                currentIndex = ((targetIdx % totalSlides) + totalSlides) % totalSlides;
                const nextIndex = (currentIndex + 1) % totalSlides;

                heroSlides.forEach((slideEl, idx) => {
                    slideEl.classList.remove('is-current', 'is-next', 'is-prev', 'is-hidden-right', 'is-hidden-left');
                    if (idx === currentIndex) {
                        slideEl.classList.add('is-current');
                    } else if (idx === nextIndex) {
                        slideEl.classList.add('is-next');
                    } else if (idx === (currentIndex - 1 + totalSlides) % totalSlides) {
                        slideEl.classList.add('is-prev');
                    } else if (idx > currentIndex) {
                        slideEl.classList.add('is-hidden-right');
                    } else {
                        slideEl.classList.add('is-hidden-left');
                    }
                });

                lookDots.forEach((dot) => {
                    const isActive = Number(dot.dataset.heroLook) === currentIndex;
                    dot.classList.toggle('is-active', isActive);
                    dot.setAttribute('aria-current', isActive ? 'true' : 'false');
                });

                if (nextPreviewImg) {
                    const nextSlideEl = heroSlides[nextIndex];
                    const nextSrc = nextSlideEl?.dataset?.heroSrc || nextSlideEl?.querySelector('img')?.getAttribute('src');
                    if (nextSrc && nextPreviewImg.getAttribute('src') !== nextSrc) {
                        nextPreviewImg.setAttribute('src', nextSrc);
                    }
                }
                if (nextPreviewNum) {
                    nextPreviewNum.textContent = String(nextIndex + 1).padStart(2, '0');
                }

                restartProgressBar();
            };

            const startAutoPlay = () => {
                stopAutoPlay();
                autoTimer = window.setInterval(() => {
                    updateHeroSlides(currentIndex + 1);
                }, 5500);
            };

            const stopAutoPlay = () => {
                if (autoTimer) {
                    window.clearInterval(autoTimer);
                    autoTimer = null;
                }
            };

            if (prevBtn) {
                prevBtn.addEventListener('click', () => {
                    updateHeroSlides(currentIndex - 1);
                    startAutoPlay();
                });
            }

            if (nextBtn) {
                nextBtn.addEventListener('click', () => {
                    updateHeroSlides(currentIndex + 1);
                    startAutoPlay();
                });
            }

            if (nextPreviewBtn) {
                nextPreviewBtn.addEventListener('click', () => {
                    updateHeroSlides(currentIndex + 1);
                    startAutoPlay();
                });
            }

            lookDots.forEach((dot) => {
                dot.addEventListener('click', () => {
                    updateHeroSlides(Number(dot.dataset.heroLook));
                    startAutoPlay();
                });
            });

            if (heroStage) {
                heroStage.addEventListener('click', () => {
                    updateHeroSlides(currentIndex + 1);
                    startAutoPlay();
                });

                let touchStartX = null;
                heroStage.addEventListener(
                    'touchstart',
                    (e) => {
                        if (e.touches && e.touches.length === 1) {
                            touchStartX = e.touches[0].clientX;
                        }
                    },
                    { passive: true }
                );
                heroStage.addEventListener(
                    'touchend',
                    (e) => {
                        if (touchStartX === null || !e.changedTouches || !e.changedTouches.length) return;
                        const dx = touchStartX - e.changedTouches[0].clientX;
                        if (Math.abs(dx) > 36) {
                            updateHeroSlides(dx > 0 ? currentIndex + 1 : currentIndex - 1);
                            startAutoPlay();
                        }
                        touchStartX = null;
                    },
                    { passive: true }
                );
            }

            heroSection.addEventListener('mouseenter', stopAutoPlay);
            heroSection.addEventListener('mouseleave', () => {
                restartProgressBar();
                startAutoPlay();
            });

            updateHeroSlides(0);
            startAutoPlay();
        }
    }

    // ------------------------------------------
    // 3. Shop & Category Page Filters + Mobile Drawer
    // ------------------------------------------
    function initCatalogFilters() {
        const filterDrawer = document.getElementById('mobile-filter-drawer');
        const openFilterBtn = document.querySelector('[data-open-filter-drawer]');
        const closeFilterBtns = document.querySelectorAll('[data-close-filter-drawer]');

        if (filterDrawer && openFilterBtn) {
            openFilterBtn.addEventListener('click', () => {
                filterDrawer.classList.remove('hidden');
                document.body.style.overflow = 'hidden';
            });
            closeFilterBtns.forEach((btn) => {
                btn.addEventListener('click', () => {
                    filterDrawer.classList.add('hidden');
                    document.body.style.overflow = '';
                });
            });
        }

        const grid = document.getElementById('catalog-product-grid');
        if (!grid) return;

        const cards = Array.from(grid.querySelectorAll('[data-catalog-card]'));
        const emptyState = document.getElementById('catalog-empty-state');
        const countLabel = document.getElementById('catalog-count-label');
        const activeBar = document.getElementById('active-filters-bar');
        const activeTags = document.getElementById('active-filters-tags');
        const sortSelect = document.getElementById('catalog-sort');
        const clearBtns = document.querySelectorAll('[data-clear-filters]');

        const state = {
            category: '',
            size: '',
            color: '',
            minPrice: '',
            maxPrice: '',
            sort: 'latest',
        };

        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.get('category')) {
            state.category = urlParams.get('category').toLowerCase();
            document.querySelectorAll('input[name="filter_category"], input[name="mobile_filter_category"]').forEach((r) => {
                if (r.value.toLowerCase() === state.category) r.checked = true;
            });
        }

        function applyFilters() {
            const visibleCards = cards.filter((card) => {
                const cat = (card.dataset.category || '').toLowerCase();
                const sizes = (card.dataset.sizes || '').toLowerCase().split(',').filter(Boolean);
                const colors = (card.dataset.colors || '').toLowerCase().split(',').filter(Boolean);
                const price = Number(card.dataset.price || 0);

                if (state.category && cat !== state.category) return false;
                if (state.size && !sizes.includes(state.size.toLowerCase())) return false;
                if (state.color && !colors.includes(state.color.toLowerCase())) return false;
                if (state.minPrice !== '' && price < Number(state.minPrice)) return false;
                if (state.maxPrice !== '' && price > Number(state.maxPrice)) return false;
                return true;
            });

            if (state.sort === 'price_low') {
                visibleCards.sort((a, b) => Number(a.dataset.price) - Number(b.dataset.price));
            } else if (state.sort === 'price_high') {
                visibleCards.sort((a, b) => Number(b.dataset.price) - Number(a.dataset.price));
            } else {
                visibleCards.sort((a, b) => Number(a.dataset.order) - Number(b.dataset.order));
            }

            cards.forEach((c) => c.classList.add('hidden'));
            visibleCards.forEach((c) => {
                c.classList.remove('hidden');
                grid.appendChild(c);
            });

            if (emptyState) {
                emptyState.classList.toggle('hidden', visibleCards.length > 0);
            }
            if (countLabel) {
                const total = visibleCards.length;
                countLabel.textContent =
                    total > 0 ? `Showing 1-${total} of ${total} pieces` : 'Showing 0-0 of 0 pieces';
            }

            if (activeBar && activeTags) {
                const tags = [];
                if (state.category) tags.push(state.category);
                if (state.size) tags.push('Size ' + state.size);
                if (state.color) tags.push(state.color);
                if (state.minPrice) tags.push('Min ৳' + state.minPrice);
                if (state.maxPrice) tags.push('Max ৳' + state.maxPrice);

                activeBar.classList.toggle('hidden', tags.length === 0);
                activeTags.innerHTML = tags
                    .map((t) => `<span class="bg-white border border-stone-200 text-stone-700 px-2.5 py-1 text-[9px] uppercase font-bold">${escapeHtml(t)}</span>`)
                    .join('');
            }

            const hasFilters = Boolean(state.category || state.size || state.color || state.minPrice || state.maxPrice);
            clearBtns.forEach((b) => {
                if (b.dataset.clearToggle === 'true') {
                    b.classList.toggle('hidden', !hasFilters);
                }
            });
        }

        function syncInputs(selector, value) {
            document.querySelectorAll(selector).forEach((el) => {
                if (el.type === 'radio') {
                    el.checked = el.value === value;
                } else {
                    el.value = value;
                }
            });
        }

        document.querySelectorAll('[data-filter-category]').forEach((el) => {
            el.addEventListener('change', () => {
                state.category = el.value.toLowerCase();
                syncInputs('[data-filter-category]', el.value);
                applyFilters();
            });
        });

        document.querySelectorAll('[data-filter-size]').forEach((el) => {
            el.addEventListener('change', () => {
                state.size = el.value;
                syncInputs('[data-filter-size]', el.value);
                applyFilters();
            });
        });

        document.querySelectorAll('[data-filter-color]').forEach((el) => {
            el.addEventListener('change', () => {
                state.color = el.value;
                syncInputs('[data-filter-color]', el.value);
                applyFilters();
            });
        });

        document.querySelectorAll('[data-filter-min]').forEach((el) => {
            el.addEventListener('input', () => {
                state.minPrice = el.value;
                syncInputs('[data-filter-min]', el.value);
                applyFilters();
            });
        });

        document.querySelectorAll('[data-filter-max]').forEach((el) => {
            el.addEventListener('input', () => {
                state.maxPrice = el.value;
                syncInputs('[data-filter-max]', el.value);
                applyFilters();
            });
        });

        if (sortSelect) {
            sortSelect.addEventListener('change', () => {
                state.sort = sortSelect.value;
                applyFilters();
            });
        }

        clearBtns.forEach((btn) => {
            btn.addEventListener('click', () => {
                state.category = '';
                state.size = '';
                state.color = '';
                state.minPrice = '';
                state.maxPrice = '';
                syncInputs('[data-filter-category]', '');
                document.querySelectorAll('[data-filter-size], [data-filter-color]').forEach((r) => (r.checked = false));
                syncInputs('[data-filter-min]', '');
                syncInputs('[data-filter-max]', '');
                applyFilters();
            });
        });

        applyFilters();
    }

    // ------------------------------------------
    // 4. Product Details Page (Gallery, Variants, Size Chart, Qty, Buy Now)
    // ------------------------------------------
    function initProductDetails() {
        const root = document.getElementById('product-details-page');
        if (!root) return;

        let variants = [];
        try {
            variants = JSON.parse(root.dataset.variants || '[]') || [];
        } catch (e) {
            variants = [];
        }

        const activeVariants = variants.filter(
            (v) => v && v.combo && typeof v.combo === 'object' && v.active !== false
        );

        let currentPrice = Number(root.dataset.productPrice || 0);
        let currentOriginalPrice = Number(root.dataset.productOriginalPrice || currentPrice);
        let currentImage = root.dataset.productImage || '';

        const priceCurrentEl = document.getElementById('pd-price-current');
        const priceRegularEl = document.getElementById('pd-price-regular');
        const pricePrefixEl = document.getElementById('pd-price-prefix');
        const skuDisplayEl = document.getElementById('pd-sku-display');
        const mainImg = document.getElementById('pd-main-image');
        const mediaStage = document.getElementById('pd-media-stage');
        const zoomLens = document.getElementById('pd-zoom-lens');
        const zoomPane = document.getElementById('pd-zoom-pane');
        const zoomPaneImg = document.getElementById('pd-zoom-pane-img');
        const zoomHint = document.getElementById('pd-zoom-hint');
        const mainVideoWrap = document.getElementById('pd-main-video-wrap');
        const mainVideoEl = document.getElementById('pd-main-video');
        const mainYoutubeEl = document.getElementById('pd-main-youtube');
        const videoThumbBtn = document.querySelector('[data-gallery-video]');
        const videoThumbPreview = document.getElementById('pd-video-thumb-preview');
        const thumbButtons = Array.from(document.querySelectorAll('[data-gallery-thumb]'));

        // Daraz-Style Interactive Lens + Side Zoom Preview
        function hideDarazZoom() {
            if (zoomLens) zoomLens.classList.add('hidden');
            if (zoomPane) zoomPane.classList.add('hidden');
            if (zoomHint && mainImg && !mainImg.classList.contains('hidden')) {
                zoomHint.classList.remove('is-faded');
            }
        }

        function syncZoomSource(srcUrl) {
            if (!zoomPaneImg || !srcUrl) return;
            zoomPaneImg.src = srcUrl;
        }

        if (mediaStage && mainImg && zoomLens && zoomPane && zoomPaneImg) {
            syncZoomSource(mainImg.getAttribute('src'));

            mediaStage.addEventListener('mouseenter', () => {
                if (mainImg.classList.contains('hidden') || window.innerWidth < 1024) return;
                syncZoomSource(mainImg.currentSrc || mainImg.getAttribute('src'));
                zoomLens.classList.remove('hidden');
                zoomPane.classList.remove('hidden');
                if (zoomHint) zoomHint.classList.add('is-faded');
            });

            mediaStage.addEventListener('mousemove', (e) => {
                if (mainImg.classList.contains('hidden') || window.innerWidth < 1024) {
                    hideDarazZoom();
                    return;
                }

                const rect = mediaStage.getBoundingClientRect();
                const paneRect = zoomPane.getBoundingClientRect();
                if (!rect.width || !rect.height || !paneRect.width || !paneRect.height) return;

                const zoomFactor = 2.4;
                const lensW = rect.width / zoomFactor;
                const lensH = rect.height / zoomFactor;
                zoomLens.style.width = `${lensW}px`;
                zoomLens.style.height = `${lensH}px`;

                let lx = e.clientX - rect.left - lensW / 2;
                let ly = e.clientY - rect.top - lensH / 2;
                lx = Math.max(0, Math.min(rect.width - lensW, lx));
                ly = Math.max(0, Math.min(rect.height - lensH, ly));

                zoomLens.style.left = `${lx}px`;
                zoomLens.style.top = `${ly}px`;

                const fullW = rect.width * zoomFactor;
                const fullH = rect.height * zoomFactor;
                const maxOffsetX = Math.max(0, fullW - paneRect.width);
                const maxOffsetY = Math.max(0, fullH - paneRect.height);
                const pctX = lx / Math.max(1, rect.width - lensW);
                const pctY = ly / Math.max(1, rect.height - lensH);

                zoomPaneImg.style.width = `${fullW}px`;
                zoomPaneImg.style.height = `${fullH}px`;
                zoomPaneImg.style.transform = `translate(${-(pctX * maxOffsetX).toFixed(1)}px, ${-(pctY * maxOffsetY).toFixed(1)}px)`;
            });

            mediaStage.addEventListener('mouseleave', hideDarazZoom);
        }

        // Capture 1st/2nd frame (~0.5s) as the uploaded video thumbnail preview
        if (videoThumbPreview) {
            videoThumbPreview.addEventListener('loadedmetadata', () => {
                try {
                    const seekTo = videoThumbPreview.duration && videoThumbPreview.duration > 0.6 ? 0.5 : 0.1;
                    videoThumbPreview.currentTime = seekTo;
                } catch (e) {
                    // ignore seek restrictions
                }
            });
        }

        function setActiveThumb(activeEl) {
            if (videoThumbBtn) {
                const active = videoThumbBtn === activeEl;
                videoThumbBtn.classList.toggle('border-stone-900', active);
                videoThumbBtn.classList.toggle('border-stone-200', !active);
            }
            thumbButtons.forEach((b) => {
                const active = b === activeEl;
                b.classList.toggle('border-stone-900', active);
                b.classList.toggle('border-stone-200', !active);
            });
        }

        function showMainVideo() {
            if (!mainVideoWrap) return;
            hideDarazZoom();
            if (zoomHint) zoomHint.classList.add('hidden');
            mainVideoWrap.classList.remove('hidden');
            if (mainImg) mainImg.classList.add('hidden');
            if (mainVideoEl) {
                mainVideoEl.play().catch(() => {});
            }
            if (mainYoutubeEl && mainYoutubeEl.dataset.embedSrc) {
                if (mainYoutubeEl.getAttribute('src') !== mainYoutubeEl.dataset.embedSrc) {
                    mainYoutubeEl.setAttribute('src', mainYoutubeEl.dataset.embedSrc);
                }
            }
            if (videoThumbBtn) setActiveThumb(videoThumbBtn);
        }

        function showMainImage(url) {
            if (mainVideoWrap) {
                mainVideoWrap.classList.add('hidden');
            }
            if (mainVideoEl) {
                mainVideoEl.pause();
            }
            if (mainYoutubeEl) {
                mainYoutubeEl.setAttribute('src', '');
            }
            if (mainImg) {
                if (url) mainImg.src = url;
                mainImg.classList.remove('hidden');
                syncZoomSource(url || mainImg.getAttribute('src'));
            }
            if (zoomHint) zoomHint.classList.remove('hidden');
        }

        function resolveVariantImageUrl(imgPath) {
            if (!imgPath) return '';
            const raw = String(imgPath).trim();
            if (!raw) return '';
            return /^https?:\/\//i.test(raw) ? raw : '/storage/' + raw.replace(/^\/+/, '');
        }

        function normalizeImagePath(url) {
            if (!url) return '';
            try {
                return new URL(url, window.location.origin).pathname;
            } catch (e) {
                return String(url);
            }
        }

        function highlightThumbnailByUrl(url) {
            if (!thumbButtons.length || !url) return;
            const targetPath = normalizeImagePath(url);
            let matchedBtn = null;
            thumbButtons.forEach((b) => {
                const isMatch = normalizeImagePath(b.dataset.galleryThumb) === targetPath;
                if (isMatch && !matchedBtn) matchedBtn = b;
            });
            if (!matchedBtn) return;
            setActiveThumb(matchedBtn);
        }

        // Quantity Sync (Desktop + Mobile Sticky Bar)
        const qtyInput = document.getElementById('pd-qty-input');
        const mobileQtyText = document.getElementById('pd-mobile-qty');
        let quantity = 1;

        function setQty(val) {
            quantity = Math.max(1, parseInt(val, 10) || 1);
            if (qtyInput) qtyInput.value = quantity;
            if (mobileQtyText) mobileQtyText.textContent = String(quantity);
        }

        document.querySelectorAll('[data-qty-dec]').forEach((b) => b.addEventListener('click', () => setQty(quantity - 1)));
        document.querySelectorAll('[data-qty-inc]').forEach((b) => b.addEventListener('click', () => setQty(quantity + 1)));
        if (qtyInput) {
            qtyInput.addEventListener('input', () => setQty(qtyInput.value));
        }

        // Dynamic Variant Matching & Strict Compatibility Pairing
        const attrGroups = Array.from(document.querySelectorAll('#variation-selector-box [data-attr-group]'));

        function readSelectedAttrs() {
            const selected = {};
            const missing = [];
            attrGroups.forEach((groupEl) => {
                const attrName = groupEl.dataset.attrGroup;
                const checked = groupEl.querySelector('input[type="radio"]:checked:not(:disabled)');
                if (checked) {
                    selected[attrName] = checked.value;
                } else {
                    missing.push(attrName);
                }
            });
            return { selected, missing };
        }

        function findMatchingVariant(selectedAttrs) {
            if (!activeVariants.length || !Object.keys(selectedAttrs).length) return null;
            return (
                activeVariants.find((v) =>
                    Object.entries(selectedAttrs).every(
                        ([k, val]) => String(v.combo[k] || '').toLowerCase() === String(val).toLowerCase()
                    )
                ) || null
            );
        }

        function findVariantByImageUrl(url) {
            if (!activeVariants.length || !url) return null;
            const targetPath = normalizeImagePath(url);
            return (
                activeVariants.find((v) => {
                    if (!v.image) return false;
                    return normalizeImagePath(resolveVariantImageUrl(v.image)) === targetPath;
                }) || null
            );
        }

        function syncAttributeCompatibility() {
            if (!activeVariants.length || !attrGroups.length) return;

            const prefixSelected = {};

            attrGroups.forEach((groupEl) => {
                const attrName = groupEl.dataset.attrGroup;
                const radios = Array.from(groupEl.querySelectorAll('input[type="radio"]'));

                // Find active variants matching all previously resolved groups
                const matchingVariants = activeVariants.filter((v) =>
                    Object.entries(prefixSelected).every(
                        ([k, val]) => String(v.combo[k] || '').toLowerCase() === String(val).toLowerCase()
                    )
                );

                const validValues = new Set(
                    matchingVariants
                        .map((v) => String(v.combo[attrName] || '').toLowerCase())
                        .filter(Boolean)
                );

                let validCheckedRadio = null;
                let firstValidRadio = null;

                radios.forEach((radio) => {
                    const isAvailable = validValues.has(String(radio.value).toLowerCase());
                    radio.disabled = !isAvailable;

                    const labelEl = radio.closest('label');
                    if (labelEl) {
                        labelEl.classList.toggle('attr-option-disabled', !isAvailable);
                    }

                    if (!isAvailable && radio.checked) {
                        radio.checked = false;
                    }

                    if (isAvailable) {
                        if (!firstValidRadio) firstValidRadio = radio;
                        if (radio.checked) validCheckedRadio = radio;
                    }
                });

                if (!validCheckedRadio && firstValidRadio) {
                    firstValidRadio.checked = true;
                    validCheckedRadio = firstValidRadio;
                }

                if (validCheckedRadio) {
                    prefixSelected[attrName] = validCheckedRadio.value;
                }
            });
        }

        function selectVariantByCombo(combo) {
            if (!combo || typeof combo !== 'object' || !attrGroups.length) return;

            attrGroups.forEach((groupEl) => {
                const attrName = groupEl.dataset.attrGroup;
                const targetVal = combo[attrName];
                if (targetVal === undefined || targetVal === null) return;

                const radios = Array.from(groupEl.querySelectorAll('input[type="radio"]'));
                radios.forEach((radio) => {
                    const isMatch = String(radio.value).toLowerCase() === String(targetVal).toLowerCase();
                    if (isMatch) {
                        radio.disabled = false;
                        const labelEl = radio.closest('label');
                        if (labelEl) labelEl.classList.remove('attr-option-disabled');
                        radio.checked = true;
                    }
                });
            });

            syncAttributeCompatibility();
            updateVariantDisplay();
        }

        function computeVariantPricing(variant) {
            const reg = Number(variant.price || root.dataset.productOriginalPrice || 0);
            const discType = variant.discount_type || '';
            const discVal = Number(variant.discount || 0);
            let eff = reg;
            if (discVal > 0) {
                if (discType === 'percent') {
                    eff = Math.max(0, Math.round((reg - reg * (discVal / 100)) * 100) / 100);
                } else if (discType === 'fixed' || discType === 'flat') {
                    eff = Math.max(0, Math.round((reg - discVal) * 100) / 100);
                }
            }
            return { eff, reg };
        }

        function updateSelectedLabels(selected) {
            attrGroups.forEach((groupEl) => {
                const attrName = groupEl.dataset.attrGroup;
                const labelSpan = groupEl.querySelector('[data-selected-label]');
                if (labelSpan) {
                    labelSpan.textContent = selected[attrName] ? '— ' + selected[attrName] : '';
                }
            });
        }

        function updateVariantDisplay(isInitialLoad = false) {
            const { selected, missing } = readSelectedAttrs();
            updateSelectedLabels(selected);
            if (missing.length > 0) return;

            const matched = findMatchingVariant(selected);
            if (!matched) return;

            const { eff, reg } = computeVariantPricing(matched);
            currentPrice = eff;
            currentOriginalPrice = reg;

            if (pricePrefixEl) pricePrefixEl.classList.add('hidden');
            if (priceCurrentEl) priceCurrentEl.textContent = formatBdt(eff);
            if (priceRegularEl) {
                if (eff < reg) {
                    priceRegularEl.textContent = formatBdt(reg);
                    priceRegularEl.classList.remove('hidden');
                } else {
                    priceRegularEl.classList.add('hidden');
                }
            }
            if (skuDisplayEl && matched.sku) {
                skuDisplayEl.textContent = matched.sku;
            }
            if (matched.image) {
                const imgUrl = resolveVariantImageUrl(matched.image);
                if (imgUrl) {
                    currentImage = imgUrl;
                    if (!isInitialLoad || !mainVideoWrap) {
                        showMainImage(imgUrl);
                        highlightThumbnailByUrl(imgUrl);
                    }
                }
            }
        }

        if (videoThumbBtn) {
            videoThumbBtn.addEventListener('click', showMainVideo);
        }

        // Gallery thumbnails (clicking a variant image selects its attributes & price/SKU too)
        thumbButtons.forEach((btn) => {
            btn.addEventListener('click', () => {
                const thumbUrl = btn.dataset.galleryThumb || '';
                if (thumbUrl) {
                    currentImage = thumbUrl;
                    showMainImage(thumbUrl);
                }
                setActiveThumb(btn);

                let combo = null;
                if (btn.dataset.variantCombo) {
                    try {
                        combo = JSON.parse(btn.dataset.variantCombo);
                    } catch (e) {
                        combo = null;
                    }
                }
                if (!combo && thumbUrl) {
                    const matchedByImg = findVariantByImageUrl(thumbUrl);
                    if (matchedByImg && matchedByImg.combo) {
                        combo = matchedByImg.combo;
                    }
                }
                if (combo) {
                    selectVariantByCombo(combo);
                }
            });
        });

        document.querySelectorAll('#variation-selector-box input[type="radio"]').forEach((radio) => {
            radio.addEventListener('change', () => {
                syncAttributeCompatibility();
                updateVariantDisplay(false);
            });
        });

        syncAttributeCompatibility();
        updateVariantDisplay(true);

        // Size Chart Drawer
        const sizeDrawer = document.getElementById('size-chart-drawer');
        const openSizeBtn = document.querySelector('[data-open-size-chart]');
        const closeSizeBtns = document.querySelectorAll('[data-close-size-chart]');

        function closeSizeDrawer() {
            if (sizeDrawer) sizeDrawer.classList.add('hidden');
            document.body.style.overflow = '';
        }

        if (sizeDrawer && openSizeBtn) {
            openSizeBtn.addEventListener('click', () => {
                sizeDrawer.classList.remove('hidden');
                document.body.style.overflow = 'hidden';
            });
            closeSizeBtns.forEach((b) => b.addEventListener('click', closeSizeDrawer));
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && !sizeDrawer.classList.contains('hidden')) {
                    closeSizeDrawer();
                }
            });

            sizeDrawer.querySelectorAll('[data-hoodie-size]').forEach((row) => {
                row.addEventListener('click', () => {
                    const chosenSize = row.dataset.hoodieSize;
                    document.querySelectorAll('#variation-selector-box input[name="attr_Size"]').forEach((radio) => {
                        if (radio.value.toLowerCase() === chosenSize.toLowerCase() && !radio.disabled) {
                            radio.checked = true;
                        }
                    });
                    sizeDrawer.querySelectorAll('[data-hoodie-size]').forEach((r) => {
                        const active = r === row;
                        r.classList.toggle('bg-rose-50', active);
                        r.classList.toggle('text-rose-900', active);
                        r.classList.toggle('font-bold', active);
                        r.classList.toggle('bg-white', !active);
                        r.classList.toggle('text-stone-800', !active);
                    });
                    syncAttributeCompatibility();
                    updateVariantDisplay();
                    closeSizeDrawer();
                    const box = document.getElementById('variation-selector-box');
                    if (box) box.scrollIntoView({ behavior: 'smooth', block: 'center' });
                });
            });
        }

        // Add to Bag + Buy Now
        const errorBox = document.getElementById('pd-error-alert');

        function validateAndGetVariations() {
            if (!attrGroups.length) {
                if (errorBox) errorBox.classList.add('hidden');
                return {};
            }
            const { selected, missing } = readSelectedAttrs();
            if (missing.length > 0) {
                if (errorBox) {
                    errorBox.textContent = 'Please select ' + missing.join(' and ') + ' before continuing.';
                    errorBox.classList.remove('hidden');
                }
                const box = document.getElementById('variation-selector-box');
                if (box) box.scrollIntoView({ behavior: 'smooth', block: 'center' });
                return null;
            }
            if (activeVariants.length > 0 && !findMatchingVariant(selected)) {
                if (errorBox) {
                    errorBox.textContent = 'Selected variant combination is not available.';
                    errorBox.classList.remove('hidden');
                }
                return null;
            }
            if (errorBox) errorBox.classList.add('hidden');
            return selected;
        }

        function buildCurrentItem(attrs) {
            return {
                id: Number(root.dataset.productId),
                name: root.dataset.productName || 'Product',
                price: currentPrice,
                originalPrice: currentOriginalPrice,
                image: currentImage || root.dataset.productImage || (mainImg ? mainImg.getAttribute('src') : ''),
                quantity: quantity,
                attributes: attrs,
                freeShipping: root.dataset.freeShipping === 'true',
            };
        }

        document.querySelectorAll('[data-add-to-bag]').forEach((btn) => {
            btn.addEventListener('click', () => {
                const attrs = validateAndGetVariations();
                if (attrs === null) return;
                const item = buildCurrentItem(attrs);
                addToCartItem(item, false);
                const pdTrack = window.MARVIQUE_PAGE_TRACKING?.product;
                trackAddToCart(pdTrack?.id || item.id, item.name, pdTrack?.category || 'Menswear', item.price, item.quantity);
                showToast(getProductLock(item.id) ? 'Added to bag — already ordered, available again soon' : 'Added to bag');
            });
        });

        document.querySelectorAll('[data-buy-now]').forEach((btn) => {
            btn.addEventListener('click', () => {
                const attrs = validateAndGetVariations();
                if (attrs === null) return;
                const item = buildCurrentItem(attrs);
                addToCartItem(item, true);
                const pdTrack = window.MARVIQUE_PAGE_TRACKING?.product;
                trackAddToCart(pdTrack?.id || item.id, item.name, pdTrack?.category || 'Menswear', item.price, item.quantity);
                if (getProductLock(item.id)) {
                    showToast('Added to bag — you already ordered this in the last 6 hours');
                    if (lockNoticeEl) lockNoticeEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    return;
                }
                window.location.href = CFG.checkoutUrl;
            });
        });

        // 6-hour re-order lock notice for this product
        const lockNoticeEl = document.getElementById('pd-order-lock-notice');
        const pageProductId = Number(root.dataset.productId);
        function renderProductLockNotice() {
            if (!lockNoticeEl) return;
            const html = productLockNoticeHtml(pageProductId);
            lockNoticeEl.innerHTML = html;
            lockNoticeEl.hidden = html === '';
        }
        if (lockNoticeEl && pageProductId) {
            startProductLockCountdowns();
            fetchProductLocks([pageProductId]).then(renderProductLockNotice);
            window.addEventListener('quicon:product-locks-changed', renderProductLockNotice);
        }
    }

    // ------------------------------------------
    // 5. Cart Page
    // ------------------------------------------
    function initCartPage() {
        const container = document.getElementById('cart-page-root');
        if (!container) return;

        const filledView = document.getElementById('cart-filled-view');
        const emptyView = document.getElementById('cart-empty-view');
        const itemsList = document.getElementById('cart-items-list');
        const subtotalEl = document.getElementById('cart-subtotal');
        const totalEl = document.getElementById('cart-total');

        function renderCart() {
            const cart = getCart();
            if (!cart.length) {
                filledView.classList.add('hidden');
                emptyView.classList.remove('hidden');
                return;
            }
            filledView.classList.remove('hidden');
            emptyView.classList.add('hidden');

            let subtotal = 0;
            itemsList.innerHTML = cart
                .map((item, idx) => {
                    const lineTotal = Number(item.price) * Number(item.quantity);
                    const isLocked = Boolean(getProductLock(item.id));
                    if (!isLocked) subtotal += lineTotal;
                    const lockHtml = isLocked ? productLockNoticeHtml(item.id, { productName: item.name, removeKey: item.key }) : '';

                    const attrsHtml =
                        item.attributes && Object.keys(item.attributes).length
                            ? `<div class="flex flex-wrap gap-2 mt-1.5">` +
                              Object.entries(item.attributes)
                                  .map(
                                      ([k, v]) =>
                                          `<span class="text-[9px] uppercase tracking-wider bg-stone-100 text-stone-600 px-2 py-0.5 border border-stone-200">${escapeHtml(k)}: <strong class="text-stone-900">${escapeHtml(v)}</strong></span>`
                                  )
                                  .join('') +
                              `</div>`
                            : '';

                    return `
                    <div class="p-4 md:p-6">
                    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 ${isLocked ? 'qb-lock-item-muted' : ''}">
                        <div class="flex items-center space-x-4">
                            <div class="w-20 h-24 bg-stone-50 shrink-0 overflow-hidden border border-stone-100">
                                <img src="${escapeHtml(item.image)}" alt="${escapeHtml(item.name)}" class="w-full h-full object-cover mix-blend-multiply">
                            </div>
                            <div>
                                <h3 class="text-xs md:text-sm font-medium text-stone-900 tracking-wide uppercase">${escapeHtml(item.name)}</h3>
                                ${attrsHtml}
                                <p class="text-xs font-bold text-stone-900 mt-2">${formatBdt(item.price)}</p>
                            </div>
                        </div>
                        <div class="flex items-center justify-between w-full sm:w-auto sm:space-x-8 pt-4 sm:pt-0 border-t sm:border-t-0 border-stone-100">
                            <div class="flex items-center border border-stone-300 h-10 w-28 bg-white">
                                <button type="button" data-cart-dec="${idx}" class="w-9 h-full text-stone-600 hover:bg-stone-100 font-bold transition flex items-center justify-center">-</button>
                                <span class="w-full h-full text-center flex items-center justify-center text-stone-900 text-xs font-bold">${item.quantity}</span>
                                <button type="button" data-cart-inc="${idx}" class="w-9 h-full text-stone-600 hover:bg-stone-100 font-bold transition flex items-center justify-center">+</button>
                            </div>
                            <div class="text-right min-w-17.5">
                                <p class="text-xs md:text-sm font-bold text-stone-900">${formatBdt(lineTotal)}</p>
                            </div>
                            <button type="button" data-cart-remove="${idx}" class="text-stone-400 hover:text-rose-600 transition p-1" title="Remove item">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                            </button>
                        </div>
                    </div>
                    ${lockHtml}
                    </div>
                `;
                })
                .join('');

            if (subtotalEl) subtotalEl.textContent = formatBdt(subtotal);
            if (totalEl) totalEl.textContent = formatBdt(subtotal);

            itemsList.querySelectorAll('[data-cart-dec]').forEach((b) => {
                b.addEventListener('click', () => {
                    const i = Number(b.dataset.cartDec);
                    const updated = getCart();
                    if (updated[i] && updated[i].quantity > 1) {
                        updated[i].quantity -= 1;
                        saveCart(updated);
                        renderCart();
                    }
                });
            });

            itemsList.querySelectorAll('[data-cart-inc]').forEach((b) => {
                b.addEventListener('click', () => {
                    const i = Number(b.dataset.cartInc);
                    const updated = getCart();
                    if (updated[i]) {
                        updated[i].quantity += 1;
                        saveCart(updated);
                        trackAddToCart(updated[i].id, updated[i].name, 'Menswear', updated[i].price, 1);
                        renderCart();
                    }
                });
            });

            itemsList.querySelectorAll('[data-cart-remove]').forEach((b) => {
                b.addEventListener('click', () => {
                    const i = Number(b.dataset.cartRemove);
                    const updated = getCart();
                    const removed = updated[i];
                    if (removed && MKT.dlEnabled) {
                        window.dataLayer = window.dataLayer || [];
                        window.dataLayer.push({ ecommerce: null });
                        window.dataLayer.push({
                            event: 'remove_from_cart',
                            ecommerce: {
                                currency: 'BDT',
                                value: Number((Number(removed.price) * Number(removed.quantity)).toFixed(2)),
                                items: [
                                    {
                                        item_id: String(removed.id),
                                        item_name: removed.name,
                                        price: Number(removed.price),
                                        quantity: Number(removed.quantity),
                                    },
                                ],
                            },
                        });
                    }
                    updated.splice(i, 1);
                    saveCart(updated);
                    renderCart();
                });
            });
        }

        renderCart();
        window.addEventListener('marvique:cart-updated', renderCart);

        // Mark items this customer ordered within the last 6 hours (re-checked on every visit/refresh)
        startProductLockCountdowns();
        fetchProductLocks(getCart().map((item) => item.id)).then(renderCart);
        window.addEventListener('quicon:product-locks-changed', renderCart);
    }

    // ------------------------------------------
    // 6. Checkout Page (Real Laravel Order + Coupon Submission)
    // ------------------------------------------
    function initCheckoutPage() {
        const form = document.getElementById('qc-checkout-order');
        if (!form) return;

        const itemsBox = document.getElementById('checkout-items-list');
        const subtotalEl = document.getElementById('checkout-subtotal');
        const shippingEl = document.getElementById('checkout-shipping');
        const totalEl = document.getElementById('checkout-total');
        const freeBanner = document.getElementById('checkout-free-shipping-banner');
        const citySelect = document.getElementById('chk_guest_city');
        const emptyBox = document.getElementById('checkout-empty-state');
        const globalError = document.getElementById('checkout-global-error');
        const submitBtn = document.getElementById('qc-order-confirm');

        const couponInput = document.getElementById('checkout-coupon-input');
        const applyCouponBtn = document.getElementById('checkout-apply-coupon');
        const couponMsg = document.getElementById('checkout-coupon-msg');
        const discountRow = document.getElementById('checkout-discount-row');
        const couponLabel = document.getElementById('checkout-coupon-label');
        const discountEl = document.getElementById('checkout-discount');

        const restrictedBox = document.getElementById('checkout-restricted-items');
        const submitBtnDefaultText = submitBtn ? submitBtn.textContent : 'Confirm Order (COD)';

        if (!getCart().length) {
            form.classList.add('hidden');
            if (emptyBox) emptyBox.classList.remove('hidden');
            return;
        }

        // `cart` holds only the items eligible for this order; items the customer
        // ordered in the last 6 hours are listed separately and excluded from totals.
        let cart = [];
        let hasFreeShipping = false;
        let subtotal = 0;
        let appliedCoupon = null;
        let discountAmount = 0;

        function renderCheckoutItems() {
            const fullCart = getCart();
            if (!fullCart.length) {
                form.classList.add('hidden');
                if (emptyBox) emptyBox.classList.remove('hidden');
                return;
            }

            cart = fullCart.filter((item) => !getProductLock(item.id));
            const restrictedItems = fullCart.filter((item) => getProductLock(item.id));

            const newSubtotal = cart.reduce((sum, item) => sum + Number(item.price) * Number(item.quantity), 0);
            if (appliedCoupon && newSubtotal !== subtotal) {
                appliedCoupon = null;
                discountAmount = 0;
                if (couponMsg) {
                    couponMsg.className = 'text-[10px] font-bold mt-1.5 text-rose-600';
                    couponMsg.textContent = 'Your order items changed — please apply the coupon again.';
                }
            }
            subtotal = newSubtotal;
            hasFreeShipping = cart.some((item) => item.freeShipping);

            if (freeBanner) {
                freeBanner.classList.toggle('hidden', !hasFreeShipping);
            }

            if (restrictedBox) {
                restrictedBox.hidden = restrictedItems.length === 0;
                restrictedBox.innerHTML = restrictedItems.length
                    ? `<p class="qb-lock-list-title">${restrictedItems.length === 1 ? 'This item is' : 'These items are'} not included in this order:</p>` +
                      restrictedItems
                          .map((item) => productLockNoticeHtml(item.id, { productName: item.name, removeKey: item.key }))
                          .join('')
                    : '';
            }

            if (submitBtn && !submittingFinalOrder) {
                submitBtn.disabled = cart.length === 0;
                submitBtn.textContent = cart.length === 0 ? 'No items available to order' : submitBtnDefaultText;
            }

            renderEligibleItems();
            updateTotals();
        }

        function renderEligibleItems() {
            if (!itemsBox) return;
            itemsBox.innerHTML = cart
                .map((item) => {
                    const attrsText = Object.entries(item.attributes || {})
                        .map(([k, v]) => `${k}: ${v}`)
                        .join(', ');
                    return `
                    <div class="qbco-item">
                        <span class="qbco-item-media">
                            ${item.image ? `<img src="${escapeHtml(item.image)}" alt="">` : ''}
                            <b>${Number(item.quantity)}</b>
                        </span>
                        <span class="qbco-item-info">
                            <strong>${escapeHtml(item.name)}</strong>
                            ${attrsText ? `<small>${escapeHtml(attrsText)}</small>` : ''}
                            <small>Qty: ${Number(item.quantity)} × ${formatBdt(item.price)}</small>
                        </span>
                        <span class="qbco-item-price">${formatBdt(Number(item.price) * Number(item.quantity))}</span>
                    </div>
                `;
                })
                .join('');
        }

        function updateTotals() {
            const city = citySelect ? citySelect.value : 'Dhaka';
            const shipping = hasFreeShipping ? 0 : city === 'Dhaka' ? 60 : 120;
            const total = Math.max(0, subtotal - discountAmount + shipping);

            if (subtotalEl) subtotalEl.textContent = formatBdt(subtotal);

            if (discountRow && discountEl && couponLabel) {
                if (discountAmount > 0 && appliedCoupon) {
                    couponLabel.textContent = appliedCoupon;
                    discountEl.textContent = '-' + formatBdt(discountAmount);
                    discountRow.classList.remove('hidden');
                } else {
                    discountRow.classList.add('hidden');
                }
            }

            if (shippingEl) {
                if (shipping === 0) {
                    shippingEl.className = 'font-bold text-emerald-600 uppercase tracking-wider';
                    shippingEl.textContent = '🚚 FREE';
                } else {
                    shippingEl.className = 'font-bold text-stone-900';
                    shippingEl.textContent = formatBdt(shipping);
                }
            }

            if (totalEl) totalEl.textContent = formatBdt(total);
            return { shipping, total };
        }

        if (citySelect) {
            citySelect.addEventListener('change', () => {
                updateTotals();
                syncCheckoutGuestAndBizmation();
            });
        }

        // Real-Time Guest Phone -> Meta AddPaymentInfo + BizMation Failed/Incomplete Order Sync
        let submittingFinalOrder = false;
        let lastBizmationSig = null;
        let guestPhoneTracked = false;
        let syncDebounce = null;

        // Render, then check every bag item against the customer's active 6-hour product locks.
        // Re-checked with the phone number once entered, so the same customer is recognised on any device.
        const checkoutPhoneInput = document.getElementById('chk_guest_phone');
        let lastLockPhone = null;
        function refreshCheckoutLocks() {
            const phone = checkoutPhoneInput ? normalizeBdPhone11(checkoutPhoneInput.value) : null;
            lastLockPhone = phone || null;
            return fetchProductLocks(getCart().map((item) => item.id), phone).then(renderCheckoutItems);
        }

        renderCheckoutItems();
        startProductLockCountdowns();
        refreshCheckoutLocks();
        window.addEventListener('quicon:product-locks-changed', renderCheckoutItems);
        window.addEventListener('marvique:cart-updated', renderCheckoutItems);
        if (checkoutPhoneInput) {
            const onPhoneChange = () => {
                const phone = normalizeBdPhone11(checkoutPhoneInput.value);
                if (phone && phone !== lastLockPhone) refreshCheckoutLocks();
            };
            checkoutPhoneInput.addEventListener('blur', onPhoneChange);
            checkoutPhoneInput.addEventListener('input', () => {
                clearTimeout(checkoutPhoneInput._lockDebounce);
                checkoutPhoneInput._lockDebounce = setTimeout(onPhoneChange, 700);
            });
        }

        function syncCheckoutGuestAndBizmation() {
            const nameInput = document.getElementById('chk_guest_name');
            const phoneInput = document.getElementById('chk_guest_phone');
            const addressInput = document.getElementById('chk_guest_address');
            if (!phoneInput) return;

            const normalizedPhone = normalizeBdPhone11(phoneInput.value);
            if (!normalizedPhone) return;

            const city = citySelect ? citySelect.value : 'Dhaka';
            const { shipping } = updateTotals();
            const guest = {
                name: nameInput ? nameInput.value.trim() : '',
                phone: normalizedPhone,
                city: city,
                address: addressInput ? addressInput.value.trim() : '',
            };

            if (!guestPhoneTracked) {
                guestPhoneTracked = true;
                const summary = buildCartTrackingPayload(cart);
                const apiEventId = 'api_' + Date.now() + '_' + Math.floor(Math.random() * 1000);
                trackEvent(
                    'AddPaymentInfo',
                    apiEventId,
                    {
                        content_ids: summary.contentIds,
                        content_type: 'product',
                        contents: summary.contents,
                        value: summary.value,
                        currency: 'BDT',
                        num_items: summary.numItems,
                    },
                    {
                        customerData: guest,
                        dlEventName: 'add_shipping_info',
                        dlUserData: guest,
                        dlEcommerce: {
                            currency: 'BDT',
                            value: summary.value,
                            shipping_tier: city,
                            items: summary.dlItems,
                        },
                    }
                );
            }

            if (MKT.bizEnabled && MKT.bizFailedUrl && !submittingFinalOrder) {
                const sig = [normalizedPhone, guest.name, guest.city, guest.address, shipping].join('|');
                if (lastBizmationSig === sig) return;
                lastBizmationSig = sig;

                fetch(MKT.bizFailedUrl, {
                    method: 'POST',
                    keepalive: true,
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': CFG.csrfToken,
                        Accept: 'application/json',
                    },
                    body: JSON.stringify({
                        uid: MKT.bizUid,
                        name: guest.name,
                        phone: normalizedPhone,
                        city: guest.city,
                        address: guest.address,
                        shipping_charge: shipping,
                        items: cart.map((item) => ({
                            name: item.name,
                            price: Number(item.price),
                            quantity: Number(item.quantity),
                            attributes: item.attributes || {},
                        })),
                    }),
                }).catch(() => {});
            }
        }

        ['chk_guest_name', 'chk_guest_phone', 'chk_guest_address'].forEach((id) => {
            const el = document.getElementById(id);
            if (!el) return;
            el.addEventListener('blur', syncCheckoutGuestAndBizmation);
            el.addEventListener('input', () => {
                clearTimeout(syncDebounce);
                syncDebounce = setTimeout(syncCheckoutGuestAndBizmation, 600);
            });
        });

        // Coupon Apply
        if (applyCouponBtn && couponInput) {
            applyCouponBtn.addEventListener('click', () => {
                const code = couponInput.value.trim();
                if (!code) return;

                applyCouponBtn.disabled = true;
                fetch(CFG.couponApplyUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        Accept: 'application/json',
                        'X-CSRF-TOKEN': CFG.csrfToken,
                    },
                    body: JSON.stringify({ code: code, subtotal: subtotal }),
                })
                    .then((res) => res.json().then((data) => ({ ok: res.ok, data })))
                    .then(({ ok, data }) => {
                        if (ok && data.success) {
                            appliedCoupon = data.code;
                            discountAmount = Number(data.discount || 0);
                            if (couponMsg) {
                                couponMsg.className = 'text-[10px] font-bold mt-1.5 text-emerald-700';
                                couponMsg.textContent = data.message || 'Coupon applied!';
                            }
                        } else {
                            appliedCoupon = null;
                            discountAmount = 0;
                            if (couponMsg) {
                                couponMsg.className = 'text-[10px] font-bold mt-1.5 text-rose-600';
                                couponMsg.textContent = data.message || 'Invalid coupon code.';
                            }
                        }
                        updateTotals();
                    })
                    .catch(() => {
                        if (couponMsg) {
                            couponMsg.className = 'text-[10px] font-bold mt-1.5 text-rose-600';
                            couponMsg.textContent = 'Could not verify coupon right now.';
                        }
                    })
                    .finally(() => {
                        applyCouponBtn.disabled = false;
                    });
            });
        }

        // Order Submission to Laravel OrderController@store
        form.addEventListener('submit', (e) => {
            e.preventDefault();
            if (globalError) globalError.classList.add('hidden');

            const nameInput = document.getElementById('chk_guest_name');
            const phoneInput = document.getElementById('chk_guest_phone');
            const addressInput = document.getElementById('chk_guest_address');
            const notesInput = document.getElementById('chk_order_notes');
            const paymentInput = form.querySelector('input[name="payment_method"]:checked');

            const cleanPhone = normalizeBdPhone11(phoneInput.value) || phoneInput.value.replace(/\D/g, '');
            const checks = [
                { el: nameInput, errId: 'err-name', valid: nameInput.value.trim().length >= 2, msg: 'Full name is required.' },
                { el: phoneInput, errId: 'err-phone', valid: /^01[3-9]\d{8}$/.test(cleanPhone), msg: 'Please enter a valid 11-digit BD phone number (01XXXXXXXXX).' },
                { el: addressInput, errId: 'err-address', valid: addressInput.value.trim().length >= 5, msg: 'Complete delivery address is required.' },
            ];

            let firstInvalid = null;
            checks.forEach((c) => {
                const errEl = document.getElementById(c.errId);
                if (!c.valid) {
                    if (!firstInvalid) firstInvalid = c.el;
                    c.el.classList.add('border-rose-500', 'bg-rose-50/40');
                    c.el.classList.remove('border-stone-200');
                    if (errEl) {
                        errEl.textContent = c.msg;
                        errEl.classList.remove('hidden');
                    }
                } else {
                    c.el.classList.remove('border-rose-500', 'bg-rose-50/40');
                    c.el.classList.add('border-stone-200');
                    if (errEl) errEl.classList.add('hidden');
                }
            });

            if (firstInvalid) {
                const group = firstInvalid.closest('.checkout-field-group') || firstInvalid;
                group.scrollIntoView({ behavior: 'smooth', block: 'center' });
                setTimeout(() => firstInvalid.focus({ preventScroll: true }), 250);
                return;
            }

            if (!cart.length) {
                if (globalError) {
                    globalError.textContent = 'None of the items in your bag can be ordered right now. ' + PRODUCT_LOCK_MESSAGE;
                    globalError.classList.remove('hidden');
                }
                return;
            }

            submittingFinalOrder = true;
            const { shipping, total } = updateTotals();
            const cityVal = citySelect ? citySelect.value : 'Dhaka';
            const shippingMethod = cityVal === 'Dhaka' ? 'inside_dhaka' : 'outside_dhaka';
            const utm = getUtmParams();

            const payload = {
                customer_name: nameInput.value.trim(),
                customer_phone: cleanPhone,
                customer_address: addressInput.value.trim(),
                order_notes: notesInput ? notesInput.value.trim() : null,
                shipping_method: shippingMethod,
                shipping_cost: shipping,
                payment_method: paymentInput ? paymentInput.value : 'cod',
                subtotal: subtotal,
                tax: 0,
                total: total,
                coupon_code: appliedCoupon,
                utm_source: utm.utm_source || null,
                utm_medium: utm.utm_medium || null,
                utm_campaign: utm.utm_campaign || null,
                utm_content: utm.utm_content || null,
                items: cart.map((item) => ({
                    product_id: Number(item.id) || null,
                    product_name: item.name,
                    product_image: item.image || null,
                    price: Number(item.price),
                    original_price: Number(item.originalPrice || item.price),
                    quantity: Number(item.quantity),
                    variants: item.attributes && Object.keys(item.attributes).length ? item.attributes : null,
                })),
            };

            const originalBtnText = submitBtn ? submitBtn.textContent : 'Confirm Order (COD)';
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.textContent = 'Placing Order...';
            }

            fetch(CFG.orderStoreUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': CFG.csrfToken,
                },
                body: JSON.stringify(payload),
            })
                .then((res) => res.json().then((data) => ({ ok: res.ok, data })))
                .then(({ ok, data }) => {
                    if (ok && data.success) {
                        // Keep only the items that were held back by a 6-hour lock
                        saveCart(getCart().filter((item) => getProductLock(item.id)));
                        window.location.href = data.redirect;
                    } else {
                        submittingFinalOrder = false;
                        if (data.code === 'products_locked') {
                            applyProductLocks(data.restricted_items);
                            renderCheckoutItems();
                            if (globalError) {
                                globalError.textContent =
                                    data.message + (cart.length ? ' It has been removed from this order — please confirm again for the remaining items.' : '');
                                globalError.classList.remove('hidden');
                                globalError.scrollIntoView({ behavior: 'smooth', block: 'center' });
                            }
                            return;
                        }
                        const errMsg =
                            data.message ||
                            (data.errors ? Object.values(data.errors).flat()[0] : 'Failed to place order. Please check your details.');
                        if (globalError) {
                            globalError.textContent = errMsg;
                            globalError.classList.remove('hidden');
                            globalError.scrollIntoView({ behavior: 'smooth', block: 'center' });
                        }
                        if (submitBtn) {
                            submitBtn.disabled = false;
                            submitBtn.textContent = originalBtnText;
                        }
                    }
                })
                .catch(() => {
                    if (globalError) {
                        globalError.textContent = 'Network error while placing your order. Please try again.';
                        globalError.classList.remove('hidden');
                    }
                    if (submitBtn) {
                        submitBtn.disabled = false;
                        submitBtn.textContent = originalBtnText;
                    }
                });
        });
    }

    // ------------------------------------------
    // Home "Most Loved Pairs" shoe shelf slider
    // Arrows, gentle auto-play (pauses on hover/touch), loops back to start, re-syncs after tab filters.
    // ------------------------------------------
    function initMostLovedShelf() {
        const shelf = document.querySelector('[data-mlp-shelf]');
        if (!shelf) {
            return;
        }

        const track = shelf.querySelector('[data-mlp-track]');
        const prevBtn = shelf.querySelector('[data-mlp-prev]');
        const nextBtn = shelf.querySelector('[data-mlp-next]');
        let autoTimer = null;
        let paused = false;
        const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

        const step = () => {
            const item = track.querySelector('.mlp-item:not(.hidden)');
            const cs = getComputedStyle(track);
            const gap = parseFloat(cs.columnGap) || 0;
            const itemWidth = item ? item.getBoundingClientRect().width + gap : 240;
            // Visible width excludes the side padding; the last visible item needs no trailing gap
            const usable = track.clientWidth - (parseFloat(cs.paddingLeft) || 0) - (parseFloat(cs.paddingRight) || 0) + gap;
            return Math.max(itemWidth, Math.floor(usable / itemWidth) * itemWidth);
        };

        const atEnd = () => track.scrollLeft + track.clientWidth >= track.scrollWidth - 4;

        const updateArrows = () => {
            const scrollable = track.scrollWidth > track.clientWidth + 4;
            prevBtn.disabled = !scrollable;
            nextBtn.disabled = !scrollable;
        };

        const goNext = () => {
            if (atEnd()) {
                track.scrollTo({ left: 0, behavior: 'smooth' });
            } else {
                track.scrollBy({ left: step(), behavior: 'smooth' });
            }
        };

        const goPrev = () => {
            if (track.scrollLeft <= 4) {
                track.scrollTo({ left: track.scrollWidth, behavior: 'smooth' });
            } else {
                track.scrollBy({ left: -step(), behavior: 'smooth' });
            }
        };

        const startAuto = () => {
            clearInterval(autoTimer);
            autoTimer = setInterval(() => {
                if (!paused && !reduceMotion.matches && !document.hidden && track.scrollWidth > track.clientWidth + 4) {
                    goNext();
                }
            }, 3800);
        };

        prevBtn.addEventListener('click', () => { goPrev(); startAuto(); });
        nextBtn.addEventListener('click', () => { goNext(); startAuto(); });
        track.addEventListener('scroll', updateArrows, { passive: true });
        window.addEventListener('resize', updateArrows);

        shelf.addEventListener('mouseenter', () => { paused = true; });
        shelf.addEventListener('mouseleave', () => { paused = shelf.contains(document.activeElement); });
        shelf.addEventListener('focusin', () => { paused = true; });
        shelf.addEventListener('focusout', (event) => {
            if (!shelf.contains(event.relatedTarget)) {
                paused = false;
            }
        });
        shelf.addEventListener('touchstart', () => { paused = true; }, { passive: true });
        shelf.addEventListener('touchend', () => { setTimeout(() => { paused = false; }, 4000); }, { passive: true });

        document.querySelectorAll('[data-home-tab]').forEach((btn) => {
            btn.addEventListener('click', () => {
                track.scrollTo({ left: 0, behavior: 'auto' });
                requestAnimationFrame(updateArrows);
            });
        });

        updateArrows();
        startAuto();

        shelf.classList.add('mlp-js');
        initShoeCutouts(shelf);
    }

    // ------------------------------------------
    // Shoe cut-outs: remove a plain studio background from product photos in the browser,
    // then crop tight to the shoe so it rests on its display box. Busy backgrounds,
    // cross-origin images and any failure fall back to the original photo (.is-raw).
    // ------------------------------------------
    const CUTOUT_MAX_SIDE = 640;
    const CUTOUT_TIMEOUT_MS = 8000;

    function isSameOriginUrl(url) {
        try {
            const parsed = new URL(url, window.location.href);
            return parsed.protocol === 'data:' || parsed.protocol === 'blob:' || parsed.origin === window.location.origin;
        } catch (e) {
            return false;
        }
    }

    function channelMedian(values) {
        const sorted = Array.from(values).sort((a, b) => a - b);
        return sorted[Math.floor(sorted.length / 2)] || 0;
    }

    /**
     * Returns a canvas holding the cut-out shoe (transparent background, cropped to the shoe),
     * or null when the photo background is not plain enough to remove safely.
     */
    function cutoutShoe(img) {
        const naturalW = img.naturalWidth;
        const naturalH = img.naturalHeight;
        if (!naturalW || !naturalH) {
            return null;
        }

        const scale = Math.min(1, CUTOUT_MAX_SIDE / Math.max(naturalW, naturalH));
        const w = Math.max(1, Math.round(naturalW * scale));
        const h = Math.max(1, Math.round(naturalH * scale));
        if (w < 8 || h < 8) {
            return null;
        }

        const canvas = document.createElement('canvas');
        canvas.width = w;
        canvas.height = h;
        const ctx = canvas.getContext('2d', { willReadFrequently: true });
        if (!ctx) {
            return null;
        }
        ctx.drawImage(img, 0, 0, w, h);

        let imageData;
        try {
            imageData = ctx.getImageData(0, 0, w, h);
        } catch (e) {
            return null; // tainted canvas
        }
        const data = imageData.data;
        const total = w * h;

        // Border pixel indexes (each pixel once)
        const borderIdx = [];
        for (let x = 0; x < w; x++) {
            borderIdx.push(x, (h - 1) * w + x);
        }
        for (let y = 1; y < h - 1; y++) {
            borderIdx.push(y * w, y * w + (w - 1));
        }

        // Already transparent around the edges (e.g. PNG cut-out): just crop it
        let transparentBorder = 0;
        for (const p of borderIdx) {
            if (data[p * 4 + 3] < 16) {
                transparentBorder++;
            }
        }
        const alreadyCutout = transparentBorder / borderIdx.length > 0.5;

        if (!alreadyCutout) {
            // Background colour = per-channel median of the border
            const rs = new Uint8Array(borderIdx.length);
            const gs = new Uint8Array(borderIdx.length);
            const bs = new Uint8Array(borderIdx.length);
            borderIdx.forEach((p, i) => {
                rs[i] = data[p * 4];
                gs[i] = data[p * 4 + 1];
                bs[i] = data[p * 4 + 2];
            });
            const bgR = channelMedian(rs);
            const bgG = channelMedian(gs);
            const bgB = channelMedian(bs);

            const distSq = (p) => {
                const o = p * 4;
                const dr = data[o] - bgR;
                const dg = data[o + 1] - bgG;
                const db = data[o + 2] - bgB;
                return dr * dr + dg * dg + db * db;
            };

            // Plain background check: most of the border must match the background colour
            let matching = 0;
            let spreadSum = 0;
            for (const p of borderIdx) {
                const d = Math.sqrt(distSq(p));
                if (d < 30) {
                    matching++;
                    spreadSum += d;
                }
            }
            if (matching / borderIdx.length < 0.6) {
                return null; // busy / textured background
            }

            const spread = matching ? spreadSum / matching : 0;
            // Tight tolerance on uniform backgrounds so near-white shoe parts (soles, white leather) survive
            const tol = Math.min(48, Math.max(14, spread * 3 + 12));
            const tolSq = tol * tol;
            // Never step across a sharp local edge, even if the next pixel is close to the background colour
            const stepSq = 20 * 20;
            const pixelStepSq = (a, b) => {
                const oa = a * 4;
                const ob = b * 4;
                const dr = data[oa] - data[ob];
                const dg = data[oa + 1] - data[ob + 1];
                const db = data[oa + 2] - data[ob + 2];
                return dr * dr + dg * dg + db * db;
            };

            // Flood fill the background from the border
            const isBg = new Uint8Array(total);
            const queue = new Int32Array(total);
            let head = 0;
            let tail = 0;
            for (const p of borderIdx) {
                if (!isBg[p] && distSq(p) < tolSq) {
                    isBg[p] = 1;
                    queue[tail++] = p;
                }
            }
            while (head < tail) {
                const p = queue[head++];
                const x = p % w;
                const neighbours = [
                    x > 0 ? p - 1 : -1,
                    x < w - 1 ? p + 1 : -1,
                    p >= w ? p - w : -1,
                    p < total - w ? p + w : -1,
                ];
                for (const n of neighbours) {
                    if (n >= 0 && !isBg[n] && distSq(n) < tolSq && pixelStepSq(p, n) < stepSq) {
                        isBg[n] = 1;
                        queue[tail++] = n;
                    }
                }
            }

            // Enclosed background pockets (e.g. under the arch, between sole and heel) are not
            // reachable from the border. Clear sizeable pockets that closely match the background
            // colour; small specks are left alone so light shoe details are not punched out.
            const pocketTolSq = (tol * 0.8) * (tol * 0.8);
            const minPocket = Math.max(24, Math.round(total * 0.0015));
            const pocketMark = new Uint8Array(total);
            const pocket = new Int32Array(total);
            for (let start = 0; start < total; start++) {
                if (isBg[start] || pocketMark[start] || distSq(start) >= pocketTolSq) {
                    continue;
                }
                let pHead = 0;
                let pTail = 0;
                pocketMark[start] = 1;
                pocket[pTail++] = start;
                while (pHead < pTail) {
                    const p = pocket[pHead++];
                    const x = p % w;
                    const neighbours = [
                        x > 0 ? p - 1 : -1,
                        x < w - 1 ? p + 1 : -1,
                        p >= w ? p - w : -1,
                        p < total - w ? p + w : -1,
                    ];
                    for (const n of neighbours) {
                        if (n >= 0 && !isBg[n] && !pocketMark[n] && distSq(n) < pocketTolSq && pixelStepSq(p, n) < stepSq) {
                            pocketMark[n] = 1;
                            pocket[pTail++] = n;
                        }
                    }
                }
                if (pTail >= minPocket) {
                    for (let i = 0; i < pTail; i++) {
                        isBg[pocket[i]] = 1;
                    }
                }
            }

            // Apply alpha: background transparent. Boundary pixels sit just ABOVE the tolerance,
            // so fade them over a band above it and remove the background colour they were
            // blended with (un-premultiply) so no light halo of the old backdrop remains.
            const band = tol * 1.5;
            for (let p = 0; p < total; p++) {
                const o = p * 4;
                if (isBg[p]) {
                    data[o + 3] = 0;
                    continue;
                }
                const x = p % w;
                const touchesBg = (x > 0 && isBg[p - 1]) || (x < w - 1 && isBg[p + 1])
                    || (p >= w && isBg[p - w]) || (p < total - w && isBg[p + w]);
                if (!touchesBg) {
                    continue;
                }
                const d = Math.sqrt(distSq(p));
                const a = Math.max(0.15, Math.min(1, (d - tol) / band));
                if (a < 1) {
                    data[o] = Math.max(0, Math.min(255, Math.round((data[o] - bgR * (1 - a)) / a)));
                    data[o + 1] = Math.max(0, Math.min(255, Math.round((data[o + 1] - bgG * (1 - a)) / a)));
                    data[o + 2] = Math.max(0, Math.min(255, Math.round((data[o + 2] - bgB * (1 - a)) / a)));
                }
                data[o + 3] = Math.round(data[o + 3] * a);
            }
            // A clean product shot does not run off the frame. If what is left still touches the
            // photo edges (a hand holding the shoe, an arm, a table), the cut-out would carry that
            // object along, so show the original photo instead.
            let opaqueBorder = 0;
            for (const p of borderIdx) {
                if (data[p * 4 + 3] > 24) {
                    opaqueBorder++;
                }
            }
            if (opaqueBorder / borderIdx.length > 0.03) {
                return null;
            }

            ctx.putImageData(imageData, 0, 0);
        }

        // Crop tight to the visible shoe
        let minX = w;
        let minY = h;
        let maxX = -1;
        let maxY = -1;
        for (let y = 0; y < h; y++) {
            for (let x = 0; x < w; x++) {
                if (data[(y * w + x) * 4 + 3] > 24) {
                    if (x < minX) { minX = x; }
                    if (x > maxX) { maxX = x; }
                    if (y < minY) { minY = y; }
                    if (y > maxY) { maxY = y; }
                }
            }
        }
        if (maxX < 0) {
            return null;
        }
        const cropW = maxX - minX + 1;
        const cropH = maxY - minY + 1;
        const coverage = (cropW * cropH) / total;
        if (coverage < 0.03 || (!alreadyCutout && coverage > 0.985)) {
            return null; // nothing found, or nothing was removed
        }

        // Solidity guard: if the fill ate through the shoe (e.g. a white sneaker on white),
        // only fragments remain; show the original photo instead of a hollow shoe.
        if (!alreadyCutout) {
            let opaque = 0;
            for (let y = minY; y <= maxY; y++) {
                for (let x = minX; x <= maxX; x++) {
                    if (data[(y * w + x) * 4 + 3] > 24) {
                        opaque++;
                    }
                }
            }
            if (opaque / (cropW * cropH) < 0.18) {
                return null;
            }
        }

        const out = document.createElement('canvas');
        out.width = cropW;
        out.height = cropH;
        out.getContext('2d').drawImage(canvas, minX, minY, cropW, cropH, 0, 0, cropW, cropH);
        return out;
    }

    function initShoeCutouts(root) {
        const runWhenIdle = window.requestIdleCallback
            ? (fn) => window.requestIdleCallback(fn, { timeout: 1200 })
            : (fn) => setTimeout(fn, 30);

        root.querySelectorAll('img[data-mlp-cutout]').forEach((img) => {
            let settled = false;
            const finish = (ok) => {
                if (settled) {
                    return;
                }
                settled = true;
                img.classList.add(ok ? 'is-cutout' : 'is-raw');
            };

            const process = () => {
                if (settled || img.dataset.mlpState) {
                    return;
                }
                img.dataset.mlpState = 'working';

                // Never leave a loaded shoe invisible (timer starts once the photo has loaded,
                // so lazily-loaded shoes further along the shelf are not given up on early)
                setTimeout(() => finish(false), CUTOUT_TIMEOUT_MS);

                if (!isSameOriginUrl(img.currentSrc || img.src)) {
                    finish(false);
                    return;
                }

                runWhenIdle(() => {
                    let cut = null;
                    try {
                        cut = cutoutShoe(img);
                    } catch (e) {
                        cut = null;
                    }
                    if (!cut) {
                        finish(false);
                        return;
                    }
                    cut.toBlob((blob) => {
                        if (!blob || settled) {
                            finish(false);
                            return;
                        }
                        const url = URL.createObjectURL(blob);
                        img.removeAttribute('srcset');
                        img.addEventListener('load', () => finish(true), { once: true });
                        img.addEventListener('error', () => {
                            URL.revokeObjectURL(url);
                            finish(false);
                        }, { once: true });
                        img.src = url;
                    }, 'image/png');
                });
            };

            if (img.complete) {
                if (img.naturalWidth) {
                    process();
                } else {
                    finish(false); // already failed before this ran: show it raw, never invisible
                }
            } else {
                img.addEventListener('load', process, { once: true });
                img.addEventListener('error', () => finish(false), { once: true });
            }
        });
    }

    // ------------------------------------------
    // Home "QuiconBD Standard": reveal on scroll (content stays visible without JS)
    // ------------------------------------------
    function initStandardReveal() {
        const section = document.querySelector('[data-qbs-reveal]');
        if (!section || !('IntersectionObserver' in window)
            || window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            return;
        }

        section.classList.add('qbs-anim');
        const observer = new IntersectionObserver((entries) => {
            if (entries.some((entry) => entry.isIntersecting)) {
                section.classList.add('is-visible');
                observer.disconnect();
            }
        }, { threshold: 0.12 });
        observer.observe(section);
    }

    document.addEventListener('DOMContentLoaded', () => {
        initStandardReveal();
        captureUtmParams();
        updateCartBadges();
        initPageMarketingTracking();
        initNavbar();
        initMiniCartDropdown();
        initHomePage();
        initMostLovedShelf();
        initCatalogFilters();
        initProductDetails();
        initCartPage();
        initCheckoutPage();
    });
})();

// Videos load only when they come near the screen, after the page itself has loaded.
(function () {
    const start = (video) => {
        video.src = video.dataset.src;
        video.removeAttribute('data-src');
        video.play().catch(() => {});
    };
    const watch = () => {
        const videos = document.querySelectorAll('video[data-lazy-video][data-src]');
        if (!('IntersectionObserver' in window)) {
            videos.forEach(start);
            return;
        }
        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    observer.unobserve(entry.target);
                    start(entry.target);
                }
            });
        }, { rootMargin: '150px' });
        videos.forEach((video) => observer.observe(video));
    };
    if (document.readyState === 'complete') {
        watch();
    } else {
        window.addEventListener('load', watch, { once: true });
    }
})();
