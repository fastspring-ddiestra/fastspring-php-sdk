<?php

namespace DFS\Data\V1\Types;

use DFS\Core\Json\JsonSerializableType;
use DateTime;
use DFS\Core\Json\JsonProperty;
use DFS\Core\Types\Date;
use DFS\Core\Types\ArrayType;

class GenerateRevenueReportRequestFilter extends JsonSerializableType
{
    /**
     * @var DateTime $startDate Start date (YYYY-MM-DD) for the reporting range.
     */
    #[JsonProperty('startDate'), Date(Date::TYPE_DATE)]
    public DateTime $startDate;

    /**
     * @var DateTime $endDate End date (YYYY-MM-DD) for the reporting range.
     */
    #[JsonProperty('endDate'), Date(Date::TYPE_DATE)]
    public DateTime $endDate;

    /**
     * @var ?array<string> $countryIso List of 2-letter country codes to filter the report by.
     */
    #[JsonProperty('countryISO'), ArrayType(['string'])]
    public ?array $countryIso;

    /**
     * @var ?array<string> $productNames List of product names to filter the report by.
     */
    #[JsonProperty('productNames'), ArrayType(['string'])]
    public ?array $productNames;

    /**
     * @var ?array<string> $productPaths List of product paths to filter the report by.
     */
    #[JsonProperty('productPaths'), ArrayType(['string'])]
    public ?array $productPaths;

    /**
     * @var ?array<string> $segments List of segment identifiers to filter the report by.
     */
    #[JsonProperty('segments'), ArrayType(['string'])]
    public ?array $segments;

    /**
     * @var ?DateTime $syncDate Last update reference date (YYYY-MM-DD).
     */
    #[JsonProperty('syncDate'), Date(Date::TYPE_DATE)]
    public ?DateTime $syncDate;

    /**
     * @param array{
     *   startDate: DateTime,
     *   endDate: DateTime,
     *   countryIso?: ?array<string>,
     *   productNames?: ?array<string>,
     *   productPaths?: ?array<string>,
     *   segments?: ?array<string>,
     *   syncDate?: ?DateTime,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->startDate = $values['startDate'];
        $this->endDate = $values['endDate'];
        $this->countryIso = $values['countryIso'] ?? null;
        $this->productNames = $values['productNames'] ?? null;
        $this->productPaths = $values['productPaths'] ?? null;
        $this->segments = $values['segments'] ?? null;
        $this->syncDate = $values['syncDate'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
