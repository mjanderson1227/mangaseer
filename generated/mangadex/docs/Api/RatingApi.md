# OpenAPI\Client\RatingApi

All URIs are relative to https://api.mangadex.org, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**deleteRatingMangaId()**](RatingApi.md#deleteRatingMangaId) | **DELETE** /rating/{mangaId} | Delete Manga rating |
| [**getRating()**](RatingApi.md#getRating) | **GET** /rating | Get your ratings |
| [**postRatingMangaId()**](RatingApi.md#postRatingMangaId) | **POST** /rating/{mangaId} | Create or update Manga rating |


## `deleteRatingMangaId()`

```php
deleteRatingMangaId($manga_id): \OpenAPI\Client\Model\Response
```

Delete Manga rating

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: Bearer
$config = OpenAPI\Client\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new OpenAPI\Client\Api\RatingApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$manga_id = 'manga_id_example'; // string

try {
    $result = $apiInstance->deleteRatingMangaId($manga_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling RatingApi->deleteRatingMangaId: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **manga_id** | **string**|  | |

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

## `getRating()`

```php
getRating($manga): \OpenAPI\Client\Model\GetRating200Response
```

Get your ratings

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: Bearer
$config = OpenAPI\Client\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new OpenAPI\Client\Api\RatingApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$manga = array('manga_example'); // string[]

try {
    $result = $apiInstance->getRating($manga);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling RatingApi->getRating: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **manga** | [**string[]**](../Model/string.md)|  | |

### Return type

[**\OpenAPI\Client\Model\GetRating200Response**](../Model/GetRating200Response.md)

### Authorization

[Bearer](../../README.md#Bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `postRatingMangaId()`

```php
postRatingMangaId($manga_id, $post_rating_manga_id_request): \OpenAPI\Client\Model\Response
```

Create or update Manga rating

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: Bearer
$config = OpenAPI\Client\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new OpenAPI\Client\Api\RatingApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$manga_id = 'manga_id_example'; // string
$post_rating_manga_id_request = new \OpenAPI\Client\Model\PostRatingMangaIdRequest(); // \OpenAPI\Client\Model\PostRatingMangaIdRequest

try {
    $result = $apiInstance->postRatingMangaId($manga_id, $post_rating_manga_id_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling RatingApi->postRatingMangaId: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **manga_id** | **string**|  | |
| **post_rating_manga_id_request** | [**\OpenAPI\Client\Model\PostRatingMangaIdRequest**](../Model/PostRatingMangaIdRequest.md)|  | [optional] |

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
