# Changelog

All notable changes to this project are documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/).

## [Unreleased]

### Added

- `StorageInterface`, `DbStorage` и репозитории (`src/storage/`): `ConversationRepository`, `RequestLimiterRepository`, `PollRepository`, `ChatRepository`, `MessageRepository`, `UpdateRepository`.
- `UpdateRouter`, `UpdateDeduplicator`, `UpdateService`, `CommandRegistry`, `AdminManager`, `WebhookManager`, `RequestLimiterGuard`, `ApiSpec`.
- `AfterSendEvent` и `Request::EVENT_AFTER_SEND`.
- Инжектируемые `Request::$client` и `Telegram::$storage` / `Request::$storage`.
- Тесты (`tests/unit/...`), `tests/_support/FakeTransport`, `InMemoryStorage`.

### Changed

- Типы и `::class` в `Telegram`.
- Валидация `tgRequest` в `Telegram::init()`.
- `setUpRequestParams(string $action, ...)` и сброс `_current_action` через `try/finally`.
- `Request::execute()` логирование ошибок.
- `Storage` стал `@deprecated`-фасадом.
- Кэширование команд в `CommandRegistry`.
- `ApiSpec` вместо дублирующих массивов в `Request`.
- Сохранение poll перенесено из `Request::send()` в событие `afterSend`.

### Fixed

- `Request::__call()` не типизирован (совместимость с `BaseObject::__call`).
- `Request::downloadFile()` защита от path traversal.
- `Request::sendToActiveChats()` использует `$row->_id`.
- `Storage::chatSearch()` переписан под MongoDB без SQL JOIN.
- Исправлены `if.alwaysTrue`/nullable-ошибки вставок в Storage.
- `Typed` PHPDoc сущностей и моделей (PHPStan level 8 — 0 ошибок).
- `CleanupCommand` заменён на заглушку.
- `Keyboard`/`ServerResponse`/`Entity` исправления.
- `ChatJoinRequest` дата и др.

### Deprecated

- `Storage::*` статические методы.
- `Telegram::addCommandsNamepaces()`.
- `Request::kickChatMember()`, `Request::getChatMembersCount()`.

### Removed

- `Request::generateGeneralFakeServerResponse()` и ветка `YII_ENV_TEST` в `Request::send()`.
- SQL-логика `CleanupCommand`.
- `Storage::$_actions` и дубли массивов (переехали в `ApiSpec`).

### Note

Per-instance `Request` (план 4.4) не реализован — сохранён общий компонент `tgRequest` для BC.
