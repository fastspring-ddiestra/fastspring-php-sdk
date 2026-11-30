<?php

namespace DFS\Accounts;

use Psr\Http\Client\ClientInterface;
use DFS\Core\Client\RawClient;
use DFS\Accounts\Requests\ListAccountsRequest;
use DFS\Types\GetAllAccounts;
use DFS\Exceptions\FastspringException;
use DFS\Exceptions\FastspringApiException;
use DFS\Core\Json\JsonApiRequest;
use DFS\Environments;
use DFS\Core\Client\HttpMethod;
use JsonException;
use Psr\Http\Client\ClientExceptionInterface;
use DFS\Accounts\Requests\CreateOneAccountRequest;
use DFS\Types\CreateOneAccountResponse;
use DFS\Types\GetOneAccount;
use DFS\Accounts\Requests\UpdateOneAccountRequest;
use DFS\Types\UpdateOneAccountResponse;
use DFS\Accounts\Requests\RetrieveAuthenticateAccountsRequest;
use DFS\Types\AuthenticateAccount;

class AccountsClient
{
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
    }

    /**
     * Returns a list of your accounts.
     *
     * If no parameters are sent, the operation will return an array of account IDs.
     *
     * Example:
     * ```php
     * $client->accounts->list(
     *     new ListAccountsRequest([
     *         'email' => 'first.last@domain.com',
     *         'custom' => 'customKey',
     *         'global' => 'ab-Cd9e8F6ghiJ-Okl3M3n',
     *         'orderId' => 'aAB0cdefGHiJkL0m8n8OpQ',
     *         'orderReference' => 'ABC230906-7581-30108',
     *         'subscriptionId' => '84a1bCDEf86g_-HijK_LMN',
     *         'products' => 'product-testing',
     *         'refunds' => 'true',
     *         'limit' => 50,
     *         'page' => 1,
     *     ]),
     * );
     * ```
     *
     * @param ListAccountsRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?GetAllAccounts
     * @throws FastspringException
     * @throws FastspringApiException
     */
    public function list(ListAccountsRequest $request = new ListAccountsRequest(), ?array $options = null): ?GetAllAccounts
    {
        $options = array_merge($this->options, $options ?? []);
        $query = [];
        if ($request->email != null) {
            $query['email'] = $request->email;
        }
        if ($request->custom != null) {
            $query['custom'] = $request->custom;
        }
        if ($request->global != null) {
            $query['global'] = $request->global;
        }
        if ($request->orderId != null) {
            $query['orderId'] = $request->orderId;
        }
        if ($request->orderReference != null) {
            $query['orderReference'] = $request->orderReference;
        }
        if ($request->subscriptionId != null) {
            $query['subscriptionId'] = $request->subscriptionId;
        }
        if ($request->products != null) {
            $query['products'] = $request->products;
        }
        if ($request->subscriptions != null) {
            $query['subscriptions'] = $request->subscriptions;
        }
        if ($request->refunds != null) {
            $query['refunds'] = $request->refunds;
        }
        if ($request->limit != null) {
            $query['limit'] = $request->limit;
        }
        if ($request->page != null) {
            $query['page'] = $request->page;
        }
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Production->value,
                    path: "accounts",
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
                return GetAllAccounts::fromJson($json);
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
     * Creates a new account object.
     *
     * When you create an account, we recommend to include the customer's country. Some transactions may fail if you do not include it, as this field is required for specific payment methods.
     *
     * Example:
     * ```php
     * $client->accounts->create(
     *     new CreateOneAccountRequest([
     *         'contact' => new CreateOneAccountRequestContact([
     *             'first' => 'First',
     *             'last' => 'Last',
     *             'email' => 'first.last@domain.com',
     *         ]),
     *     ]),
     * );
     * ```
     *
     * @param CreateOneAccountRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?CreateOneAccountResponse
     * @throws FastspringException
     * @throws FastspringApiException
     */
    public function create(CreateOneAccountRequest $request, ?array $options = null): ?CreateOneAccountResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Production->value,
                    path: "accounts",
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
                return CreateOneAccountResponse::fromJson($json);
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
     * Returns the details of an account with the given `account_id`.
     *
     * Example:
     * ```php
     * $client->accounts->retrieve(
     *     'abcDEFgHiJklM1N-3OP9q',
     * );
     * ```
     *
     * @param string $accountId Unique identifier for the account.
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?GetOneAccount
     * @throws FastspringException
     * @throws FastspringApiException
     */
    public function retrieve(string $accountId, ?array $options = null): ?GetOneAccount
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Production->value,
                    path: "accounts/{$accountId}",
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
                return GetOneAccount::fromJson($json);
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
     * Updates an account by setting the values of the parameters passed. Any parameters not provided are left unchanged.
     *
     * Example:
     * ```php
     * $client->accounts->update(
     *     'account_id',
     *     new UpdateOneAccountRequest([]),
     * );
     * ```
     *
     * @param string $accountId Unique identifier for the account.
     * @param UpdateOneAccountRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?UpdateOneAccountResponse
     * @throws FastspringException
     * @throws FastspringApiException
     */
    public function update(string $accountId, UpdateOneAccountRequest $request = new UpdateOneAccountRequest(), ?array $options = null): ?UpdateOneAccountResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Production->value,
                    path: "accounts/{$accountId}",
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
                return UpdateOneAccountResponse::fromJson($json);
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
     * Returns the URL of a customer's Account Management Portal.
     *
     * To direct customers to land on the **Subscriptions** tab instead of the **Orders** tab, append <code>#/subscriptions</code> to the URL returned in the API response.
     *
     * Example:
     * ```php
     * $client->accounts->retrieveAuthenticate(
     *     'abcDEFgHiJklM1N-3OP9q',
     *     new RetrieveAuthenticateAccountsRequest([]),
     * );
     * ```
     *
     * @param string $accountId Unique identifier for the account.
     * @param RetrieveAuthenticateAccountsRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?AuthenticateAccount
     * @throws FastspringException
     * @throws FastspringApiException
     */
    public function retrieveAuthenticate(string $accountId, RetrieveAuthenticateAccountsRequest $request = new RetrieveAuthenticateAccountsRequest(), ?array $options = null): ?AuthenticateAccount
    {
        $options = array_merge($this->options, $options ?? []);
        $query = [];
        if ($request->sessionExpireMinutes != null) {
            $query['sessionExpireMinutes'] = $request->sessionExpireMinutes;
        }
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Production->value,
                    path: "accounts/{$accountId}/authenticate",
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
                return AuthenticateAccount::fromJson($json);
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
