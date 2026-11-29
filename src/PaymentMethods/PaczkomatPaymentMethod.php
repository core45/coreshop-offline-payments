<?php

declare(strict_types=1);

namespace Core45\OfflinePayments\PaymentMethods;

use App\Models\Order;
use Core45\Payments\AbstractPaymentMethod;
use Core45\Payments\Contracts\ProcessablePaymentMethodInterface;
use Core45\Payments\Enums\PaymentMethodId;
use Illuminate\Http\RedirectResponse;

/**
 * Paczkomat payment method.
 *
 * Pay at the parcel locker (BLIK or card, InPost Paczkomaty). An ordinary selectable
 * pay-on-delivery method: whether it is offered is decided by the host's payment rules
 * (config coreshop-shipping.payment_rules), not by this class. It does not force locker
 * selection; the delivery-point choice belongs to the shipping step.
 */
final class PaczkomatPaymentMethod extends AbstractPaymentMethod implements ProcessablePaymentMethodInterface
{
    public function getId(): int
    {
        return PaymentMethodId::Paczkomat->value;
    }

    public function getName(): string
    {
        return __('Paczkomat');
    }

    public function getRemarks(): string
    {
        return __('Pay at the parcel locker (BLIK or card).');
    }

    public function isOnline(): bool
    {
        return false;
    }

    public function requiresExternalRedirect(): bool
    {
        return false;
    }

    public function isSpecial(): bool
    {
        return true;
    }

    public function processPayment(Order $order): RedirectResponse
    {
        $this->storeOrderSessionId($order);

        return new RedirectResponse(route('front.checkout.payment.success'));
    }
}
