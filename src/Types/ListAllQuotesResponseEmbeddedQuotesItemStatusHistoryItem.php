<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;
use DateTime;
use DFS\Core\Types\Date;

class ListAllQuotesResponseEmbeddedQuotesItemStatusHistoryItem extends JsonSerializableType
{
    /**
     * @var ?string $statusUpdatedTo The status to which the quote was updated.
     */
    #[JsonProperty('statusUpdatedTo')]
    public ?string $statusUpdatedTo;

    /**
     * @var ?string $statusUpdatedByFullName Full name of the person (or system) updating the status.
     */
    #[JsonProperty('statusUpdatedByFullName')]
    public ?string $statusUpdatedByFullName;

    /**
     * @var ?string $statusUpdatedByEmail Email of the user (or system) who updated the status.
     */
    #[JsonProperty('statusUpdatedByEmail')]
    public ?string $statusUpdatedByEmail;

    /**
     * @var ?DateTime $statusUpdatedOn Timestamp of the status update.
     */
    #[JsonProperty('statusUpdatedOn'), Date(Date::TYPE_DATETIME)]
    public ?DateTime $statusUpdatedOn;

    /**
     * @param array{
     *   statusUpdatedTo?: ?string,
     *   statusUpdatedByFullName?: ?string,
     *   statusUpdatedByEmail?: ?string,
     *   statusUpdatedOn?: ?DateTime,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->statusUpdatedTo = $values['statusUpdatedTo'] ?? null;
        $this->statusUpdatedByFullName = $values['statusUpdatedByFullName'] ?? null;
        $this->statusUpdatedByEmail = $values['statusUpdatedByEmail'] ?? null;
        $this->statusUpdatedOn = $values['statusUpdatedOn'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
