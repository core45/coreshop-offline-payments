<?php

declare(strict_types=1);

/*
|--------------------------------------------------------------------------
| Offline Payment Methods
|--------------------------------------------------------------------------
|
| Defaults for the six methods this package registers. Host entries in
| config/payment-methods.php override these per key, so disabling one takes a
| single `active => false` and does not require restating the class.
|
| Paczkomat note: only the payment-method class lives here. The InPost locker
| model, picker, points sync and handler are in core45/coreshop-inpost. Payment
| id 10 is not forced: the host's payment rules offer it for locker orders.
|
*/

return [

    'cash_on_delivery' => [
        'active' => env('OFFLINE_COD_ENABLED', true),
        'show_on_frontend' => env('OFFLINE_COD_ENABLED', true),
        'pos' => false,
    ],

    'bank_transfer' => [
        'active' => env('OFFLINE_BANK_TRANSFER_ENABLED', true),
        'show_on_frontend' => env('OFFLINE_BANK_TRANSFER_ENABLED', true),
        'pos' => false,
    ],

    'leasing' => [
        'active' => env('OFFLINE_LEASING_ENABLED', false),
        'show_on_frontend' => true,
        'pos' => false,
    ],

    'cash' => [
        'active' => env('OFFLINE_CASH_ENABLED', false),
        'show_on_frontend' => false,
        'pos' => true,
    ],

    'credit_card' => [
        'active' => env('OFFLINE_CARD_TERMINAL_ENABLED', false),
        'show_on_frontend' => false,
        'pos' => true,
    ],

    'paczkomat' => [
        'active' => env('OFFLINE_PACZKOMAT_ENABLED', true),
        'show_on_frontend' => env('OFFLINE_PACZKOMAT_ENABLED', true),
        'pos' => false,
    ],

];
