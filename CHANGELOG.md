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

### Note

Per-instance `Request` (plan 4.4) is not implemented — the shared `tgRequest` component is kept for BC.
