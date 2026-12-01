## 2.0.0 - 2026-12-01
### Breaking Changes
* **`ProductsClient::createOrUpdate()`** now returns `?CreateOrUpdateProductsResponse` instead of `CreateProductsResponse|UpdateProductsResponse|null`; replace any type-checks or references to `CreateProductsResponse` or `UpdateProductsResponse` with the new unified class.
* **`CancelSurveyClient::retrieve()`** now returns `?CancelSurveyResponse` instead of `CancelSurveyReasonsResponse|CancelSurveyRecordedResponse|null`; replace references to the two old classes with `CancelSurveyResponse`, which exposes both `reasons` and `cancelSurvey` as nullable fields.
* **`TaxResult::$items`** is now `?array<TaxResultItem>` instead of a union of `TaxResultItemSuccess|TaxResultItemError`; `TaxResultItem` now carries an optional `error` field — update any `instanceof` checks accordingly.
* **`TaxResultItemError`** no longer wraps a nested `TaxResultItemErrorError $error` object; the error message is now directly available as `?string $message` on `TaxResultItemError` itself.
* **Removed classes**: `CreateProductsResponse`, `UpdateProductsResponse`, `CancelSurveyReasonsResponse`, `CancelSurveyRecordedResponse`, `TaxResultItemSuccess`, `TaxResultItemErrorError`, and several related sub-types — remove any direct references to these classes.
### Added
* **`AddCodesSuccessResponse::$error`**, **`DeleteCodesSuccessResponse::$error`**, and **`DeleteCouponSuccessResponse::$error`** new optional string fields surface the failure reason when a 200 OK response contains `result: error`.
* **`Error` enum case** added to `AddCodesSuccessResponseResult`, `DeleteCodesSuccessResponseResult`, and `DeleteCouponSuccessResponseResult` to represent operation-level failures returned with HTTP 200.

