<?php

namespace DFS\Subscriptions;

use DFS\Subscriptions\Coterm\CotermClient;
use DFS\Subscriptions\ProformaInvoice\ProformaInvoiceClient;
use DFS\Subscriptions\CancelSurvey\CancelSurveyClient;
use Psr\Http\Client\ClientInterface;
use DFS\Core\Client\RawClient;
use DFS\Subscriptions\Requests\ListSubscriptionsRequest;
use DFS\Types\GetAllSubscriptionsInstancesResponse;
use DFS\Exceptions\FastspringException;
use DFS\Exceptions\FastspringApiException;
use DFS\Core\Json\JsonSerializer;
use DFS\Core\Json\JsonApiRequest;
use DFS\Environments;
use DFS\Core\Client\HttpMethod;
use JsonException;
use Psr\Http\Client\ClientExceptionInterface;
use DFS\Subscriptions\Requests\UpdateSubscriptionsRequest;
use DFS\Types\UpdateSubscriptionResponse;
use DFS\Subscriptions\Requests\EstimateSubscriptionsRequest;
use DFS\Types\EstimateSubscriptionSuccessResponse;
use DFS\Subscriptions\Requests\TransferSubscriptionsRequest;
use DFS\Types\TransferSubscriptionSuccessResponse;
use DFS\Subscriptions\Requests\RetrieveSubscriptionsRequest;
use DFS\Types\GetASubscriptionResponse;
use DFS\Subscriptions\Requests\CancelSubscriptionsRequest;
use DFS\Types\CancelSubscriptionResponse;
use DFS\Types\SubscriptionEntriesResponseItem;
use DFS\Core\Json\JsonDecoder;
use DFS\Subscriptions\Requests\ChargeSubscriptionRequest;
use DFS\Types\ChargeSubscriptionResponse;
use DFS\Subscriptions\Requests\PauseSubscriptionRequest;
use DFS\Types\PauseSubscriptionResponse;
use DFS\Types\ResumeSubscriptionResponse;
use DFS\Types\ConvertExpiredTrialWithoutPaymentMethodResponse;
use DFS\Subscriptions\Requests\ListHistorySubscriptionsRequest;
use DFS\Types\SubscriptionHistoryResponse;

class SubscriptionsClient
{
    /**
     * @var CotermClient $coterm
     */
    public CotermClient $coterm;

    /**
     * @var ProformaInvoiceClient $proformaInvoice
     */
    public ProformaInvoiceClient $proformaInvoice;

    /**
     * @var CancelSurveyClient $cancelSurvey
     */
    public CancelSurveyClient $cancelSurvey;

    /**
     * @var array{
     *   baseUrl?: string,
     *   client?: ClientInterface,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     * } $options @phpstan-ignore-next-line Property is used in endpoint methods via HttpEndpointGenerator
     */
    private array $options;

    /**
     * @var RawClient $client
     */
    private RawClient $client;

    /**
     * @param RawClient $client
     * @param ?array{
     *   baseUrl?: string,
     *   client?: ClientInterface,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     * } $options
     */
    public function __construct(
        RawClient $client,
        ?array $options = null,
    ) {
        $this->client = $client;
        $this->options = $options ?? [];
        $this->coterm = new CotermClient($this->client, $this->options);
        $this->proformaInvoice = new ProformaInvoiceClient($this->client, $this->options);
        $this->cancelSurvey = new CancelSurveyClient($this->client, $this->options);
    }

