<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;
use DFS\Core\Types\ArrayType;

/**
 * An account. `action` and `result` are only returned by Retrieve an account, not for the account objects in List all accounts.
 */
class GetOneAccount extends JsonSerializableType
{
    /**
     * @var string $id The unique account identifier.
     */
    #[JsonProperty('id')]
    public string $id;

    /**
     * @var string $account The unique account identifier.
     */
    #[JsonProperty('account')]
    public string $account;

    /**
     * @var ?string $action The action performed by the API call.
     */
    #[JsonProperty('action')]
    public ?string $action;

    /**
     * @var ?GetOneAccountContact $contact
     */
    #[JsonProperty('contact')]
    public ?GetOneAccountContact $contact;

    /**
     * @var ?GetOneAccountAddress $address
     */
    #[JsonProperty('address')]
    public ?GetOneAccountAddress $address;

    /**
     * @var ?string $language Two-letter language code (<a href="https://en.wikipedia.org/wiki/List_of_ISO_639_language_codes">ISO 639</a>).
     */
    #[JsonProperty('language')]
    public ?string $language;

    /**
     * @var ?string $country Two-letter country code (<a href="https://en.wikipedia.org/wiki/ISO_3166-1_alpha-2">ISO 3166-1 alpha-2</a>).
     */
    #[JsonProperty('country')]
    public ?string $country;

    /**
     * @var ?GetOneAccountLookup $lookup
     */
    #[JsonProperty('lookup')]
    public ?GetOneAccountLookup $lookup;

    /**
     * @var ?string $url FastSpring account URL.
     */
    #[JsonProperty('url')]
    public ?string $url;

    /**
     * @var ?GetOneAccountPayment $payment
     */
    #[JsonProperty('payment')]
    public ?GetOneAccountPayment $payment;

    /**
     * @var ?array<string> $orders Array of orders placed by the associated account ID. Each order is represented by a unique order ID.
     */
    #[JsonProperty('orders'), ArrayType(['string'])]
    public ?array $orders;

    /**
     * @var ?array<string> $subscriptions Array of subscriptions added by the associated account ID. Each subscription is represented by a unique subscription ID.
     */
    #[JsonProperty('subscriptions'), ArrayType(['string'])]
    public ?array $subscriptions;

    /**
     * @var ?array<RetrieveCharges> $charges
     */
    #[JsonProperty('charges'), ArrayType([RetrieveCharges::class])]
    public ?array $charges;

    /**
     * @var ?bool $subscribed A boolean indicating whether an account includes a subscription or not.
     */
    #[JsonProperty('subscribed')]
    public ?bool $subscribed;

    /**
     * @var ?string $result Indicates that the request has succeeded or failed.
     */
    #[JsonProperty('result')]
    public ?string $result;

    /**
     * @var ?string $taxExemptionData Tax exemption details, optional.
     */
    #[JsonProperty('taxExemptionData')]
    public ?string $taxExemptionData;

    /**
     * @param array{
     *   id: string,
     *   account: string,
     *   action?: ?string,
     *   contact?: ?GetOneAccountContact,
     *   address?: ?GetOneAccountAddress,
     *   language?: ?string,
     *   country?: ?string,
     *   lookup?: ?GetOneAccountLookup,
     *   url?: ?string,
     *   payment?: ?GetOneAccountPayment,
     *   orders?: ?array<string>,
     *   subscriptions?: ?array<string>,
     *   charges?: ?array<RetrieveCharges>,
     *   subscribed?: ?bool,
     *   result?: ?string,
     *   taxExemptionData?: ?string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->id = $values['id'];
        $this->account = $values['account'];
        $this->action = $values['action'] ?? null;
        $this->contact = $values['contact'] ?? null;
        $this->address = $values['address'] ?? null;
        $this->language = $values['language'] ?? null;
        $this->country = $values['country'] ?? null;
        $this->lookup = $values['lookup'] ?? null;
        $this->url = $values['url'] ?? null;
        $this->payment = $values['payment'] ?? null;
        $this->orders = $values['orders'] ?? null;
        $this->subscriptions = $values['subscriptions'] ?? null;
        $this->charges = $values['charges'] ?? null;
        $this->subscribed = $values['subscribed'] ?? null;
        $this->result = $values['result'] ?? null;
        $this->taxExemptionData = $values['taxExemptionData'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
