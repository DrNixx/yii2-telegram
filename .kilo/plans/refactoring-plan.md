# План рефакторинга `onix/yii2-telegram`

- **Дата:** 2026-12-21
- **Ветка:** `master`
- **Основание:** анализ коммита `853bea9` «Fix request initialization» и последующий обзор кода `src/Telegram.php`, `src/Request.php`, `src/Storage.php`
- **Статус:** черновик, к исполнению не принят

> Все номера строк в плане приблизительны и указаны на момент составления. При расхождении с файлом источником правды является файл; расхождение фиксируется в отчёте исполнителя.

---

## Цели

1. Устранить связанность `Telegram` ↔ `Request` через общий синглтон `tgRequest` и закрепить исправленное поведение тестами.
2. Развязать статический `Storage` (god-object на 1101 строку) и сделать доменную логику тестируемой без БД.
3. Декомпозировать `Telegram` (926 строк) и `Request` (1115 строк) на сервисы с сохранением обратной совместимости публичного API.
4. Убрать хрупкие места: скрытое состояние `current_action`, `__call`-прокси, тестовую логику в прод-коде, подавление ошибок, уязвимый путь в `downloadFile`.
5. Повысить типовую строгость и тестовое покрытие.

## Не-цели

- Изменение поведения Telegram Bot API и набора поддерживаемых методов.
- Переписывание сущностей `src/entities/*`.
- Смена минимальной версии PHP (`>=8.2`) и зависимостей.
- Возврат к PostgreSQL и SQL-миграциям — хранилище пакета теперь MongoDB, миграции удалены.
- Мажорное удаление публичных методов без переходного периода (кроме явно помеченных `@deprecated`, см. шаг 6.1 — только по решению владельца).

---

## Принципы и ограничения

- **Обратная совместимость:** публичные методы `Telegram`, `Request`, `Storage` сохраняют имена и сигнатуры (допустимы только сужение до `?int` для неявно nullable-параметров). Новые сервисы внедряются через DI с fallback на прежнее поведение.
- **Малые шаги:** один шаг = одно логически цельное изменение, с отдельной проверкой и откатом.
- **Тестируемость:** каждый шаг с изменением поведения сопровождается тестом. Тесты с фикстурами требуют доступной MongoDB (DSN из `config/test.php`, переменные `MONGO_*`); реляционный `db` в тестах — `sqlite::memory:` и используется только инфраструктурой Codeception (`InitDbFixture`). Для шагов 1–2 достаточно unit-тестов без внешних сервисов.
- **Порядок:** шаги 1.x и 2.x имеют низкий риск; 3.x–5.x затрагивают связи между модулями и требуют прогона полного набора тестов.

---

## Фаза 1. Точечные исправления и фиксация поведения (низкий риск)

### Шаг 1.1. Типы и константы классов

**Файлы:** `src/Telegram.php`, `src/Request.php`, `src/Storage.php`, `src/commands/Command.php`

Изменения:

1. `src/Telegram.php:315` — сигнатура:
   ```php
   public function handleGetUpdates(mixed $input = null, ?int $limit = null, ?int $timeout = null): ServerResponse
   ```
2. `src/Telegram.php:569` — сигнатура:
   ```php
   public function isAdmin(?int $user_id = null): bool
   ```
3. `src/Telegram.php:210–211` — заменить строковые имена классов:
   ```php
   if (!$class->isAbstract() && $class->isSubclassOf(Command::class)) {
       if ($class->isSubclassOf(AdminCommand::class)) {
   ```
   с добавлением `use onix\telegram\commands\AdminCommand;`.
