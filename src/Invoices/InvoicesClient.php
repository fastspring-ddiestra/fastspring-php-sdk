<?php

namespace DFS\Invoices;

use Psr\Http\Client\ClientInterface;
use DFS\Core\Client\RawClient;
use DFS\Invoices\Requests\InvoiceRequest;
use DFS\Types\InvoicePostResponse;
use DFS\Exceptions\FastspringException;
use DFS\Exceptions\FastspringApiException;
use DFS\Core\Json\JsonApiRequest;
use DFS\Environments;
use DFS\Core\Client\HttpMethod;
use JsonException;
use Psr\Http\Client\ClientExceptionInterface;
use DFS\Types\InvoiceGetResponse;

class InvoicesClient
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
     * Creates and finalizes a new invoice with custom contacts, items, pricing, and optional payment configuration.
     *
     * This endpoint returns a detailed invoice object, including totals, payment URLs, and contact metadata, based on the request body provided.
     *
     * Example:
     * ```php
     * $client->invoices->create(
     *     new InvoiceRequest([
     *         'currencyCode' => 'USD',
     *         'languageCode' => 'en',
     *         'autoConvertPaymentCurrency' => true,
     *         'contacts' => [
     *             new InvoiceRequestContactsItem([
     *                 'contactType' => InvoiceRequestContactsItemContactType::DeliverTo->value,
     *                 'contact' => new InvoiceRequestContact([
     *                     'email' => 'recipient@example.com',
     *                     'firstName' => 'John',
     *                     'lastName' => 'Smith',
     *                     'phoneNumber' => '+1 555 000-0001',
     *                     'companyName' => 'Example Company',
     *                     'website' => 'https://example.com',
     *                 ]),
     *                 'address' => new InvoiceRequestContactsItemAddress([
     *                     'addressLine1' => '123 Main Street',
     *                     'addressLine2' => 'Suite 100',
     *                     'city' => 'Metropolis',
     *                     'postalCode' => '12345',
     *                     'country' => 'US',
     *                 ]),
     *                 'organization' => new InvoiceRequestContactsItemOrganization([
     *                     'organizationName' => 'Example Company',
     *                     'organizationType' => 'S Corporation',
     *                 ]),
     *             ]),
     *             new InvoiceRequestContactsItem([
     *                 'contactType' => InvoiceRequestContactsItemContactType::BillTo->value,
     *                 'contact' => new InvoiceRequestContact([
     *                     'email' => 'billing@example.com',
     *                     'firstName' => 'Jane',
     *                     'lastName' => 'Doe',
     *                     'phoneNumber' => '+1 555 000-0002',
     *                     'companyName' => 'Sample Corp',
     *                     'website' => 'https://samplecorp.example',
     *                     'fullName' => 'Jane Doe',
     *                 ]),
     *                 'address' => new InvoiceRequestContactsItemAddress([
     *                     'addressLine1' => '456 Elm Street',
     *                     'addressLine2' => 'Building B',
     *                     'city' => 'Gotham',
     *                     'region' => 'CA',
     *                     'postalCode' => '90210',
     *                     'country' => 'US',
     *                 ]),
     *                 'organization' => new InvoiceRequestContactsItemOrganization([
     *                     'organizationName' => 'Sample Corp',
     *                     'organizationType' => 'Corporation',
     *                     'organizationReference' => 'REF-001',
     *                 ]),
     *             ]),
     *         ],
     *         'dueDate' => new DateTime('2026-12-01T00:00:00Z'),
     *         'invoiceNote' => 'Sample invoice note for reference.',
     *         'invoiceItems' => [
     *             new InvoiceRequestInvoiceItemsItem([
     *                 'productPath' => 'sample-product',
     *                 'quantity' => 4,
     *                 'sku' => 'SKU-123',
     *                 'useCatalogPricing' => true,
     *                 'display' => 'Sample Product Display Name',
     *                 'summary' => 'Short product summary here.',
     *                 'extendedItemDescription' => 'Extended product description with additional details.',
     *             ]),
     *         ],
     *         'paymentMethod' => 'CARD',
     *         'mode' => InvoiceRequestMode::Test->value,
     *         'tagsJson' => '{"costCenter": "CC-1042", "purchaseOrder": "PO-2026-Q2-0042"}',
     *     ]),
     * );
     * ```
     *
     * @param InvoiceRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?InvoicePostResponse
     * @throws FastspringException
     * @throws FastspringApiException
     */
    public function create(InvoiceRequest $request, ?array $options = null): ?InvoicePostResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Production->value,
                    path: "invoices/paymentInvoice",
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
                return InvoicePostResponse::fromJson($json);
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
     * Retrieves the full details of an invoice using its unique `invoiceId`.
     *
     * This endpoint returns all invoice metadata, contacts, items, organization info, and calculated financial totals including tax, discount, and shipping.
     *
     * Example:
     * ```php
     * $client->invoices->retrieve(
     *     'ABCD0EF1GHIJKLMNOPQRSTUVWXYZ',
     * );
     * ```
     *
     * @param string $invoiceId The unique identifier of the invoice to retrieve.
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?InvoiceGetResponse
     * @throws FastspringException
     * @throws FastspringApiException
     */
    public function retrieve(string $invoiceId, ?array $options = null): ?InvoiceGetResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Production->value,
                    path: "invoices/{$invoiceId}",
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
                return InvoiceGetResponse::fromJson($json);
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
