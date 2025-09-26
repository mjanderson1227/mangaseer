# OpenAPI\Client\ApiClientApi

All URIs are relative to https://api.mangadex.org, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**deleteApiclient()**](ApiClientApi.md#deleteApiclient) | **DELETE** /client/{id} | Delete Api Client |
| [**getApiclient()**](ApiClientApi.md#getApiclient) | **GET** /client/{id} | Get Api Client by ID |
| [**getApiclientSecret()**](ApiClientApi.md#getApiclientSecret) | **GET** /client/{id}/secret | Get Secret for Client by ID |
| [**getListApiclients()**](ApiClientApi.md#getListApiclients) | **GET** /client | List own Api Clients |
| [**postCreateApiclient()**](ApiClientApi.md#postCreateApiclient) | **POST** /client | Create ApiClient |
| [**postEditApiclient()**](ApiClientApi.md#postEditApiclient) | **POST** /client/{id} | Edit ApiClient |
| [**postRegenerateApiclientSecret()**](ApiClientApi.md#postRegenerateApiclientSecret) | **POST** /client/{id}/secret | Regenerate Client Secret |


## `deleteApiclient()`

```php
deleteApiclient($id, $version): \OpenAPI\Client\Model\DeleteApiclient200Response
```

Delete Api Client

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: Bearer
$config = OpenAPI\Client\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new OpenAPI\Client\Api\ApiClientApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = 'id_example'; // string | ApiClient ID
$version = 'version_example'; // string

try {
    $result = $apiInstance->deleteApiclient($id, $version);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ApiClientApi->deleteApiclient: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **string**| ApiClient ID | |
| **version** | **string**|  | [optional] |

### Return type

[**\OpenAPI\Client\Model\DeleteApiclient200Response**](../Model/DeleteApiclient200Response.md)

### Authorization

[Bearer](../../README.md#Bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getApiclient()`

```php
getApiclient($id, $includes): \OpenAPI\Client\Model\ApiClientResponse
```

Get Api Client by ID

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: Bearer
$config = OpenAPI\Client\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new OpenAPI\Client\Api\ApiClientApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = 'id_example'; // string | ApiClient ID
$includes = array('includes_example'); // string[]

try {
    $result = $apiInstance->getApiclient($id, $includes);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ApiClientApi->getApiclient: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **string**| ApiClient ID | |
| **includes** | [**string[]**](../Model/string.md)|  | [optional] |

### Return type

[**\OpenAPI\Client\Model\ApiClientResponse**](../Model/ApiClientResponse.md)

### Authorization

[Bearer](../../README.md#Bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getApiclientSecret()`

```php
getApiclientSecret($id): \OpenAPI\Client\Model\GetApiclientSecret200Response
```

Get Secret for Client by ID

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: Bearer
$config = OpenAPI\Client\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new OpenAPI\Client\Api\ApiClientApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = 'id_example'; // string | ApiClient ID

try {
    $result = $apiInstance->getApiclientSecret($id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ApiClientApi->getApiclientSecret: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **string**| ApiClient ID | |

### Return type

[**\OpenAPI\Client\Model\GetApiclientSecret200Response**](../Model/GetApiclientSecret200Response.md)

### Authorization

[Bearer](../../README.md#Bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getListApiclients()`

```php
getListApiclients($limit, $offset, $state, $name, $includes, $order): \OpenAPI\Client\Model\ApiClientList
```

List own Api Clients

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: Bearer
$config = OpenAPI\Client\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new OpenAPI\Client\Api\ApiClientApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$limit = 10; // int
$offset = 56; // int
$state = 'state_example'; // string
$name = 'name_example'; // string
$includes = array('includes_example'); // string[]
$order = new \OpenAPI\Client\Model\\OpenAPI\Client\Model\GetListApiclientsOrderParameter(); // \OpenAPI\Client\Model\GetListApiclientsOrderParameter

try {
    $result = $apiInstance->getListApiclients($limit, $offset, $state, $name, $includes, $order);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ApiClientApi->getListApiclients: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **limit** | **int**|  | [optional] [default to 10] |
| **offset** | **int**|  | [optional] |
| **state** | **string**|  | [optional] |
| **name** | **string**|  | [optional] |
| **includes** | [**string[]**](../Model/string.md)|  | [optional] |
| **order** | [**\OpenAPI\Client\Model\GetListApiclientsOrderParameter**](../Model/.md)|  | [optional] |

### Return type

[**\OpenAPI\Client\Model\ApiClientList**](../Model/ApiClientList.md)

### Authorization

[Bearer](../../README.md#Bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `postCreateApiclient()`

```php
postCreateApiclient($content_type, $api_client_create): \OpenAPI\Client\Model\ApiClientResponse
```

Create ApiClient

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: Bearer
$config = OpenAPI\Client\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new OpenAPI\Client\Api\ApiClientApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$content_type = 'application/json'; // string
$api_client_create = new \OpenAPI\Client\Model\ApiClientCreate(); // \OpenAPI\Client\Model\ApiClientCreate

try {
    $result = $apiInstance->postCreateApiclient($content_type, $api_client_create);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ApiClientApi->postCreateApiclient: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **content_type** | **string**|  | [default to &#39;application/json&#39;] |
| **api_client_create** | [**\OpenAPI\Client\Model\ApiClientCreate**](../Model/ApiClientCreate.md)|  | [optional] |

### Return type

[**\OpenAPI\Client\Model\ApiClientResponse**](../Model/ApiClientResponse.md)

### Authorization

[Bearer](../../README.md#Bearer)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `postEditApiclient()`

```php
postEditApiclient($id, $content_type, $api_client_edit): \OpenAPI\Client\Model\ApiClientResponse
```

Edit ApiClient

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: Bearer
$config = OpenAPI\Client\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new OpenAPI\Client\Api\ApiClientApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = 'id_example'; // string | ApiClient ID
$content_type = 'application/json'; // string
$api_client_edit = new \OpenAPI\Client\Model\ApiClientEdit(); // \OpenAPI\Client\Model\ApiClientEdit

try {
    $result = $apiInstance->postEditApiclient($id, $content_type, $api_client_edit);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ApiClientApi->postEditApiclient: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **string**| ApiClient ID | |
| **content_type** | **string**|  | [default to &#39;application/json&#39;] |
| **api_client_edit** | [**\OpenAPI\Client\Model\ApiClientEdit**](../Model/ApiClientEdit.md)|  | [optional] |

### Return type

[**\OpenAPI\Client\Model\ApiClientResponse**](../Model/ApiClientResponse.md)

### Authorization

[Bearer](../../README.md#Bearer)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `postRegenerateApiclientSecret()`

```php
postRegenerateApiclientSecret($id, $content_type, $body): \OpenAPI\Client\Model\GetApiclientSecret200Response
```

Regenerate Client Secret

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: Bearer
$config = OpenAPI\Client\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new OpenAPI\Client\Api\ApiClientApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = 'id_example'; // string | ApiClient ID
$content_type = 'application/json'; // string
$body = array('key' => new \stdClass); // object

try {
    $result = $apiInstance->postRegenerateApiclientSecret($id, $content_type, $body);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ApiClientApi->postRegenerateApiclientSecret: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **string**| ApiClient ID | |
| **content_type** | **string**|  | [default to &#39;application/json&#39;] |
| **body** | **object**|  | [optional] |

### Return type

[**\OpenAPI\Client\Model\GetApiclientSecret200Response**](../Model/GetApiclientSecret200Response.md)

### Authorization

[Bearer](../../README.md#Bearer)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)
