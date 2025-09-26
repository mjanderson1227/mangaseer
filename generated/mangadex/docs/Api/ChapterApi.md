# OpenAPI\Client\ChapterApi

All URIs are relative to https://api.mangadex.org, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**deleteChapterId()**](ChapterApi.md#deleteChapterId) | **DELETE** /chapter/{id} | Delete Chapter |
| [**getChapter()**](ChapterApi.md#getChapter) | **GET** /chapter | Chapter list |
| [**getChapterId()**](ChapterApi.md#getChapterId) | **GET** /chapter/{id} | Get Chapter |
| [**putChapterId()**](ChapterApi.md#putChapterId) | **PUT** /chapter/{id} | Update Chapter |


## `deleteChapterId()`

```php
deleteChapterId($id): \OpenAPI\Client\Model\Response
```

Delete Chapter

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: Bearer
$config = OpenAPI\Client\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new OpenAPI\Client\Api\ChapterApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = 'id_example'; // string | Chapter ID

try {
    $result = $apiInstance->deleteChapterId($id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ChapterApi->deleteChapterId: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **string**| Chapter ID | |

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

## `getChapter()`

```php
getChapter($limit, $offset, $ids, $title, $groups, $uploader, $manga, $volume, $chapter, $translated_language, $original_language, $excluded_original_language, $content_rating, $excluded_groups, $excluded_uploaders, $include_future_updates, $include_empty_pages, $include_future_publish_at, $include_external_url, $include_unavailable, $created_at_since, $updated_at_since, $publish_at_since, $order, $includes): \OpenAPI\Client\Model\ChapterList
```

Chapter list

Chapter list. If you want the Chapters of a given Manga, please check the feed endpoints.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');



$apiInstance = new OpenAPI\Client\Api\ChapterApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client()
);
$limit = 10; // int
$offset = 56; // int
$ids = array('ids_example'); // string[] | Chapter ids (limited to 100 per request)
$title = 'title_example'; // string
$groups = array('groups_example'); // string[]
$uploader = new \OpenAPI\Client\Model\\OpenAPI\Client\Model\GetChapterUploaderParameter(); // \OpenAPI\Client\Model\GetChapterUploaderParameter
$manga = 'manga_example'; // string
$volume = new \OpenAPI\Client\Model\\OpenAPI\Client\Model\GetChapterVolumeParameter(); // \OpenAPI\Client\Model\GetChapterVolumeParameter
$chapter = new \OpenAPI\Client\Model\\OpenAPI\Client\Model\GetChapterVolumeParameter(); // \OpenAPI\Client\Model\GetChapterVolumeParameter
$translated_language = array('translated_language_example'); // string[]
$original_language = array('original_language_example'); // string[]
$excluded_original_language = array('excluded_original_language_example'); // string[]
$content_rating = array('content_rating_example'); // string[]
$excluded_groups = array('excluded_groups_example'); // string[]
$excluded_uploaders = array('excluded_uploaders_example'); // string[]
$include_future_updates = '1'; // string
$include_empty_pages = 56; // int
$include_future_publish_at = 56; // int
$include_external_url = 56; // int
$include_unavailable = '0'; // string
$created_at_since = 'created_at_since_example'; // string
$updated_at_since = 'updated_at_since_example'; // string
$publish_at_since = 'publish_at_since_example'; // string
$order = new \OpenAPI\Client\Model\\OpenAPI\Client\Model\GetChapterOrderParameter(); // \OpenAPI\Client\Model\GetChapterOrderParameter
$includes = array('includes_example'); // string[]

try {
    $result = $apiInstance->getChapter($limit, $offset, $ids, $title, $groups, $uploader, $manga, $volume, $chapter, $translated_language, $original_language, $excluded_original_language, $content_rating, $excluded_groups, $excluded_uploaders, $include_future_updates, $include_empty_pages, $include_future_publish_at, $include_external_url, $include_unavailable, $created_at_since, $updated_at_since, $publish_at_since, $order, $includes);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ChapterApi->getChapter: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **limit** | **int**|  | [optional] [default to 10] |
| **offset** | **int**|  | [optional] |
| **ids** | [**string[]**](../Model/string.md)| Chapter ids (limited to 100 per request) | [optional] |
| **title** | **string**|  | [optional] |
| **groups** | [**string[]**](../Model/string.md)|  | [optional] |
| **uploader** | [**\OpenAPI\Client\Model\GetChapterUploaderParameter**](../Model/.md)|  | [optional] |
| **manga** | **string**|  | [optional] |
| **volume** | [**\OpenAPI\Client\Model\GetChapterVolumeParameter**](../Model/.md)|  | [optional] |
| **chapter** | [**\OpenAPI\Client\Model\GetChapterVolumeParameter**](../Model/.md)|  | [optional] |
| **translated_language** | [**string[]**](../Model/string.md)|  | [optional] |
| **original_language** | [**string[]**](../Model/string.md)|  | [optional] |
| **excluded_original_language** | [**string[]**](../Model/string.md)|  | [optional] |
| **content_rating** | [**string[]**](../Model/string.md)|  | [optional] |
| **excluded_groups** | [**string[]**](../Model/string.md)|  | [optional] |
| **excluded_uploaders** | [**string[]**](../Model/string.md)|  | [optional] |
| **include_future_updates** | **string**|  | [optional] [default to &#39;1&#39;] |
| **include_empty_pages** | **int**|  | [optional] |
| **include_future_publish_at** | **int**|  | [optional] |
| **include_external_url** | **int**|  | [optional] |
| **include_unavailable** | **string**|  | [optional] [default to &#39;0&#39;] |
| **created_at_since** | **string**|  | [optional] |
| **updated_at_since** | **string**|  | [optional] |
| **publish_at_since** | **string**|  | [optional] |
| **order** | [**\OpenAPI\Client\Model\GetChapterOrderParameter**](../Model/.md)|  | [optional] |
| **includes** | [**string[]**](../Model/string.md)|  | [optional] |

### Return type

[**\OpenAPI\Client\Model\ChapterList**](../Model/ChapterList.md)

### Authorization

No authorization required

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getChapterId()`

```php
getChapterId($id, $includes): \OpenAPI\Client\Model\ChapterResponse
```

Get Chapter

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');



$apiInstance = new OpenAPI\Client\Api\ChapterApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client()
);
$id = 'id_example'; // string | Chapter ID
$includes = array('includes_example'); // string[]

try {
    $result = $apiInstance->getChapterId($id, $includes);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ChapterApi->getChapterId: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **string**| Chapter ID | |
| **includes** | [**string[]**](../Model/string.md)|  | [optional] |

### Return type

[**\OpenAPI\Client\Model\ChapterResponse**](../Model/ChapterResponse.md)

### Authorization

No authorization required

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `putChapterId()`

```php
putChapterId($id, $content_type, $chapter_edit): \OpenAPI\Client\Model\ChapterResponse
```

Update Chapter

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: Bearer
$config = OpenAPI\Client\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new OpenAPI\Client\Api\ChapterApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = 'id_example'; // string | Chapter ID
$content_type = 'application/json'; // string
$chapter_edit = new \OpenAPI\Client\Model\ChapterEdit(); // \OpenAPI\Client\Model\ChapterEdit | The size of the body is limited to 32KB.

try {
    $result = $apiInstance->putChapterId($id, $content_type, $chapter_edit);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ChapterApi->putChapterId: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **string**| Chapter ID | |
| **content_type** | **string**|  | [default to &#39;application/json&#39;] |
| **chapter_edit** | [**\OpenAPI\Client\Model\ChapterEdit**](../Model/ChapterEdit.md)| The size of the body is limited to 32KB. | [optional] |

### Return type

[**\OpenAPI\Client\Model\ChapterResponse**](../Model/ChapterResponse.md)

### Authorization

[Bearer](../../README.md#Bearer)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)
