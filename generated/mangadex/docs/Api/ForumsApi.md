# OpenAPI\Client\ForumsApi

All URIs are relative to https://api.mangadex.org, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**forumsThreadCreate()**](ForumsApi.md#forumsThreadCreate) | **POST** /forums/thread | Create forums thread |


## `forumsThreadCreate()`

```php
forumsThreadCreate($forums_thread_create_request): \OpenAPI\Client\Model\ForumsThreadResponse
```

Create forums thread

Creates a thread in the forums for the given resource, which backs the comments functionality. A thread is only created if it doesn't exist yet; otherwise the preexisting thread is returned.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: Bearer
$config = OpenAPI\Client\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new OpenAPI\Client\Api\ForumsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$forums_thread_create_request = new \OpenAPI\Client\Model\ForumsThreadCreateRequest(); // \OpenAPI\Client\Model\ForumsThreadCreateRequest

try {
    $result = $apiInstance->forumsThreadCreate($forums_thread_create_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ForumsApi->forumsThreadCreate: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **forums_thread_create_request** | [**\OpenAPI\Client\Model\ForumsThreadCreateRequest**](../Model/ForumsThreadCreateRequest.md)|  | [optional] |

### Return type

[**\OpenAPI\Client\Model\ForumsThreadResponse**](../Model/ForumsThreadResponse.md)

### Authorization

[Bearer](../../README.md#Bearer)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)
