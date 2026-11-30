<?php

namespace DFS\Subscriptions\Requests;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

class PauseSubscriptionRequest extends JsonSerializableType
{
    /**
     * @var int $pausePeriodCount Number of periods the subscription should be paused.
     */
    #[JsonProperty('pausePeriodCount')]
    public int $pausePeriodCount;

    /**
     * @param array{
     *   pausePeriodCount: int,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->pausePeriodCount = $values['pausePeriodCount'];
    }
}
