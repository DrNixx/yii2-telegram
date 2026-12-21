Telegram Extension for Yii 2
============================
The Telegram integration for the Yii framework

Installation
------------

```bash
composer require drnixx/yii2-telegram
```

Requirements: PHP >= 8.2, Yii2 ~2.0, yii2-mongodb ~3.0, yii2-httpclient ~2.0, ext-json, ext-curl, ext-mongodb.

Bot API compatibility
---------------------

The extension implements the Telegram Bot API up to **10.5** (sequential upgrade from the 7.0 baseline through
8.x, 9.x, 10.0-10.4 and 10.5). See [docs/bot-api-compatibility.md](docs/bot-api-compatibility.md) for the version matrix
and breaking-change notes.

Configuration
-------------

Example application configuration (`config/web.php` / `config/main.php`):

```php
'components' => [
    'telegram' => [
        'class' => \onix\telegram\Telegram::class,
        'api_key' => '123456:ABC-DEF1234ghIkl-zyx57W2v1u123ew11',
        'bot_username' => 'my_bot',
        'commandsNamespaces' => ['app\telegram\commands'],
        'admins' => [123456789],
    ],
    'tgRequest' => [
        'class' => \onix\telegram\Request::class,
        // A configured client instance can be passed (typed property, array-config is not supported):
        // 'client' => new \yii\httpclient\Client(['transport' => 'yii\httpclient\CurlTransport']),
    ],
],
```

Notes:

- `Request::$client` — public property of type `?yii\httpclient\Client`. If not set, `Request::init()` creates a client with `CurlTransport`. The transport stub (`FakeTransport`) is used only in tests.
- `Telegram::$storage` — `?onix\telegram\storage\StorageInterface`; if not set, `onix\telegram\storage\DbStorage` is used. `Request::$storage` — similarly (for the limiter and chat search).
- The `tgRequest` component remains shared across `Telegram` instances — behavior preserved for backward compatibility; for multi-bot setups, create separate `Telegram`/`Request` instances manually (per-instance `Request` is not enabled in this version).
- `Telegram::init()` verifies that `tgRequest` is an instance of `onix\telegram\Request`, otherwise throws `yii\base\InvalidConfigException`.

Webhook / controller
-------------------

Example (as in `src/controllers/TelegramController.php`):

```php
'controllerMap' => [
    'telegram' => [
        'class' => \onix\telegram\controllers\TelegramController::class,
        'allowedIPs' => ['127.0.0.1', '::1'],
    ],
],
```

Console commands
----------------

```bash
php yii telegram/webhook-info
php yii telegram/set-webhook <url>
php yii telegram/delete-webhook
php yii telegram/get-updates
```

Storage
-------

MongoDB models in `src/models/`, repositories in `src/storage/` (`StorageInterface`, `DbStorage`, `ConversationRepository`, `RequestLimiterRepository`, `PollRepository`, `ChatRepository`, `MessageRepository`, `UpdateRepository`). The static methods `onix\telegram\Storage::*` are kept as a BC-facade with `@deprecated` — for new code, `StorageInterface`/`DbStorage` is recommended.

Extensions and events
---------------------

- `Request::EVENT_AFTER_SEND` (`onix\telegram\AfterSendEvent`, property `response: ?ServerResponse`) — fired after a successful API response; `Telegram` subscribes to it to save polls.
- `Telegram::setCommandConfig()`, `CommandRegistry`, `UpdateRouter`, `UpdateDeduplicator`, `UpdateService`, `AdminManager`, `WebhookManager`, `RequestLimiterGuard`, `ApiSpec`.

Deprecated / BC changes
-----------------------

- `Telegram::addCommandsNamepaces()` — `@deprecated`, use `addCommandsNamespaces()`.
- `Request::kickChatMember()` / `getChatMembersCount()` — `@deprecated` (see `banChatMember` / `getChatMemberCount`).
- `CleanupCommand` (/cleanup) no longer performs SQL cleanup (SQL storage has been removed); the command is kept for BC and reports that cleanup is not supported for MongoDB.
- `Request::downloadFile()` rejects unsafe paths (`..`, absolute paths, empty segments) with a `TelegramException`.
- `Request::execute()` logs the cause on error and returns `null` (in `send()` this becomes a `TelegramException` with the cause).

Testing and checks
------------------

```bash
php vendor/bin/codecept run unit   # requires an available MongoDB (see config/test.php)
php vendor/bin/phpcs --standard=phpcs.xml.dist src config tests
php vendor/bin/phpstan analyse --memory-limit=1G
```

Part of the unit tests use MongoDB fixtures, while the new services are covered by tests without a DB (`InMemoryStorage`, `FakeTransport`).
