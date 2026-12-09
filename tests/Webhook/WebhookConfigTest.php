<?php

declare(strict_types=1);

namespace PostFinanceCheckout\PluginCore\Tests\Webhook;

use PHPUnit\Framework\TestCase;
use PostFinanceCheckout\PluginCore\Webhook\WebhookConfig;

class WebhookConfigTest extends TestCase
{
    public function testPayloadSignatureIsOnByDefaultAndCanBeSwitchedOff(): void
    {
        $entity = \PostFinanceCheckout\PluginCore\Webhook\Enum\WebhookListener::TRANSACTION;

        $this->assertTrue((new WebhookConfig('https://example.com/api', 'Main Config', $entity, ['COMPLETED']))->payloadSignatureEnabled);
        $this->assertFalse((new WebhookConfig('https://example.com/api', 'Main Config', $entity, ['COMPLETED'], payloadSignatureEnabled: false))->payloadSignatureEnabled);
    }
    public function testToString(): void
    {
        $config = new WebhookConfig('https://example.com/api', 'Main Config', \PostFinanceCheckout\PluginCore\Webhook\Enum\WebhookListener::TRANSACTION, ['COMPLETED']);

        $json = (string) $config;
        $this->assertJson($json);
        $this->assertJsonStringEqualsJsonString('{"url":"https://example.com/api","name":"Main Config","entity":1472041829003,"eventStates":["COMPLETED"],"payloadSignatureEnabled":true}', $json);
    }
}
