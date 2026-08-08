<?php

declare(strict_types=1);

namespace Core45\OfflinePayments\PaymentMethods;

use App\Models\Order;
use Core45\Payments\AbstractPaymentMethod;
use Core45\Payments\Contracts\ProcessablePaymentMethodInterface;
use Core45\Payments\Enums\PaymentMethodId;
use Illuminate\Http\RedirectResponse;

/**
 * Leasing payment method.
 *
 * For larger purchases where customer wants financing.
 * Leasing company will contact the customer after order is placed.
 */
final class LeasingPaymentMethod extends AbstractPaymentMethod implements ProcessablePaymentMethodInterface
{
    public function getId(): int
    {
        return PaymentMethodId::Leasing->value;
    }

    public function getName(): string
    {
        return __('Leasing');
    }

    public function getRemarks(): string
    {
        return __('You will be contacted by the leasing company shortly');
    }

    public function isOnline(): bool
    {
        return false;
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
