# OpenAPI\Client\FollowsApi

All URIs are relative to https://api.mangadex.org, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**getUserFollowsGroup()**](FollowsApi.md#getUserFollowsGroup) | **GET** /user/follows/group | Get logged User followed Groups |
| [**getUserFollowsGroupId()**](FollowsApi.md#getUserFollowsGroupId) | **GET** /user/follows/group/{id} | Check if logged User follows a Group |
| [**getUserFollowsList()**](FollowsApi.md#getUserFollowsList) | **GET** /user/follows/list | Get logged User followed CustomList list |
| [**getUserFollowsListId()**](FollowsApi.md#getUserFollowsListId) | **GET** /user/follows/list/{id} | Check if logged User follows a CustomList |
| [**getUserFollowsManga()**](FollowsApi.md#getUserFollowsManga) | **GET** /user/follows/manga | Get logged User followed Manga list |
| [**getUserFollowsMangaId()**](FollowsApi.md#getUserFollowsMangaId) | **GET** /user/follows/manga/{id} | Check if logged User follows a Manga |
| [**getUserFollowsUser()**](FollowsApi.md#getUserFollowsUser) | **GET** /user/follows/user | Get logged User followed User list |
| [**getUserFollowsUserId()**](FollowsApi.md#getUserFollowsUserId) | **GET** /user/follows/user/{id} | Check if logged User follows a User |


## `getUserFollowsGroup()`

```php
getUserFollowsGroup($limit, $offset, $includes): \OpenAPI\Client\Model\ScanlationGroupList
```

Get logged User followed Groups

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: Bearer
$config = OpenAPI\Client\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new OpenAPI\Client\Api\FollowsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$limit = 10; // int
$offset = 56; // int
$includes = array('includes_example'); // string[]

try {
    $result = $apiInstance->getUserFollowsGroup($limit, $offset, $includes);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling FollowsApi->getUserFollowsGroup: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **limit** | **int**|  | [optional] [default to 10] |
| **offset** | **int**|  | [optional] |
| **includes** | [**string[]**](../Model/string.md)|  | [optional] |

### Return type

[**\OpenAPI\Client\Model\ScanlationGroupList**](../Model/ScanlationGroupList.md)

### Authorization

[Bearer](../../README.md#Bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getUserFollowsGroupId()`

```php
getUserFollowsGroupId($id): \OpenAPI\Client\Model\Response
```

Check if logged User follows a Group

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: Bearer
$config = OpenAPI\Client\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new OpenAPI\Client\Api\FollowsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = 'id_example'; // string | Scanlation Group id

try {
    $result = $apiInstance->getUserFollowsGroupId($id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling FollowsApi->getUserFollowsGroupId: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **string**| Scanlation Group id | |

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

## `getUserFollowsList()`

```php
getUserFollowsList($limit, $offset): \OpenAPI\Client\Model\CustomListList
```

Get logged User followed CustomList list

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: Bearer
$config = OpenAPI\Client\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new OpenAPI\Client\Api\FollowsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$limit = 10; // int
$offset = 56; // int

try {
    $result = $apiInstance->getUserFollowsList($limit, $offset);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling FollowsApi->getUserFollowsList: ', $e->getMessage(), PHP_EOL;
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

## `getUserFollowsListId()`

```php
getUserFollowsListId($id): \OpenAPI\Client\Model\Response
```

Check if logged User follows a CustomList

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: Bearer
$config = OpenAPI\Client\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new OpenAPI\Client\Api\FollowsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = 'id_example'; // string | CustomList id

try {
    $result = $apiInstance->getUserFollowsListId($id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling FollowsApi->getUserFollowsListId: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **string**| CustomList id | |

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

## `getUserFollowsManga()`

```php
getUserFollowsManga($limit, $offset, $includes): \OpenAPI\Client\Model\MangaList
```

Get logged User followed Manga list

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: Bearer
$config = OpenAPI\Client\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new OpenAPI\Client\Api\FollowsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$limit = 10; // int
$offset = 56; // int
$includes = array('includes_example'); // string[]

try {
    $result = $apiInstance->getUserFollowsManga($limit, $offset, $includes);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling FollowsApi->getUserFollowsManga: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **limit** | **int**|  | [optional] [default to 10] |
| **offset** | **int**|  | [optional] |
| **includes** | [**string[]**](../Model/string.md)|  | [optional] |

### Return type

[**\OpenAPI\Client\Model\MangaList**](../Model/MangaList.md)

### Authorization

[Bearer](../../README.md#Bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getUserFollowsMangaId()`

```php
getUserFollowsMangaId($id): \OpenAPI\Client\Model\Response
```

Check if logged User follows a Manga

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: Bearer
$config = OpenAPI\Client\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new OpenAPI\Client\Api\FollowsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = 'id_example'; // string | Manga id

try {
    $result = $apiInstance->getUserFollowsMangaId($id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling FollowsApi->getUserFollowsMangaId: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **string**| Manga id | |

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

## `getUserFollowsUser()`

```php
getUserFollowsUser($limit, $offset): \OpenAPI\Client\Model\UserList
```

Get logged User followed User list

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: Bearer
$config = OpenAPI\Client\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new OpenAPI\Client\Api\FollowsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$limit = 10; // int
$offset = 56; // int

try {
    $result = $apiInstance->getUserFollowsUser($limit, $offset);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling FollowsApi->getUserFollowsUser: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **limit** | **int**|  | [optional] [default to 10] |
| **offset** | **int**|  | [optional] |

### Return type

[**\OpenAPI\Client\Model\UserList**](../Model/UserList.md)

### Authorization

[Bearer](../../README.md#Bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getUserFollowsUserId()`

```php
getUserFollowsUserId($id): \OpenAPI\Client\Model\Response
```

Check if logged User follows a User

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: Bearer
$config = OpenAPI\Client\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new OpenAPI\Client\Api\FollowsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = 'id_example'; // string | User id

try {
    $result = $apiInstance->getUserFollowsUserId($id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling FollowsApi->getUserFollowsUserId: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **string**| User id | |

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
