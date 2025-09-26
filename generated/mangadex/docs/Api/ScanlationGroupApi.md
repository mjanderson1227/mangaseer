# OpenAPI\Client\ScanlationGroupApi

All URIs are relative to https://api.mangadex.org, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**deleteGroupId()**](ScanlationGroupApi.md#deleteGroupId) | **DELETE** /group/{id} | Delete Scanlation Group |
| [**deleteGroupIdFollow()**](ScanlationGroupApi.md#deleteGroupIdFollow) | **DELETE** /group/{id}/follow | Unfollow Scanlation Group |
| [**getGroupId()**](ScanlationGroupApi.md#getGroupId) | **GET** /group/{id} | Get Scanlation Group |
| [**getSearchGroup()**](ScanlationGroupApi.md#getSearchGroup) | **GET** /group | Scanlation Group list |
| [**postGroup()**](ScanlationGroupApi.md#postGroup) | **POST** /group | Create Scanlation Group |
| [**postGroupIdFollow()**](ScanlationGroupApi.md#postGroupIdFollow) | **POST** /group/{id}/follow | Follow Scanlation Group |
| [**putGroupId()**](ScanlationGroupApi.md#putGroupId) | **PUT** /group/{id} | Update Scanlation Group |


## `deleteGroupId()`

```php
deleteGroupId($id): \OpenAPI\Client\Model\Response
```

Delete Scanlation Group

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: Bearer
$config = OpenAPI\Client\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new OpenAPI\Client\Api\ScanlationGroupApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = 'id_example'; // string | Scanlation Group ID

try {
    $result = $apiInstance->deleteGroupId($id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ScanlationGroupApi->deleteGroupId: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **string**| Scanlation Group ID | |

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

## `deleteGroupIdFollow()`

```php
deleteGroupIdFollow($id): \OpenAPI\Client\Model\Response
```

Unfollow Scanlation Group

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: Bearer
$config = OpenAPI\Client\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new OpenAPI\Client\Api\ScanlationGroupApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = 'id_example'; // string

try {
    $result = $apiInstance->deleteGroupIdFollow($id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ScanlationGroupApi->deleteGroupIdFollow: ', $e->getMessage(), PHP_EOL;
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

## `getGroupId()`

```php
getGroupId($id, $includes): \OpenAPI\Client\Model\ScanlationGroupResponse
```

Get Scanlation Group

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');



$apiInstance = new OpenAPI\Client\Api\ScanlationGroupApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client()
);
$id = 'id_example'; // string | Scanlation Group ID
$includes = array('includes_example'); // string[]

try {
    $result = $apiInstance->getGroupId($id, $includes);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ScanlationGroupApi->getGroupId: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **string**| Scanlation Group ID | |
| **includes** | [**string[]**](../Model/string.md)|  | [optional] |

### Return type

[**\OpenAPI\Client\Model\ScanlationGroupResponse**](../Model/ScanlationGroupResponse.md)

### Authorization

No authorization required

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getSearchGroup()`

```php
getSearchGroup($limit, $offset, $ids, $name, $focused_language, $includes, $order): \OpenAPI\Client\Model\ScanlationGroupList
```

Scanlation Group list

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');



$apiInstance = new OpenAPI\Client\Api\ScanlationGroupApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client()
);
$limit = 10; // int
$offset = 56; // int
$ids = array('ids_example'); // string[] | ScanlationGroup ids (limited to 100 per request)
$name = 'name_example'; // string
$focused_language = 'focused_language_example'; // string
$includes = array('includes_example'); // string[]
$order = new \OpenAPI\Client\Model\\OpenAPI\Client\Model\GetSearchGroupOrderParameter(); // \OpenAPI\Client\Model\GetSearchGroupOrderParameter

try {
    $result = $apiInstance->getSearchGroup($limit, $offset, $ids, $name, $focused_language, $includes, $order);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ScanlationGroupApi->getSearchGroup: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **limit** | **int**|  | [optional] [default to 10] |
| **offset** | **int**|  | [optional] |
| **ids** | [**string[]**](../Model/string.md)| ScanlationGroup ids (limited to 100 per request) | [optional] |
| **name** | **string**|  | [optional] |
| **focused_language** | **string**|  | [optional] |
| **includes** | [**string[]**](../Model/string.md)|  | [optional] |
| **order** | [**\OpenAPI\Client\Model\GetSearchGroupOrderParameter**](../Model/.md)|  | [optional] |

### Return type

[**\OpenAPI\Client\Model\ScanlationGroupList**](../Model/ScanlationGroupList.md)

### Authorization

No authorization required

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `postGroup()`

```php
postGroup($content_type, $create_scanlation_group): \OpenAPI\Client\Model\ScanlationGroupResponse
```

Create Scanlation Group

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: Bearer
$config = OpenAPI\Client\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new OpenAPI\Client\Api\ScanlationGroupApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$content_type = 'application/json'; // string
$create_scanlation_group = new \OpenAPI\Client\Model\CreateScanlationGroup(); // \OpenAPI\Client\Model\CreateScanlationGroup | The size of the body is limited to 16KB.

try {
    $result = $apiInstance->postGroup($content_type, $create_scanlation_group);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ScanlationGroupApi->postGroup: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **content_type** | **string**|  | [default to &#39;application/json&#39;] |
| **create_scanlation_group** | [**\OpenAPI\Client\Model\CreateScanlationGroup**](../Model/CreateScanlationGroup.md)| The size of the body is limited to 16KB. | [optional] |

### Return type

[**\OpenAPI\Client\Model\ScanlationGroupResponse**](../Model/ScanlationGroupResponse.md)

### Authorization

[Bearer](../../README.md#Bearer)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `postGroupIdFollow()`

```php
postGroupIdFollow($id): \OpenAPI\Client\Model\Response
```

Follow Scanlation Group

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: Bearer
$config = OpenAPI\Client\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new OpenAPI\Client\Api\ScanlationGroupApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = 'id_example'; // string

try {
    $result = $apiInstance->postGroupIdFollow($id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ScanlationGroupApi->postGroupIdFollow: ', $e->getMessage(), PHP_EOL;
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

## `putGroupId()`

```php
putGroupId($id, $content_type, $scanlation_group_edit): \OpenAPI\Client\Model\ScanlationGroupResponse
```

Update Scanlation Group

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: Bearer
$config = OpenAPI\Client\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new OpenAPI\Client\Api\ScanlationGroupApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = 'id_example'; // string | Scanlation Group ID
$content_type = 'application/json'; // string
$scanlation_group_edit = new \OpenAPI\Client\Model\ScanlationGroupEdit(); // \OpenAPI\Client\Model\ScanlationGroupEdit | The size of the body is limited to 8KB.

try {
    $result = $apiInstance->putGroupId($id, $content_type, $scanlation_group_edit);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ScanlationGroupApi->putGroupId: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **string**| Scanlation Group ID | |
| **content_type** | **string**|  | [default to &#39;application/json&#39;] |
| **scanlation_group_edit** | [**\OpenAPI\Client\Model\ScanlationGroupEdit**](../Model/ScanlationGroupEdit.md)| The size of the body is limited to 8KB. | [optional] |

### Return type

[**\OpenAPI\Client\Model\ScanlationGroupResponse**](../Model/ScanlationGroupResponse.md)

### Authorization

[Bearer](../../README.md#Bearer)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)
