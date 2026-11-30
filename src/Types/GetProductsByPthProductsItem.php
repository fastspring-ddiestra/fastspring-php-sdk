<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;
use DFS\Core\Types\ArrayType;
use DFS\Core\Types\Union;

class GetProductsByPthProductsItem extends JsonSerializableType
{
    /**
     * @var ?string $product The product path ID.
     */
    #[JsonProperty('product')]
    public ?string $product;

    /**
     * @var ?string $parent The parent product, if applicable.
     */
    #[JsonProperty('parent')]
    public ?string $parent;

    /**
     * @var ?string $productAppReference Unique reference ID for the product in the app.
     */
    #[JsonProperty('productAppReference')]
    public ?string $productAppReference;

    /**
     * @var ?GetProductsByPthProductsItemDisplay $display Display information for the product in different languages.
     */
    #[JsonProperty('display')]
    public ?GetProductsByPthProductsItemDisplay $display;

    /**
     * @var ?GetProductsByPthProductsItemDescription $description Description details for the product.
     */
    #[JsonProperty('description')]
    public ?GetProductsByPthProductsItemDescription $description;

    /**
     * @var ?string $image URL to the product image.
     */
    #[JsonProperty('image')]
    public ?string $image;

    /**
     * @var ?string $sku Stock Keeping Unit, a unique identifier for the product in the inventory system.
     */
    #[JsonProperty('sku')]
    public ?string $sku;

    /**
     * @var ?string $badge Product badge label for display (e.g., Popular, Best Value)
     */
    #[JsonProperty('badge')]
    public ?string $badge;

    /**
     * @var ?int $rank Sort rank for product ordering within a group
     */
    #[JsonProperty('rank')]
    public ?int $rank;

    /**
     * @var ?array<string, string> $attributes Custom key-value attributes
     */
    #[JsonProperty('attributes'), ArrayType(['string' => 'string'])]
    public ?array $attributes;

    /**
     * @var ?array<string, ?float> $quantityDiscounts Quantity-based discount tiers. Keys are quantity thresholds.
     */
    #[JsonProperty('quantityDiscounts'), ArrayType(['string' => new Union('float', 'null')])]
    public ?array $quantityDiscounts;

    /**
     * @var ?value-of<GetProductsByPthProductsItemVisibility> $visibility Indicates whether a product is shown in the public catalog (public) or hidden from buyers (private).
     */
    #[JsonProperty('visibility')]
    public ?string $visibility;

    /**
     * @var ?bool $quotable Indicates whether this product can be included in seller-generated quotes (true) or not (false).
     */
    #[JsonProperty('quotable')]
    public ?bool $quotable;

    /**
     * @var ?array<GetProductsByPthProductsItemOffersItem> $offers List of offers associated with the product.
     */
    #[JsonProperty('offers'), ArrayType([GetProductsByPthProductsItemOffersItem::class])]
    public ?array $offers;

    /**
     * @var ?GetProductsByPthProductsItemFulfillments $fulfillments Details of fulfillment for the offer.
     */
    #[JsonProperty('fulfillments')]
    public ?GetProductsByPthProductsItemFulfillments $fulfillments;

    /**
     * @var ?value-of<GetProductsByPthProductsItemFormat> $format The format of the product.
     */
    #[JsonProperty('format')]
    public ?string $format;

    /**
     * @var ?string $taxcode Tax code for the product.
     */
    #[JsonProperty('taxcode')]
    public ?string $taxcode;

    /**
     * @var ?string $taxcodeDescription A description of the tax code.
     */
    #[JsonProperty('taxcodeDescription')]
    public ?string $taxcodeDescription;

    /**
     * @var ?GetProductsByPthProductsItemPricing $pricing Pricing details for the product.
     */
    #[JsonProperty('pricing')]
    public ?GetProductsByPthProductsItemPricing $pricing;

    /**
     * @param array{
     *   product?: ?string,
     *   parent?: ?string,
     *   productAppReference?: ?string,
     *   display?: ?GetProductsByPthProductsItemDisplay,
     *   description?: ?GetProductsByPthProductsItemDescription,
     *   image?: ?string,
     *   sku?: ?string,
     *   badge?: ?string,
     *   rank?: ?int,
     *   attributes?: ?array<string, string>,
     *   quantityDiscounts?: ?array<string, ?float>,
     *   visibility?: ?value-of<GetProductsByPthProductsItemVisibility>,
     *   quotable?: ?bool,
     *   offers?: ?array<GetProductsByPthProductsItemOffersItem>,
     *   fulfillments?: ?GetProductsByPthProductsItemFulfillments,
     *   format?: ?value-of<GetProductsByPthProductsItemFormat>,
     *   taxcode?: ?string,
     *   taxcodeDescription?: ?string,
     *   pricing?: ?GetProductsByPthProductsItemPricing,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->product = $values['product'] ?? null;
        $this->parent = $values['parent'] ?? null;
        $this->productAppReference = $values['productAppReference'] ?? null;
        $this->display = $values['display'] ?? null;
        $this->description = $values['description'] ?? null;
        $this->image = $values['image'] ?? null;
        $this->sku = $values['sku'] ?? null;
        $this->badge = $values['badge'] ?? null;
        $this->rank = $values['rank'] ?? null;
        $this->attributes = $values['attributes'] ?? null;
        $this->quantityDiscounts = $values['quantityDiscounts'] ?? null;
        $this->visibility = $values['visibility'] ?? null;
        $this->quotable = $values['quotable'] ?? null;
        $this->offers = $values['offers'] ?? null;
        $this->fulfillments = $values['fulfillments'] ?? null;
        $this->format = $values['format'] ?? null;
        $this->taxcode = $values['taxcode'] ?? null;
        $this->taxcodeDescription = $values['taxcodeDescription'] ?? null;
        $this->pricing = $values['pricing'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
