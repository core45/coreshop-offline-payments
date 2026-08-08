<?php

declare(strict_types=1);

namespace Core45\OfflinePayments\PaymentMethods;

use App\Models\Order;
use Core45\Payments\AbstractPaymentMethod;
use Core45\Payments\Contracts\ProcessablePaymentMethodInterface;
use Core45\Payments\Enums\PaymentMethodId;
use Illuminate\Http\RedirectResponse;

/**
 * Credit Card payment method.
 *
 * For in-person payments at point of sale (POS).
 * Customer pays with credit/debit card at the physical location.
 */
final class CreditCardPaymentMethod extends AbstractPaymentMethod implements ProcessablePaymentMethodInterface
{
    public function getId(): int
    {
        return PaymentMethodId::CreditCard->value;
    }

    public function getName(): string
    {
        return __('Credit Card');
    }

    public function getRemarks(): string
    {
        return __('Pay by credit card');
    }

    public function isOnline(): bool
    {
        return true;
    }

    public function requiresExternalRedirect(): bool
    {
        return false;
    }

    public function processPayment(Order $order): RedirectResponse
    {
        $this->storeOrderSessionId($order);

        return new RedirectResponse(route('front.checkout.payment.success'));
    }
}
