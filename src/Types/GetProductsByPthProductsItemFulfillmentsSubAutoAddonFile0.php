<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;
use DFS\Core\Types\ArrayType;

/**
 * Fulfillment data for a specific item.
 */
class GetProductsByPthProductsItemFulfillmentsSubAutoAddonFile0 extends JsonSerializableType
{
    /**
     * @var ?string $fulfillment Fulfillment item name.
     */
    #[JsonProperty('fulfillment')]
    public ?string $fulfillment;

    /**
     * @var ?string $name The type of fulfillment.
     */
    #[JsonProperty('name')]
    public ?string $name;

    /**
     * @var ?value-of<GetProductsByPthProductsItemFulfillmentsSubAutoAddonFile0Applicability> $applicability Specifies if and when the fulfillment action will be applicable in a particular order.
     */
    #[JsonProperty('applicability')]
    public ?string $applicability;

    /**
     * @var ?string $display Fulfillment file name. The extension must match file specified in URL.
     */
    #[JsonProperty('display')]
    public ?string $display;

    /**
     * @var ?string $url External URL for the product file to be retrieved.
     */
    #[JsonProperty('url')]
    public ?string $url;

    /**
     * @var ?string $size The size of the product file.
     */
    #[JsonProperty('size')]
    public ?string $size;

    /**
     * @var ?value-of<GetProductsByPthProductsItemFulfillmentsSubAutoAddonFile0Behavior> $behavior Behavior setting for the fulfillment.
     */
    #[JsonProperty('behavior')]
    public ?string $behavior;

    /**
     * @var ?array<string> $previous Previous fulfillments.
     */
    #[JsonProperty('previous'), ArrayType(['string'])]
    public ?array $previous;

    /**
     * @param array{
     *   fulfillment?: ?string,
     *   name?: ?string,
     *   applicability?: ?value-of<GetProductsByPthProductsItemFulfillmentsSubAutoAddonFile0Applicability>,
     *   display?: ?string,
     *   url?: ?string,
     *   size?: ?string,
     *   behavior?: ?value-of<GetProductsByPthProductsItemFulfillmentsSubAutoAddonFile0Behavior>,
     *   previous?: ?array<string>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->fulfillment = $values['fulfillment'] ?? null;
        $this->name = $values['name'] ?? null;
        $this->applicability = $values['applicability'] ?? null;
        $this->display = $values['display'] ?? null;
        $this->url = $values['url'] ?? null;
        $this->size = $values['size'] ?? null;
        $this->behavior = $values['behavior'] ?? null;
        $this->previous = $values['previous'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
