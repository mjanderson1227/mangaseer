# OpenAPI\Client\CustomListApi

All URIs are relative to https://api.mangadex.org, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**deleteListId()**](CustomListApi.md#deleteListId) | **DELETE** /list/{id} | Delete CustomList |
| [**deleteMangaIdListListId()**](CustomListApi.md#deleteMangaIdListListId) | **DELETE** /manga/{id}/list/{listId} | Remove Manga in CustomList |
| [**followListId()**](CustomListApi.md#followListId) | **POST** /list/{id}/follow | Follow CustomList |
| [**getListId()**](CustomListApi.md#getListId) | **GET** /list/{id} | Get CustomList |
| [**getUserIdList()**](CustomListApi.md#getUserIdList) | **GET** /user/{id}/list | Get User&#39;s CustomList list |
| [**getUserList()**](CustomListApi.md#getUserList) | **GET** /user/list | Get logged User CustomList list |
| [**postList()**](CustomListApi.md#postList) | **POST** /list | Create CustomList |
| [**postMangaIdListListId()**](CustomListApi.md#postMangaIdListListId) | **POST** /manga/{id}/list/{listId} | Add Manga in CustomList |
| [**putListId()**](CustomListApi.md#putListId) | **PUT** /list/{id} | Update CustomList |
| [**unfollowListId()**](CustomListApi.md#unfollowListId) | **DELETE** /list/{id}/follow | Unfollow CustomList |


## `deleteListId()`

```php
deleteListId($id): \OpenAPI\Client\Model\Response
```

Delete CustomList

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: Bearer
$config = OpenAPI\Client\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new OpenAPI\Client\Api\CustomListApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = 'id_example'; // string | CustomList ID

try {
    $result = $apiInstance->deleteListId($id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling CustomListApi->deleteListId: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **string**| CustomList ID | |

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

## `deleteMangaIdListListId()`

```php
deleteMangaIdListListId($id, $list_id): \OpenAPI\Client\Model\Response
```

Remove Manga in CustomList

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: Bearer
$config = OpenAPI\Client\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new OpenAPI\Client\Api\CustomListApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = 'id_example'; // string | Manga ID
$list_id = 'list_id_example'; // string | CustomList ID

try {
    $result = $apiInstance->deleteMangaIdListListId($id, $list_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling CustomListApi->deleteMangaIdListListId: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **string**| Manga ID | |
| **list_id** | **string**| CustomList ID | |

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

## `followListId()`

```php
followListId($id, $content_type, $body): \OpenAPI\Client\Model\FollowListId200Response
```

Follow CustomList

The request body is empty

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: Bearer
$config = OpenAPI\Client\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new OpenAPI\Client\Api\CustomListApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = 'id_example'; // string | CustomList ID
$content_type = 'application/json'; // string
$body = array('key' => new \stdClass); // object

try {
    $result = $apiInstance->followListId($id, $content_type, $body);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling CustomListApi->followListId: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **string**| CustomList ID | |
| **content_type** | **string**|  | [default to &#39;application/json&#39;] |
| **body** | **object**|  | [optional] |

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

## `getListId()`

```php
getListId($id): \OpenAPI\Client\Model\CustomListResponse
```

Get CustomList

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');



$apiInstance = new OpenAPI\Client\Api\CustomListApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client()
);
$id = 'id_example'; // string | CustomList ID

try {
    $result = $apiInstance->getListId($id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling CustomListApi->getListId: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **string**| CustomList ID | |

### Return type

[**\OpenAPI\Client\Model\CustomListResponse**](../Model/CustomListResponse.md)

### Authorization

No authorization required

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getUserIdList()`

```php
getUserIdList($id, $limit, $offset): \OpenAPI\Client\Model\CustomListList
```

Get User's CustomList list

This will list only public CustomList

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');



$apiInstance = new OpenAPI\Client\Api\CustomListApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client()
);
$id = 'id_example'; // string | User ID
$limit = 10; // int
$offset = 56; // int

try {
    $result = $apiInstance->getUserIdList($id, $limit, $offset);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling CustomListApi->getUserIdList: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **string**| User ID | |
| **limit** | **int**|  | [optional] [default to 10] |
| **offset** | **int**|  | [optional] |

### Return type

[**\OpenAPI\Client\Model\CustomListList**](../Model/CustomListList.md)

### Authorization

No authorization required

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getUserList()`

```php
getUserList($limit, $offset): \OpenAPI\Client\Model\CustomListList
```

Get logged User CustomList list

This will list public and private CustomList

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: Bearer
$config = OpenAPI\Client\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new OpenAPI\Client\Api\CustomListApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$limit = 10; // int
$offset = 56; // int

try {
    $result = $apiInstance->getUserList($limit, $offset);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling CustomListApi->getUserList: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **limit** | **int**|  | [optional] [default to 10] |
| **offset** | **int**|  | [optional] |

### Return type

[**\OpenAPI\Client\Model\CustomListList**](../Model/CustomListList.md)

### Authorization

[Bearer](../../README.md#Bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `postList()`

```php
postList($content_type, $custom_list_create): \OpenAPI\Client\Model\CustomListResponse
```

Create CustomList

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: Bearer
$config = OpenAPI\Client\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new OpenAPI\Client\Api\CustomListApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$content_type = 'application/json'; // string
$custom_list_create = new \OpenAPI\Client\Model\CustomListCreate(); // \OpenAPI\Client\Model\CustomListCreate | The size of the body is limited to 8KB.

try {
    $result = $apiInstance->postList($content_type, $custom_list_create);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling CustomListApi->postList: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **content_type** | **string**|  | [default to &#39;application/json&#39;] |
| **custom_list_create** | [**\OpenAPI\Client\Model\CustomListCreate**](../Model/CustomListCreate.md)| The size of the body is limited to 8KB. | [optional] |

### Return type

[**\OpenAPI\Client\Model\CustomListResponse**](../Model/CustomListResponse.md)

### Authorization

[Bearer](../../README.md#Bearer)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `postMangaIdListListId()`

```php
postMangaIdListListId($id, $list_id): \OpenAPI\Client\Model\Response
```

Add Manga in CustomList

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: Bearer
$config = OpenAPI\Client\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new OpenAPI\Client\Api\CustomListApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = 'id_example'; // string | Manga ID
$list_id = 'list_id_example'; // string | CustomList ID

try {
    $result = $apiInstance->postMangaIdListListId($id, $list_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling CustomListApi->postMangaIdListListId: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **string**| Manga ID | |
| **list_id** | **string**| CustomList ID | |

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

## `putListId()`

```php
putListId($id, $content_type, $custom_list_edit): \OpenAPI\Client\Model\CustomListResponse
```

Update CustomList

The size of the body is limited to 8KB.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: Bearer
$config = OpenAPI\Client\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new OpenAPI\Client\Api\CustomListApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = 'id_example'; // string | CustomList ID
$content_type = 'application/json'; // string
$custom_list_edit = new \OpenAPI\Client\Model\CustomListEdit(); // \OpenAPI\Client\Model\CustomListEdit

try {
    $result = $apiInstance->putListId($id, $content_type, $custom_list_edit);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling CustomListApi->putListId: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **string**| CustomList ID | |
| **content_type** | **string**|  | [default to &#39;application/json&#39;] |
| **custom_list_edit** | [**\OpenAPI\Client\Model\CustomListEdit**](../Model/CustomListEdit.md)|  | [optional] |

### Return type

[**\OpenAPI\Client\Model\CustomListResponse**](../Model/CustomListResponse.md)

### Authorization

[Bearer](../../README.md#Bearer)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `unfollowListId()`

```php
unfollowListId($id, $body): \OpenAPI\Client\Model\FollowListId200Response
```

Unfollow CustomList

The request body is empty

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: Bearer
$config = OpenAPI\Client\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new OpenAPI\Client\Api\CustomListApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = 'id_example'; // string | CustomList ID
$body = array('key' => new \stdClass); // object

try {
    $result = $apiInstance->unfollowListId($id, $body);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling CustomListApi->unfollowListId: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **string**| CustomList ID | |
| **body** | **object**|  | [optional] |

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
