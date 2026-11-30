<?php

namespace DFS\Subscriptions\ProformaInvoice\Requests;

use DFS\Core\Json\JsonSerializableType;
use DFS\Subscriptions\ProformaInvoice\Types\RetrieveProformaInvoiceRequestLang;

class RetrieveProformaInvoiceRequest extends JsonSerializableType
{
    /**
     * @var ?value-of<RetrieveProformaInvoiceRequestLang> $lang Specify the language for the proforma invoice content. If not provided, defaults to the subscription's language or 'en'.
     */
    public ?string $lang;

    /**
     * @param array{
     *   lang?: ?value-of<RetrieveProformaInvoiceRequestLang>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->lang = $values['lang'] ?? null;
    }
}
