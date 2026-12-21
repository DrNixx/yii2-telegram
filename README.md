Telegram Extension for Yii 2
============================
The Telegram integration for the Yii framework

Установка
---------

```bash
composer require drnixx/yii2-telegram
```

Требования: PHP >= 8.2, Yii2 ~2.0, yii2-mongodb ~3.0, yii2-httpclient ~2.0, ext-json, ext-curl, ext-mongodb.

Конфигурация
------------

Пример конфигурации приложения (`config/web.php` / `config/main.php`):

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
        // Можно передать настроенный экземпляр клиента (typed property, массив-конфиг не поддерживается):
        // 'client' => new \yii\httpclient\Client(['transport' => 'yii\httpclient\CurlTransport']),
    ],
],
```

Пояснения:

- `Request::$client` — публичное свойство типа `?yii\httpclient\Client`. Если не задано, `Request::init()` создаёт клиент с `CurlTransport`. Заглушка транспорта (`FakeTransport`) используется только в тестах.
- `Telegram::$storage` — `?onix\telegram\storage\StorageInterface`; если не задано, используется `onix\telegram\storage\DbStorage`. `Request::$storage` — аналогично (для лимитера и поиска чатов).
- Компонент `tgRequest` остаётся общим (shared) для экземпляров `Telegram` — поведение сохранено для обратной совместимости; для мульти-ботов создавайте отдельные экземпляры `Telegram`/`Request` вручную (per-instance `Request` в этой версии не включён).
- `Telegram::init()` проверяет, что `tgRequest` является экземпляром `onix\telegram\Request`, иначе бросает `yii\base\InvalidConfigException`.

Вебхук / контроллер
------------------

Пример (как в `src/controllers/TelegramController.php`):

```php
'controllerMap' => [
    'telegram' => [
        'class' => \onix\telegram\controllers\TelegramController::class,
        'allowedIPs' => ['127.0.0.1', '::1'],
    ],
],
```

Консольные команды
-----------------

```bash
php yii telegram/webhook-info
php yii telegram/set-webhook <url>
php yii telegram/delete-webhook
php yii telegram/get-updates
```

Хранение
--------

MongoDB-модели в `src/models/`, репозитории в `src/storage/` (`StorageInterface`, `DbStorage`, `ConversationRepository`, `RequestLimiterRepository`, `PollRepository`, `ChatRepository`, `MessageRepository`, `UpdateRepository`). Статические методы `onix\telegram\Storage::*` сохранены как BC-фасад с `@deprecated` — для нового кода рекомендуется `StorageInterface`/`DbStorage`.

Расширение и события
-------------------

- `Request::EVENT_AFTER_SEND` (`onix\telegram\AfterSendEvent`, свойство `response: ?ServerResponse`) — вызывается после успешного ответа API; `Telegram` подписывается на него для сохранения опросов.
- `Telegram::setCommandConfig()`, `CommandRegistry`, `UpdateRouter`, `UpdateDeduplicator`, `UpdateService`, `AdminManager`, `WebhookManager`, `RequestLimiterGuard`, `ApiSpec`.

Устаревшее / изменения BC
------------------------

- `Telegram::addCommandsNamepaces()` — `@deprecated`, использовать `addCommandsNamespaces()`.
- `Request::kickChatMember()` / `getChatMembersCount()` — `@deprecated` (см. `banChatMember` / `getChatMemberCount`).
- `CleanupCommand` (/cleanup) больше не выполняет SQL-очистку (SQL-хранилище удалено); команда оставлена для BC и сообщает, что очистка для MongoDB не поддерживается.
- `Request::downloadFile()` отклоняет небезопасные пути (`..`, абсолютные пути, пустые сегменты) исключением `TelegramException`.
- `Request::execute()` при ошибке логирует причину и возвращает `null` (в `send()` это превращается в `TelegramException` с причиной).

Тестирование и проверки
----------------------

```bash
php vendor/bin/codecept run unit   # требует доступную MongoDB (см. config/test.php)
php vendor/bin/phpcs --standard=phpcs.xml.dist src config tests
php vendor/bin/phpstan analyse --memory-limit=1G
```

Часть unit-тестов использует MongoDB-фикстуры, а новые сервисы покрыты тестами без БД (`InMemoryStorage`, `FakeTransport`).
