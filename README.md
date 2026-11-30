# core45/coreshop-offline-payments

The six payment methods that take no money online, for Coreshop.

| ID | Method | Notes |
|---|---|---|
| 2 | Cash on delivery | |
| 3 | Bank transfer | `isBankTransfer()` is true; the host's checkout is expected to render its bank details |
| 4 | Leasing | |
| 7 | Cash | POS only |
| 8 | Card terminal | POS only |
| 10 | Paczkomat | Pay at the parcel locker; an ordinary pay-on-delivery method offered by the host's config payment rules |

Each one stores the order session id and redirects to the checkout success page.
There are no controllers, no routes and no webhooks — which is exactly why this is
the package that proves the template end to end.

## Paczkomat scope

Only the **payment method** lives here. The InPost locker model, picker, points sync and
shipping handler live in `core45/coreshop-inpost`. Payment id 10 is an ordinary
pay-on-delivery method: nothing forces it. A host payment-rules service offers it for a locker
order when `config/coreshop-shipping.php` `payment_rules.on_delivery_by_handler` maps the
`inpost_locker` handler to 10 and the total is within the handler's COD limit. The host must
tolerate the method being absent, because `$registry->get()` returns null when this package
is not installed.

## Configuration

`config/offline-payments.php` supplies the defaults. Host entries in
`config/payment-methods.php` override them per key, so switching one off is a single
`active => false` and needs no `class`.

Environment flags: `OFFLINE_COD_ENABLED`, `OFFLINE_BANK_TRANSFER_ENABLED`,
`OFFLINE_LEASING_ENABLED`, `OFFLINE_CASH_ENABLED`, `OFFLINE_CARD_TERMINAL_ENABLED`,
`OFFLINE_PACZKOMAT_ENABLED`.

## Installation

```bash
composer require core45/coreshop-offline-payments
php artisan vendor:publish --tag=offline-payments-config   # only to override defaults
php artisan shield:generate                                # this package ships no Filament resources of its own, but re-run it after any permission change
php artisan filament:optimize-clear                        # if this environment caches panel components
```

Depends on `core45/coreshop-payments-core`.

None of these six methods take money online, so there is no merchant panel to sign up
for, no gateway account to create, and no webhook to wire up.

No `loadTranslationsFrom()` either: the six display names stay on the plain `__()`
keys they've always used and resolve against the host's `lang/<locale>.json`
(see the comment at the end of `OfflinePaymentsServiceProvider::boot()`).

```dotenv
OFFLINE_COD_ENABLED=true
OFFLINE_BANK_TRANSFER_ENABLED=true
OFFLINE_LEASING_ENABLED=false
OFFLINE_CASH_ENABLED=false
OFFLINE_CARD_TERMINAL_ENABLED=false
OFFLINE_PACZKOMAT_ENABLED=true
```

Two methods need something extra before they're actually usable:

- **Bank transfer** — this package ships no bank details. Host duty: the checkout success
  and order views must show the shop's account data when `isBankTransfer()` is true, and the
  operator must have entered it (name, account number, IBAN, BIC). Where that data is
  stored is the host's choice; check its own docs for the settings screen and any config
  cache delay before a saved change reaches checkout.
- **Paczkomat** — this package only registers the payment method. The locker locator and
  handler are in `core45/coreshop-inpost` (see "Paczkomat scope" above) and must be
  installed separately.

### Verifying the install

- `php artisan config:show offline-payments` — confirms the six keys and their
  `active` / `show_on_frontend` / `pos` values.
- `php artisan tinker --execute 'dump(app(Core45\Payments\PaymentMethodRegistry::class)->toArrayAll());'` —
  confirms all six method IDs (2, 3, 4, 7, 8, 10) resolve to a registered class, with
  their `name`, `active` and `show_on_frontend` state.
- The registry behaviour is covered by the host's test suite (see the payments-core
  `tests/README.md`); this package has no tests of its own.

## License

BSD-2-Clause. See `LICENSE`.