    /**
     * Returns a list of all subscription IDs.
     *
     * Example:
     * ```php
     * $client->subscriptions->list(
     *     new ListSubscriptionsRequest([
     *         'accountId' => 'abCdE1FGH2Hij3KLMnOpqR',
     *         'begin' => new DateTime('2025-01-01'),
     *         'end' => new DateTime('2025-12-31'),
     *         'products' => 'product-12345',
     *         'page' => 1,
     *         'limit' => 50,
     *     ]),
     * );
     * ```
     *
     * @param ListSubscriptionsRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?GetAllSubscriptionsInstancesResponse
     * @throws FastspringException
     * @throws FastspringApiException
     */
    public function list(ListSubscriptionsRequest $request = new ListSubscriptionsRequest(), ?array $options = null): ?GetAllSubscriptionsInstancesResponse
    {
        $options = array_merge($this->options, $options ?? []);
        $query = [];
        if ($request->accountId != null) {
            $query['accountId'] = $request->accountId;
        }
        if ($request->begin != null) {
            $query['begin'] = JsonSerializer::serializeDate($request->begin);
        }
        if ($request->end != null) {
            $query['end'] = JsonSerializer::serializeDate($request->end);
        }
        if ($request->event != null) {
            $query['event'] = $request->event;
        }
        if ($request->products != null) {
            $query['products'] = $request->products;
        }
        if ($request->scope != null) {
            $query['scope'] = $request->scope;
        }
        if ($request->status != null) {
            $query['status'] = $request->status;
        }
        if ($request->page != null) {
            $query['page'] = $request->page;
        }
        if ($request->limit != null) {
            $query['limit'] = $request->limit;
        }
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Production->value,
                    path: "subscriptions",
                    method: HttpMethod::GET,
                    query: $query,
                ),
                $options,
            );
            $statusCode = $response->getStatusCode();
            if ($statusCode >= 200 && $statusCode < 400) {
                $json = $response->getBody()->getContents();
                if (empty($json)) {
                    return null;
                }
                return GetAllSubscriptionsInstancesResponse::fromJson($json);
            }
        } catch (JsonException $e) {
            throw new FastspringException(message: "Failed to deserialize response: {$e->getMessage()}", previous: $e);
        } catch (ClientExceptionInterface $e) {
            throw new FastspringException(message: $e->getMessage(), previous: $e);
        }
        throw new FastspringApiException(
            message: 'API request failed',
            statusCode: $statusCode,
            body: $response->getBody()->getContents(),
        );
    }

    /**
     * Updates active subscriptions, including product changes, discounts, add-ons, renewal settings, and more.
     *
     * Example:
     * ```php
     * $client->subscriptions->update(
     *     new UpdateSubscriptionsRequest([
     *         'subscriptions' => [
     *             new UpdateSubscriptionsRequestSubscriptionsItem([
     *                 'subscription' => 'aBCDE12fGH3iJkL4mNOpqr',
     *                 'product' => 'new-monthly-subscription',
     *                 'quantity' => 1,
     *                 'coupons' => [
     *                     'coupon_code',
     *                 ],
     *                 'prorate' => true,
     *             ]),
     *         ],
     *     ]),
     * );
     * ```
     *
     * @param UpdateSubscriptionsRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?UpdateSubscriptionResponse
     * @throws FastspringException
     * @throws FastspringApiException
     */
    public function update(UpdateSubscriptionsRequest $request, ?array $options = null): ?UpdateSubscriptionResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Production->value,
                    path: "subscriptions",
                    method: HttpMethod::POST,
                    body: $request,
                ),
                $options,
            );
            $statusCode = $response->getStatusCode();
            if ($statusCode >= 200 && $statusCode < 400) {
                $json = $response->getBody()->getContents();
                if (empty($json)) {
                    return null;
                }
                return UpdateSubscriptionResponse::fromJson($json);
            }
        } catch (JsonException $e) {
            throw new FastspringException(message: "Failed to deserialize response: {$e->getMessage()}", previous: $e);
        } catch (ClientExceptionInterface $e) {
            throw new FastspringException(message: $e->getMessage(), previous: $e);
        }
        throw new FastspringApiException(
            message: 'API request failed',
            statusCode: $statusCode,
            body: $response->getBody()->getContents(),
        );
    }

    /**
     * Generates a preview of the estimated charges, credits, or refunds for a subscription before making any changes.
     *
     * This endpoint returns a prorated estimate for only one subscription per request.
     *
     * Example:
     * ```php
     * $client->subscriptions->estimate(
     *     new EstimateSubscriptionsRequest([
     *         'subscription' => 'aBCDE12fGH3iJkL4mNOpqr',
     *         'product' => 'hulu',
     *         'quantity' => 1,
     *         'pricing' => new EstimateSubscriptionsRequestPricing([
     *             'price' => new EstimateSubscriptionsRequestPricingPrice([
     *                 'usd' => 50,
     *                 'eur' => 45,
     *             ]),
     *         ]),
     *         'addons' => [
     *             new EstimateSubscriptionsRequestAddonsItem([
     *                 'product' => 'extra-storage',
     *                 'quantity' => 2,
     *                 'pricing' => new EstimateSubscriptionsRequestAddonsItemPricing([
     *                     'price' => new EstimateSubscriptionsRequestAddonsItemPricingPrice([
     *                         'usd' => 5,
     *                         'eur' => 4.5,
     *                     ]),
     *                 ]),
     *             ]),
     *         ],
     *         'prorate' => true,
     *         'coupons' => [
     *             '20AMOFF',
     *         ],
     *     ]),
     * );
     * ```
     *
     * @param EstimateSubscriptionsRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?EstimateSubscriptionSuccessResponse
     * @throws FastspringException
     * @throws FastspringApiException
     */
    public function estimate(EstimateSubscriptionsRequest $request, ?array $options = null): ?EstimateSubscriptionSuccessResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Production->value,
                    path: "subscriptions/estimate",
                    method: HttpMethod::POST,
                    body: $request,
                ),
                $options,
            );
            $statusCode = $response->getStatusCode();
            if ($statusCode >= 200 && $statusCode < 400) {
                $json = $response->getBody()->getContents();
                if (empty($json)) {
                    return null;
                }
                return EstimateSubscriptionSuccessResponse::fromJson($json);
            }
        } catch (JsonException $e) {
            throw new FastspringException(message: "Failed to deserialize response: {$e->getMessage()}", previous: $e);
        } catch (ClientExceptionInterface $e) {
            throw new FastspringException(message: $e->getMessage(), previous: $e);
        }
        throw new FastspringApiException(
            message: 'API request failed',
            statusCode: $statusCode,
            body: $response->getBody()->getContents(),
        );
    }

    /**
     * Transfers up to 20 subscriptions from a source account to a target account within the same `siteId`.
     *
     *
     *
     *   - `sourceAccountId` and `targetAccountId` (if provided) must reference the same `siteId`.
     *   - A maximum of 20 subscriptions can be transferred per request.
     *
     *
     * In the “Try It!” panel, open the **EXAMPLES** dropdown to select a request example:
     *
     *
     *
     *   | **Request example**             | **When to use it**                                                                                          |
     *   | ---------------------------- | ---------------------------------------------------------------------------------------------------------- |
     *   | New Account Transfer     | Create a new target account **and** transfer subscriptions in one call.                                     |
     *   | Existing Account Transfer | Transfer subscriptions to an **existing** target account.                                                  |
     *
     * Example:
     * ```php
     * $client->subscriptions->transfer(
     *     new TransferSubscriptionsRequest([
     *         'initiatedBy' => 'first.last@domain.com',
     *         'sourceAccountId' => 'aAB0cdefGHiJkL0m8n8OpQ',
     *         'targetAccount' => new TransferSubscriptionsRequestTargetAccount([
     *             'email' => 'first.last@domain.com',
     *             'account' => new TransferSubscriptionsRequestTargetAccountAccount([
     *                 'firstName' => 'First',
     *                 'lastName' => 'Last',
     *                 'company' => 'Company Name',
     *                 'phone' => '555-555-5555',
     *                 'language' => 'en',
     *                 'address' => new TransferSubscriptionsRequestTargetAccountAccountAddress([
     *                     'line1' => '123 Main Street',
     *                     'city' => 'Santa Barbara',
     *                     'region' => 'US-CA',
     *                     'country' => 'US',
     *                     'postalCode' => '93101',
     *                 ]),
     *             ]),
     *         ]),
     *         'subscriptions' => [
     *             '1abc2DE_FGhIjKLm3NoPQR',
     *             '12cDfgHIjKLmNOPqRs_tUV',
     *         ],
     *     ]),
     * );
     * ```
     *
     * @param TransferSubscriptionsRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?TransferSubscriptionSuccessResponse
     * @throws FastspringException
     * @throws FastspringApiException
     */
    public function transfer(TransferSubscriptionsRequest $request, ?array $options = null): ?TransferSubscriptionSuccessResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Production->value,
                    path: "subscriptions/transfer",
                    method: HttpMethod::POST,
                    body: $request,
                ),
                $options,
            );
            $statusCode = $response->getStatusCode();
            if ($statusCode >= 200 && $statusCode < 400) {
                $json = $response->getBody()->getContents();
                if (empty($json)) {
                    return null;
                }
                return TransferSubscriptionSuccessResponse::fromJson($json);
            }
        } catch (JsonException $e) {
            throw new FastspringException(message: "Failed to deserialize response: {$e->getMessage()}", previous: $e);
        } catch (ClientExceptionInterface $e) {
            throw new FastspringException(message: $e->getMessage(), previous: $e);
        }
        throw new FastspringApiException(
            message: 'API request failed',
            statusCode: $statusCode,
            body: $response->getBody()->getContents(),
        );
    }

    /**
     * Retrieves the details of a subscription with the given `subscription_id`.
     *
     * Example:
     * ```php
     * $client->subscriptions->retrieve(
     *     '1abc2DE_FGhIjKLm3NoPQR',
     *     new RetrieveSubscriptionsRequest([
     *         'accountId' => 'abCdE1FGH2Hij3KLMnOpqR',
     *         'begin' => new DateTime('2025-01-01'),
     *         'end' => new DateTime('2025-12-31'),
     *         'products' => 'product-12345',
     *     ]),
     * );
     * ```
     *
     * @param string $subscriptionId Unique identifier for the subscription.
     * @param RetrieveSubscriptionsRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?GetASubscriptionResponse
     * @throws FastspringException
     * @throws FastspringApiException
     */
    public function retrieve(string $subscriptionId, RetrieveSubscriptionsRequest $request = new RetrieveSubscriptionsRequest(), ?array $options = null): ?GetASubscriptionResponse
    {
        $options = array_merge($this->options, $options ?? []);
        $query = [];
        if ($request->accountId != null) {
            $query['accountId'] = $request->accountId;
        }
        if ($request->begin != null) {
            $query['begin'] = JsonSerializer::serializeDate($request->begin);
        }
        if ($request->end != null) {
            $query['end'] = JsonSerializer::serializeDate($request->end);
        }
        if ($request->event != null) {
            $query['event'] = $request->event;
        }
        if ($request->products != null) {
            $query['products'] = $request->products;
        }
        if ($request->scope != null) {
            $query['scope'] = $request->scope;
        }
        if ($request->status != null) {
            $query['status'] = $request->status;
        }
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Production->value,
                    path: "subscriptions/{$subscriptionId}",
                    method: HttpMethod::GET,
                    query: $query,
                ),
                $options,
            );
            $statusCode = $response->getStatusCode();
            if ($statusCode >= 200 && $statusCode < 400) {
                $json = $response->getBody()->getContents();
                if (empty($json)) {
                    return null;
                }
                return GetASubscriptionResponse::fromJson($json);
            }
        } catch (JsonException $e) {
            throw new FastspringException(message: "Failed to deserialize response: {$e->getMessage()}", previous: $e);
        } catch (ClientExceptionInterface $e) {
            throw new FastspringException(message: $e->getMessage(), previous: $e);
        }
        throw new FastspringApiException(
            message: 'API request failed',
            statusCode: $statusCode,
            body: $response->getBody()->getContents(),
        );
    }

    /**
     * Cancels an active subscription with the given `subscription_id`.
     *
     * Example:
     * ```php
     * $client->subscriptions->cancel(
     *     '1abc2DE_FGhIjKLm3NoPQR',
     *     new CancelSubscriptionsRequest([]),
     * );
     * ```
     *
     * @param string $subscriptionId Unique identifier for the subscription.
     * @param CancelSubscriptionsRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?CancelSubscriptionResponse
     * @throws FastspringException
     * @throws FastspringApiException
     */
    public function cancel(string $subscriptionId, CancelSubscriptionsRequest $request = new CancelSubscriptionsRequest(), ?array $options = null): ?CancelSubscriptionResponse
    {
        $options = array_merge($this->options, $options ?? []);
        $query = [];
        if ($request->billingPeriod != null) {
            $query['billingPeriod'] = $request->billingPeriod;
        }
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Production->value,
                    path: "subscriptions/{$subscriptionId}",
                    method: HttpMethod::DELETE,
                    query: $query,
                ),
                $options,
            );
            $statusCode = $response->getStatusCode();
            if ($statusCode >= 200 && $statusCode < 400) {
                $json = $response->getBody()->getContents();
                if (empty($json)) {
                    return null;
                }
                return CancelSubscriptionResponse::fromJson($json);
            }
        } catch (JsonException $e) {
            throw new FastspringException(message: "Failed to deserialize response: {$e->getMessage()}", previous: $e);
        } catch (ClientExceptionInterface $e) {
            throw new FastspringException(message: $e->getMessage(), previous: $e);
        }
        throw new FastspringApiException(
            message: 'API request failed',
            statusCode: $statusCode,
            body: $response->getBody()->getContents(),
        );
    }

    /**
     * Returns an array of order objects associated with the given `subscription_id`.
     *
     * Each order object provides detailed information about transactions related to the subscription, including:
     * - **Original Order**: The initial purchase associated with the subscription.
     * - **Rebills**: Recurring transactions for subscription renewals.
     * - **Prorations and Edits**: Transactions related to prorated adjustments or subscription changes.
     *
     * Example:
     * ```php
     * $client->subscriptions->listEntries(
     *     '1abc2DE_FGhIjKLm3NoPQR',
     * );
     * ```
     *
     * @param string $subscriptionId Unique identifier for the subscription.
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?array<SubscriptionEntriesResponseItem>
     * @throws FastspringException
     * @throws FastspringApiException
     */
    public function listEntries(string $subscriptionId, ?array $options = null): ?array
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Production->value,
                    path: "subscriptions/{$subscriptionId}/entries",
                    method: HttpMethod::GET,
                ),
                $options,
            );
            $statusCode = $response->getStatusCode();
            if ($statusCode >= 200 && $statusCode < 400) {
                $json = $response->getBody()->getContents();
                if (empty($json)) {
                    return null;
                }
                return JsonDecoder::decodeArray($json, [SubscriptionEntriesResponseItem::class]); // @phpstan-ignore-line
            }
        } catch (JsonException $e) {
            throw new FastspringException(message: "Failed to deserialize response: {$e->getMessage()}", previous: $e);
        } catch (ClientExceptionInterface $e) {
            throw new FastspringException(message: $e->getMessage(), previous: $e);
        }
        throw new FastspringApiException(
            message: 'API request failed',
            statusCode: $statusCode,
            body: $response->getBody()->getContents(),
        );
    }

    /**
     * Charges a customer for their [managed subscription](https://developer.fastspring.com/docs/managed-subscriptions-and-usage-based-billing).
     *
     * This API processes charges immediately and sends notifications to the customer. It is used for managed subscriptions that rely on seller actions for charges, reminders, and deactivation, with no internal subscription date tracking.
     *
     * For large rebill volumes (e.g., January 1st annual renewals), we recommend to divide workloads into batches and call the endpoint sequentially, waiting for each batch to complete.Partial failures in a batch are detailed in the response for each subscription.
     *
     * **Note:** Routine payment failures (e.g., insufficient funds, soft decline) are now returned with a `200` status instead of `400`. The per-subscription `result` field indicates whether that subscription succeeded or failed; see the `error` object for failure details. `400` is now reserved for requests that were rejected outright — a hard decline blocking retry until the payment method is updated, or a subscription that has exceeded its max retry limit.
     *
     * Example:
     * ```php
     * $client->subscriptions->rebill(
     *     new ChargeSubscriptionRequest([
     *         'subscriptions' => [
     *             new ChargeSubscriptionRequestSubscriptionsItem([
     *                 'subscription' => 'subscription-id',
     *             ]),
     *         ],
     *     ]),
     * );
     * ```
     *
     * @param ChargeSubscriptionRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?ChargeSubscriptionResponse
     * @throws FastspringException
     * @throws FastspringApiException
     */
    public function rebill(ChargeSubscriptionRequest $request, ?array $options = null): ?ChargeSubscriptionResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Production->value,
                    path: "subscriptions/charge",
                    method: HttpMethod::POST,
                    body: $request,
                ),
                $options,
            );
            $statusCode = $response->getStatusCode();
            if ($statusCode >= 200 && $statusCode < 400) {
                $json = $response->getBody()->getContents();
                if (empty($json)) {
                    return null;
                }
                return ChargeSubscriptionResponse::fromJson($json);
            }
        } catch (JsonException $e) {
            throw new FastspringException(message: "Failed to deserialize response: {$e->getMessage()}", previous: $e);
        } catch (ClientExceptionInterface $e) {
            throw new FastspringException(message: $e->getMessage(), previous: $e);
        }
        throw new FastspringApiException(
            message: 'API request failed',
            statusCode: $statusCode,
            body: $response->getBody()->getContents(),
        );
    }

    /**
     * Pauses a subscription with the given `subscription_id`.
     *
     * The subscription pauses on the next billing cycle date and transitions to a "paused" status instead of charging the customer.
     *
     * Example:
     * ```php
     * $client->subscriptions->pause(
     *     '1abc2DE_FGhIjKLm3NoPQR',
     *     new PauseSubscriptionRequest([
     *         'pausePeriodCount' => 2,
     *     ]),
     * );
     * ```
     *
     * @param string $subscriptionId Unique identifier for the subscription.
     * @param PauseSubscriptionRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?PauseSubscriptionResponse
     * @throws FastspringException
     * @throws FastspringApiException
     */
    public function pause(string $subscriptionId, PauseSubscriptionRequest $request, ?array $options = null): ?PauseSubscriptionResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Production->value,
                    path: "subscriptions/{$subscriptionId}/pause",
                    method: HttpMethod::POST,
                    body: $request,
                ),
                $options,
            );
            $statusCode = $response->getStatusCode();
            if ($statusCode >= 200 && $statusCode < 400) {
                $json = $response->getBody()->getContents();
                if (empty($json)) {
                    return null;
                }
                return PauseSubscriptionResponse::fromJson($json);
            }
        } catch (JsonException $e) {
            throw new FastspringException(message: "Failed to deserialize response: {$e->getMessage()}", previous: $e);
        } catch (ClientExceptionInterface $e) {
            throw new FastspringException(message: $e->getMessage(), previous: $e);
        }
        throw new FastspringApiException(
            message: 'API request failed',
            statusCode: $statusCode,
            body: $response->getBody()->getContents(),
        );
    }

    /**
     * Resumes a subscription that has been scheduled for a pause.
     *
     * If you cancel an upcoming pause, FastSpring will immediately charge the customer and start a new billing cycle.
     *
     * Example:
     * ```php
     * $client->subscriptions->resume(
     *     '1abc2DE_FGhIjKLm3NoPQR',
     * );
     * ```
     *
     * @param string $subscriptionId Unique identifier for the subscription.
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?ResumeSubscriptionResponse
     * @throws FastspringException
     * @throws FastspringApiException
     */
    public function resume(string $subscriptionId, ?array $options = null): ?ResumeSubscriptionResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Production->value,
                    path: "subscriptions/{$subscriptionId}/resume",
                    method: HttpMethod::POST,
                ),
                $options,
            );
            $statusCode = $response->getStatusCode();
            if ($statusCode >= 200 && $statusCode < 400) {
                $json = $response->getBody()->getContents();
                if (empty($json)) {
                    return null;
                }
                return ResumeSubscriptionResponse::fromJson($json);
            }
        } catch (JsonException $e) {
            throw new FastspringException(message: "Failed to deserialize response: {$e->getMessage()}", previous: $e);
        } catch (ClientExceptionInterface $e) {
            throw new FastspringException(message: $e->getMessage(), previous: $e);
        }
        throw new FastspringApiException(
            message: 'API request failed',
            statusCode: $statusCode,
            body: $response->getBody()->getContents(),
        );
    }

    /**
     * Creates a session that allows a buyer to reactivate a trial subscription and convert it to a paid subscription.
     *
     * **Preconditions:**
     *
     * - The subscription is a trial without any payment method added.
     * - The subscription was deactivated because the trial period ended without a payment method being added.
     * - The subscription conversion period is still active.
     * - Conversion is enabled for the subscription.
     * - The reactivation request is made within the allowed conversion period: Deactivation date + conversion days <= API call date.
     *
     * Example:
     * ```php
     * $client->subscriptions->convert(
     *     '1abc2DE_FGhIjKLm3NoPQR',
     * );
     * ```
     *
     * @param string $subscriptionId Unique identifier for the subscription.
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?ConvertExpiredTrialWithoutPaymentMethodResponse
     * @throws FastspringException
     * @throws FastspringApiException
     */
    public function convert(string $subscriptionId, ?array $options = null): ?ConvertExpiredTrialWithoutPaymentMethodResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Production->value,
                    path: "subscriptions/{$subscriptionId}/convert",
                    method: HttpMethod::POST,
                ),
                $options,
            );
            $statusCode = $response->getStatusCode();
            if ($statusCode >= 200 && $statusCode < 400) {
                $json = $response->getBody()->getContents();
                if (empty($json)) {
                    return null;
                }
                return ConvertExpiredTrialWithoutPaymentMethodResponse::fromJson($json);
            }
        } catch (JsonException $e) {
            throw new FastspringException(message: "Failed to deserialize response: {$e->getMessage()}", previous: $e);
        } catch (ClientExceptionInterface $e) {
            throw new FastspringException(message: $e->getMessage(), previous: $e);
        }
        throw new FastspringApiException(
            message: 'API request failed',
            statusCode: $statusCode,
            body: $response->getBody()->getContents(),
        );
    }

    /**
     * Returns an array of subscription plan change history entries, detailing what changed, when the change occurred, and how it was modified.
     *
     * Example:
     * ```php
     * $client->subscriptions->listHistory(
     *     '1abc2DE_FGhIjKLm3NoPQR',
     *     new ListHistorySubscriptionsRequest([]),
     * );
     * ```
     *
     * @param string $subscriptionId Unique identifier for the subscription.
     * @param ListHistorySubscriptionsRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?SubscriptionHistoryResponse
     * @throws FastspringException
     * @throws FastspringApiException
     */
    public function listHistory(string $subscriptionId, ListHistorySubscriptionsRequest $request = new ListHistorySubscriptionsRequest(), ?array $options = null): ?SubscriptionHistoryResponse
    {
        $options = array_merge($this->options, $options ?? []);
        $query = [];
        if ($request->scope != null) {
            $query['scope'] = $request->scope;
        }
        if ($request->order != null) {
            $query['order'] = $request->order;
        }
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Production->value,
                    path: "subscriptions/{$subscriptionId}/history",
                    method: HttpMethod::GET,
                    query: $query,
                ),
                $options,
            );
            $statusCode = $response->getStatusCode();
            if ($statusCode >= 200 && $statusCode < 400) {
                $json = $response->getBody()->getContents();
                if (empty($json)) {
                    return null;
                }
                return SubscriptionHistoryResponse::fromJson($json);
            }
        } catch (JsonException $e) {
            throw new FastspringException(message: "Failed to deserialize response: {$e->getMessage()}", previous: $e);
        } catch (ClientExceptionInterface $e) {
            throw new FastspringException(message: $e->getMessage(), previous: $e);
        }
        throw new FastspringApiException(
            message: 'API request failed',
            statusCode: $statusCode,
            body: $response->getBody()->getContents(),
        );
    }
}
