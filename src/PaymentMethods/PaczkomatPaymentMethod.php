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
 * Polish parcel locker delivery service (InPost Paczkomaty).
 * This is a "special" payment method that changes the checkout flow
 * to show delivery point selection instead of the standard address form.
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
        return __('Pay with Paczkomat.');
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
