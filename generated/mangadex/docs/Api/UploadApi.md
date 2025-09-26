# OpenAPI\Client\UploadApi

All URIs are relative to https://api.mangadex.org, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**abandonUploadSession()**](UploadApi.md#abandonUploadSession) | **DELETE** /upload/{uploadSessionId} | Abandon upload session |
| [**beginEditSession()**](UploadApi.md#beginEditSession) | **POST** /upload/begin/{chapterId} | Start an edit chapter session |
| [**beginUploadSession()**](UploadApi.md#beginUploadSession) | **POST** /upload/begin | Start an upload session |
| [**commitUploadSession()**](UploadApi.md#commitUploadSession) | **POST** /upload/{uploadSessionId}/commit | Commit the upload session and specify chapter data |
| [**deleteUploadedSessionFile()**](UploadApi.md#deleteUploadedSessionFile) | **DELETE** /upload/{uploadSessionId}/{uploadSessionFileId} | Delete an uploaded image from the Upload Session |
| [**deleteUploadedSessionFiles()**](UploadApi.md#deleteUploadedSessionFiles) | **DELETE** /upload/{uploadSessionId}/batch | Delete a set of uploaded images from the Upload Session |
| [**getUploadSession()**](UploadApi.md#getUploadSession) | **GET** /upload | Get the current User upload session |
| [**putUploadSessionFile()**](UploadApi.md#putUploadSessionFile) | **POST** /upload/{uploadSessionId} | Upload images to the upload session |
| [**uploadCheckApprovalRequired()**](UploadApi.md#uploadCheckApprovalRequired) | **POST** /upload/check-approval-required | Check if a given manga / locale for a User needs moderation approval |


## `abandonUploadSession()`

```php
abandonUploadSession($upload_session_id): \OpenAPI\Client\Model\Response
```

Abandon upload session

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: Bearer
$config = OpenAPI\Client\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new OpenAPI\Client\Api\UploadApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$upload_session_id = 'upload_session_id_example'; // string

try {
    $result = $apiInstance->abandonUploadSession($upload_session_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling UploadApi->abandonUploadSession: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **upload_session_id** | **string**|  | |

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

## `beginEditSession()`

```php
beginEditSession($chapter_id, $content_type, $begin_edit_session): \OpenAPI\Client\Model\UploadSession
```

Start an edit chapter session

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: Bearer
$config = OpenAPI\Client\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new OpenAPI\Client\Api\UploadApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$chapter_id = 'chapter_id_example'; // string
$content_type = 'application/json'; // string
$begin_edit_session = new \OpenAPI\Client\Model\BeginEditSession(); // \OpenAPI\Client\Model\BeginEditSession | The size of the body is limited to 1KB.

try {
    $result = $apiInstance->beginEditSession($chapter_id, $content_type, $begin_edit_session);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling UploadApi->beginEditSession: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **chapter_id** | **string**|  | |
| **content_type** | **string**|  | [default to &#39;application/json&#39;] |
| **begin_edit_session** | [**\OpenAPI\Client\Model\BeginEditSession**](../Model/BeginEditSession.md)| The size of the body is limited to 1KB. | [optional] |

### Return type

[**\OpenAPI\Client\Model\UploadSession**](../Model/UploadSession.md)

### Authorization

[Bearer](../../README.md#Bearer)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `beginUploadSession()`

```php
beginUploadSession($content_type, $begin_upload_session): \OpenAPI\Client\Model\UploadSession
```

Start an upload session

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: Bearer
$config = OpenAPI\Client\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new OpenAPI\Client\Api\UploadApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$content_type = 'application/json'; // string
$begin_upload_session = new \OpenAPI\Client\Model\BeginUploadSession(); // \OpenAPI\Client\Model\BeginUploadSession | The size of the body is limited to 4KB.

try {
    $result = $apiInstance->beginUploadSession($content_type, $begin_upload_session);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling UploadApi->beginUploadSession: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **content_type** | **string**|  | [default to &#39;application/json&#39;] |
| **begin_upload_session** | [**\OpenAPI\Client\Model\BeginUploadSession**](../Model/BeginUploadSession.md)| The size of the body is limited to 4KB. | [optional] |

### Return type

[**\OpenAPI\Client\Model\UploadSession**](../Model/UploadSession.md)

### Authorization

[Bearer](../../README.md#Bearer)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `commitUploadSession()`

```php
commitUploadSession($upload_session_id, $content_type, $commit_upload_session): \OpenAPI\Client\Model\Chapter
```

Commit the upload session and specify chapter data

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: Bearer
$config = OpenAPI\Client\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new OpenAPI\Client\Api\UploadApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$upload_session_id = 'upload_session_id_example'; // string
$content_type = 'application/json'; // string
$commit_upload_session = new \OpenAPI\Client\Model\CommitUploadSession(); // \OpenAPI\Client\Model\CommitUploadSession | The size of the body is limited to 4KB.

try {
    $result = $apiInstance->commitUploadSession($upload_session_id, $content_type, $commit_upload_session);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling UploadApi->commitUploadSession: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **upload_session_id** | **string**|  | |
| **content_type** | **string**|  | [default to &#39;application/json&#39;] |
| **commit_upload_session** | [**\OpenAPI\Client\Model\CommitUploadSession**](../Model/CommitUploadSession.md)| The size of the body is limited to 4KB. | [optional] |

### Return type

[**\OpenAPI\Client\Model\Chapter**](../Model/Chapter.md)

### Authorization

[Bearer](../../README.md#Bearer)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `deleteUploadedSessionFile()`

```php
deleteUploadedSessionFile($upload_session_id, $upload_session_file_id): \OpenAPI\Client\Model\Response
```

Delete an uploaded image from the Upload Session

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: Bearer
$config = OpenAPI\Client\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new OpenAPI\Client\Api\UploadApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$upload_session_id = 'upload_session_id_example'; // string
$upload_session_file_id = 'upload_session_file_id_example'; // string

try {
    $result = $apiInstance->deleteUploadedSessionFile($upload_session_id, $upload_session_file_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling UploadApi->deleteUploadedSessionFile: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **upload_session_id** | **string**|  | |
| **upload_session_file_id** | **string**|  | |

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

## `deleteUploadedSessionFiles()`

```php
deleteUploadedSessionFiles($upload_session_id, $content_type, $request_body): \OpenAPI\Client\Model\Response
```

Delete a set of uploaded images from the Upload Session

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: Bearer
$config = OpenAPI\Client\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new OpenAPI\Client\Api\UploadApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$upload_session_id = 'upload_session_id_example'; // string
$content_type = 'application/json'; // string
$request_body = array('request_body_example'); // string[] | The size of the body is limited to 20KB.

try {
    $result = $apiInstance->deleteUploadedSessionFiles($upload_session_id, $content_type, $request_body);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling UploadApi->deleteUploadedSessionFiles: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **upload_session_id** | **string**|  | |
| **content_type** | **string**|  | [default to &#39;application/json&#39;] |
| **request_body** | [**string[]**](../Model/string.md)| The size of the body is limited to 20KB. | [optional] |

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

## `getUploadSession()`

```php
getUploadSession(): \OpenAPI\Client\Model\UploadSession
```

Get the current User upload session

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: Bearer
$config = OpenAPI\Client\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new OpenAPI\Client\Api\UploadApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);

try {
    $result = $apiInstance->getUploadSession();
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling UploadApi->getUploadSession: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

This endpoint does not need any parameter.

### Return type

[**\OpenAPI\Client\Model\UploadSession**](../Model/UploadSession.md)

### Authorization

[Bearer](../../README.md#Bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `putUploadSessionFile()`

```php
putUploadSessionFile($upload_session_id, $content_type, $file): \OpenAPI\Client\Model\PutUploadSessionFile200Response
```

Upload images to the upload session

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: Bearer
$config = OpenAPI\Client\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new OpenAPI\Client\Api\UploadApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$upload_session_id = 'upload_session_id_example'; // string
$content_type = 'application/json'; // string
$file = '/path/to/file.txt'; // \SplFileObject

try {
    $result = $apiInstance->putUploadSessionFile($upload_session_id, $content_type, $file);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling UploadApi->putUploadSessionFile: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **upload_session_id** | **string**|  | |
| **content_type** | **string**|  | [default to &#39;application/json&#39;] |
| **file** | **\SplFileObject****\SplFileObject**|  | [optional] |

### Return type

[**\OpenAPI\Client\Model\PutUploadSessionFile200Response**](../Model/PutUploadSessionFile200Response.md)

### Authorization

[Bearer](../../README.md#Bearer)

### HTTP request headers

- **Content-Type**: `multipart/form-data`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `uploadCheckApprovalRequired()`

```php
uploadCheckApprovalRequired($upload_check_approval_required_request): \OpenAPI\Client\Model\UploadCheckApprovalRequired200Response
```

Check if a given manga / locale for a User needs moderation approval

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: Bearer
$config = OpenAPI\Client\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new OpenAPI\Client\Api\UploadApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$upload_check_approval_required_request = new \OpenAPI\Client\Model\UploadCheckApprovalRequiredRequest(); // \OpenAPI\Client\Model\UploadCheckApprovalRequiredRequest | The size of the body is limited to 4KB.

try {
    $result = $apiInstance->uploadCheckApprovalRequired($upload_check_approval_required_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling UploadApi->uploadCheckApprovalRequired: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **upload_check_approval_required_request** | [**\OpenAPI\Client\Model\UploadCheckApprovalRequiredRequest**](../Model/UploadCheckApprovalRequiredRequest.md)| The size of the body is limited to 4KB. | [optional] |

### Return type

[**\OpenAPI\Client\Model\UploadCheckApprovalRequired200Response**](../Model/UploadCheckApprovalRequired200Response.md)

### Authorization

[Bearer](../../README.md#Bearer)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)
