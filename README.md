# core45/coreshop-offline-payments

The six payment methods that take no money online, for Coreshop.

| ID | Method | Notes |
|---|---|---|
| 2 | Cash on delivery | |
| 3 | Bank transfer | `isBankTransfer()` is true; checkout renders the shop's bank details |
| 4 | Leasing | |
| 7 | Cash | POS only |
| 8 | Card terminal | POS only |
| 10 | Paczkomat | `isSpecial()` is true; checkout shows delivery-point selection |

Each one stores the order session id and redirects to the checkout success page.
There are no controllers, no routes and no webhooks — which is exactly why this is
the package that proves the template end to end.

## Paczkomat scope

Only the **payment method** lives here. The InPost locker locator —
`PaczkomatPoint`, `PaczkomatDeliveryPointSearch`, `ImportPaczkomatPoints` — stays in
the host and is its own candidate module. The host's checkout branches on
`PaymentMethodId::Paczkomat` to show the delivery-point selector; that branch must
tolerate the method being absent, because `$registry->get()` returns null when this
package is not installed.

## Configuration

`config/offline-payments.php` supplies the defaults. Host entries in
`config/payment-methods.php` override them per key, so switching one off is a single
`active => false` and needs no `class`.

Environment flags: `OFFLINE_COD_ENABLED`, `OFFLINE_BANK_TRANSFER_ENABLED`,
`OFFLINE_LEASING_ENABLED`, `OFFLINE_CASH_ENABLED`, `OFFLINE_CARD_TERMINAL_ENABLED`,
`OFFLINE_PACZKOMAT_ENABLED`.

## License

BSD-2-Clause. See `LICENSE`.
