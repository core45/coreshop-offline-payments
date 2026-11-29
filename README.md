# core45/coreshop-offline-payments

The six payment methods that take no money online, for Coreshop.

| ID | Method | Notes |
|---|---|---|
| 2 | Cash on delivery | |
| 3 | Bank transfer | `isBankTransfer()` is true; checkout renders the shop's bank details |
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
pay-on-delivery method: nothing forces it. The host's `PaymentRules` offers it for a locker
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
(`src/OfflinePaymentsServiceProvider.php:66-69`).

```dotenv
OFFLINE_COD_ENABLED=true
OFFLINE_BANK_TRANSFER_ENABLED=true
OFFLINE_LEASING_ENABLED=false
OFFLINE_CASH_ENABLED=false
OFFLINE_CARD_TERMINAL_ENABLED=false
OFFLINE_PACZKOMAT_ENABLED=true
```

Two methods need something extra before they're actually usable:

- **Bank transfer** — checkout renders `config('system-settings.company-bank-name')`,
  `company-bank-no`, `company-bank-iban` and `company-bank-bic`
  (`resources/views/front/checkout/success.blade.php`). None of that comes from this
  package. The chain: an operator edits the admin panel's Manage Settings → "Bank
  Details" group (`app/Filament/Pages/ManageSettings.php`), which writes `SystemSetting`
  rows in the `system_settings` table; the separate `core45/system-settings-db` package
  loads every row into `config('system-settings.*')` on each request, cached for
  `config('system-settings-db.cache-ttl')` seconds (default 60) —
  `vendor/core45/system-settings-db/src/SystemSettingsDBServiceProvider.php:16-34`. So
  an operator must fill in at least the bank name, IBAN and BIC in that panel, and a
  saved change can take up to a minute to reach checkout. `company-bank-no` is read by
  the checkout and order views but is not part of the "Bank Details" settings group and
  has no seeded value — unconfirmed whether anything currently sets it.
- **Paczkomat** — this package only registers the payment method. The locker locator and
  handler are in `core45/coreshop-inpost` (see "Paczkomat scope" above) and must be
  installed separately.

### Verifying the install

- `php artisan config:show offline-payments` — confirms the six keys and their
  `active` / `show_on_frontend` / `pos` values.
- `php artisan tinker --execute 'dump(app(Core45\Payments\PaymentMethodRegistry::class)->toArrayAll());'` —
  confirms all six method IDs (2, 3, 4, 7, 8, 10) resolve to a registered class, with
  their `name`, `active` and `show_on_frontend` state.
- `php artisan test --compact tests/Feature/PaymentMethodRegistryTest.php` — exercises
  registration, the online/offline split, `isBankTransfer()` and `isSpecial()`.

## License

BSD-2-Clause. See `LICENSE`.
