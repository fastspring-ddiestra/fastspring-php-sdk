<?php

namespace DFS\Subscriptions\CancelSurvey\Requests;

use DFS\Core\Json\JsonSerializableType;
use DFS\Subscriptions\CancelSurvey\Types\RetrieveCancelSurveyRequestLang;

class RetrieveCancelSurveyRequest extends JsonSerializableType
{
    /**
     * @var ?value-of<RetrieveCancelSurveyRequestLang> $lang Language code for localization.
     */
    public ?string $lang;

    /**
     * @param array{
     *   lang?: ?value-of<RetrieveCancelSurveyRequestLang>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->lang = $values['lang'] ?? null;
    }
}
