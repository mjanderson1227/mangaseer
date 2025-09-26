# OpenAPI\Client\CaptchaApi

All URIs are relative to https://api.mangadex.org, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**postCaptchaSolve()**](CaptchaApi.md#postCaptchaSolve) | **POST** /captcha/solve | Solve Captcha |


## `postCaptchaSolve()`

```php
postCaptchaSolve($content_type, $post_captcha_solve_request): \OpenAPI\Client\Model\PostCaptchaSolve200Response
```

Solve Captcha

Captchas can be solved explicitly through this endpoint, another way is to add a `X-Captcha-Result` header to any request. The same logic will verify the captcha and is probably more convenient because it takes one less request.  Authentication is optional. Captchas are tracked for both the client ip and for the user id, if you are logged in you want to send your session token but that is not required.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: Bearer
$config = OpenAPI\Client\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new OpenAPI\Client\Api\CaptchaApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$content_type = 'application/json'; // string
$post_captcha_solve_request = {"captchaChallenge":"string"}; // \OpenAPI\Client\Model\PostCaptchaSolveRequest

try {
    $result = $apiInstance->postCaptchaSolve($content_type, $post_captcha_solve_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling CaptchaApi->postCaptchaSolve: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **content_type** | **string**|  | [default to &#39;application/json&#39;] |
| **post_captcha_solve_request** | [**\OpenAPI\Client\Model\PostCaptchaSolveRequest**](../Model/PostCaptchaSolveRequest.md)|  | [optional] |

### Return type

[**\OpenAPI\Client\Model\PostCaptchaSolve200Response**](../Model/PostCaptchaSolve200Response.md)

### Authorization

[Bearer](../../README.md#Bearer)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)
