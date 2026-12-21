# Changelog

All notable changes to this project are documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/).

## [Unreleased]

### Added

- `StorageInterface`, `DbStorage` and repositories (`src/storage/`): `ConversationRepository`, `RequestLimiterRepository`, `PollRepository`, `ChatRepository`, `MessageRepository`, `UpdateRepository`.
- `UpdateRouter`, `UpdateDeduplicator`, `UpdateService`, `CommandRegistry`, `AdminManager`, `WebhookManager`, `RequestLimiterGuard`, `ApiSpec`.
- `AfterSendEvent` and `Request::EVENT_AFTER_SEND`.
- Injectable `Request::$client` and `Telegram::$storage` / `Request::$storage`.
- Tests (`tests/unit/...`), `tests/_support/FakeTransport`, `InMemoryStorage`.
- Bot API compatibility matrix (`docs/bot-api-compatibility.md`) and version target snapshots (`tests/_data/api-spec/`, `ApiCompatibilityTest`).

### Changed

- Types and `::class` in `Telegram`.
- `tgRequest` validation in `Telegram::init()`.
- `setUpRequestParams(string $action, ...)` and `_current_action` reset via `try/finally`.
- `Request::execute()` error logging.
- `Storage` is now a `@deprecated` facade.
- Command caching in `CommandRegistry`.
- `ApiSpec` instead of duplicated arrays in `Request`.
- Poll saving moved from `Request::send()` to the `afterSend` event.

### Fixed

- `Request::__call()` is not typed (compatibility with `BaseObject::__call`).
- `Request::downloadFile()` path traversal protection.
- `Request::sendToActiveChats()` uses `$row->_id`.
- `Storage::chatSearch()` rewritten for MongoDB without SQL JOIN.
- Fixed `if.alwaysTrue`/nullable-error insert issues in Storage.
- Typed PHPDoc for entities and models (PHPStan level 8 — 0 errors).
- `CleanupCommand` replaced with a stub.
- `Keyboard`/`ServerResponse`/`Entity` fixes.
- `ChatJoinRequest` date and others.

### Deprecated

- `Storage::*` static methods.
- `Telegram::addCommandsNamepaces()`.
- `Request::kickChatMember()`, `Request::getChatMembersCount()`.

### Removed

- **BC break:** `Request::generateGeneralFakeServerResponse()` and the `YII_ENV_TEST` branch in `Request::send()`. Under `YII_ENV_TEST` requests are no longer faked — inject a fake transport via `Request::$client` (see `tests/_support/FakeTransport`) in application tests.
- SQL logic in `CleanupCommand`.
- `Storage::$_actions` and duplicated arrays (moved to `ApiSpec`).

### Bot API 8.0–8.3

- Added gift catalogue and star subscription types: `Gift`, `Gifts`, `StarAmount`, `StarTransaction`,
  `StarTransactions`, `TransactionPartner` factory (`TransactionPartnerUser`, `TransactionPartnerFragment`,
  `TransactionPartnerAffiliateProgram`, `TransactionPartnerChat`, `TransactionPartnerOther`),
  `RevenueWithdrawalState` factory, `AffiliateInfo`, `PreparedInlineMessage`.
- Added prerequisite Bot API 7.x types: `PaidMedia` factory (`PaidMediaPreview`, `PaidMediaPhoto`,
  `PaidMediaVideo`), `PaidMediaInfo`, `InputPaidMedia` (`InputPaidMediaPhoto`, `InputPaidMediaVideo`).
- Extended `SuccessfulPayment` with `subscriptionExpirationDate`, `isRecurring`, `isFirstRecurring`.
- Extended `Message` with `gift` and `paidMedia`; extended `Video`, `InputMediaVideo` and `InputPaidMediaVideo`
  with `cover` and `startTimestamp`.
- Added methods: `getStarTransactions`, `sendPaidMedia`, `createInvoiceLink`, `editUserStarSubscription`,
  `setUserEmojiStatus`, `savePreparedInlineMessage`, `getAvailableGifts`, `sendGift`, `verifyUser`, `verifyChat`,
  `removeUserVerification`, `removeChatVerification`; updated `ApiSpec` metadata and `ServerResponse` mapping.
- **BC break (Bot API 8.2):** removed `hide_url` (`hideUrl`) from `InlineQueryResultArticle`.

### Bot API 9.0–9.6

- Business entities (`BusinessConnection`, `BusinessBotRights`, `BusinessMessagesDeleted`), `ChatFullInfo`
  (`getChat` now returns `ChatFullInfo`), business methods.
- Gifts: `UniqueGift*`, `AcceptedGiftTypes`, `GiftInfo`, `UniqueGiftInfo`, `OwnedGift*`, `GiftBackground`,
  `UniqueGiftColors`, `getUserGifts`, `getChatGifts`.
- Stories: `InputProfilePhoto*`, `InputStoryContent*`, `StoryArea*`, `LocationAddress`, `postStory`/`editStory`/
  `deleteStory`/`repostStory`.
- Checklists: `Checklist*`, `InputChecklist*`, `sendChecklist`, `editMessageChecklist`, `getMyStarBalance`.
- Direct messages topics & suggested posts: `DirectMessagesTopic`, `SuggestedPost*`, `approveSuggestedPost`,
  `declineSuggestedPost`, `ExternalReplyInfo`, `ReplyParameters`.
- 9.3–9.5: `UserRating`, `VideoQuality`, `UserProfileAudios`, `ChatOwnerLeft/Changed`, profile/tag methods,
  buttons `iconCustomEmojiId`/`style`.
- 9.6: managed bots (`KeyboardButtonRequestManagedBot`, `ManagedBot*`, `PreparedKeyboardButton`, managed bot
  methods), poll reform, `Update` business/managed updates and storage mappings.
- **BC break (9.0):** `BusinessConnection.can_reply` replaced by `rights`; `ChatFullInfo` exposes
  `accepted_gift_types` instead of `can_send_gift`.
- **BC break (9.6):** `Poll.correct_option_id` replaced by `correct_option_ids` (and `sendPoll` parameter
  `correct_option_ids`).


### Note

Per-instance `Request` (plan 4.4) is not implemented — the shared `tgRequest` component is kept for BC.