4. `src/Telegram.php:130` — `@var callback` → `@var callable|null`.
5. `src/Storage.php:188` — `telegramUpdateSelect(int $id = null)` → `?int $id = null`; `src/Storage.php:415` — `userUpsert(User $user, Chat $chat = null)` → `?Chat $chat = null`; `src/Storage.php:1076` — `getTelegramRequestCount(int $chat_id = null, string $inline_message_id = null)` → `?int`, `?string`. Прочие неявно nullable-параметры в `Storage` привести к явному `?` (отыскать grep'ом `Type $x = null`).
6. `src/Request.php:916` — `public function __call(string $name, array $params)`.

**Критерии приёмки:**
- `php -l` по всем изменённым файлам без ошибок.
- В изменённых файлах не осталось неявно nullable параметров: `rg -n '\b(int|string|bool|float|array|Chat|User|Update)\s+\$\w+\s*=\s*null' src/` возвращает только ожидаемые/ноль совпадений.
- Существующий набор тестов не имеет новых падений (статус до/после одинаков).

**Зависимости:** нет.

---

### Шаг 1.2. Версия пакета и deprecated-алиас опечатки

**Файлы:** `src/Telegram.php`, `composer.json`

Изменения:

1. `src/Telegram.php:139` — убрать захардкоженное `private string $version = '1.0.0';`. В `getVersion()` (`src/Telegram.php:922–925`) получать версию из `Composer\InstalledVersions::getPrettyVersion('drnixx/yii2-telegram')` с fallback на `'dev'`, если пакет недоступен (например, при локальной разработке). Точное имя пакета брать из `composer.json` (`"name": "drnixx/yii2-telegram"`).
2. `src/Telegram.php:624` — переименовать метод в `addCommandsNamespaces(array $namespaces, bool $before = true): static`, а старый `addCommandsNamepaces` оставить делегатом с `@deprecated`:
   ```php
   /** @deprecated Use addCommandsNamespaces() instead. */
   public function addCommandsNamepaces(array $namespaces, bool $before = true): static
   {
       return $this->addCommandsNamespaces($namespaces, $before);
   }
   ```
3. Проверить вызовы `addCommandsNamepaces` по репозиторию и перевести их на правильное имя (кроме теста BC-алиаса).

**Критерии приёмки:**
- `getVersion()` возвращает непустую строку; unit-тест на возврат версии (допустимо `'dev'` вне установленного пакета).
- Вызов `addCommandsNamepaces([...])` по-прежнему добавляет namespace; добавлен тест на оба имени.

**Зависимости:** нет.

---

### Шаг 1.3. Валидация компонента `tgRequest` в `Telegram::init()`

**Файлы:** `src/Telegram.php`

Изменения в `init()` (`src/Telegram.php:168–186`):

- После получения `$request = \Yii::$app->get('tgRequest')` проверить `instanceof Request`; при несоответствии бросить `InvalidConfigException` с текстом вида `The "tgRequest" component must be an instance of onix\telegram\Request.`.
- Импорт `yii\base\InvalidConfigException` уже присутствует (`src/Telegram.php:12`).

**Критерии приёмки:**
- Unit-тест: при `Yii::$app->set('tgRequest', ['class' => \stdClass::class])` вызов инициализации `Telegram` даёт `InvalidConfigException`.
- Unit-тест: при штатном конфиге ошибок нет.

**Зависимости:** нет (логично выполнять после 1.1).

---

### Шаг 1.4. Тесты на инициализацию `Request`

**Файлы:** `tests/unit/TelegramTest.php` (или новый `tests/unit/RequestInitializationTest.php`)

Добавить сценарии:

1. **Предварительно зарегистрированный `tgRequest`.** До создания `Telegram` выполнить `Yii::$app->set('tgRequest', ['class' => Request::class])`, затем создать компонент `telegram`; проверить, что `$tg->getRequest()->telegram === $tg` и обращение к `Request` не даёт ошибки неинициализированного свойства.
2. **Перезапись ссылки.** Создать два экземпляра `Telegram` и проверить, что после инициализации второго `tgRequest` ссылается на второй экземпляр (фиксация текущего поведения синглтона; после шага 2.1 тест адаптируется под per-instance).
3. **Возврат к исходному состоянию** компонентов `\Yii::$app` в `tearDown`, чтобы не влиять на другие тесты.

**Критерии приёмки:**
- Новые тесты проходят: `D:\Workspace\OpenServer\modules\PHP-8.4\php.exe vendor\bin\codecept run unit TelegramTest.php` (требуется доступная MongoDB для существующих фикстур `TelegramTest`).
- После теста компонент `tgRequest` не оставляет изменённого состояния для соседних тестов.

**Зависимости:** шаги 1.1, 1.3.

---

## Фаза 2. Изоляция `Request` и чистка транспорта

### Шаг 2.1. Инжектируемый HTTP-клиент и удаление тестовой логики из продакшн-кода

**Файлы:** `src/Request.php`

Изменения:

1. Добавить публичное настраиваемое свойство клиента (или принимать `Client` в конфиге компонента):
   ```php
   public array|Client $client = [];
   ```
   Вариант с `array` требует создания в `init()`, вариант с `Client` — настройки через DI. Рекомендуемый контракт: публичное `?Client $client = null`; в `init()` (`src/Request.php:489–495`) создавать клиент только если `$this->client === null`. Это позволяет тестам подменять транспорт без `YII_ENV_TEST`.
2. Удалить `generateGeneralFakeServerResponse()` (`src/Request.php:535–566`) и ветку `if (YII_ENV_TEST)` в `send()` (`src/Request.php:793–796`). В тестах использовать заглушку `Client`/транспорта, возвращающую подготовленный ответ.
3. Проверить тесты, завязанные на fake-response (поиск по `generateGeneralFakeServerResponse`, `YII_ENV_TEST`), и перевести их на заглушку.

**Критерии приёмки:**
- В `src/` нет упоминаний `YII_ENV_TEST` и `generateGeneralFakeServerResponse`.
- `send()` с подменённым клиентом возвращает `ServerResponse` без реального HTTP.
- Полный набор unit-тестов проходит (требуется доступная MongoDB).

**Зависимости:** нет.

---

### Шаг 2.2. Убрать скрытое состояние `current_action`

**Файлы:** `src/Request.php`, `src/entities/ServerResponse.php`

Изменения:

1. Передавать `$action` явным параметром в `setUpRequestParams(string $action, array $data)` (`src/Request.php:578–610`) и `mediaInputHelper()` (использование `$this->current_action` на `587–588` заменить на параметр).
2. В `send()` (`src/Request.php:788–832`) обернуть выполнение в `try/finally`, чтобы `current_action` сбрасывался при исключении:
   ```php
   $this->current_action = $action;
   try {
       $raw_response = $this->execute($action, $data);
       // ...обработка ответа...
       return $response;
   } finally {
       $this->current_action = null;
   }
   ```
   Существующий `return $response` в конце метода (`831`) убрать/перенести внутрь `try`.
3. `ServerResponse::getCurrentAction()` (`src/entities/ServerResponse.php`) продолжает работать через публичный геттер `getCurrentAction()`.

**Критерии приёмки:**
- Unit-тест: при исключении в `execute()` (или при невалидном ответе) `getCurrentAction()` возвращает `null`.
- Существующие тесты `ServerResponse`/`Request` проходят.

**Зависимости:** шаг 2.1 (удобно тестировать с подменённым клиентом).

---

### Шаг 2.3. Обработка ошибок в `execute()` и валидация `downloadFile()`

**Файлы:** `src/Request.php`

Изменения:

1. В `execute()` (`src/Request.php:702–733`) не глотать исключение молча: логировать `Yii::error(...)` с сообщением и возвращать `null` (как и раньше), либо пробрасывать `TelegramException` с предысторией. Рекомендуемый вариант: логировать причину и возвращать `null`, а в `send()` (`807–810`) включать последнюю ошибку в текст `TelegramException`.
2. В `downloadFile()` (`src/Request.php:743–773`):
   - нормализовать и валидировать `$file->filePath`: запретить `..`, абсолютные пути и пустые сегменты; после склейки с `downloadPath` проверить, что итоговый путь начинается с базового каталога (через `realpath` или ручную нормализацию);
   - заменить `@mkdir`/`@fclose` на явную обработку ошибок с логированием.
3. Добавить unit-тест на отклонение пути с `../`.

**Критерии приёмки:**
- Тест с `filePath = '../evil'` завершается исключением/`false` без записи вне каталога.
- Тест с корректным путём проходит (с подменённым клиентом/локальным файлом).
- `php -l` и unit-тесты проходят.

**Зависимости:** шаг 2.1.

---

### Шаг 2.4. Типизированный API и вынос описания Bot API

**Файлы:** `src/Request.php`, новый `src/ApiSpec.php` (или `src/support/ApiSpec.php`)

Изменения:

1. Создать класс `ApiSpec` с константами/методами для:
   - списка действий (`$actions`, `src/Request.php:369–448`);
   - действий с dummy-параметром (`$actions_need_dummy_param`, `457–462`);
   - полей с файлами (`$input_file_fields`, `472–487`);
   - методов, подлежащих лимитированию (`$limited_methods`, `1007–1040`).
2. Перевести `ensureValidAction()`, `addDummyParamIfNecessary()`, `setUpRequestParams()` и `limitTelegramRequests()` на `ApiSpec`.
3. Добавить `@method`-аннотации к `Request` для всех действий либо сгенерировать явные типизированные методы для наиболее частых (`sendPhoto`, `editMessageText`, `answerCallbackQuery` и т.п.). `__call` (`src/Request.php:916–923`) оставить как fallback с `@deprecated` относительно явных методов.

**Критерии приёмки:**
- Список действий задан в одном месте; дублирующих массивов в `Request` нет.
- `ensureValidAction('nonexistent')` бросает `TelegramException`.
- Все тесты `Request`/`ServerResponse` проходят.

**Зависимости:** шаг 2.2 (подпись `setUpRequestParams`).

---

## Фаза 3. Развязка `Storage` (архитектурный шаг)

### Шаг 3.1. Интерфейс и репозитории

**Файлы:** новый `src/storage/StorageInterface.php`, новые `src/storage/DbStorage.php` и репозитории в `src/storage/*`, `src/Storage.php`.

Изменения:

1. Определить `StorageInterface` с методами, реально используемыми в коде (`telegramUpdateSelect`, `insertUpdateRequest`, `getTelegramRequestCount`, `insertTelegramRequest`, `chatSearch`, `pollRequestInsert`, `entityToJson`, `entitiesArrayToJson`, методы для conversation и т.д.). Полный перечень собрать grep'ом `Storage::` по `src/`.
2. Реализовать `DbStorage implements StorageInterface`, делегирующий в существующие репозитории/модели (`src/models/*`). Не переносить всю логику в один файл — разбить по группам: update, message, chat, request-limiter, poll, conversation.
3. В `Telegram` и `Request` добавить инжектируемое свойство хранилища с fallback:
   ```php
   public ?StorageInterface $storage = null;
   ```
   В `init()` (или геттере) подставлять `new DbStorage()` при `null`. Внутренние вызовы `Storage::method(...)` заменить на `$this->getStorage()->method(...)`.
4. Статические методы `Storage` пометить `@deprecated` и делегировать в `DbStorage`, чтобы внешние потребители продолжили работу.

**Критерии приёмки:**
- `Telegram` и `Request` не содержат прямых вызовов `Storage::` (кроме fallback в коде обратной совместимости, если останется).
- Unit-тесты с подменённым `StorageInterface` (in-memory заглушка) проходят без подключения к БД.
- Существующие unit-тесты (при доступной MongoDB) проходят.

**Зависимости:** фаза 2 (стабильные сигнатуры `Telegram`/`Request`).

---

### Шаг 3.2. Выделение обработки update из `Telegram`

**Файлы:** новый `src/UpdateRouter.php` (или `src/services/UpdateRouter.php`), новый `src/UpdateDeduplicator.php`, `src/Telegram.php`, `src/Conversation.php`.

Изменения:

1. Вынести выбор команды по типу update из `processUpdate()` (`src/Telegram.php:435–456`) в `UpdateRouter`, возвращающий строку имени команды. Внешние зависимости: список команд через колбэк/`CommandRegistry` (см. шаг 4.1).
2. Вынести дедупликацию (`src/Telegram.php:459–465`) в `UpdateDeduplicator`, принимающий `StorageInterface`.
3. `processUpdate()` оставить оркестратором: фильтр (`417–429`) → маршрут → дедупликация и регистрация → `executeCommand()`.
4. `Conversation` (`src/Conversation.php`) перевести на `StorageInterface` (если к этому моменту DI доступен) либо оставить как есть до шага 4.3.

**Критерии приёмки:**
- Unit-тест `UpdateRouter`: message с текстом команды → имя команды; message с типом sticker → соответствующее имя; пустой/неизвестный тип → generic.
- Unit-тест `UpdateDeduplicator`: повторный `update_id` пропускается, новый — регистрируется.
- Поведение `processUpdate()` идентично прежнему (проверка существующими тестами `TelegramUpdateTest`, `TelegramTest`).

**Зависимости:** шаг 3.1.

---

### Шаг 3.3. Вынос сохранения poll из транспорта

**Файлы:** `src/Request.php`, `src/Telegram.php`

Изменения:

- Убрать `Storage::pollRequestInsert($poll)` из `Request::send()` (`src/Request.php:820–826`). Перенести в слой обработки результата — например, в событие `afterSend`/`onResponse` на `Request` или в `Telegram::executeCommand()`/`processUpdate()` после получения `ServerResponse`.
- Обновить вызовы и тесты, ожидающие сохранение poll.

**Критерии приёмки:**
- `Request::send()` не обращается к хранилищу (кроме лимитера, который выносится в шаге 3.4, если потребуется).
- Сохранение poll при успешном ответе работает на уровне `Telegram`/события; тест подтверждает вызов.

**Зависимости:** шаг 3.1.

---

### Шаг 3.4. Лимитер запросов как отдельный сервис (опционально)

**Файлы:** новый `src/RequestLimiterGuard.php`, `src/Request.php`

Изменения:

- Вынести `limitTelegramRequests()` (`src/Request.php:1004–1083`) и `setLimiter()` (`src/Request.php:977–991`) в сервис с зависимостью `StorageInterface`. `Request` вызывает его перед `execute()`.
- Метод `Telegram::enableLimiter()` (`src/Telegram.php:806–811`) делегирует в этот сервис.

**Критерии приёмки:**
- Логика задержек покрыта unit-тестами с подменённым хранилищем (без реальных `usleep` — вынести ожидание в инжектируемую функцию/клок).
- Публичный `enableLimiter()` работает как раньше.

**Зависимости:** шаг 3.1.

---

## Фаза 4. Декомпозиция `Telegram`

### Шаг 4.1. `CommandRegistry`

**Файлы:** новый `src/CommandRegistry.php`, `src/Telegram.php`

Изменения:

- Перенести `getCommandsList()` (`src/Telegram.php:227–270`), `getCommandObject()` (`279–291`), `validateCommandClass()` (`201–220`), `addCommandsNamespace()`/`addCommandsNamepaces()` (`603–631`), `getCommandsNamespaces()` (`638–641`), `setCommandConfig()`/`getCommandConfig()`/`clearCommandsConfig()` (`655–680`), `sanitizeCommand()` (`510–513`), `getCommandPath()` (`196–199`).
- Исправить кэширование:
  - кэшировать список найденных классов команд по namespace (ключ с учётом namespace; сброс при изменении состава/по явному методу);
  - в `getCommandObject()` не перезаписывать весь `$commands_objects` при промахе: либо искать в уже загруженном реестре, либо мержить.
  - не сбрасывать реестр в `processUpdate()` (`src/Telegram.php:433`) на каждый update, если состав namespace не менялся.
- `Telegram` оставляет делегирующие публичные методы для BC.

**Критерии приёмки:**
- `getCommandsList()` возвращает тот же состав команд, что и до рефакторинга (тест сравнивает имена классов/команд).
- При повторном `getCommandObject()` для существующей команды файловая система повторно не сканируется (проверяемо счётчиком/заглушкой итератора либо замером в тесте).
- Публичное поведение `addCommandsNamespaces`/`setCommandConfig` сохранено.

**Зависимости:** шаг 1.2 (переименование), шаг 3.2 (использование роутером).

---

### Шаг 4.2. `AdminManager` и `WebhookManager`

**Файлы:** новые `src/AdminManager.php`, `src/WebhookManager.php`, `src/Telegram.php`

Изменения:

- `AdminManager`: `admins`, `enableAdmin()`, `enableAdmins()`, `getAdminList()`, `isAdmin()` (`src/Telegram.php:522–593`). Учесть, что `isAdmin()` читает текущий `$this->update` — передавать update явным аргументом/геттером.
- `WebhookManager`: `setWebhook()`, `deleteWebhook()` (`src/Telegram.php:722–769`) с зависимостью `Request`.
- `Telegram` делегирует; `AdminCommand`/`validateCommandClass` продолжают получать `isAdmin()`.

**Критерии приёмки:**
- Unit-тесты `isAdmin()` для разных типов update (message, callbackQuery, editedMessage) без БД.
- Тесты `setWebhook`/`deleteWebhook` с подменённым `Request` (отказ → `TelegramException`).

**Зависимости:** шаг 4.1 (для `validateCommandClass`), шаг 3.1.

---

### Шаг 4.3. `UpdateService` и фабрика фиктивных update

**Файлы:** новый `src/UpdateService.php`, `src/Telegram.php`, `src/commands/Command.php`

Изменения:

- Перенести `handle()`, `handleGetUpdates()`, `processUpdate()`, `executeCommand()` (`src/Telegram.php:315–501`) в `UpdateService`, оставив в `Telegram` публичные делегаты.
- Вынести фабрику фиктивных `Update` из `runCommands()` (`src/Telegram.php:846–875`) в отдельный метод/класс.
- Убрать fallback `Yii::$app->get('telegram')` в `Command::getTelegram()` (`src/commands/Command.php:163–164`) или оставить его как `@deprecated`, но зафиксировать, что основной путь — инжектированный `$this->telegram`.

**Критерии приёмки:**
- Публичные методы `Telegram::handle`, `handleGetUpdates`, `processUpdate`, `executeCommand`, `runCommands` сохраняют сигнатуры и поведение.
- `Telegram` сокращён до фасада; сервисы покрыты unit-тестами.

**Зависимости:** шаги 3.2, 4.1, 4.2.

---

### Шаг 4.4. Создание `Request` на экземпляр `Telegram` (опционально, требует решения владельца)

**Файлы:** `src/Telegram.php`, `src/Request.php`

Изменения:

- В `Telegram::init()` вместо регистрации общего `tgRequest` создавать `Request` через `Yii::createObject(Request::class, ['telegram' => $this])` (или через DI-контейнер), сохраняя `getRequest()`.
- Если внешние потребители используют `\Yii::$app->get('tgRequest')`, зарегистрировать его как `@deprecated`-алиас, указывающий на Request первого созданного `Telegram`, либо задокументировать изменение в README.
- Сделать `Request::$telegram` `readonly` (после этого `initialize()` удаляется).

**Риски:** ломает сценарий мульти-ботов через общий `tgRequest`-конфиг; требует проверки внешних проектов.

**Критерии приёмки:**
- Тест шага 1.4 адаптирован: два экземпляра `Telegram` имеют разные `Request`, каждый ссылается на своего владельца.
- `getRequest()` работает без `\Yii::$app`-компонента `tgRequest`.

**Зависимости:** шаги 1.3, 1.4, 2.1–2.3.

---

## Фаза 5. Документация и финальная проверка

### Шаг 5.1. Обновление документации и changelog

**Файлы:** `README.md`, при необходимости `docs/*`

- Описать способ конфигурирования `Telegram`/`Request` после шагов 2.1 и 4.4 (per-instance vs общий компонент).
- Отметить `@deprecated`-методы и предложенные замены.
- Зафиксировать изменения в `Storage`/`StorageInterface`.

**Критерии приёмки:** примеры конфигурации в README соответствуют новому коду и проверяемы.

---

## Сводная таблица шагов

| # | Шаг | Риск | Зависит от |
|---|-----|------|------------|
| 1.1 | Типы и `::class` | низкий | — |
| 1.2 | Версия пакета, опечатка `addCommandsNamespaces` | низкий | — |
| 1.3 | Проверка `instanceof Request` | низкий | — |
| 1.4 | Тесты инициализации Request | низкий | 1.1, 1.3 |
| 2.1 | Инжектируемый клиент, удаление fake-логики | средний | — |
| 2.2 | Убрать скрытый `current_action` | средний | 2.1 |
| 2.3 | Ошибки `execute()`, безопасность `downloadFile` | средний | 2.1 |
| 2.4 | `ApiSpec`, типизированный API | средний | 2.2 |
| 3.1 | `StorageInterface` + репозитории | высокий | фаза 2 |
| 3.2 | `UpdateRouter`, `UpdateDeduplicator` | высокий | 3.1 |
| 3.3 | Вынос сохранения poll из `Request` | средний | 3.1 |
| 3.4 | Лимитер как сервис | средний | 3.1 |
| 4.1 | `CommandRegistry` + исправление кэша | высокий | 1.2, 3.2 |
| 4.2 | `AdminManager`, `WebhookManager` | средний | 4.1, 3.1 |
| 4.3 | `UpdateService`, фабрика update | высокий | 3.2, 4.1, 4.2 |
| 4.4 | Per-instance `Request` (решение владельца) | высокий | 1.3, 1.4, 2.x |
| 5.1 | Документация | низкий | все |

---

## Команды для проверки

```bash
# синтаксис
D:\Workspace\OpenServer\modules\PHP-8.4\php.exe -l src/Telegram.php
D:\Workspace\OpenServer\modules\PHP-8.4\php.exe -l src/Request.php

# unit-тесты (Codeception; требуется доступная MongoDB, см. config/test.php)
D:\Workspace\OpenServer\modules\PHP-8.4\php.exe vendor\bin\codecept run unit

# точечно
D:\Workspace\OpenServer\modules\PHP-8.4\php.exe vendor\bin\codecept run unit TelegramTest.php
D:\Workspace\OpenServer\modules\PHP-8.4\php.exe vendor\bin\codecept run unit TelegramUpdateTest.php
D:\Workspace\OpenServer\modules\PHP-8.4\php.exe vendor\bin\codecept run unit entities\UserTest.php
```

Примечание по `config/test.php`:
- `db` — `sqlite::memory:` (нужен модулю Codeception `Yii2` для `yii\test\InitDbFixture`; PostgreSQL не используется);
- `mongodb` — DSN из `MONGO_DSN` либо собирается из `MONGO_HOST` (по умолчанию `MongoDB-7.0`), `MONGO_PORT` (27017), `MONGO_TEST_DATABASE`/`MONGO_DATABASE` (`telegram_test`), `MONGO_PARAMS`.

Если MongoDB недоступна, фиксировать это в отчёте и выполнять только не-БД часть. Полный unit-прогон на 2026-12-21: `120 tests, 589 assertions, OK`.

Для Mongo-моделей (`yii\mongodb\ActiveRecord`) не использовать `seeRecord`/`dontSeeRecord`/`grabRecord` модуля Codeception `Yii2`: в `codeception/module-yii2` 1.1.12 `findRecord()` ограничен типом `yii\db\ActiveRecord` и бросает `TypeError`. Проверять через `Model::findOne([...])` + `verify()`.
