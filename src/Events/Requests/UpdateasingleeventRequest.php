<?php

namespace DFS\Events\Requests;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

class UpdateasingleeventRequest extends JsonSerializableType
{
    /**
     * @var bool $processed Indicates whether the event has been processed.
     */
    #[JsonProperty('processed')]
    public bool $processed;

    /**
     * @param array{
     *   processed: bool,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->processed = $values['processed'];
    }
}
