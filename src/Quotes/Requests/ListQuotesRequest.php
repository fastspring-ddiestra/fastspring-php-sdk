<?php

namespace DFS\Quotes\Requests;

use DFS\Core\Json\JsonSerializableType;
use DFS\Quotes\Types\ListQuotesRequestStatusesItem;

class ListQuotesRequest extends JsonSerializableType
{
    /**
     * @var ?string $createdEmail Email address of the user who created the quote.
     */
    public ?string $createdEmail;

    /**
     * @var ?bool $onlyQuoteId If set to `true`, only the quote ID is returned in the response.
     */
    public ?bool $onlyQuoteId;

    /**
     * @var ?array<value-of<ListQuotesRequestStatusesItem>> $statuses Filter results by specific status values.
     */
    public ?array $statuses;

    /**
     * @param array{
     *   createdEmail?: ?string,
     *   onlyQuoteId?: ?bool,
     *   statuses?: ?array<value-of<ListQuotesRequestStatusesItem>>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->createdEmail = $values['createdEmail'] ?? null;
        $this->onlyQuoteId = $values['onlyQuoteId'] ?? null;
        $this->statuses = $values['statuses'] ?? null;
    }
}
