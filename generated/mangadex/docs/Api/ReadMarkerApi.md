# OpenAPI\Client\ReadMarkerApi

All URIs are relative to https://api.mangadex.org, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**getMangaChapterReadmarkers()**](ReadMarkerApi.md#getMangaChapterReadmarkers) | **GET** /manga/{id}/read | Manga read markers |
| [**getMangaChapterReadmarkers2()**](ReadMarkerApi.md#getMangaChapterReadmarkers2) | **GET** /manga/read | Manga read markers |
| [**getReadingHistory()**](ReadMarkerApi.md#getReadingHistory) | **GET** /user/history | Get users reading history |
| [**postMangaChapterReadmarkers()**](ReadMarkerApi.md#postMangaChapterReadmarkers) | **POST** /manga/{id}/read | Manga read markers batch |


## `getMangaChapterReadmarkers()`

```php
getMangaChapterReadmarkers($id): \OpenAPI\Client\Model\GetMangaChapterReadmarkers200Response
```

Manga read markers

A list of chapter ids that are marked as read for the specified manga

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: Bearer
$config = OpenAPI\Client\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new OpenAPI\Client\Api\ReadMarkerApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = 'id_example'; // string

try {
    $result = $apiInstance->getMangaChapterReadmarkers($id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ReadMarkerApi->getMangaChapterReadmarkers: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **string**|  | |

### Return type

[**\OpenAPI\Client\Model\GetMangaChapterReadmarkers200Response**](../Model/GetMangaChapterReadmarkers200Response.md)

### Authorization

[Bearer](../../README.md#Bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getMangaChapterReadmarkers2()`

```php
getMangaChapterReadmarkers2($ids, $grouped): \OpenAPI\Client\Model\GetMangaChapterReadmarkers2200Response
```

Manga read markers

A list of chapter ids that are marked as read for the given manga ids

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: Bearer
$config = OpenAPI\Client\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new OpenAPI\Client\Api\ReadMarkerApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$ids = array('ids_example'); // string[] | Manga ids
$grouped = True; // bool | Group results by manga ids

try {
    $result = $apiInstance->getMangaChapterReadmarkers2($ids, $grouped);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ReadMarkerApi->getMangaChapterReadmarkers2: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **ids** | [**string[]**](../Model/string.md)| Manga ids | |
| **grouped** | **bool**| Group results by manga ids | [optional] |

### Return type

[**\OpenAPI\Client\Model\GetMangaChapterReadmarkers2200Response**](../Model/GetMangaChapterReadmarkers2200Response.md)

### Authorization

[Bearer](../../README.md#Bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getReadingHistory()`

```php
getReadingHistory(): \OpenAPI\Client\Model\GetReadingHistory200Response
```

Get users reading history

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: Bearer
$config = OpenAPI\Client\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new OpenAPI\Client\Api\ReadMarkerApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);

try {
    $result = $apiInstance->getReadingHistory();
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ReadMarkerApi->getReadingHistory: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

This endpoint does not need any parameter.

### Return type

[**\OpenAPI\Client\Model\GetReadingHistory200Response**](../Model/GetReadingHistory200Response.md)

### Authorization

[Bearer](../../README.md#Bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `postMangaChapterReadmarkers()`

```php
postMangaChapterReadmarkers($id, $update_history, $chapter_read_marker_batch): \OpenAPI\Client\Model\FollowListId200Response
```

Manga read markers batch

Send a lot of chapter ids for one manga to mark as read and/or unread

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: Bearer
$config = OpenAPI\Client\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new OpenAPI\Client\Api\ReadMarkerApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = 'id_example'; // string
$update_history = True; // bool | Adding this will cause the chapter to be stored in the user's reading history
$chapter_read_marker_batch = new \OpenAPI\Client\Model\ChapterReadMarkerBatch(); // \OpenAPI\Client\Model\ChapterReadMarkerBatch | The size of the body is limited to 10KB.

try {
    $result = $apiInstance->postMangaChapterReadmarkers($id, $update_history, $chapter_read_marker_batch);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ReadMarkerApi->postMangaChapterReadmarkers: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **string**|  | |
| **update_history** | **bool**| Adding this will cause the chapter to be stored in the user&#39;s reading history | [optional] |
| **chapter_read_marker_batch** | [**\OpenAPI\Client\Model\ChapterReadMarkerBatch**](../Model/ChapterReadMarkerBatch.md)| The size of the body is limited to 10KB. | [optional] |

### Return type

[**\OpenAPI\Client\Model\FollowListId200Response**](../Model/FollowListId200Response.md)

### Authorization

[Bearer](../../README.md#Bearer)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)
