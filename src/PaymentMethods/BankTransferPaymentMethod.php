<?php

declare(strict_types=1);

namespace Core45\OfflinePayments\PaymentMethods;

use App\Models\Order;
use Core45\Payments\AbstractPaymentMethod;
use Core45\Payments\Contracts\ProcessablePaymentMethodInterface;
use Core45\Payments\Enums\PaymentMethodId;
use Illuminate\Http\RedirectResponse;

/**
 * Bank Transfer payment method.
 *
 * Customer pays via direct bank transfer after placing the order.
 * Order confirmation shows bank account details for payment.
 */
final class BankTransferPaymentMethod extends AbstractPaymentMethod implements ProcessablePaymentMethodInterface
{
    public function getId(): int
    {
        return PaymentMethodId::BankTransfer->value;
    }

    public function getName(): string
    {
        return __('Bank transfer');
    }

    public function getRemarks(): string
    {
        return __('Pay by bank transfer');
    }

    public function isOnline(): bool
    {
        return false;
    }

    public function requiresExternalRedirect(): bool
    {
        return false;
    }

    public function isBankTransfer(): bool
    {
        return true;
    }

    public function processPayment(Order $order): RedirectResponse
    {
        $this->storeOrderSessionId($order);

        return new RedirectResponse(route('front.checkout.payment.success'));
    }
}
