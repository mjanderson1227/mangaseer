# OpenAPI\Client\FeedApi

All URIs are relative to https://api.mangadex.org, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**getListIdFeed()**](FeedApi.md#getListIdFeed) | **GET** /list/{id}/feed | CustomList Manga feed |
| [**getUserFollowsMangaFeed()**](FeedApi.md#getUserFollowsMangaFeed) | **GET** /user/follows/manga/feed | Get logged User followed Manga feed (Chapter list) |


## `getListIdFeed()`

```php
getListIdFeed($id, $limit, $offset, $translated_language, $original_language, $excluded_original_language, $content_rating, $excluded_groups, $excluded_uploaders, $include_future_updates, $created_at_since, $updated_at_since, $publish_at_since, $order, $includes, $include_empty_pages, $include_future_publish_at, $include_external_url, $include_unavailable): \OpenAPI\Client\Model\ChapterList
```

CustomList Manga feed

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');



$apiInstance = new OpenAPI\Client\Api\FeedApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client()
);
$id = 'id_example'; // string
$limit = 100; // int
$offset = 56; // int
$translated_language = array('translated_language_example'); // string[]
$original_language = array('original_language_example'); // string[]
$excluded_original_language = array('excluded_original_language_example'); // string[]
$content_rating = array('content_rating_example'); // string[]
$excluded_groups = array('excluded_groups_example'); // string[]
$excluded_uploaders = array('excluded_uploaders_example'); // string[]
$include_future_updates = '1'; // string
$created_at_since = 'created_at_since_example'; // string
$updated_at_since = 'updated_at_since_example'; // string
$publish_at_since = 'publish_at_since_example'; // string
$order = new \OpenAPI\Client\Model\\OpenAPI\Client\Model\GetChapterOrderParameter(); // \OpenAPI\Client\Model\GetChapterOrderParameter
$includes = array('includes_example'); // string[]
$include_empty_pages = 56; // int
$include_future_publish_at = 56; // int
$include_external_url = 56; // int
$include_unavailable = '0'; // string

try {
    $result = $apiInstance->getListIdFeed($id, $limit, $offset, $translated_language, $original_language, $excluded_original_language, $content_rating, $excluded_groups, $excluded_uploaders, $include_future_updates, $created_at_since, $updated_at_since, $publish_at_since, $order, $includes, $include_empty_pages, $include_future_publish_at, $include_external_url, $include_unavailable);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling FeedApi->getListIdFeed: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **string**|  | |
| **limit** | **int**|  | [optional] [default to 100] |
| **offset** | **int**|  | [optional] |
| **translated_language** | [**string[]**](../Model/string.md)|  | [optional] |
| **original_language** | [**string[]**](../Model/string.md)|  | [optional] |
| **excluded_original_language** | [**string[]**](../Model/string.md)|  | [optional] |
| **content_rating** | [**string[]**](../Model/string.md)|  | [optional] |
| **excluded_groups** | [**string[]**](../Model/string.md)|  | [optional] |
| **excluded_uploaders** | [**string[]**](../Model/string.md)|  | [optional] |
| **include_future_updates** | **string**|  | [optional] [default to &#39;1&#39;] |
| **created_at_since** | **string**|  | [optional] |
| **updated_at_since** | **string**|  | [optional] |
| **publish_at_since** | **string**|  | [optional] |
| **order** | [**\OpenAPI\Client\Model\GetChapterOrderParameter**](../Model/.md)|  | [optional] |
| **includes** | [**string[]**](../Model/string.md)|  | [optional] |
| **include_empty_pages** | **int**|  | [optional] |
| **include_future_publish_at** | **int**|  | [optional] |
| **include_external_url** | **int**|  | [optional] |
| **include_unavailable** | **string**|  | [optional] [default to &#39;0&#39;] |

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

## `getUserFollowsMangaFeed()`

```php
getUserFollowsMangaFeed($limit, $offset, $translated_language, $original_language, $excluded_original_language, $content_rating, $excluded_groups, $excluded_uploaders, $include_future_updates, $created_at_since, $updated_at_since, $publish_at_since, $order, $includes, $include_empty_pages, $include_future_publish_at, $include_external_url, $include_unavailable): \OpenAPI\Client\Model\ChapterList
```

Get logged User followed Manga feed (Chapter list)

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: Bearer
$config = OpenAPI\Client\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new OpenAPI\Client\Api\FeedApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$limit = 100; // int
$offset = 56; // int
$translated_language = array('translated_language_example'); // string[]
$original_language = array('original_language_example'); // string[]
$excluded_original_language = array('excluded_original_language_example'); // string[]
$content_rating = array('content_rating_example'); // string[]
$excluded_groups = array('excluded_groups_example'); // string[]
$excluded_uploaders = array('excluded_uploaders_example'); // string[]
$include_future_updates = '1'; // string
$created_at_since = 'created_at_since_example'; // string
$updated_at_since = 'updated_at_since_example'; // string
$publish_at_since = 'publish_at_since_example'; // string
$order = new \OpenAPI\Client\Model\\OpenAPI\Client\Model\GetChapterOrderParameter(); // \OpenAPI\Client\Model\GetChapterOrderParameter
$includes = array('includes_example'); // string[]
$include_empty_pages = 56; // int
$include_future_publish_at = 56; // int
$include_external_url = 56; // int
$include_unavailable = '0'; // string

try {
    $result = $apiInstance->getUserFollowsMangaFeed($limit, $offset, $translated_language, $original_language, $excluded_original_language, $content_rating, $excluded_groups, $excluded_uploaders, $include_future_updates, $created_at_since, $updated_at_since, $publish_at_since, $order, $includes, $include_empty_pages, $include_future_publish_at, $include_external_url, $include_unavailable);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling FeedApi->getUserFollowsMangaFeed: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **limit** | **int**|  | [optional] [default to 100] |
| **offset** | **int**|  | [optional] |
| **translated_language** | [**string[]**](../Model/string.md)|  | [optional] |
| **original_language** | [**string[]**](../Model/string.md)|  | [optional] |
| **excluded_original_language** | [**string[]**](../Model/string.md)|  | [optional] |
| **content_rating** | [**string[]**](../Model/string.md)|  | [optional] |
| **excluded_groups** | [**string[]**](../Model/string.md)|  | [optional] |
| **excluded_uploaders** | [**string[]**](../Model/string.md)|  | [optional] |
| **include_future_updates** | **string**|  | [optional] [default to &#39;1&#39;] |
| **created_at_since** | **string**|  | [optional] |
| **updated_at_since** | **string**|  | [optional] |
| **publish_at_since** | **string**|  | [optional] |
| **order** | [**\OpenAPI\Client\Model\GetChapterOrderParameter**](../Model/.md)|  | [optional] |
| **includes** | [**string[]**](../Model/string.md)|  | [optional] |
| **include_empty_pages** | **int**|  | [optional] |
| **include_future_publish_at** | **int**|  | [optional] |
| **include_external_url** | **int**|  | [optional] |
| **include_unavailable** | **string**|  | [optional] [default to &#39;0&#39;] |

### Return type

[**\OpenAPI\Client\Model\ChapterList**](../Model/ChapterList.md)

### Authorization

[Bearer](../../README.md#Bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)
