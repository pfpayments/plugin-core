<?php

declare(strict_types=1);

namespace MyPlugin\ExampleWebhookImplementation\Invoice;

use MyPlugin\ExampleWebhookImplementation\Transaction\GenericCommand;
use PostFinanceCheckout\PluginCore\Log\LoggerInterface;
use PostFinanceCheckout\PluginCore\Transaction\Invoice\State;
use PostFinanceCheckout\PluginCore\Webhook\Command\WebhookCommandInterface;
use PostFinanceCheckout\PluginCore\Webhook\Enum\InvoiceAction;
use PostFinanceCheckout\PluginCore\Webhook\InvoiceActionResolver;
use PostFinanceCheckout\PluginCore\Webhook\Listener\WebhookListenerInterface;
use PostFinanceCheckout\PluginCore\Webhook\WebhookContext;

// 📖 Concept documentation: See docs/4-Background-Tasks/Webhook-Processor.md

class InvoiceListener implements WebhookListenerInterface
{
    public function __construct(
        private readonly LoggerInterface $logger,
        private readonly InvoiceActionResolver $resolver,
    ) {
    }

    public function getCommand(WebhookContext $context): WebhookCommandInterface
    {
        // The resolver decides what the state means; the listener only picks the command.
        return match ($this->resolver->resolve(State::from($context->remoteState))) {
            InvoiceAction::MARK_PAID => new MarkPaidCommand($context, $this->logger),
            InvoiceAction::MARK_UNPAID => new MarkUnpaidCommand($context, $this->logger),
            InvoiceAction::IGNORE => new GenericCommand($context, $this->logger),
        };
    }
}
