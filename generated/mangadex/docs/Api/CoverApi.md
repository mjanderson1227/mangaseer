# OpenAPI\Client\CoverApi

All URIs are relative to https://api.mangadex.org, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**deleteCover()**](CoverApi.md#deleteCover) | **DELETE** /cover/{mangaOrCoverId} | Delete Cover |
| [**editCover()**](CoverApi.md#editCover) | **PUT** /cover/{mangaOrCoverId} | Edit Cover |
| [**getCover()**](CoverApi.md#getCover) | **GET** /cover | CoverArt list |
| [**getCoverId()**](CoverApi.md#getCoverId) | **GET** /cover/{mangaOrCoverId} | Get Cover |
| [**uploadCover()**](CoverApi.md#uploadCover) | **POST** /cover/{mangaOrCoverId} | Upload Cover |


## `deleteCover()`

```php
deleteCover($manga_or_cover_id): \OpenAPI\Client\Model\Response
```

Delete Cover

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: Bearer
$config = OpenAPI\Client\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new OpenAPI\Client\Api\CoverApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$manga_or_cover_id = 'manga_or_cover_id_example'; // string | Is Manga UUID on POST

try {
    $result = $apiInstance->deleteCover($manga_or_cover_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling CoverApi->deleteCover: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **manga_or_cover_id** | **string**| Is Manga UUID on POST | |

### Return type

[**\OpenAPI\Client\Model\Response**](../Model/Response.md)

### Authorization

[Bearer](../../README.md#Bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `editCover()`

```php
editCover($manga_or_cover_id, $content_type, $cover_edit): \OpenAPI\Client\Model\CoverResponse
```

Edit Cover

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: Bearer
$config = OpenAPI\Client\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new OpenAPI\Client\Api\CoverApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$manga_or_cover_id = 'manga_or_cover_id_example'; // string | Is Manga UUID on POST
$content_type = 'application/json'; // string
$cover_edit = new \OpenAPI\Client\Model\CoverEdit(); // \OpenAPI\Client\Model\CoverEdit | The size of the body is limited to 2KB.

try {
    $result = $apiInstance->editCover($manga_or_cover_id, $content_type, $cover_edit);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling CoverApi->editCover: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **manga_or_cover_id** | **string**| Is Manga UUID on POST | |
| **content_type** | **string**|  | [default to &#39;application/json&#39;] |
| **cover_edit** | [**\OpenAPI\Client\Model\CoverEdit**](../Model/CoverEdit.md)| The size of the body is limited to 2KB. | [optional] |

### Return type

[**\OpenAPI\Client\Model\CoverResponse**](../Model/CoverResponse.md)

### Authorization

[Bearer](../../README.md#Bearer)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getCover()`

```php
getCover($limit, $offset, $manga, $ids, $uploaders, $locales, $order, $includes): \OpenAPI\Client\Model\CoverList
```

CoverArt list

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');



$apiInstance = new OpenAPI\Client\Api\CoverApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client()
);
$limit = 10; // int
$offset = 56; // int
$manga = array('manga_example'); // string[] | Manga ids (limited to 100 per request)
$ids = array('ids_example'); // string[] | Covers ids (limited to 100 per request)
$uploaders = array('uploaders_example'); // string[] | User ids (limited to 100 per request)
$locales = array('locales_example'); // string[] | Locales of cover art (limited to 100 per request)
$order = new \OpenAPI\Client\Model\\OpenAPI\Client\Model\GetCoverOrderParameter(); // \OpenAPI\Client\Model\GetCoverOrderParameter
$includes = array('includes_example'); // string[]

try {
    $result = $apiInstance->getCover($limit, $offset, $manga, $ids, $uploaders, $locales, $order, $includes);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling CoverApi->getCover: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **limit** | **int**|  | [optional] [default to 10] |
| **offset** | **int**|  | [optional] |
| **manga** | [**string[]**](../Model/string.md)| Manga ids (limited to 100 per request) | [optional] |
| **ids** | [**string[]**](../Model/string.md)| Covers ids (limited to 100 per request) | [optional] |
| **uploaders** | [**string[]**](../Model/string.md)| User ids (limited to 100 per request) | [optional] |
| **locales** | [**string[]**](../Model/string.md)| Locales of cover art (limited to 100 per request) | [optional] |
| **order** | [**\OpenAPI\Client\Model\GetCoverOrderParameter**](../Model/.md)|  | [optional] |
| **includes** | [**string[]**](../Model/string.md)|  | [optional] |

### Return type

[**\OpenAPI\Client\Model\CoverList**](../Model/CoverList.md)

### Authorization

No authorization required

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getCoverId()`

```php
getCoverId($manga_or_cover_id, $includes): \OpenAPI\Client\Model\CoverResponse
```

Get Cover

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');



$apiInstance = new OpenAPI\Client\Api\CoverApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client()
);
$manga_or_cover_id = 'manga_or_cover_id_example'; // string | Is Manga UUID on POST
$includes = array('includes_example'); // string[]

try {
    $result = $apiInstance->getCoverId($manga_or_cover_id, $includes);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling CoverApi->getCoverId: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **manga_or_cover_id** | **string**| Is Manga UUID on POST | |
| **includes** | [**string[]**](../Model/string.md)|  | [optional] |

### Return type

[**\OpenAPI\Client\Model\CoverResponse**](../Model/CoverResponse.md)

### Authorization

No authorization required

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `uploadCover()`

```php
uploadCover($manga_or_cover_id, $content_type, $file, $volume, $description, $locale): \OpenAPI\Client\Model\CoverResponse
```

Upload Cover

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: Bearer
$config = OpenAPI\Client\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new OpenAPI\Client\Api\CoverApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$manga_or_cover_id = 'manga_or_cover_id_example'; // string | Is Manga UUID on POST
$content_type = 'multipart/form-data'; // string
$file = '/path/to/file.txt'; // \SplFileObject
$volume = 'volume_example'; // string
$description = 'description_example'; // string
$locale = 'locale_example'; // string

try {
    $result = $apiInstance->uploadCover($manga_or_cover_id, $content_type, $file, $volume, $description, $locale);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling CoverApi->uploadCover: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **manga_or_cover_id** | **string**| Is Manga UUID on POST | |
| **content_type** | **string**|  | [default to &#39;multipart/form-data&#39;] |
| **file** | **\SplFileObject****\SplFileObject**|  | [optional] |
| **volume** | **string**|  | [optional] |
| **description** | **string**|  | [optional] |
| **locale** | **string**|  | [optional] |

### Return type

[**\OpenAPI\Client\Model\CoverResponse**](../Model/CoverResponse.md)

### Authorization

[Bearer](../../README.md#Bearer)

### HTTP request headers

- **Content-Type**: `multipart/form-data`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)
