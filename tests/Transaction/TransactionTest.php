<?php

declare(strict_types=1);

namespace PostFinanceCheckout\PluginCore\Tests\Transaction;

use PHPUnit\Framework\TestCase;
use PostFinanceCheckout\PluginCore\GlobalData\Currency\CurrencyCode;
use PostFinanceCheckout\PluginCore\Transaction\Exception\TransactionException;
use PostFinanceCheckout\PluginCore\Transaction\State;
use PostFinanceCheckout\PluginCore\Transaction\Transaction;

class TransactionTest extends TestCase
{
    public function testRequireCurrencyRejectsAMissingCurrency(): void
    {
        $transaction = new Transaction();
        $transaction->id = 1001;

        $this->expectException(TransactionException::class);
        $this->expectExceptionMessage('Transaction 1001 reports no currency.');

        $transaction->requireCurrency();
    }

    public function testRequireCurrencyReturnsTheCurrency(): void
    {
        $transaction = new Transaction();
        $transaction->currency = new CurrencyCode('CHF');

        $this->assertSame($transaction->currency, $transaction->requireCurrency());
    }

    public function testToString(): void
    {
        $transaction = new Transaction();
        $transaction->id = 1001;
        $transaction->spaceId = 1;
        $transaction->merchantReference = 'ORDER-123';
        $transaction->state = State::AUTHORIZED;

        $json = (string) $transaction;
        $this->assertJson($json);
        $decoded = json_decode($json, true);

        $this->assertEquals(1001, $decoded['id']);
        $this->assertEquals(1, $decoded['spaceId']);
        $this->assertEquals('ORDER-123', $decoded['merchantReference']);

        $this->assertArrayHasKey('state', $decoded);
    }
}
