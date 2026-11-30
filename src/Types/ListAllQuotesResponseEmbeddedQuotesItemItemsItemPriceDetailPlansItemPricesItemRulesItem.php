<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

class ListAllQuotesResponseEmbeddedQuotesItemItemsItemPriceDetailPlansItemPricesItemRulesItem extends JsonSerializableType
{
    /**
     * @var ?string $name Name of the rule.
     */
    #[JsonProperty('name')]
    public ?string $name;

    /**
     * @var ?string $reason Reason for applying this rule.
     */
    #[JsonProperty('reason')]
    public ?string $reason;

    /**
     * @var ?string $outputCurrency Currency determined by the rule.
     */
    #[JsonProperty('outputCurrency')]
    public ?string $outputCurrency;

    /**
     * @var ?string $trial Indicates if a trial was factored.
     */
    #[JsonProperty('trial')]
    public ?string $trial;

    /**
     * @var ?string $endPrice Display of the final price after the rule.
     */
    #[JsonProperty('endPrice')]
    public ?string $endPrice;

    /**
     * @var ?string $priceModel Pricing model (e.g., "PER_UNIT").
     */
    #[JsonProperty('priceModel')]
    public ?string $priceModel;

    /**
     * @var ?string $startPrice Display of the price before the rule.
     */
    #[JsonProperty('startPrice')]
    public ?string $startPrice;

    /**
     * @var ?string $description Brief explanation of the rule.
     */
    #[JsonProperty('description')]
    public ?string $description;

    /**
     * @var ?string $operation Operation performed by the rule.
     */
    #[JsonProperty('operation')]
    public ?string $operation;

    /**
     * @var ?string $operation2 Secondary operation detail.
     */
    #[JsonProperty('operation2')]
    public ?string $operation2;

    /**
     * @var ?string $taxMode NET or GROSS tax mode indicated by the rule.
     */
    #[JsonProperty('taxMode')]
    public ?string $taxMode;

    /**
     * @var ?string $taxRate Tax rate used by the rule.
     */
    #[JsonProperty('taxRate')]
    public ?string $taxRate;

    /**
     * @var ?string $taxExempt Whether the item is tax exempt.
     */
    #[JsonProperty('taxExempt')]
    public ?string $taxExempt;

    /**
     * @var ?string $unitPrice Unit price in the context of this rule.
     */
    #[JsonProperty('unitPrice')]
    public ?string $unitPrice;

    /**
     * @var ?string $unitTotal Unit total used by the rule.
     */
    #[JsonProperty('unitTotal')]
    public ?string $unitTotal;

    /**
     * @var ?string $effectiveTaxRate Effective tax rate after the rule.
     */
    #[JsonProperty('effectiveTaxRate')]
    public ?string $effectiveTaxRate;

    /**
     * @var ?string $quantity Quantity used by the rule.
     */
    #[JsonProperty('quantity')]
    public ?string $quantity;

    /**
     * @var ?string $withTaxNetUnitRoundAmount Rounding amount for net unit price with tax.
     */
    #[JsonProperty('withTaxNetUnitRoundAmount')]
    public ?string $withTaxNetUnitRoundAmount;

    /**
     * @param array{
     *   name?: ?string,
     *   reason?: ?string,
     *   outputCurrency?: ?string,
     *   trial?: ?string,
     *   endPrice?: ?string,
     *   priceModel?: ?string,
     *   startPrice?: ?string,
     *   description?: ?string,
     *   operation?: ?string,
     *   operation2?: ?string,
     *   taxMode?: ?string,
     *   taxRate?: ?string,
     *   taxExempt?: ?string,
     *   unitPrice?: ?string,
     *   unitTotal?: ?string,
     *   effectiveTaxRate?: ?string,
     *   quantity?: ?string,
     *   withTaxNetUnitRoundAmount?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->name = $values['name'] ?? null;
        $this->reason = $values['reason'] ?? null;
        $this->outputCurrency = $values['outputCurrency'] ?? null;
        $this->trial = $values['trial'] ?? null;
        $this->endPrice = $values['endPrice'] ?? null;
        $this->priceModel = $values['priceModel'] ?? null;
        $this->startPrice = $values['startPrice'] ?? null;
        $this->description = $values['description'] ?? null;
        $this->operation = $values['operation'] ?? null;
        $this->operation2 = $values['operation2'] ?? null;
        $this->taxMode = $values['taxMode'] ?? null;
        $this->taxRate = $values['taxRate'] ?? null;
        $this->taxExempt = $values['taxExempt'] ?? null;
        $this->unitPrice = $values['unitPrice'] ?? null;
        $this->unitTotal = $values['unitTotal'] ?? null;
        $this->effectiveTaxRate = $values['effectiveTaxRate'] ?? null;
        $this->quantity = $values['quantity'] ?? null;
        $this->withTaxNetUnitRoundAmount = $values['withTaxNetUnitRoundAmount'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
