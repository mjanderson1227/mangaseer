# OpenAPI\Client\ReportApi

All URIs are relative to https://api.mangadex.org, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**getReportReasonsByCategory()**](ReportApi.md#getReportReasonsByCategory) | **GET** /report/reasons/{category} | Get a list of report reasons |
| [**getReports()**](ReportApi.md#getReports) | **GET** /report | Get a list of reports by the user |
| [**postReport()**](ReportApi.md#postReport) | **POST** /report | Create a new Report |


## `getReportReasonsByCategory()`

```php
getReportReasonsByCategory($category): \OpenAPI\Client\Model\GetReportReasonsByCategory200Response
```

Get a list of report reasons

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: Bearer
$config = OpenAPI\Client\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new OpenAPI\Client\Api\ReportApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$category = 'category_example'; // string

try {
    $result = $apiInstance->getReportReasonsByCategory($category);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ReportApi->getReportReasonsByCategory: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **category** | **string**|  | |

### Return type

[**\OpenAPI\Client\Model\GetReportReasonsByCategory200Response**](../Model/GetReportReasonsByCategory200Response.md)

### Authorization

[Bearer](../../README.md#Bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getReports()`

```php
getReports($limit, $offset, $category, $reason_id, $object_id, $status, $order, $includes): \OpenAPI\Client\Model\ReportListResponse
```

Get a list of reports by the user

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: Bearer
$config = OpenAPI\Client\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new OpenAPI\Client\Api\ReportApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$limit = 10; // int
$offset = 56; // int
$category = 'category_example'; // string
$reason_id = 'reason_id_example'; // string
$object_id = 'object_id_example'; // string
$status = 'status_example'; // string
$order = new \OpenAPI\Client\Model\\OpenAPI\Client\Model\GetReportsOrderParameter(); // \OpenAPI\Client\Model\GetReportsOrderParameter
$includes = array('includes_example'); // string[]

try {
    $result = $apiInstance->getReports($limit, $offset, $category, $reason_id, $object_id, $status, $order, $includes);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ReportApi->getReports: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **limit** | **int**|  | [optional] [default to 10] |
| **offset** | **int**|  | [optional] |
| **category** | **string**|  | [optional] |
| **reason_id** | **string**|  | [optional] |
| **object_id** | **string**|  | [optional] |
| **status** | **string**|  | [optional] |
| **order** | [**\OpenAPI\Client\Model\GetReportsOrderParameter**](../Model/.md)|  | [optional] |
| **includes** | [**string[]**](../Model/string.md)|  | [optional] |

### Return type

[**\OpenAPI\Client\Model\ReportListResponse**](../Model/ReportListResponse.md)

### Authorization

[Bearer](../../README.md#Bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `postReport()`

```php
postReport($content_type, $post_report_request): \OpenAPI\Client\Model\Response
```

Create a new Report

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: Bearer
$config = OpenAPI\Client\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new OpenAPI\Client\Api\ReportApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$content_type = 'application/json'; // string
$post_report_request = new \OpenAPI\Client\Model\PostReportRequest(); // \OpenAPI\Client\Model\PostReportRequest | The size of the body is limited to 8KB.

try {
    $result = $apiInstance->postReport($content_type, $post_report_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ReportApi->postReport: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **content_type** | **string**|  | [default to &#39;application/json&#39;] |
| **post_report_request** | [**\OpenAPI\Client\Model\PostReportRequest**](../Model/PostReportRequest.md)| The size of the body is limited to 8KB. | [optional] |

### Return type

[**\OpenAPI\Client\Model\Response**](../Model/Response.md)

### Authorization

[Bearer](../../README.md#Bearer)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)
