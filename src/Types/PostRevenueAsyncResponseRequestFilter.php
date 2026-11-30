<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DateTime;
use DFS\Core\Json\JsonProperty;
use DFS\Core\Types\Date;
use DFS\Core\Types\ArrayType;

class PostRevenueAsyncResponseRequestFilter extends JsonSerializableType
{
    /**
     * @var ?DateTime $startDate Start date (YYYY-MM-DD) for the reporting range.
     */
    #[JsonProperty('startDate'), Date(Date::TYPE_DATE)]
    public ?DateTime $startDate;

    /**
     * @var ?DateTime $endDate End date (YYYY-MM-DD) for the reporting range.
     */
    #[JsonProperty('endDate'), Date(Date::TYPE_DATE)]
    public ?DateTime $endDate;

    /**
     * @var ?DateTime $syncDate Last update reference date (YYYY-MM-DD).
     */
    #[JsonProperty('syncDate'), Date(Date::TYPE_DATE)]
    public ?DateTime $syncDate;

    /**
     * @var ?array<string> $productNames List of product names to filter by.
     */
    #[JsonProperty('productNames'), ArrayType(['string'])]
    public ?array $productNames;

    /**
     * @var ?array<string> $productPaths List of product paths to filter the report by.
     */
    #[JsonProperty('productPaths'), ArrayType(['string'])]
    public ?array $productPaths;

    /**
     * @var ?array<string> $countryIso The country code in 2-letter ISO format.
     */
    #[JsonProperty('countryISO'), ArrayType(['string'])]
    public ?array $countryIso;

    /**
     * @param array{
     *   startDate?: ?DateTime,
     *   endDate?: ?DateTime,
     *   syncDate?: ?DateTime,
     *   productNames?: ?array<string>,
     *   productPaths?: ?array<string>,
     *   countryIso?: ?array<string>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->startDate = $values['startDate'] ?? null;
        $this->endDate = $values['endDate'] ?? null;
        $this->syncDate = $values['syncDate'] ?? null;
        $this->productNames = $values['productNames'] ?? null;
        $this->productPaths = $values['productPaths'] ?? null;
        $this->countryIso = $values['countryIso'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
