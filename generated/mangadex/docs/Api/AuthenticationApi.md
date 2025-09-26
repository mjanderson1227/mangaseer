# OpenAPI\Client\AuthenticationApi

All URIs are relative to https://api.mangadex.org, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**getAuthCheck()**](AuthenticationApi.md#getAuthCheck) | **GET** /auth/check | Check the set of permissions associated with the current token |
| [**postAuthLogin()**](AuthenticationApi.md#postAuthLogin) | **POST** /auth/login | Login |
| [**postAuthLogout()**](AuthenticationApi.md#postAuthLogout) | **POST** /auth/logout | Logout |
| [**postAuthRefresh()**](AuthenticationApi.md#postAuthRefresh) | **POST** /auth/refresh | Refresh token |


## `getAuthCheck()`

```php
getAuthCheck(): \OpenAPI\Client\Model\CheckResponse
```

Check the set of permissions associated with the current token

The returned list of permissions is computed depending on the generic role permissions that the token user has, their personal overrides, and the OpenID scopes of the token (we do not offer granular token permissions yet)

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: Bearer
$config = OpenAPI\Client\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new OpenAPI\Client\Api\AuthenticationApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);

try {
    $result = $apiInstance->getAuthCheck();
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AuthenticationApi->getAuthCheck: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

This endpoint does not need any parameter.

### Return type

[**\OpenAPI\Client\Model\CheckResponse**](../Model/CheckResponse.md)

### Authorization

[Bearer](../../README.md#Bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `postAuthLogin()`

```php
postAuthLogin($content_type, $login): \OpenAPI\Client\Model\LoginResponse
```

Login

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');



$apiInstance = new OpenAPI\Client\Api\AuthenticationApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client()
);
$content_type = 'application/json'; // string
$login = new \OpenAPI\Client\Model\Login(); // \OpenAPI\Client\Model\Login | The size of the body is limited to 2KB.

try {
    $result = $apiInstance->postAuthLogin($content_type, $login);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AuthenticationApi->postAuthLogin: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **content_type** | **string**|  | [default to &#39;application/json&#39;] |
| **login** | [**\OpenAPI\Client\Model\Login**](../Model/Login.md)| The size of the body is limited to 2KB. | [optional] |

### Return type

[**\OpenAPI\Client\Model\LoginResponse**](../Model/LoginResponse.md)

### Authorization

No authorization required

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `postAuthLogout()`

```php
postAuthLogout(): \OpenAPI\Client\Model\LogoutResponse
```

Logout

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: Bearer
$config = OpenAPI\Client\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new OpenAPI\Client\Api\AuthenticationApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);

try {
    $result = $apiInstance->postAuthLogout();
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AuthenticationApi->postAuthLogout: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

This endpoint does not need any parameter.

### Return type

[**\OpenAPI\Client\Model\LogoutResponse**](../Model/LogoutResponse.md)

### Authorization

[Bearer](../../README.md#Bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `postAuthRefresh()`

```php
postAuthRefresh($content_type, $refresh_token): \OpenAPI\Client\Model\RefreshResponse
```

Refresh token

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');



$apiInstance = new OpenAPI\Client\Api\AuthenticationApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client()
);
$content_type = 'application/json'; // string
$refresh_token = new \OpenAPI\Client\Model\RefreshToken(); // \OpenAPI\Client\Model\RefreshToken | The size of the body is limited to 2KB.

try {
    $result = $apiInstance->postAuthRefresh($content_type, $refresh_token);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AuthenticationApi->postAuthRefresh: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **content_type** | **string**|  | [default to &#39;application/json&#39;] |
| **refresh_token** | [**\OpenAPI\Client\Model\RefreshToken**](../Model/RefreshToken.md)| The size of the body is limited to 2KB. | [optional] |

### Return type

[**\OpenAPI\Client\Model\RefreshResponse**](../Model/RefreshResponse.md)

### Authorization

No authorization required

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)
