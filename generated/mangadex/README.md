# OpenAPIClient-php

MangaDex is an ad-free manga reader offering high-quality images!

This document details our API as it is right now. It is in no way a promise to never change it, although we will endeavour to publicly notify any major change.

# Acceptable use policy

Usage of our services implies acceptance of the following:
- You **MUST** credit us
- You **MUST** credit scanlation groups if you offer the ability to read chapters
- You **CANNOT** run ads or paid services on your website and/or apps

These may change at any time for any and no reason and it is up to you check for updates from time to time.

# Security issues

If you believe you found a security issue in our API, please check our [security.txt](/security.txt) to get in touch privately.



## Installation & Usage

### Requirements

PHP 8.1 and later.

### Composer

To install the bindings via [Composer](https://getcomposer.org/), add the following to `composer.json`:

```json
{
  "repositories": [
    {
      "type": "vcs",
      "url": "https://github.com/GIT_USER_ID/GIT_REPO_ID.git"
    }
  ],
  "require": {
    "GIT_USER_ID/GIT_REPO_ID": "*@dev"
  }
}
```

Then run `composer install`

### Manual Installation

Download the files and include `autoload.php`:

```php
<?php
require_once('/path/to/OpenAPIClient-php/vendor/autoload.php');
```

## Getting Started

Please follow the [installation procedure](#installation--usage) and then run the following:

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

## API Endpoints

All URIs are relative to *https://api.mangadex.org*

Class | Method | HTTP request | Description
------------ | ------------- | ------------- | -------------
*ApiClientApi* | [**deleteApiclient**](docs/Api/ApiClientApi.md#deleteapiclient) | **DELETE** /client/{id} | Delete Api Client
*ApiClientApi* | [**getApiclient**](docs/Api/ApiClientApi.md#getapiclient) | **GET** /client/{id} | Get Api Client by ID
*ApiClientApi* | [**getApiclientSecret**](docs/Api/ApiClientApi.md#getapiclientsecret) | **GET** /client/{id}/secret | Get Secret for Client by ID
*ApiClientApi* | [**getListApiclients**](docs/Api/ApiClientApi.md#getlistapiclients) | **GET** /client | List own Api Clients
*ApiClientApi* | [**postCreateApiclient**](docs/Api/ApiClientApi.md#postcreateapiclient) | **POST** /client | Create ApiClient
*ApiClientApi* | [**postEditApiclient**](docs/Api/ApiClientApi.md#posteditapiclient) | **POST** /client/{id} | Edit ApiClient
*ApiClientApi* | [**postRegenerateApiclientSecret**](docs/Api/ApiClientApi.md#postregenerateapiclientsecret) | **POST** /client/{id}/secret | Regenerate Client Secret
*AtHomeApi* | [**getAtHomeServerChapterId**](docs/Api/AtHomeApi.md#getathomeserverchapterid) | **GET** /at-home/server/{chapterId} | Get MangaDex@Home server URL
*AuthenticationApi* | [**getAuthCheck**](docs/Api/AuthenticationApi.md#getauthcheck) | **GET** /auth/check | Check the set of permissions associated with the current token
*AuthenticationApi* | [**postAuthLogin**](docs/Api/AuthenticationApi.md#postauthlogin) | **POST** /auth/login | Login
*AuthenticationApi* | [**postAuthLogout**](docs/Api/AuthenticationApi.md#postauthlogout) | **POST** /auth/logout | Logout
*AuthenticationApi* | [**postAuthRefresh**](docs/Api/AuthenticationApi.md#postauthrefresh) | **POST** /auth/refresh | Refresh token
*AuthorApi* | [**deleteAuthorId**](docs/Api/AuthorApi.md#deleteauthorid) | **DELETE** /author/{id} | Delete Author
*AuthorApi* | [**getAuthor**](docs/Api/AuthorApi.md#getauthor) | **GET** /author | Author list
*AuthorApi* | [**getAuthorId**](docs/Api/AuthorApi.md#getauthorid) | **GET** /author/{id} | Get Author
*AuthorApi* | [**postAuthor**](docs/Api/AuthorApi.md#postauthor) | **POST** /author | Create Author
*AuthorApi* | [**putAuthorId**](docs/Api/AuthorApi.md#putauthorid) | **PUT** /author/{id} | Update Author
*CaptchaApi* | [**postCaptchaSolve**](docs/Api/CaptchaApi.md#postcaptchasolve) | **POST** /captcha/solve | Solve Captcha
*ChapterApi* | [**deleteChapterId**](docs/Api/ChapterApi.md#deletechapterid) | **DELETE** /chapter/{id} | Delete Chapter
*ChapterApi* | [**getChapter**](docs/Api/ChapterApi.md#getchapter) | **GET** /chapter | Chapter list
*ChapterApi* | [**getChapterId**](docs/Api/ChapterApi.md#getchapterid) | **GET** /chapter/{id} | Get Chapter
*ChapterApi* | [**putChapterId**](docs/Api/ChapterApi.md#putchapterid) | **PUT** /chapter/{id} | Update Chapter
*CoverApi* | [**deleteCover**](docs/Api/CoverApi.md#deletecover) | **DELETE** /cover/{mangaOrCoverId} | Delete Cover
*CoverApi* | [**editCover**](docs/Api/CoverApi.md#editcover) | **PUT** /cover/{mangaOrCoverId} | Edit Cover
*CoverApi* | [**getCover**](docs/Api/CoverApi.md#getcover) | **GET** /cover | CoverArt list
*CoverApi* | [**getCoverId**](docs/Api/CoverApi.md#getcoverid) | **GET** /cover/{mangaOrCoverId} | Get Cover
*CoverApi* | [**uploadCover**](docs/Api/CoverApi.md#uploadcover) | **POST** /cover/{mangaOrCoverId} | Upload Cover
*CustomListApi* | [**deleteListId**](docs/Api/CustomListApi.md#deletelistid) | **DELETE** /list/{id} | Delete CustomList
*CustomListApi* | [**deleteMangaIdListListId**](docs/Api/CustomListApi.md#deletemangaidlistlistid) | **DELETE** /manga/{id}/list/{listId} | Remove Manga in CustomList
*CustomListApi* | [**followListId**](docs/Api/CustomListApi.md#followlistid) | **POST** /list/{id}/follow | Follow CustomList
*CustomListApi* | [**getListId**](docs/Api/CustomListApi.md#getlistid) | **GET** /list/{id} | Get CustomList
*CustomListApi* | [**getUserIdList**](docs/Api/CustomListApi.md#getuseridlist) | **GET** /user/{id}/list | Get User&#39;s CustomList list
*CustomListApi* | [**getUserList**](docs/Api/CustomListApi.md#getuserlist) | **GET** /user/list | Get logged User CustomList list
*CustomListApi* | [**postList**](docs/Api/CustomListApi.md#postlist) | **POST** /list | Create CustomList
*CustomListApi* | [**postMangaIdListListId**](docs/Api/CustomListApi.md#postmangaidlistlistid) | **POST** /manga/{id}/list/{listId} | Add Manga in CustomList
*CustomListApi* | [**putListId**](docs/Api/CustomListApi.md#putlistid) | **PUT** /list/{id} | Update CustomList
*CustomListApi* | [**unfollowListId**](docs/Api/CustomListApi.md#unfollowlistid) | **DELETE** /list/{id}/follow | Unfollow CustomList
*FeedApi* | [**getListIdFeed**](docs/Api/FeedApi.md#getlistidfeed) | **GET** /list/{id}/feed | CustomList Manga feed
*FeedApi* | [**getUserFollowsMangaFeed**](docs/Api/FeedApi.md#getuserfollowsmangafeed) | **GET** /user/follows/manga/feed | Get logged User followed Manga feed (Chapter list)
*FollowsApi* | [**getUserFollowsGroup**](docs/Api/FollowsApi.md#getuserfollowsgroup) | **GET** /user/follows/group | Get logged User followed Groups
*FollowsApi* | [**getUserFollowsGroupId**](docs/Api/FollowsApi.md#getuserfollowsgroupid) | **GET** /user/follows/group/{id} | Check if logged User follows a Group
*FollowsApi* | [**getUserFollowsList**](docs/Api/FollowsApi.md#getuserfollowslist) | **GET** /user/follows/list | Get logged User followed CustomList list
*FollowsApi* | [**getUserFollowsListId**](docs/Api/FollowsApi.md#getuserfollowslistid) | **GET** /user/follows/list/{id} | Check if logged User follows a CustomList
*FollowsApi* | [**getUserFollowsManga**](docs/Api/FollowsApi.md#getuserfollowsmanga) | **GET** /user/follows/manga | Get logged User followed Manga list
*FollowsApi* | [**getUserFollowsMangaId**](docs/Api/FollowsApi.md#getuserfollowsmangaid) | **GET** /user/follows/manga/{id} | Check if logged User follows a Manga
*FollowsApi* | [**getUserFollowsUser**](docs/Api/FollowsApi.md#getuserfollowsuser) | **GET** /user/follows/user | Get logged User followed User list
*FollowsApi* | [**getUserFollowsUserId**](docs/Api/FollowsApi.md#getuserfollowsuserid) | **GET** /user/follows/user/{id} | Check if logged User follows a User
*ForumsApi* | [**forumsThreadCreate**](docs/Api/ForumsApi.md#forumsthreadcreate) | **POST** /forums/thread | Create forums thread
*InfrastructureApi* | [**getPing**](docs/Api/InfrastructureApi.md#getping) | **GET** /ping | Ping healthcheck
*LegacyApi* | [**postLegacyMapping**](docs/Api/LegacyApi.md#postlegacymapping) | **POST** /legacy/mapping | Legacy ID mapping
*MangaApi* | [**commitMangaDraft**](docs/Api/MangaApi.md#commitmangadraft) | **POST** /manga/draft/{id}/commit | Submit a Manga Draft
*MangaApi* | [**deleteMangaId**](docs/Api/MangaApi.md#deletemangaid) | **DELETE** /manga/{id} | Delete Manga
*MangaApi* | [**deleteMangaIdFollow**](docs/Api/MangaApi.md#deletemangaidfollow) | **DELETE** /manga/{id}/follow | Unfollow Manga
*MangaApi* | [**deleteMangaRelationId**](docs/Api/MangaApi.md#deletemangarelationid) | **DELETE** /manga/{mangaId}/relation/{id} | Delete Manga relation
*MangaApi* | [**getMangaAggregate**](docs/Api/MangaApi.md#getmangaaggregate) | **GET** /manga/{id}/aggregate | Get Manga volumes &amp; chapters
*MangaApi* | [**getMangaDrafts**](docs/Api/MangaApi.md#getmangadrafts) | **GET** /manga/draft | Get a list of Manga Drafts
*MangaApi* | [**getMangaId**](docs/Api/MangaApi.md#getmangaid) | **GET** /manga/{id} | Get Manga
*MangaApi* | [**getMangaIdDraft**](docs/Api/MangaApi.md#getmangaiddraft) | **GET** /manga/draft/{id} | Get a specific Manga Draft
*MangaApi* | [**getMangaIdFeed**](docs/Api/MangaApi.md#getmangaidfeed) | **GET** /manga/{id}/feed | Manga feed
*MangaApi* | [**getMangaIdStatus**](docs/Api/MangaApi.md#getmangaidstatus) | **GET** /manga/{id}/status | Get a Manga reading status
*MangaApi* | [**getMangaRandom**](docs/Api/MangaApi.md#getmangarandom) | **GET** /manga/random | Get a random Manga
*MangaApi* | [**getMangaRelation**](docs/Api/MangaApi.md#getmangarelation) | **GET** /manga/{mangaId}/relation | Manga relation list
*MangaApi* | [**getMangaStatus**](docs/Api/MangaApi.md#getmangastatus) | **GET** /manga/status | Get all Manga reading status for logged User
*MangaApi* | [**getMangaTag**](docs/Api/MangaApi.md#getmangatag) | **GET** /manga/tag | Tag list
*MangaApi* | [**getSearchManga**](docs/Api/MangaApi.md#getsearchmanga) | **GET** /manga | Manga list
*MangaApi* | [**postManga**](docs/Api/MangaApi.md#postmanga) | **POST** /manga | Create Manga
*MangaApi* | [**postMangaIdFollow**](docs/Api/MangaApi.md#postmangaidfollow) | **POST** /manga/{id}/follow | Follow Manga
*MangaApi* | [**postMangaIdStatus**](docs/Api/MangaApi.md#postmangaidstatus) | **POST** /manga/{id}/status | Update Manga reading status
*MangaApi* | [**postMangaRelation**](docs/Api/MangaApi.md#postmangarelation) | **POST** /manga/{mangaId}/relation | Create Manga relation
*MangaApi* | [**putMangaId**](docs/Api/MangaApi.md#putmangaid) | **PUT** /manga/{id} | Update Manga
*RatingApi* | [**deleteRatingMangaId**](docs/Api/RatingApi.md#deleteratingmangaid) | **DELETE** /rating/{mangaId} | Delete Manga rating
*RatingApi* | [**getRating**](docs/Api/RatingApi.md#getrating) | **GET** /rating | Get your ratings
*RatingApi* | [**postRatingMangaId**](docs/Api/RatingApi.md#postratingmangaid) | **POST** /rating/{mangaId} | Create or update Manga rating
*ReadMarkerApi* | [**getMangaChapterReadmarkers**](docs/Api/ReadMarkerApi.md#getmangachapterreadmarkers) | **GET** /manga/{id}/read | Manga read markers
*ReadMarkerApi* | [**getMangaChapterReadmarkers2**](docs/Api/ReadMarkerApi.md#getmangachapterreadmarkers2) | **GET** /manga/read | Manga read markers
*ReadMarkerApi* | [**getReadingHistory**](docs/Api/ReadMarkerApi.md#getreadinghistory) | **GET** /user/history | Get users reading history
*ReadMarkerApi* | [**postMangaChapterReadmarkers**](docs/Api/ReadMarkerApi.md#postmangachapterreadmarkers) | **POST** /manga/{id}/read | Manga read markers batch
*ReportApi* | [**getReportReasonsByCategory**](docs/Api/ReportApi.md#getreportreasonsbycategory) | **GET** /report/reasons/{category} | Get a list of report reasons
*ReportApi* | [**getReports**](docs/Api/ReportApi.md#getreports) | **GET** /report | Get a list of reports by the user
*ReportApi* | [**postReport**](docs/Api/ReportApi.md#postreport) | **POST** /report | Create a new Report
*ScanlationGroupApi* | [**deleteGroupId**](docs/Api/ScanlationGroupApi.md#deletegroupid) | **DELETE** /group/{id} | Delete Scanlation Group
*ScanlationGroupApi* | [**deleteGroupIdFollow**](docs/Api/ScanlationGroupApi.md#deletegroupidfollow) | **DELETE** /group/{id}/follow | Unfollow Scanlation Group
*ScanlationGroupApi* | [**getGroupId**](docs/Api/ScanlationGroupApi.md#getgroupid) | **GET** /group/{id} | Get Scanlation Group
*ScanlationGroupApi* | [**getSearchGroup**](docs/Api/ScanlationGroupApi.md#getsearchgroup) | **GET** /group | Scanlation Group list
*ScanlationGroupApi* | [**postGroup**](docs/Api/ScanlationGroupApi.md#postgroup) | **POST** /group | Create Scanlation Group
*ScanlationGroupApi* | [**postGroupIdFollow**](docs/Api/ScanlationGroupApi.md#postgroupidfollow) | **POST** /group/{id}/follow | Follow Scanlation Group
*ScanlationGroupApi* | [**putGroupId**](docs/Api/ScanlationGroupApi.md#putgroupid) | **PUT** /group/{id} | Update Scanlation Group
*SettingsApi* | [**getSettings**](docs/Api/SettingsApi.md#getsettings) | **GET** /settings | Get an User Settings
*SettingsApi* | [**getSettingsTemplate**](docs/Api/SettingsApi.md#getsettingstemplate) | **GET** /settings/template | Get latest Settings template
*SettingsApi* | [**getSettingsTemplateVersion**](docs/Api/SettingsApi.md#getsettingstemplateversion) | **GET** /settings/template/{version} | Get Settings template by version id
*SettingsApi* | [**postSettings**](docs/Api/SettingsApi.md#postsettings) | **POST** /settings | Create or update an User Settings
*SettingsApi* | [**postSettingsTemplate**](docs/Api/SettingsApi.md#postsettingstemplate) | **POST** /settings/template | Create Settings template
*StatisticsApi* | [**getStatisticsChapterUuid**](docs/Api/StatisticsApi.md#getstatisticschapteruuid) | **GET** /statistics/chapter/{uuid} | Get statistics about given chapter
*StatisticsApi* | [**getStatisticsChapters**](docs/Api/StatisticsApi.md#getstatisticschapters) | **GET** /statistics/chapter | Get statistics about given chapters
*StatisticsApi* | [**getStatisticsGroupUuid**](docs/Api/StatisticsApi.md#getstatisticsgroupuuid) | **GET** /statistics/group/{uuid} | Get statistics about given scanlation group
*StatisticsApi* | [**getStatisticsGroups**](docs/Api/StatisticsApi.md#getstatisticsgroups) | **GET** /statistics/group | Get statistics about given groups
*StatisticsApi* | [**getStatisticsManga**](docs/Api/StatisticsApi.md#getstatisticsmanga) | **GET** /statistics/manga | Find statistics about given Manga
*StatisticsApi* | [**getStatisticsMangaUuid**](docs/Api/StatisticsApi.md#getstatisticsmangauuid) | **GET** /statistics/manga/{uuid} | Get statistics about given Manga
*UploadApi* | [**abandonUploadSession**](docs/Api/UploadApi.md#abandonuploadsession) | **DELETE** /upload/{uploadSessionId} | Abandon upload session
*UploadApi* | [**beginEditSession**](docs/Api/UploadApi.md#begineditsession) | **POST** /upload/begin/{chapterId} | Start an edit chapter session
*UploadApi* | [**beginUploadSession**](docs/Api/UploadApi.md#beginuploadsession) | **POST** /upload/begin | Start an upload session
*UploadApi* | [**commitUploadSession**](docs/Api/UploadApi.md#commituploadsession) | **POST** /upload/{uploadSessionId}/commit | Commit the upload session and specify chapter data
*UploadApi* | [**deleteUploadedSessionFile**](docs/Api/UploadApi.md#deleteuploadedsessionfile) | **DELETE** /upload/{uploadSessionId}/{uploadSessionFileId} | Delete an uploaded image from the Upload Session
*UploadApi* | [**deleteUploadedSessionFiles**](docs/Api/UploadApi.md#deleteuploadedsessionfiles) | **DELETE** /upload/{uploadSessionId}/batch | Delete a set of uploaded images from the Upload Session
*UploadApi* | [**getUploadSession**](docs/Api/UploadApi.md#getuploadsession) | **GET** /upload | Get the current User upload session
*UploadApi* | [**putUploadSessionFile**](docs/Api/UploadApi.md#putuploadsessionfile) | **POST** /upload/{uploadSessionId} | Upload images to the upload session
*UploadApi* | [**uploadCheckApprovalRequired**](docs/Api/UploadApi.md#uploadcheckapprovalrequired) | **POST** /upload/check-approval-required | Check if a given manga / locale for a User needs moderation approval
*UserApi* | [**deleteUserId**](docs/Api/UserApi.md#deleteuserid) | **DELETE** /user/{id} | Delete User
*UserApi* | [**getUser**](docs/Api/UserApi.md#getuser) | **GET** /user | User list
*UserApi* | [**getUserId**](docs/Api/UserApi.md#getuserid) | **GET** /user/{id} | Get User
*UserApi* | [**getUserMe**](docs/Api/UserApi.md#getuserme) | **GET** /user/me | Logged User details
*UserApi* | [**postUserDeleteCode**](docs/Api/UserApi.md#postuserdeletecode) | **POST** /user/delete/{code} | Approve User deletion

## Models

- [AccountActivateResponse](docs/Model/AccountActivateResponse.md)
- [ApiClient](docs/Model/ApiClient.md)
- [ApiClientAttributes](docs/Model/ApiClientAttributes.md)
- [ApiClientCreate](docs/Model/ApiClientCreate.md)
- [ApiClientEdit](docs/Model/ApiClientEdit.md)
- [ApiClientList](docs/Model/ApiClientList.md)
- [ApiClientResponse](docs/Model/ApiClientResponse.md)
- [Author](docs/Model/Author.md)
- [AuthorAttributes](docs/Model/AuthorAttributes.md)
- [AuthorCreate](docs/Model/AuthorCreate.md)
- [AuthorEdit](docs/Model/AuthorEdit.md)
- [AuthorList](docs/Model/AuthorList.md)
- [AuthorResponse](docs/Model/AuthorResponse.md)
- [BeginEditSession](docs/Model/BeginEditSession.md)
- [BeginUploadSession](docs/Model/BeginUploadSession.md)
- [Chapter](docs/Model/Chapter.md)
- [ChapterAttributes](docs/Model/ChapterAttributes.md)
- [ChapterDraft](docs/Model/ChapterDraft.md)
- [ChapterEdit](docs/Model/ChapterEdit.md)
- [ChapterList](docs/Model/ChapterList.md)
- [ChapterReadMarkerBatch](docs/Model/ChapterReadMarkerBatch.md)
- [ChapterRequest](docs/Model/ChapterRequest.md)
- [ChapterResponse](docs/Model/ChapterResponse.md)
- [CheckResponse](docs/Model/CheckResponse.md)
- [CommitMangaDraftRequest](docs/Model/CommitMangaDraftRequest.md)
- [CommitUploadSession](docs/Model/CommitUploadSession.md)
- [Cover](docs/Model/Cover.md)
- [CoverAttributes](docs/Model/CoverAttributes.md)
- [CoverEdit](docs/Model/CoverEdit.md)
- [CoverList](docs/Model/CoverList.md)
- [CoverResponse](docs/Model/CoverResponse.md)
- [CreateAccount](docs/Model/CreateAccount.md)
- [CreateScanlationGroup](docs/Model/CreateScanlationGroup.md)
- [CustomList](docs/Model/CustomList.md)
- [CustomListAttributes](docs/Model/CustomListAttributes.md)
- [CustomListCreate](docs/Model/CustomListCreate.md)
- [CustomListEdit](docs/Model/CustomListEdit.md)
- [CustomListList](docs/Model/CustomListList.md)
- [CustomListResponse](docs/Model/CustomListResponse.md)
- [DeleteApiclient200Response](docs/Model/DeleteApiclient200Response.md)
- [Error](docs/Model/Error.md)
- [ErrorResponse](docs/Model/ErrorResponse.md)
- [FollowListId200Response](docs/Model/FollowListId200Response.md)
- [ForumsThreadCreateRequest](docs/Model/ForumsThreadCreateRequest.md)
- [ForumsThreadResponse](docs/Model/ForumsThreadResponse.md)
- [ForumsThreadResponseData](docs/Model/ForumsThreadResponseData.md)
- [ForumsThreadResponseDataAttributes](docs/Model/ForumsThreadResponseDataAttributes.md)
- [GetApiclientSecret200Response](docs/Model/GetApiclientSecret200Response.md)
- [GetAtHomeServerChapterId200Response](docs/Model/GetAtHomeServerChapterId200Response.md)
- [GetAtHomeServerChapterId200ResponseChapter](docs/Model/GetAtHomeServerChapterId200ResponseChapter.md)
- [GetAuthorOrderParameter](docs/Model/GetAuthorOrderParameter.md)
- [GetChapterOrderParameter](docs/Model/GetChapterOrderParameter.md)
- [GetChapterUploaderParameter](docs/Model/GetChapterUploaderParameter.md)
- [GetChapterVolumeParameter](docs/Model/GetChapterVolumeParameter.md)
- [GetCoverOrderParameter](docs/Model/GetCoverOrderParameter.md)
- [GetListApiclientsOrderParameter](docs/Model/GetListApiclientsOrderParameter.md)
- [GetMangaAggregate200Response](docs/Model/GetMangaAggregate200Response.md)
- [GetMangaAggregate200ResponseVolumesValue](docs/Model/GetMangaAggregate200ResponseVolumesValue.md)
- [GetMangaAggregate200ResponseVolumesValueChaptersValue](docs/Model/GetMangaAggregate200ResponseVolumesValueChaptersValue.md)
- [GetMangaChapterReadmarkers200Response](docs/Model/GetMangaChapterReadmarkers200Response.md)
- [GetMangaChapterReadmarkers2200Response](docs/Model/GetMangaChapterReadmarkers2200Response.md)
- [GetMangaChapterReadmarkers2200ResponseData](docs/Model/GetMangaChapterReadmarkers2200ResponseData.md)
- [GetMangaDraftsOrderParameter](docs/Model/GetMangaDraftsOrderParameter.md)
- [GetMangaIdStatus200Response](docs/Model/GetMangaIdStatus200Response.md)
- [GetMangaStatus200Response](docs/Model/GetMangaStatus200Response.md)
- [GetRating200Response](docs/Model/GetRating200Response.md)
- [GetRating200ResponseRatingsValue](docs/Model/GetRating200ResponseRatingsValue.md)
- [GetReadingHistory200Response](docs/Model/GetReadingHistory200Response.md)
- [GetReadingHistory200ResponseRatingsInner](docs/Model/GetReadingHistory200ResponseRatingsInner.md)
- [GetReportReasonsByCategory200Response](docs/Model/GetReportReasonsByCategory200Response.md)
- [GetReportReasonsByCategory200ResponseDataInner](docs/Model/GetReportReasonsByCategory200ResponseDataInner.md)
- [GetReportReasonsByCategory200ResponseDataInnerAttributes](docs/Model/GetReportReasonsByCategory200ResponseDataInnerAttributes.md)
- [GetReportsOrderParameter](docs/Model/GetReportsOrderParameter.md)
- [GetSearchGroupOrderParameter](docs/Model/GetSearchGroupOrderParameter.md)
- [GetSearchMangaOrderParameter](docs/Model/GetSearchMangaOrderParameter.md)
- [GetSearchMangaYearParameter](docs/Model/GetSearchMangaYearParameter.md)
- [GetSettings200Response](docs/Model/GetSettings200Response.md)
- [GetStatisticsChapterUuid200Response](docs/Model/GetStatisticsChapterUuid200Response.md)
- [GetStatisticsChapterUuid200ResponseStatisticsValue](docs/Model/GetStatisticsChapterUuid200ResponseStatisticsValue.md)
- [GetStatisticsManga200Response](docs/Model/GetStatisticsManga200Response.md)
- [GetStatisticsManga200ResponseStatisticsValue](docs/Model/GetStatisticsManga200ResponseStatisticsValue.md)
- [GetStatisticsManga200ResponseStatisticsValueRating](docs/Model/GetStatisticsManga200ResponseStatisticsValueRating.md)
- [GetStatisticsMangaUuid200Response](docs/Model/GetStatisticsMangaUuid200Response.md)
- [GetStatisticsMangaUuid200ResponseStatisticsValue](docs/Model/GetStatisticsMangaUuid200ResponseStatisticsValue.md)
- [GetStatisticsMangaUuid200ResponseStatisticsValueRating](docs/Model/GetStatisticsMangaUuid200ResponseStatisticsValueRating.md)
- [GetStatisticsMangaUuid200ResponseStatisticsValueRatingDistribution](docs/Model/GetStatisticsMangaUuid200ResponseStatisticsValueRatingDistribution.md)
- [GetUserOrderParameter](docs/Model/GetUserOrderParameter.md)
- [Login](docs/Model/Login.md)
- [LoginResponse](docs/Model/LoginResponse.md)
- [LoginResponseToken](docs/Model/LoginResponseToken.md)
- [LogoutResponse](docs/Model/LogoutResponse.md)
- [Manga](docs/Model/Manga.md)
- [MangaAttributes](docs/Model/MangaAttributes.md)
- [MangaCreate](docs/Model/MangaCreate.md)
- [MangaEdit](docs/Model/MangaEdit.md)
- [MangaList](docs/Model/MangaList.md)
- [MangaRelation](docs/Model/MangaRelation.md)
- [MangaRelationAttributes](docs/Model/MangaRelationAttributes.md)
- [MangaRelationCreate](docs/Model/MangaRelationCreate.md)
- [MangaRelationList](docs/Model/MangaRelationList.md)
- [MangaRelationRequest](docs/Model/MangaRelationRequest.md)
- [MangaRelationResponse](docs/Model/MangaRelationResponse.md)
- [MangaRequest](docs/Model/MangaRequest.md)
- [MangaResponse](docs/Model/MangaResponse.md)
- [MappingId](docs/Model/MappingId.md)
- [MappingIdAttributes](docs/Model/MappingIdAttributes.md)
- [MappingIdBody](docs/Model/MappingIdBody.md)
- [MappingIdResponse](docs/Model/MappingIdResponse.md)
- [PostCaptchaSolve200Response](docs/Model/PostCaptchaSolve200Response.md)
- [PostCaptchaSolveRequest](docs/Model/PostCaptchaSolveRequest.md)
- [PostRatingMangaIdRequest](docs/Model/PostRatingMangaIdRequest.md)
- [PostReportRequest](docs/Model/PostReportRequest.md)
- [PostSettings200Response](docs/Model/PostSettings200Response.md)
- [PostSettingsRequest](docs/Model/PostSettingsRequest.md)
- [PutMangaIdRequest](docs/Model/PutMangaIdRequest.md)
- [PutUploadSessionFile200Response](docs/Model/PutUploadSessionFile200Response.md)
- [RecoverCompleteBody](docs/Model/RecoverCompleteBody.md)
- [RefreshResponse](docs/Model/RefreshResponse.md)
- [RefreshToken](docs/Model/RefreshToken.md)
- [Relationship](docs/Model/Relationship.md)
- [Report](docs/Model/Report.md)
- [ReportAttributes](docs/Model/ReportAttributes.md)
- [ReportListResponse](docs/Model/ReportListResponse.md)
- [Response](docs/Model/Response.md)
- [ScanlationGroup](docs/Model/ScanlationGroup.md)
- [ScanlationGroupAttributes](docs/Model/ScanlationGroupAttributes.md)
- [ScanlationGroupEdit](docs/Model/ScanlationGroupEdit.md)
- [ScanlationGroupList](docs/Model/ScanlationGroupList.md)
- [ScanlationGroupResponse](docs/Model/ScanlationGroupResponse.md)
- [SendAccountActivationCode](docs/Model/SendAccountActivationCode.md)
- [StatisticsDetailsComments](docs/Model/StatisticsDetailsComments.md)
- [Tag](docs/Model/Tag.md)
- [TagAttributes](docs/Model/TagAttributes.md)
- [TagResponse](docs/Model/TagResponse.md)
- [UpdateMangaStatus](docs/Model/UpdateMangaStatus.md)
- [UploadCheckApprovalRequired200Response](docs/Model/UploadCheckApprovalRequired200Response.md)
- [UploadCheckApprovalRequiredRequest](docs/Model/UploadCheckApprovalRequiredRequest.md)
- [UploadSession](docs/Model/UploadSession.md)
- [UploadSessionAttributes](docs/Model/UploadSessionAttributes.md)
- [UploadSessionFile](docs/Model/UploadSessionFile.md)
- [UploadSessionFileAttributes](docs/Model/UploadSessionFileAttributes.md)
- [User](docs/Model/User.md)
- [UserAttributes](docs/Model/UserAttributes.md)
- [UserList](docs/Model/UserList.md)
- [UserResponse](docs/Model/UserResponse.md)

## Authorization

Authentication schemes defined for the API:
### Bearer

- **Type**: Bearer authentication

## Tests

To run the tests, use:

```bash
composer install
vendor/bin/phpunit
```

## Author

support@mangadex.org

## About this package

This PHP package is automatically generated by the [OpenAPI Generator](https://openapi-generator.tech) project:

- API version: `5.12.0`
    - Generator version: `7.16.0-SNAPSHOT`
- Build package: `org.openapitools.codegen.languages.PhpClientCodegen`
