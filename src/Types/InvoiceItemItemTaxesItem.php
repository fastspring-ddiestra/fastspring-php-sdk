<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

class InvoiceItemItemTaxesItem extends JsonSerializableType
{
    /**
     * @var ?string $id Tax line ID.
     */
    #[JsonProperty('id')]
    public ?string $id;

    /**
     * @var ?string $itemId ID of the invoice item this tax applies to.
     */
    #[JsonProperty('itemId')]
    public ?string $itemId;

    /**
     * @var ?float $value Amount of tax applied.
     */
    #[JsonProperty('value')]
    public ?float $value;

    /**
     * @var ?float $taxRate Tax rate percentage.
     */
    #[JsonProperty('taxRate')]
    public ?float $taxRate;

    /**
     * @var ?bool $fromGross Whether tax was calculated from gross.
     */
    #[JsonProperty('fromGross')]
    public ?bool $fromGross;

    /**
     * @var ?string $description Optional tax line description.
     */
    #[JsonProperty('description')]
    public ?string $description;

    /**
     * @var ?string $taxType Type of tax applied.
     */
    #[JsonProperty('taxType')]
    public ?string $taxType;

    /**
     * @param array{
     *   id?: ?string,
     *   itemId?: ?string,
     *   value?: ?float,
     *   taxRate?: ?float,
     *   fromGross?: ?bool,
     *   description?: ?string,
     *   taxType?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->id = $values['id'] ?? null;
        $this->itemId = $values['itemId'] ?? null;
        $this->value = $values['value'] ?? null;
        $this->taxRate = $values['taxRate'] ?? null;
        $this->fromGross = $values['fromGross'] ?? null;
        $this->description = $values['description'] ?? null;
        $this->taxType = $values['taxType'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
