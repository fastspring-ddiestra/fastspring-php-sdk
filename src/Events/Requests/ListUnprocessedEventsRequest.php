<?php

namespace DFS\Events\Requests;

use DFS\Core\Json\JsonSerializableType;
use DateTime;

class ListUnprocessedEventsRequest extends JsonSerializableType
{
    /**
     * @var ?int $days The number of days for which the data is requested, with a maximum of 30 days. The /events endpoint does not return events that are more than 30 days old. Send either `days` or `begin`; when `days` is present it takes precedence and `begin`/`end` are ignored. Without either, the API returns 200 with `result` `error` ("Begin required.").
     */
    public ?int $days;

    /**
     * Filter boundary date. Accepts two formats:
     * - Date string: YYYY-MM-DD (e.g., 2025-01-15)
     * - Epoch milliseconds: Unix timestamp in milliseconds (e.g., 1705276800000)
     *
     * @var ?DateTime $begin
     */
    public ?DateTime $begin;

    /**
     * Filter boundary date. Accepts two formats:
     * - Date string: YYYY-MM-DD (e.g., 2025-01-15)
     * - Epoch milliseconds: Unix timestamp in milliseconds (e.g., 1705276800000)
     *
     * @var ?DateTime $end
     */
    public ?DateTime $end;

    /**
     * @var ?string $webhook Filter events by webhook endpoint ID
     */
    public ?string $webhook;

    /**
     * @param array{
     *   days?: ?int,
     *   begin?: ?DateTime,
     *   end?: ?DateTime,
     *   webhook?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->days = $values['days'] ?? null;
        $this->begin = $values['begin'] ?? null;
        $this->end = $values['end'] ?? null;
        $this->webhook = $values['webhook'] ?? null;
    }
}
