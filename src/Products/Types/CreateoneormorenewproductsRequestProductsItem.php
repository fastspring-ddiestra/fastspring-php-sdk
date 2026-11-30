<?php

namespace DFS\Products\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

class CreateoneormorenewproductsRequestProductsItem extends JsonSerializableType
{
    /**
     * @var string $product The product path ID.
     */
    #[JsonProperty('product')]
    public string $product;

    /**
     * @var CreateoneormorenewproductsRequestProductsItemDisplay $display Display information for the product in different languages.
     */
    #[JsonProperty('display')]
    public CreateoneormorenewproductsRequestProductsItemDisplay $display;

    /**
     * @var CreateoneormorenewproductsRequestProductsItemPricing $pricing Pricing details for the product.
     */
    #[JsonProperty('pricing')]
    public CreateoneormorenewproductsRequestProductsItemPricing $pricing;

    /**
     * @var ?CreateoneormorenewproductsRequestProductsItemBadge $badge A term used to highlight the product's special status or importance, such as its ranking or recognition (e.g., "Best Value", "Editor's Choice").
     */
    #[JsonProperty('badge')]
    public ?CreateoneormorenewproductsRequestProductsItemBadge $badge;

    /**
     * @var ?int $rank The rank or position of the product in a display or list, representing its relative importance or display priority.
     */
    #[JsonProperty('rank')]
    public ?int $rank;

    /**
     * @var ?CreateoneormorenewproductsRequestProductsItemDescription $description
     */
    #[JsonProperty('description')]
    public ?CreateoneormorenewproductsRequestProductsItemDescription $description;

    /**
     * @var ?CreateoneormorenewproductsRequestProductsItemFulfillment $fulfillment
     */
    #[JsonProperty('fulfillment')]
    public ?CreateoneormorenewproductsRequestProductsItemFulfillment $fulfillment;

    /**
     * @var ?string $image URL to the product image, which will be displayed on the product page.
     */
    #[JsonProperty('image')]
    public ?string $image;

    /**
     * @var ?value-of<CreateoneormorenewproductsRequestProductsItemFormat> $format The format of the product.
     */
    #[JsonProperty('format')]
    public ?string $format;

    /**
     * @var ?string $sku Stock Keeping Unit, a unique identifier for the product in the inventory system.
     */
    #[JsonProperty('sku')]
    public ?string $sku;

    /**
     * @var ?CreateoneormorenewproductsRequestProductsItemAttributes $attributes Additional custom attributes for the product, represented as key-value pairs.
     */
    #[JsonProperty('attributes')]
    public ?CreateoneormorenewproductsRequestProductsItemAttributes $attributes;

    /**
     * @param array{
     *   product: string,
     *   display: CreateoneormorenewproductsRequestProductsItemDisplay,
     *   pricing: CreateoneormorenewproductsRequestProductsItemPricing,
     *   badge?: ?CreateoneormorenewproductsRequestProductsItemBadge,
     *   rank?: ?int,
     *   description?: ?CreateoneormorenewproductsRequestProductsItemDescription,
     *   fulfillment?: ?CreateoneormorenewproductsRequestProductsItemFulfillment,
     *   image?: ?string,
     *   format?: ?value-of<CreateoneormorenewproductsRequestProductsItemFormat>,
     *   sku?: ?string,
     *   attributes?: ?CreateoneormorenewproductsRequestProductsItemAttributes,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->product = $values['product'];
        $this->display = $values['display'];
        $this->pricing = $values['pricing'];
        $this->badge = $values['badge'] ?? null;
        $this->rank = $values['rank'] ?? null;
        $this->description = $values['description'] ?? null;
        $this->fulfillment = $values['fulfillment'] ?? null;
        $this->image = $values['image'] ?? null;
        $this->format = $values['format'] ?? null;
        $this->sku = $values['sku'] ?? null;
        $this->attributes = $values['attributes'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
