<?php

declare(strict_types=1);

namespace PostFinanceCheckout\PluginCore\Tests\ExpressCheckout;

use PHPUnit\Framework\TestCase;
use PostFinanceCheckout\PluginCore\ExpressCheckout\SessionCreation;
use PostFinanceCheckout\PluginCore\ExpressCheckout\SessionToken;
use PostFinanceCheckout\PluginCore\ExpressCheckout\SessionUuid;

class SessionCreationTest extends TestCase
{
    public function testItCarriesTheIdentifiersAndTheWidgetCredential(): void
    {
        $uuid = SessionUuid::generate();
        $token = new SessionToken('tok_live_abc123');
        $creation = new SessionCreation(42, $uuid, $token);

        $this->assertSame(42, $creation->sessionId);
        $this->assertSame($uuid, $creation->sessionUuid);
        $this->assertSame($token, $creation->sessionToken);
    }

    public function testItStringifiesAsJsonForLogging(): void
    {
        $creation = new SessionCreation(
            42,
            SessionUuid::fromString('3f2504e0-4f89-41d3-9a0c-0305e82c3301'),
            new SessionToken('tok_live_abc123'),
        );

        $this->assertSame(
            '{"sessionId":42,"sessionUuid":"3f2504e0-4f89-41d3-9a0c-0305e82c3301","sessionToken":"tok_live_abc123"}',
            (string) $creation,
        );
    }
}
