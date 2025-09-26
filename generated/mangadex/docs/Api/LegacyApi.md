# OpenAPI\Client\LegacyApi

All URIs are relative to https://api.mangadex.org, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**postLegacyMapping()**](LegacyApi.md#postLegacyMapping) | **POST** /legacy/mapping | Legacy ID mapping |


## `postLegacyMapping()`

```php
postLegacyMapping($content_type, $mapping_id_body): \OpenAPI\Client\Model\MappingIdResponse
```

Legacy ID mapping

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');



$apiInstance = new OpenAPI\Client\Api\LegacyApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client()
);
$content_type = 'application/json'; // string
$mapping_id_body = new \OpenAPI\Client\Model\MappingIdBody(); // \OpenAPI\Client\Model\MappingIdBody | The size of the body is limited to 10KB.

try {
    $result = $apiInstance->postLegacyMapping($content_type, $mapping_id_body);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling LegacyApi->postLegacyMapping: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **content_type** | **string**|  | [default to &#39;application/json&#39;] |
| **mapping_id_body** | [**\OpenAPI\Client\Model\MappingIdBody**](../Model/MappingIdBody.md)| The size of the body is limited to 10KB. | [optional] |

### Return type

[**\OpenAPI\Client\Model\MappingIdResponse**](../Model/MappingIdResponse.md)

### Authorization

No authorization required

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)
