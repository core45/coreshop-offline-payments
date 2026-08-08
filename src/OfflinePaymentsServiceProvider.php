<?php

declare(strict_types=1);

namespace Core45\OfflinePayments;

use Core45\OfflinePayments\PaymentMethods\BankTransferPaymentMethod;
use Core45\OfflinePayments\PaymentMethods\CashOnDeliveryPaymentMethod;
use Core45\OfflinePayments\PaymentMethods\CashPaymentMethod;
use Core45\OfflinePayments\PaymentMethods\CreditCardPaymentMethod;
use Core45\OfflinePayments\PaymentMethods\LeasingPaymentMethod;
use Core45\OfflinePayments\PaymentMethods\PaczkomatPaymentMethod;
use Core45\Payments\Enums\PaymentMethodId;
use Core45\Payments\PaymentMethodRegistry;
use Illuminate\Support\ServiceProvider;

final class OfflinePaymentsServiceProvider extends ServiceProvider
{
    /**
     * @var array<class-string, array{id: PaymentMethodId, config: string}>
     */
    private const METHODS = [
        CashOnDeliveryPaymentMethod::class => ['id' => PaymentMethodId::CashOnDelivery, 'config' => 'cash_on_delivery'],
        BankTransferPaymentMethod::class => ['id' => PaymentMethodId::BankTransfer, 'config' => 'bank_transfer'],
        LeasingPaymentMethod::class => ['id' => PaymentMethodId::Leasing, 'config' => 'leasing'],
        CashPaymentMethod::class => ['id' => PaymentMethodId::Cash, 'config' => 'cash'],
        CreditCardPaymentMethod::class => ['id' => PaymentMethodId::CreditCard, 'config' => 'credit_card'],
        PaczkomatPaymentMethod::class => ['id' => PaymentMethodId::Paczkomat, 'config' => 'paczkomat'],
    ];

    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/offline-payments.php', 'offline-payments');
    }

    public function boot(): void
    {
        // extend() MUST run in boot(), not register().
        //
        // The registry singleton is bound by PaymentsCoreServiceProvider::register(),
        // and Laravel loads discovered providers in alphabetical order by class name:
        // Core45\OfflinePayments sorts before Core45\Payments. Resolving the registry
        // from register() would therefore build a throwaway instance that is later
        // replaced by the real singleton, and every method registered here would
        // silently vanish from checkout — no error, just an empty payment list.
        //
        // Laravel runs every provider's register() before any boot(), so by this point
        // the binding always exists, whatever the package is called. extend() also
        // resets the registry's initialisation flag, so arriving late costs nothing.
        $registry = $this->app->make(PaymentMethodRegistry::class);

        foreach (self::METHODS as $class => $method) {
            $settings = config('offline-payments.'.$method['config'], []);

            $registry->extend($method['id']->value, $class, [
                'active' => (bool) ($settings['active'] ?? false),
                'show_on_frontend' => (bool) ($settings['show_on_frontend'] ?? false),
                'pos' => (bool) ($settings['pos'] ?? false),
            ]);
        }

        $this->publishes([
            __DIR__.'/../config/offline-payments.php' => config_path('offline-payments.php'),
        ], 'offline-payments-config');

        // No loadTranslationsFrom(): these six methods keep the plain __() keys they
        // have always used, which resolve against the host's lang/<locale>.json. Moving
        // them behind an `offline-payments::` namespace would change every display name
        // in checkout for no benefit.
    }
}
