<?php

declare(strict_types=1);

namespace PostFinanceCheckout\PluginCore\Sdk;

use PostFinanceCheckout\PluginCore\LineItem\LineItem;
use PostFinanceCheckout\PluginCore\Tax\Tax;
use PostFinanceCheckout\Sdk\Model\LineItem as SdkLineItem;
use PostFinanceCheckout\Sdk\Model\LineItemType as SdkLineItemType;

/**
 * Shared SDK LineItem -> domain mapping, reused by the transaction and refund
 * gateways.
 */
trait LineItemMapperTrait
{
    /**
     * Maps an SDK LineItem to a domain LineItem.
     *
     * @param SdkLineItem $sdkItem
     * @return LineItem
     */
    protected function mapToLineItem(SdkLineItem $sdkItem): LineItem
    {
        $item = new LineItem();
        $item->uniqueId = $sdkItem->getUniqueId();
        // Optional in the API: items created outside PluginCore may have none.
        $item->sku = $sdkItem->getSku() ?? '';
        $item->name = $sdkItem->getName();
        $item->quantity = $sdkItem->getQuantity();
        $item->amountIncludingTax = $sdkItem->getAmountIncludingTax();
        $item->unitPriceIncludingTax = $sdkItem->getUnitPriceIncludingTax();
        $item->discountIncludingTax = $sdkItem->getDiscountIncludingTax();
        $item->type = match ($sdkItem->getType()) {
            SdkLineItemType::DISCOUNT => LineItem::TYPE_DISCOUNT,
            SdkLineItemType::SHIPPING => LineItem::TYPE_SHIPPING,
            SdkLineItemType::FEE => LineItem::TYPE_FEE,
            default => LineItem::TYPE_PRODUCT,
        };
        foreach ($sdkItem->getTaxes() ?? [] as $sdkTax) {
            // A missing title must not make the transaction unreadable.
            $title = (string) $sdkTax->getTitle();
            $item->addTax(new Tax(mb_strlen($title) < 2 ? 'Tax' : $title, (float) $sdkTax->getRate()));
        }

        return $item;
    }
}
