# OpenAPI\Client\MangaApi

All URIs are relative to https://api.mangadex.org, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**commitMangaDraft()**](MangaApi.md#commitMangaDraft) | **POST** /manga/draft/{id}/commit | Submit a Manga Draft |
| [**deleteMangaId()**](MangaApi.md#deleteMangaId) | **DELETE** /manga/{id} | Delete Manga |
| [**deleteMangaIdFollow()**](MangaApi.md#deleteMangaIdFollow) | **DELETE** /manga/{id}/follow | Unfollow Manga |
| [**deleteMangaRelationId()**](MangaApi.md#deleteMangaRelationId) | **DELETE** /manga/{mangaId}/relation/{id} | Delete Manga relation |
| [**getMangaAggregate()**](MangaApi.md#getMangaAggregate) | **GET** /manga/{id}/aggregate | Get Manga volumes &amp; chapters |
| [**getMangaDrafts()**](MangaApi.md#getMangaDrafts) | **GET** /manga/draft | Get a list of Manga Drafts |
| [**getMangaId()**](MangaApi.md#getMangaId) | **GET** /manga/{id} | Get Manga |
| [**getMangaIdDraft()**](MangaApi.md#getMangaIdDraft) | **GET** /manga/draft/{id} | Get a specific Manga Draft |
| [**getMangaIdFeed()**](MangaApi.md#getMangaIdFeed) | **GET** /manga/{id}/feed | Manga feed |
| [**getMangaIdStatus()**](MangaApi.md#getMangaIdStatus) | **GET** /manga/{id}/status | Get a Manga reading status |
| [**getMangaRandom()**](MangaApi.md#getMangaRandom) | **GET** /manga/random | Get a random Manga |
| [**getMangaRelation()**](MangaApi.md#getMangaRelation) | **GET** /manga/{mangaId}/relation | Manga relation list |
| [**getMangaStatus()**](MangaApi.md#getMangaStatus) | **GET** /manga/status | Get all Manga reading status for logged User |
| [**getMangaTag()**](MangaApi.md#getMangaTag) | **GET** /manga/tag | Tag list |
| [**getSearchManga()**](MangaApi.md#getSearchManga) | **GET** /manga | Manga list |
| [**postManga()**](MangaApi.md#postManga) | **POST** /manga | Create Manga |
| [**postMangaIdFollow()**](MangaApi.md#postMangaIdFollow) | **POST** /manga/{id}/follow | Follow Manga |
| [**postMangaIdStatus()**](MangaApi.md#postMangaIdStatus) | **POST** /manga/{id}/status | Update Manga reading status |
| [**postMangaRelation()**](MangaApi.md#postMangaRelation) | **POST** /manga/{mangaId}/relation | Create Manga relation |
| [**putMangaId()**](MangaApi.md#putMangaId) | **PUT** /manga/{id} | Update Manga |


## `commitMangaDraft()`

```php
commitMangaDraft($id, $commit_manga_draft_request): \OpenAPI\Client\Model\MangaResponse
```

Submit a Manga Draft

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: Bearer
$config = OpenAPI\Client\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new OpenAPI\Client\Api\MangaApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = 'id_example'; // string
$commit_manga_draft_request = new \OpenAPI\Client\Model\CommitMangaDraftRequest(); // \OpenAPI\Client\Model\CommitMangaDraftRequest | A Manga Draft that is to be submitted must have at least one cover in the original language, must be in the \"draft\" state and must be passed the correct version in the request body.

try {
    $result = $apiInstance->commitMangaDraft($id, $commit_manga_draft_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling MangaApi->commitMangaDraft: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **string**|  | |
| **commit_manga_draft_request** | [**\OpenAPI\Client\Model\CommitMangaDraftRequest**](../Model/CommitMangaDraftRequest.md)| A Manga Draft that is to be submitted must have at least one cover in the original language, must be in the \&quot;draft\&quot; state and must be passed the correct version in the request body. | [optional] |

### Return type

[**\OpenAPI\Client\Model\MangaResponse**](../Model/MangaResponse.md)

### Authorization

[Bearer](../../README.md#Bearer)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `deleteMangaId()`

```php
deleteMangaId($id): \OpenAPI\Client\Model\Response
```

Delete Manga

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: Bearer
$config = OpenAPI\Client\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new OpenAPI\Client\Api\MangaApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = 'id_example'; // string | Manga ID

try {
    $result = $apiInstance->deleteMangaId($id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling MangaApi->deleteMangaId: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **string**| Manga ID | |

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

## `deleteMangaIdFollow()`

```php
deleteMangaIdFollow($id): \OpenAPI\Client\Model\Response
```

Unfollow Manga

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: Bearer
$config = OpenAPI\Client\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new OpenAPI\Client\Api\MangaApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = 'id_example'; // string

try {
    $result = $apiInstance->deleteMangaIdFollow($id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling MangaApi->deleteMangaIdFollow: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **string**|  | |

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

## `deleteMangaRelationId()`

```php
deleteMangaRelationId($manga_id, $id): \OpenAPI\Client\Model\Response
```

Delete Manga relation

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: Bearer
$config = OpenAPI\Client\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new OpenAPI\Client\Api\MangaApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$manga_id = 'manga_id_example'; // string
$id = 'id_example'; // string

try {
    $result = $apiInstance->deleteMangaRelationId($manga_id, $id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling MangaApi->deleteMangaRelationId: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **manga_id** | **string**|  | |
| **id** | **string**|  | |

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

## `getMangaAggregate()`

```php
getMangaAggregate($id, $translated_language, $groups): \OpenAPI\Client\Model\GetMangaAggregate200Response
```

Get Manga volumes & chapters

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');



$apiInstance = new OpenAPI\Client\Api\MangaApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client()
);
$id = 'id_example'; // string | Manga ID
$translated_language = array('translated_language_example'); // string[]
$groups = array('groups_example'); // string[]

try {
    $result = $apiInstance->getMangaAggregate($id, $translated_language, $groups);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling MangaApi->getMangaAggregate: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **string**| Manga ID | |
| **translated_language** | [**string[]**](../Model/string.md)|  | [optional] |
| **groups** | [**string[]**](../Model/string.md)|  | [optional] |

### Return type

[**\OpenAPI\Client\Model\GetMangaAggregate200Response**](../Model/GetMangaAggregate200Response.md)

### Authorization

No authorization required

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getMangaDrafts()`

```php
getMangaDrafts($limit, $offset, $state, $order, $includes): \OpenAPI\Client\Model\MangaResponse
```

Get a list of Manga Drafts

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: Bearer
$config = OpenAPI\Client\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new OpenAPI\Client\Api\MangaApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$limit = 10; // int
$offset = 56; // int
$state = 'state_example'; // string
$order = new \OpenAPI\Client\Model\\OpenAPI\Client\Model\GetMangaDraftsOrderParameter(); // \OpenAPI\Client\Model\GetMangaDraftsOrderParameter
$includes = array('includes_example'); // string[]

try {
    $result = $apiInstance->getMangaDrafts($limit, $offset, $state, $order, $includes);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling MangaApi->getMangaDrafts: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **limit** | **int**|  | [optional] [default to 10] |
| **offset** | **int**|  | [optional] |
| **state** | **string**|  | [optional] |
| **order** | [**\OpenAPI\Client\Model\GetMangaDraftsOrderParameter**](../Model/.md)|  | [optional] |
| **includes** | [**string[]**](../Model/string.md)|  | [optional] |

### Return type

[**\OpenAPI\Client\Model\MangaResponse**](../Model/MangaResponse.md)

### Authorization

[Bearer](../../README.md#Bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getMangaId()`

```php
getMangaId($id, $includes): \OpenAPI\Client\Model\MangaResponse
```

Get Manga

Get Manga.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');



$apiInstance = new OpenAPI\Client\Api\MangaApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client()
);
$id = 'id_example'; // string | Manga ID
$includes = array('includes_example'); // string[]

try {
    $result = $apiInstance->getMangaId($id, $includes);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling MangaApi->getMangaId: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **string**| Manga ID | |
| **includes** | [**string[]**](../Model/string.md)|  | [optional] |

### Return type

[**\OpenAPI\Client\Model\MangaResponse**](../Model/MangaResponse.md)

### Authorization

No authorization required

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getMangaIdDraft()`

```php
getMangaIdDraft($id, $includes): \OpenAPI\Client\Model\MangaResponse
```

Get a specific Manga Draft

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: Bearer
$config = OpenAPI\Client\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new OpenAPI\Client\Api\MangaApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = 'id_example'; // string
$includes = array('includes_example'); // string[]

try {
    $result = $apiInstance->getMangaIdDraft($id, $includes);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling MangaApi->getMangaIdDraft: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **string**|  | |
| **includes** | [**string[]**](../Model/string.md)|  | [optional] |

### Return type

[**\OpenAPI\Client\Model\MangaResponse**](../Model/MangaResponse.md)

### Authorization

[Bearer](../../README.md#Bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getMangaIdFeed()`

```php
getMangaIdFeed($id, $limit, $offset, $translated_language, $original_language, $excluded_original_language, $content_rating, $excluded_groups, $excluded_uploaders, $include_future_updates, $created_at_since, $updated_at_since, $publish_at_since, $order, $includes, $include_empty_pages, $include_future_publish_at, $include_external_url, $include_unavailable): \OpenAPI\Client\Model\ChapterList
```

Manga feed

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');



$apiInstance = new OpenAPI\Client\Api\MangaApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client()
);
$id = 'id_example'; // string | Manga ID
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
    $result = $apiInstance->getMangaIdFeed($id, $limit, $offset, $translated_language, $original_language, $excluded_original_language, $content_rating, $excluded_groups, $excluded_uploaders, $include_future_updates, $created_at_since, $updated_at_since, $publish_at_since, $order, $includes, $include_empty_pages, $include_future_publish_at, $include_external_url, $include_unavailable);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling MangaApi->getMangaIdFeed: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **string**| Manga ID | |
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

## `getMangaIdStatus()`

```php
getMangaIdStatus($id): \OpenAPI\Client\Model\GetMangaIdStatus200Response
```

Get a Manga reading status

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: Bearer
$config = OpenAPI\Client\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new OpenAPI\Client\Api\MangaApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = 'id_example'; // string

try {
    $result = $apiInstance->getMangaIdStatus($id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling MangaApi->getMangaIdStatus: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **string**|  | |

### Return type

[**\OpenAPI\Client\Model\GetMangaIdStatus200Response**](../Model/GetMangaIdStatus200Response.md)

### Authorization

[Bearer](../../README.md#Bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getMangaRandom()`

```php
getMangaRandom($includes, $content_rating, $included_tags, $included_tags_mode, $excluded_tags, $excluded_tags_mode): \OpenAPI\Client\Model\MangaResponse
```

Get a random Manga

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');



$apiInstance = new OpenAPI\Client\Api\MangaApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client()
);
$includes = array('includes_example'); // string[]
$content_rating = array('content_rating_example'); // string[]
$included_tags = array('included_tags_example'); // string[]
$included_tags_mode = 'AND'; // string
$excluded_tags = array('excluded_tags_example'); // string[]
$excluded_tags_mode = 'OR'; // string

try {
    $result = $apiInstance->getMangaRandom($includes, $content_rating, $included_tags, $included_tags_mode, $excluded_tags, $excluded_tags_mode);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling MangaApi->getMangaRandom: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **includes** | [**string[]**](../Model/string.md)|  | [optional] |
| **content_rating** | [**string[]**](../Model/string.md)|  | [optional] |
| **included_tags** | [**string[]**](../Model/string.md)|  | [optional] |
| **included_tags_mode** | **string**|  | [optional] [default to &#39;AND&#39;] |
| **excluded_tags** | [**string[]**](../Model/string.md)|  | [optional] |
| **excluded_tags_mode** | **string**|  | [optional] [default to &#39;OR&#39;] |

### Return type

[**\OpenAPI\Client\Model\MangaResponse**](../Model/MangaResponse.md)

### Authorization

No authorization required

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getMangaRelation()`

```php
getMangaRelation($manga_id, $includes): \OpenAPI\Client\Model\MangaRelationList
```

Manga relation list

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');



$apiInstance = new OpenAPI\Client\Api\MangaApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client()
);
$manga_id = 'manga_id_example'; // string
$includes = array('includes_example'); // string[]

try {
    $result = $apiInstance->getMangaRelation($manga_id, $includes);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling MangaApi->getMangaRelation: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **manga_id** | **string**|  | |
| **includes** | [**string[]**](../Model/string.md)|  | [optional] |

### Return type

[**\OpenAPI\Client\Model\MangaRelationList**](../Model/MangaRelationList.md)

### Authorization

No authorization required

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getMangaStatus()`

```php
getMangaStatus($status): \OpenAPI\Client\Model\GetMangaStatus200Response
```

Get all Manga reading status for logged User

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: Bearer
$config = OpenAPI\Client\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new OpenAPI\Client\Api\MangaApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$status = 'status_example'; // string | Used to filter the list by given status

try {
    $result = $apiInstance->getMangaStatus($status);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling MangaApi->getMangaStatus: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **status** | **string**| Used to filter the list by given status | [optional] |

### Return type

[**\OpenAPI\Client\Model\GetMangaStatus200Response**](../Model/GetMangaStatus200Response.md)

### Authorization

[Bearer](../../README.md#Bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getMangaTag()`

```php
getMangaTag(): \OpenAPI\Client\Model\TagResponse
```

Tag list

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');



$apiInstance = new OpenAPI\Client\Api\MangaApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client()
);

try {
    $result = $apiInstance->getMangaTag();
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling MangaApi->getMangaTag: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

This endpoint does not need any parameter.

### Return type

[**\OpenAPI\Client\Model\TagResponse**](../Model/TagResponse.md)

### Authorization

No authorization required

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getSearchManga()`

```php
getSearchManga($limit, $offset, $title, $author_or_artist, $authors, $artists, $year, $included_tags, $included_tags_mode, $excluded_tags, $excluded_tags_mode, $status, $original_language, $excluded_original_language, $available_translated_language, $publication_demographic, $ids, $content_rating, $created_at_since, $updated_at_since, $order, $includes, $has_available_chapters, $has_unavailable_chapters, $group): \OpenAPI\Client\Model\MangaList
```

Manga list

Search a list of Manga.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');



$apiInstance = new OpenAPI\Client\Api\MangaApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client()
);
$limit = 10; // int
$offset = 56; // int
$title = 'title_example'; // string
$author_or_artist = 'author_or_artist_example'; // string
$authors = array('authors_example'); // string[]
$artists = array('artists_example'); // string[]
$year = new \OpenAPI\Client\Model\\OpenAPI\Client\Model\GetSearchMangaYearParameter(); // \OpenAPI\Client\Model\GetSearchMangaYearParameter | Year of release or none
$included_tags = array('included_tags_example'); // string[]
$included_tags_mode = 'AND'; // string
$excluded_tags = array('excluded_tags_example'); // string[]
$excluded_tags_mode = 'OR'; // string
$status = array('status_example'); // string[]
$original_language = array('original_language_example'); // string[]
$excluded_original_language = array('excluded_original_language_example'); // string[]
$available_translated_language = array('available_translated_language_example'); // string[]
$publication_demographic = array('publication_demographic_example'); // string[]
$ids = array('ids_example'); // string[] | Manga ids (limited to 100 per request)
$content_rating = array('content_rating_example'); // string[]
$created_at_since = 'created_at_since_example'; // string
$updated_at_since = 'updated_at_since_example'; // string
$order = new \OpenAPI\Client\Model\\OpenAPI\Client\Model\GetSearchMangaOrderParameter(); // \OpenAPI\Client\Model\GetSearchMangaOrderParameter
$includes = array('includes_example'); // string[]
$has_available_chapters = 'has_available_chapters_example'; // string
$has_unavailable_chapters = 'has_unavailable_chapters_example'; // string
$group = 'group_example'; // string

try {
    $result = $apiInstance->getSearchManga($limit, $offset, $title, $author_or_artist, $authors, $artists, $year, $included_tags, $included_tags_mode, $excluded_tags, $excluded_tags_mode, $status, $original_language, $excluded_original_language, $available_translated_language, $publication_demographic, $ids, $content_rating, $created_at_since, $updated_at_since, $order, $includes, $has_available_chapters, $has_unavailable_chapters, $group);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling MangaApi->getSearchManga: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **limit** | **int**|  | [optional] [default to 10] |
| **offset** | **int**|  | [optional] |
| **title** | **string**|  | [optional] |
| **author_or_artist** | **string**|  | [optional] |
| **authors** | [**string[]**](../Model/string.md)|  | [optional] |
| **artists** | [**string[]**](../Model/string.md)|  | [optional] |
| **year** | [**\OpenAPI\Client\Model\GetSearchMangaYearParameter**](../Model/.md)| Year of release or none | [optional] |
| **included_tags** | [**string[]**](../Model/string.md)|  | [optional] |
| **included_tags_mode** | **string**|  | [optional] [default to &#39;AND&#39;] |
| **excluded_tags** | [**string[]**](../Model/string.md)|  | [optional] |
| **excluded_tags_mode** | **string**|  | [optional] [default to &#39;OR&#39;] |
| **status** | [**string[]**](../Model/string.md)|  | [optional] |
| **original_language** | [**string[]**](../Model/string.md)|  | [optional] |
| **excluded_original_language** | [**string[]**](../Model/string.md)|  | [optional] |
| **available_translated_language** | [**string[]**](../Model/string.md)|  | [optional] |
| **publication_demographic** | [**string[]**](../Model/string.md)|  | [optional] |
| **ids** | [**string[]**](../Model/string.md)| Manga ids (limited to 100 per request) | [optional] |
| **content_rating** | [**string[]**](../Model/string.md)|  | [optional] |
| **created_at_since** | **string**|  | [optional] |
| **updated_at_since** | **string**|  | [optional] |
| **order** | [**\OpenAPI\Client\Model\GetSearchMangaOrderParameter**](../Model/.md)|  | [optional] |
| **includes** | [**string[]**](../Model/string.md)|  | [optional] |
| **has_available_chapters** | **string**|  | [optional] |
| **has_unavailable_chapters** | **string**|  | [optional] |
| **group** | **string**|  | [optional] |

### Return type

[**\OpenAPI\Client\Model\MangaList**](../Model/MangaList.md)

### Authorization

No authorization required

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `postManga()`

```php
postManga($content_type, $manga_create): \OpenAPI\Client\Model\MangaResponse
```

Create Manga

Create a new Manga.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: Bearer
$config = OpenAPI\Client\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new OpenAPI\Client\Api\MangaApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$content_type = 'application/json'; // string
$manga_create = new \OpenAPI\Client\Model\MangaCreate(); // \OpenAPI\Client\Model\MangaCreate | The size of the body is limited to 64KB.

try {
    $result = $apiInstance->postManga($content_type, $manga_create);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling MangaApi->postManga: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **content_type** | **string**|  | [default to &#39;application/json&#39;] |
| **manga_create** | [**\OpenAPI\Client\Model\MangaCreate**](../Model/MangaCreate.md)| The size of the body is limited to 64KB. | [optional] |

### Return type

[**\OpenAPI\Client\Model\MangaResponse**](../Model/MangaResponse.md)

### Authorization

[Bearer](../../README.md#Bearer)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `postMangaIdFollow()`

```php
postMangaIdFollow($id): \OpenAPI\Client\Model\Response
```

Follow Manga

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: Bearer
$config = OpenAPI\Client\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new OpenAPI\Client\Api\MangaApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = 'id_example'; // string

try {
    $result = $apiInstance->postMangaIdFollow($id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling MangaApi->postMangaIdFollow: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **string**|  | |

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

## `postMangaIdStatus()`

```php
postMangaIdStatus($id, $content_type, $update_manga_status): \OpenAPI\Client\Model\Response
```

Update Manga reading status

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: Bearer
$config = OpenAPI\Client\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new OpenAPI\Client\Api\MangaApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = 'id_example'; // string
$content_type = 'application/json'; // string
$update_manga_status = new \OpenAPI\Client\Model\UpdateMangaStatus(); // \OpenAPI\Client\Model\UpdateMangaStatus | Using a `null` value in `status` field will remove the Manga reading status. The size of the body is limited to 2KB.

try {
    $result = $apiInstance->postMangaIdStatus($id, $content_type, $update_manga_status);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling MangaApi->postMangaIdStatus: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **string**|  | |
| **content_type** | **string**|  | [default to &#39;application/json&#39;] |
| **update_manga_status** | [**\OpenAPI\Client\Model\UpdateMangaStatus**](../Model/UpdateMangaStatus.md)| Using a &#x60;null&#x60; value in &#x60;status&#x60; field will remove the Manga reading status. The size of the body is limited to 2KB. | [optional] |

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

## `postMangaRelation()`

```php
postMangaRelation($manga_id, $content_type, $manga_relation_create): \OpenAPI\Client\Model\MangaRelationResponse
```

Create Manga relation

Create a new Manga relation.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: Bearer
$config = OpenAPI\Client\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new OpenAPI\Client\Api\MangaApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$manga_id = 'manga_id_example'; // string
$content_type = 'application/json'; // string
$manga_relation_create = new \OpenAPI\Client\Model\MangaRelationCreate(); // \OpenAPI\Client\Model\MangaRelationCreate | The size of the body is limited to 8KB.

try {
    $result = $apiInstance->postMangaRelation($manga_id, $content_type, $manga_relation_create);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling MangaApi->postMangaRelation: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **manga_id** | **string**|  | |
| **content_type** | **string**|  | [default to &#39;application/json&#39;] |
| **manga_relation_create** | [**\OpenAPI\Client\Model\MangaRelationCreate**](../Model/MangaRelationCreate.md)| The size of the body is limited to 8KB. | [optional] |

### Return type

[**\OpenAPI\Client\Model\MangaRelationResponse**](../Model/MangaRelationResponse.md)

### Authorization

[Bearer](../../README.md#Bearer)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `putMangaId()`

```php
putMangaId($id, $content_type, $put_manga_id_request): \OpenAPI\Client\Model\MangaResponse
```

Update Manga

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: Bearer
$config = OpenAPI\Client\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new OpenAPI\Client\Api\MangaApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = 'id_example'; // string | Manga ID
$content_type = 'application/json'; // string
$put_manga_id_request = new \OpenAPI\Client\Model\PutMangaIdRequest(); // \OpenAPI\Client\Model\PutMangaIdRequest | The size of the body is limited to 64KB.

try {
    $result = $apiInstance->putMangaId($id, $content_type, $put_manga_id_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling MangaApi->putMangaId: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **string**| Manga ID | |
| **content_type** | **string**|  | [default to &#39;application/json&#39;] |
| **put_manga_id_request** | [**\OpenAPI\Client\Model\PutMangaIdRequest**](../Model/PutMangaIdRequest.md)| The size of the body is limited to 64KB. | [optional] |

### Return type

[**\OpenAPI\Client\Model\MangaResponse**](../Model/MangaResponse.md)

### Authorization

[Bearer](../../README.md#Bearer)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)
