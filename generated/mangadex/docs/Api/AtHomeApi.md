# OpenAPI\Client\AtHomeApi

All URIs are relative to https://api.mangadex.org, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**getAtHomeServerChapterId()**](AtHomeApi.md#getAtHomeServerChapterId) | **GET** /at-home/server/{chapterId} | Get MangaDex@Home server URL |


## `getAtHomeServerChapterId()`

```php
getAtHomeServerChapterId($chapter_id, $force_port443): \OpenAPI\Client\Model\GetAtHomeServerChapterId200Response
```

Get MangaDex@Home server URL

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');



$apiInstance = new OpenAPI\Client\Api\AtHomeApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client()
);
$chapter_id = 'chapter_id_example'; // string | Chapter ID
$force_port443 = false; // bool | Force selecting from MangaDex@Home servers that use the standard HTTPS port 443.  While the conventional port for HTTPS traffic is 443 and servers are encouraged to use it, it is not a hard requirement as it technically isn't anything special.  However, some misbehaving school/office network will at time block traffic to non-standard ports, and setting this flag to `true` will ensure selection of a server that uses these.

try {
    $result = $apiInstance->getAtHomeServerChapterId($chapter_id, $force_port443);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AtHomeApi->getAtHomeServerChapterId: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **chapter_id** | **string**| Chapter ID | |
| **force_port443** | **bool**| Force selecting from MangaDex@Home servers that use the standard HTTPS port 443.  While the conventional port for HTTPS traffic is 443 and servers are encouraged to use it, it is not a hard requirement as it technically isn&#39;t anything special.  However, some misbehaving school/office network will at time block traffic to non-standard ports, and setting this flag to &#x60;true&#x60; will ensure selection of a server that uses these. | [optional] [default to false] |

### Return type

[**\OpenAPI\Client\Model\GetAtHomeServerChapterId200Response**](../Model/GetAtHomeServerChapterId200Response.md)

### Authorization

No authorization required

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)
