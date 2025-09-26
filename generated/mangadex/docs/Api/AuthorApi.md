# OpenAPI\Client\AuthorApi

All URIs are relative to https://api.mangadex.org, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**deleteAuthorId()**](AuthorApi.md#deleteAuthorId) | **DELETE** /author/{id} | Delete Author |
| [**getAuthor()**](AuthorApi.md#getAuthor) | **GET** /author | Author list |
| [**getAuthorId()**](AuthorApi.md#getAuthorId) | **GET** /author/{id} | Get Author |
| [**postAuthor()**](AuthorApi.md#postAuthor) | **POST** /author | Create Author |
| [**putAuthorId()**](AuthorApi.md#putAuthorId) | **PUT** /author/{id} | Update Author |


## `deleteAuthorId()`

```php
deleteAuthorId($id): \OpenAPI\Client\Model\Response
```

Delete Author

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: Bearer
$config = OpenAPI\Client\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new OpenAPI\Client\Api\AuthorApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = 'id_example'; // string | Author ID

try {
    $result = $apiInstance->deleteAuthorId($id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AuthorApi->deleteAuthorId: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **string**| Author ID | |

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

## `getAuthor()`

```php
getAuthor($limit, $offset, $ids, $name, $order, $includes): \OpenAPI\Client\Model\AuthorList
```

Author list

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');



$apiInstance = new OpenAPI\Client\Api\AuthorApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client()
);
$limit = 10; // int
$offset = 56; // int
$ids = array('ids_example'); // string[] | Author ids (limited to 100 per request)
$name = 'name_example'; // string
$order = new \OpenAPI\Client\Model\\OpenAPI\Client\Model\GetAuthorOrderParameter(); // \OpenAPI\Client\Model\GetAuthorOrderParameter
$includes = array('includes_example'); // string[]

try {
    $result = $apiInstance->getAuthor($limit, $offset, $ids, $name, $order, $includes);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AuthorApi->getAuthor: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **limit** | **int**|  | [optional] [default to 10] |
| **offset** | **int**|  | [optional] |
| **ids** | [**string[]**](../Model/string.md)| Author ids (limited to 100 per request) | [optional] |
| **name** | **string**|  | [optional] |
| **order** | [**\OpenAPI\Client\Model\GetAuthorOrderParameter**](../Model/.md)|  | [optional] |
| **includes** | [**string[]**](../Model/string.md)|  | [optional] |

### Return type

[**\OpenAPI\Client\Model\AuthorList**](../Model/AuthorList.md)

### Authorization

No authorization required

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getAuthorId()`

```php
getAuthorId($id, $includes): \OpenAPI\Client\Model\AuthorResponse
```

Get Author

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');



$apiInstance = new OpenAPI\Client\Api\AuthorApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client()
);
$id = 'id_example'; // string | Author ID
$includes = array('includes_example'); // string[]

try {
    $result = $apiInstance->getAuthorId($id, $includes);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AuthorApi->getAuthorId: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **string**| Author ID | |
| **includes** | [**string[]**](../Model/string.md)|  | [optional] |

### Return type

[**\OpenAPI\Client\Model\AuthorResponse**](../Model/AuthorResponse.md)

### Authorization

No authorization required

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `postAuthor()`

```php
postAuthor($content_type, $author_create): \OpenAPI\Client\Model\AuthorResponse
```

Create Author

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: Bearer
$config = OpenAPI\Client\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new OpenAPI\Client\Api\AuthorApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$content_type = 'application/json'; // string
$author_create = new \OpenAPI\Client\Model\AuthorCreate(); // \OpenAPI\Client\Model\AuthorCreate | The size of the body is limited to 8KB.

try {
    $result = $apiInstance->postAuthor($content_type, $author_create);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AuthorApi->postAuthor: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **content_type** | **string**|  | [default to &#39;application/json&#39;] |
| **author_create** | [**\OpenAPI\Client\Model\AuthorCreate**](../Model/AuthorCreate.md)| The size of the body is limited to 8KB. | [optional] |

### Return type

[**\OpenAPI\Client\Model\AuthorResponse**](../Model/AuthorResponse.md)

### Authorization

[Bearer](../../README.md#Bearer)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `putAuthorId()`

```php
putAuthorId($id, $content_type, $author_edit): \OpenAPI\Client\Model\AuthorResponse
```

Update Author

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: Bearer
$config = OpenAPI\Client\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new OpenAPI\Client\Api\AuthorApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = 'id_example'; // string | Author ID
$content_type = 'application/json'; // string
$author_edit = new \OpenAPI\Client\Model\AuthorEdit(); // \OpenAPI\Client\Model\AuthorEdit | The size of the body is limited to 8KB.

try {
    $result = $apiInstance->putAuthorId($id, $content_type, $author_edit);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AuthorApi->putAuthorId: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **string**| Author ID | |
| **content_type** | **string**|  | [default to &#39;application/json&#39;] |
| **author_edit** | [**\OpenAPI\Client\Model\AuthorEdit**](../Model/AuthorEdit.md)| The size of the body is limited to 8KB. | [optional] |

### Return type

[**\OpenAPI\Client\Model\AuthorResponse**](../Model/AuthorResponse.md)

### Authorization

[Bearer](../../README.md#Bearer)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)
