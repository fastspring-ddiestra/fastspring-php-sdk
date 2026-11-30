<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

class CancelSurveyRecordedResponseSubscriptionProduct extends JsonSerializableType
{
    /**
     * @var ?string $path Unique identifier to reference a specific product, also known as the product path ID.
     */
    #[JsonProperty('path')]
    public ?string $path;

    /**
     * @var ?string $displayName Display name of the product.
     */
    #[JsonProperty('displayName')]
    public ?string $displayName;

    /**
     * @param array{
     *   path?: ?string,
     *   displayName?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->path = $values['path'] ?? null;
        $this->displayName = $values['displayName'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
