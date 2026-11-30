<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DateTime;
use DFS\Core\Json\JsonProperty;
use DFS\Core\Types\Date;
use DFS\Core\Types\ArrayType;

/**
 * Filter conditions that were applied to generate the report.
 */
class PostSubscriptionSyncResponseRequestFilter extends JsonSerializableType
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
     * @var ?array<string> $productNames List of product names to filter the report by.
     */
    #[JsonProperty('productNames'), ArrayType(['string'])]
    public ?array $productNames;

    /**
     * @var ?array<string> $countryNames List of country names to filter the report by.
     */
    #[JsonProperty('countryNames'), ArrayType(['string'])]
    public ?array $countryNames;

    /**
     * @param array{
     *   startDate?: ?DateTime,
     *   endDate?: ?DateTime,
     *   productNames?: ?array<string>,
     *   countryNames?: ?array<string>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->startDate = $values['startDate'] ?? null;
        $this->endDate = $values['endDate'] ?? null;
        $this->productNames = $values['productNames'] ?? null;
        $this->countryNames = $values['countryNames'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
