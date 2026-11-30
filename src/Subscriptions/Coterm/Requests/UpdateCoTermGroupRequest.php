<?php

namespace DFS\Subscriptions\Coterm\Requests;

use DFS\Core\Json\JsonSerializableType;
use DFS\Subscriptions\Coterm\Types\UpdateCoTermGroupRequestAction;
use DFS\Core\Json\JsonProperty;
use DFS\Core\Types\ArrayType;

class UpdateCoTermGroupRequest extends JsonSerializableType
{
    /**
     * @var value-of<UpdateCoTermGroupRequestAction> $action The operation to perform on the group.
     */
    #[JsonProperty('action')]
    public string $action;

    /**
     * @var ?string $displayName Optional new name for the group.
     */
    #[JsonProperty('displayName')]
    public ?string $displayName;

    /**
     * @var ?bool $preview If true, returns an estimate without executing changes.
     */
    #[JsonProperty('preview')]
    public ?bool $preview;

    /**
     * @var ?bool $prorate If true, executes changes immediately with proration.
     */
    #[JsonProperty('prorate')]
    public ?bool $prorate;

    /**
     * @var array<string> $subscriptions List of Subscription IDs to add or remove.
     */
    #[JsonProperty('subscriptions'), ArrayType(['string'])]
    public array $subscriptions;

    /**
     * @param array{
     *   action: value-of<UpdateCoTermGroupRequestAction>,
     *   subscriptions: array<string>,
     *   displayName?: ?string,
     *   preview?: ?bool,
     *   prorate?: ?bool,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->action = $values['action'];
        $this->displayName = $values['displayName'] ?? null;
        $this->preview = $values['preview'] ?? null;
        $this->prorate = $values['prorate'] ?? null;
        $this->subscriptions = $values['subscriptions'];
    }
}
