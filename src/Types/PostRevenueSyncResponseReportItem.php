<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

class PostRevenueSyncResponseReportItem extends JsonSerializableType
{
    /**
     * @var ?string $coupon Name of the coupon applied on a given transaction.
     */
    #[JsonProperty('coupon')]
    public ?string $coupon;

    /**
     * @var ?string $companyName Name of the business as registered with FastSpring.
     */
    #[JsonProperty('company_name')]
    public ?string $companyName;

    /**
     * @var ?string $countryName The country name.
     */
    #[JsonProperty('country_name')]
    public ?string $countryName;

    /**
     * @var ?string $countryIso The country code in 2-letter ISO format.
     */
    #[JsonProperty('country_iso')]
    public ?string $countryIso;

    /**
     * @var ?bool $returnTrueFalse Indicates if a transaction has been returned. `true` if the transaction was returned, `false` otherwise.
     */
    #[JsonProperty('return_true_false')]
    public ?bool $returnTrueFalse;

    /**
     * @param array{
     *   coupon?: ?string,
     *   companyName?: ?string,
     *   countryName?: ?string,
     *   countryIso?: ?string,
     *   returnTrueFalse?: ?bool,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->coupon = $values['coupon'] ?? null;
        $this->companyName = $values['companyName'] ?? null;
        $this->countryName = $values['countryName'] ?? null;
        $this->countryIso = $values['countryIso'] ?? null;
        $this->returnTrueFalse = $values['returnTrueFalse'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
