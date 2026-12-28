<?php

declare(strict_types=1);

namespace PostFinanceCheckout\PluginCore\Tests\ExpressCheckout;

use PHPUnit\Framework\TestCase;
use PostFinanceCheckout\PluginCore\Address\Address;
use PostFinanceCheckout\PluginCore\ExpressCheckout\ExpressCheckoutSession;
use PostFinanceCheckout\PluginCore\GlobalData\Currency\CurrencyCode;
use PostFinanceCheckout\PluginCore\Shipping\ShippingOption;
use PostFinanceCheckout\PluginCore\Shipping\ShippingOptionCollection;
use PostFinanceCheckout\PluginCore\ExpressCheckout\State;

class ExpressCheckoutSessionTest extends TestCase
{
    public function testItCarriesTheSnapshotThePortalReported(): void
    {
        $shippingOptions = new ShippingOptionCollection(new ShippingOption('standard', 'Standard', 4.99, new CurrencyCode('EUR')));
        $shippingAddress = new Address();
        $shippingAddress->country = 'DE';
        $billingAddress = new Address();
        $billingAddress->country = 'DE';

        $session = new ExpressCheckoutSession(
            sessionId: 42,
            spaceId: 7,
            state: State::APPROVED,
            currencyCode: new CurrencyCode('EUR'),
            authorizationAmount: 24.99,
            shippingOptions: $shippingOptions,
            shippingAddress: $shippingAddress,
            billingAddress: $billingAddress,
            transactionId: 99,
        );

        $this->assertSame(42, $session->sessionId);
        $this->assertSame(7, $session->spaceId);
        $this->assertSame(State::APPROVED, $session->state);
        $this->assertSame('EUR', $session->currencyCode->value);
        $this->assertSame(24.99, $session->authorizationAmount);
        $this->assertSame($shippingOptions, $session->shippingOptions);
        $this->assertSame($shippingAddress, $session->shippingAddress);
        $this->assertSame($billingAddress, $session->billingAddress);
        $this->assertSame(99, $session->transactionId);
    }

    public function testTheWalletContributionsAndTransactionAreAbsentBeforeTheyExist(): void
    {
        $session = $this->pendingSession();

        $this->assertNull($session->shippingAddress);
        $this->assertNull($session->billingAddress);
        $this->assertNull($session->transactionId);
    }

    /**
     * Callers written before the person and company were added keep working: all four default
     * to null.
     */
    public function testThePersonAndCompanyOfBothAddressesDefaultToNull(): void
    {
        $session = $this->pendingSession();

        $this->assertNull($session->shippingPersonalDetails);
        $this->assertNull($session->shippingCompanyDetails);
        $this->assertNull($session->billingPersonalDetails);
        $this->assertNull($session->billingCompanyDetails);
    }

    public function testItReportsTheShippingOptionChosenInTheWallet(): void
    {
        $session = new ExpressCheckoutSession(
            42,
            7,
            State::APPROVED,
            new CurrencyCode('EUR'),
            0.0,
            new ShippingOptionCollection(
                new ShippingOption('standard', 'Standard', 4.99, new CurrencyCode('EUR')),
                new ShippingOption('express', 'Express', 12.5, new CurrencyCode('EUR'), selected: true),
            ),
        );

        $this->assertSame('express', $session->getSelectedShippingOptionId());
    }

    public function testTheSelectedShippingOptionIsNullBeforeTheCustomerChooses(): void
    {
        $session = new ExpressCheckoutSession(
            42,
            7,
            State::PENDING,
            new CurrencyCode('EUR'),
            0.0,
            new ShippingOptionCollection(new ShippingOption('standard', 'Standard', 4.99, new CurrencyCode('EUR'))),
        );

        $this->assertNull($session->getSelectedShippingOptionId());
    }

    public function testTheSelectedShippingOptionIsNullWhenNoOptionsWereQuotedAtAll(): void
    {
        $this->assertNull($this->pendingSession()->getSelectedShippingOptionId());
    }

    public function testItStringifiesAsJsonForLogging(): void
    {
        $session = $this->pendingSession();

        $decoded = json_decode((string) $session, true);

        $this->assertIsArray($decoded);
        $this->assertSame(42, $decoded['sessionId']);
        $this->assertSame('PENDING', $decoded['state']);
        $this->assertSame([], $decoded['shippingOptions']);
    }

    private function pendingSession(): ExpressCheckoutSession
    {
        return new ExpressCheckoutSession(
            42,
            7,
            State::PENDING,
            new CurrencyCode('EUR'),
            0.0,
            new ShippingOptionCollection(),
        );
    }
}
