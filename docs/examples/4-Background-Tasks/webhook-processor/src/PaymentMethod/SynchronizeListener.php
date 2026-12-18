<?php

declare(strict_types=1);

namespace MyPlugin\ExampleWebhookImplementation\PaymentMethod;

use PostFinanceCheckout\PluginCore\Log\LoggerInterface;
use PostFinanceCheckout\PluginCore\Webhook\Command\WebhookCommandInterface;
use PostFinanceCheckout\PluginCore\Webhook\Listener\WebhookListenerInterface;
use PostFinanceCheckout\PluginCore\Webhook\WebhookContext;

// 📖 Concept documentation: See docs/4-Background-Tasks/Webhook-Processor.md

class SynchronizeListener implements WebhookListenerInterface
{
    public function __construct(private readonly LoggerInterface $logger)
    {
    }

    public function getCommand(WebhookContext $context): WebhookCommandInterface
    {
        return new SynchronizeCommand($context, $this->logger);
    }
}
