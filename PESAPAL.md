# RoyalTech checkout with Pesapal API 3.0

The integration uses Laravel’s HTTP client. No Composer payment package or facade is required. Payment initiation is disabled until the merchant settings are present.

## Deployment

1. Set `APP_URL` to the public HTTPS origin for this installation. Set `APP_DEBUG=false` on production. Use a separate test environment with `PESAPAL_ENVIRONMENT=sandbox` and its own credentials first.
2. Set `PESAPAL_CONSUMER_KEY` and `PESAPAL_CONSUMER_SECRET` in the server environment. Keep secrets out of Git and logs.
3. Run `php artisan config:clear`. If a GET notification endpoint is already registered for this environment and domain, use its ID. Otherwise run `php artisan pesapal:register-ipn` once. Check the printed URL before confirming. Set `PESAPAL_IPN_ID` to the resulting ID.
4. Run `php artisan config:cache`, `php artisan route:clear` and `php artisan view:clear`. Reload any long-running workers. Ensure the web server forwards the original HTTPS scheme and host.
5. Verify a sandbox checkout and compare the currency, shipping, total, order reference and provider status. Use `PESAPAL_ENVIRONMENT=live` only with the live merchant key, secret and live GET IPN ID. Rebuild the configuration cache after changes.

The production GET notification endpoint is `https://royaltech.co.ke/webhooks/paymentconfirmation`. The customer return endpoint is `https://royaltech.co.ke/webhooks/donepayment`. Both must be reachable without login. Both verify transactions with Pesapal before recording confirmation.

## Checkout session locks

On a single server, the default `SESSION_BLOCK_STORE=file` uses `storage/framework/cache/data`, which must be writable by PHP. This keeps duplicate checkout submissions serialized without requiring a MySQL `cache_locks` table. Leave `CACHE_STORE` and `SESSION_DRIVER` unchanged. For multiple application servers, configure a shared lock store such as `SESSION_BLOCK_STORE=redis` on every server. Rebuild configuration with `php artisan config:cache` after deploying.

## Existing data

This repository expects the existing RoyalTech commerce tables. Check that `payments.transactionid` and `payments.trackingid` can store UUIDs and that status fields support pending, confirmed, failed and reversed states. The standard Laravel migrations alone do not create the commerce schema. Review pending orders created before the fix against merchant records before fulfilling or deleting any. The old handler created orders before attempting payment.

## Local tests

Run `vendor/bin/phpunit --filter=PesapalCheckoutTest`. The tests fake HTTP and mail and use in-memory SQLite. No merchant credentials are needed.

[Submit order](https://developer.pesapal.com/api/submit-order/) · [Notifications](https://developer.pesapal.com/guides/ipn/) · [Transaction status](https://developer.pesapal.com/api/transaction-status/)
