# План подъёма Telegram Bot API: 7 → 8 → 9 → 10 → 10.5

## Права и рамки

- Planning-агенту доступны чтение, поиск, анализ кода и делегирование шагов субагенту `coder`.
- Прямые правки исходников, запуск изменяющих команд и коммиты выполняет только `coder`.
- Каждый шаг ниже рассчитан на отдельную задачу для `coder` и отдельный коммит.

---

## Что есть сейчас (факты по репозиторию)

- Действия API перечислены в `src/ApiSpec.php`: `ACTIONS`, `ACTIONS_NEED_DUMMY_PARAM`, `INPUT_FILE_FIELDS`, `LIMITED_METHODS`.
- `src/Request.php` работает через `__call` → `send()`; все методы должны быть описаны в docblock `@method`, это проверяет `tests/unit/ApiSpecTest.php`.
- Сущности декларативные: `attributes()` + `subEntities()` в `src/entities/**`; полиморфные семейства имеют `Factory` (например, `messageOrigin/Factory.php`, `reaction/Factory.php`).
- `src/entities/ServerResponse.php` содержит карты `action => Entity::class`; без них новые методы возвращают `Message` по умолчанию.
- `src/entities/Update.php`, `src/models/TelegramUpdate.php`, `src/storage/UpdateRepository.php` поддерживают ограниченный набор типов апдейтов.
- **Важное расхождение:** заявлена совместимость с V7, но в коде фактически закрыт уровень Bot API 7.0 (giveaway, reactions, link preview). Отсутствуют целые семейства 7.x, на которые опираются 8–10: `BusinessConnection`/business-апдейты, `StarTransaction`/`TransactionPartner`, `PaidMedia`, `ExternalReplyInfo`, `createInvoiceLink` и др. Это нужно учесть до фазы 8.

---

## Общая стратегия

1. Обновляемся последовательно: **8.x → 9.x → 10.0–10.4 → 10.5**, не перескакивая версии.
2. Каждая фаза — отдельная ветка/PR и свой цикл проверок:
   - `D:\Workspace\OpenServer\modules\PHP-8.4\php.exe vendor/bin/phpstan analyse --memory-limit=1G`
   - `D:\Workspace\OpenServer\modules\PHP-8.4\php.exe vendor/bin/phpcs --standard=phpcs.xml.dist src config tests`
   - `D:\Workspace\OpenServer\modules\PHP-8.4\php.exe vendor/bin/codecept run unit`
3. Внутри каждой фазы порядок один:
   1. типы/сущности + фабрики;
   2. интеграция в `Update`/`Message`/`ServerResponse`;
   3. методы в `ApiSpec`/`Request` и upload-поля;
   4. хранилище/модели (если апдейт должен сохраняться);
   5. фикстуры/тесты;
   6. `CHANGELOG.md` и матрица совместимости.
4. Все удалённые/переименованные поля фиксируем отдельным чек-листом ломающих изменений внутри фазы.

---

## Шаг 0. Подготовка и аудит базовой линии

**0.1. Матрица совместимости 7.x → 10.5**
- Зафиксировать в плане/`CHANGELOG.md` таблицу: версия API → типы → методы → апдейты → статус.
- По официальному changelog и текущему коду составить список пробелов 7.1–7.11, критичных для 8–10.x: business-сущности и апдейты, Stars/Transactions, PaidMedia, ExternalReplyInfo, `createInvoiceLink`, недостающие методы 7.x.

**0.2. Решение по объёму базовой линии**
- Либо закрыть пробелы 7.x отдельным подготовительным PR до фазы 8 (рекомендуется для полной совместимости с 10.5), либо явно зафиксировать, какие семейства 7.x вне скоупа. Без этого фазы 9.0 и 10.x нельзя считать полными.

**0.3. Защитные тесты**
- Добавить тест-снимок ожидаемого набора методов/типов для каждой версии (например, `tests/_data/api-spec-v8.php`, `v9.php`, `v10.php`, `v10.5.php`), чтобы `ApiSpecTest` ловил пропуски при пошаговом добавлении.

**Приёмка:** тесты зелёные, список пробелов 7.x зафиксирован, ветка `feature/bot-api-8` создана.

---

## Фаза 1. Bot API 8.0–8.3

### 1.1. Методы 8.x в `ApiSpec`/`Request`
Добавить в `ApiSpec::ACTIONS` и docblock `Request`:
- 8.0: `editUserStarSubscription`, `setUserEmojiStatus`, `savePreparedInlineMessage`, `getAvailableGifts`, `sendGift`;
- 8.2: `verifyUser`, `verifyChat`, `removeUserVerification`, `removeChatVerification`.
Обновить `ACTIONS_NEED_DUMMY_PARAM`, `LIMITED_METHODS`, `INPUT_FILE_FIELDS` по фактическим сигнатурам.
Обновить `ServerResponse`: `savePreparedInlineMessage` → `PreparedInlineMessage`, `getAvailableGifts` → `Gifts` и др.

### 1.2. Сущности 8.x
Создать/расширить:
- Star Subscriptions: поля `SuccessfulPayment` (`subscriptionExpirationDate`, `isRecurring`, `isFirstRecurring`), `TransactionPartnerUser` (`subscriptionPeriod`, `gift`); новый метод `editUserStarSubscription`.
- 8.0 Gifts: `Gift`, `Gifts` (каталог `src/entities/gifts/` или `payments/` — выбрать по аналогии с текущей структурой).
- 8.0 Mini Apps/Inline: `PreparedInlineMessage`.
- 8.1: `StarTransaction` (`nanostarAmount`), `TransactionPartnerAffiliateProgram`, `AffiliateInfo`; связь в `TransactionPartnerUser`.
- 8.2: `Gift.upgradeStarCount`, параметр `pay_for_upgrade`; удалить `hide_url` из `InlineQueryResultArticle` (ломающее изменение, зафиксировать).
- 8.3: `TransactionPartnerChat`; `Video.cover`/`startTimestamp`; поля `cover`/`start_timestamp` у `InputMediaVideo`, `InputPaidMediaVideo`.

### 1.3. Интеграция и тесты 8.x
- `Message`/`ReplyToMessage`: поля и `subEntities`, связанные с новыми типами (gift, successfulPayment).
- Фикстуры в `tests/_data/updates/` для новых апдейтов/сообщений.
- Юнит-тесты сущностей и расширение `ServerResponseTest`.
- `CHANGELOG.md`: раздел Bot API 8.0–8.3.

**Приёмка фазы 1:** `ApiSpecTest`, `ServerResponseTest`, новые entity-тесты, phpstan, phpcs — PASS.

---

## Фаза 2. Bot API 9.0–9.6

Фаза крупная: разбить на отдельные задачи, каждая — отдельный коммит.

### 2.1. 9.0 Business accounts, Stories, Gifts, Premium
- Business: `BusinessBotRights`, правки `BusinessConnection` (`can_reply` → `rights`), методы `readBusinessMessage`, `deleteBusinessMessages`, `setBusinessAccountName`, `setBusinessAccountUsername`, `setBusinessAccountBio`, `setBusinessAccountProfilePhoto`, `removeBusinessAccountProfilePhoto`, `setBusinessAccountGiftSettings`, `getBusinessAccountStarBalance`, `transferBusinessAccountStars`, `getBusinessAccountGifts`, `convertGiftToStars`, `upgradeGift`, `transferGift`.
- Stories: `InputProfilePhoto`, `InputStoryContentPhoto`, `InputStoryContentVideo`, `StoryArea`, `StoryAreaPosition`, `LocationAddress`, `StoryAreaType*`, `postStory`, `editStory`, `deleteStory`.
- Gifts: `UniqueGiftModel`, `UniqueGiftSymbol`, `UniqueGiftBackdropColors`, `UniqueGiftBackdrop`, `UniqueGift`, `AcceptedGiftTypes`, `GiftInfo`, `UniqueGiftInfo`; `ChatFullInfo.acceptedGiftTypes` вместо `canSendGift`; `Message.gift`/`uniqueGift`.
- Premium: `giftPremiumSubscription`, поля `TransactionPartnerUser`; `PaidMessagePriceChanged`, `Message.paidStarCount`.
- Нужны фабрики для полиморфных `TransactionPartner*`, `OwnedGift*`, `StoryAreaType*`.

### 2.2. 9.1 Checklists и Stars
- `ChecklistTask`, `Checklist`, `InputChecklistTask`, `InputChecklist`, `ChecklistTasksDone`, `ChecklistTasksAdded`.
- Методы `sendChecklist`, `editMessageChecklist`; поля `Message`/`ExternalReplyInfo` (`checklist`, `checklist_tasks_done`, `checklist_tasks_added`).
- `getMyStarBalance`, `DirectMessagePriceChanged`, `Message.directMessagePriceChanged`.
- Лимит опций опроса до 12 (проверить валидацию в сущностях/командах, если есть).

### 2.3. 9.2 Direct Messages в каналах и Suggested Posts
- `DirectMessagesTopic`, `Message.directMessagesTopic`, `Chat`/`ChatFullInfo`: `isDirectMessages`, `parentChat`.
- Параметр `direct_messages_topic_id` (описан в docblock методов, сам запрос — универсальный массив).
- `SuggestedPostParameters`, `SuggestedPostPrice`, `SuggestedPostInfo`, `SuggestedPostApproved`, `SuggestedPostApprovalFailed`, `SuggestedPostDeclined`, `SuggestedPostPaid`, `SuggestedPostRefunded`; методы `approveSuggestedPost`, `declineSuggestedPost`; права `can_manage_direct_messages`.
- `ReplyParameters.checklistTaskId`, `Message.replyToChecklistTaskId`; `Gift`/`UniqueGift.publisherChat`.

### 2.4. 9.3–9.5 Topics в личке, профиль, теги, даты
- 9.3: `User.hasTopicsEnabled`, `ForumTopic`/`ForumTopicCreated.isNameImplicit`, `sendMessageDraft`, `getUserGifts`, `getChatGifts`, `UniqueGiftColors`, `GiftBackground`, `UserRating`, `ChatFullInfo.rating`/`paidMessageStarCount`/`uniqueGiftColors`, `Message.giftUpgradeSent`, поля `UniqueGift*`/`Gift*`, `repostStory`.
- 9.4: `KeyboardButton`/`InlineKeyboardButton.iconCustomEmojiId`/`style`, `ChatOwnerLeft`, `ChatOwnerChanged`, `setMyProfilePhoto`, `removeMyProfilePhoto`, `VideoQuality`, `Video.qualities`, `UserProfileAudios`, `getUserProfileAudios`, `User.allowsUsersToCreateTopics`, `UniqueGiftModel.rarity`, `UniqueGift.isBurned`.
- 9.5: `MessageEntity` тип `date_time`, `ChatMemberMember`/`Restricted.tag`, `setChatMemberTag`, права `canEditTag`/`canManageTags`, `Message.senderTag`.

### 2.5. 9.6 Managed Bots и реформа опросов
- Managed bots: `KeyboardButtonRequestManagedBot`, `ManagedBotCreated`, `ManagedBotUpdated`, `PreparedKeyboardButton`; поля `User.canManageBots`, `KeyboardButton.requestManagedBot`, `Message.managedBotCreated`; методы `getManagedBotToken`, `replaceManagedBotToken`, `savePreparedKeyboardButton`; новый апдейт `managed_bot` в `Update`.
- Polls (ломающие изменения): `Poll.correctOptionId` → `correctOptionIds`, `sendPoll` `correct_option_id` → `correct_option_ids`; новые параметры `allows_revoting`, `shuffle_options`, `allow_adding_options`, `hide_results_until_closes`, `description*`; поля `PollOption`/`PollAnswer`; `PollOptionAdded`, `PollOptionDeleted`, `Message.pollOptionAdded`/`pollOptionDeleted`; `ReplyParameters.pollOptionId`, `Message.replyToPollOptionId`.

### 2.6. Апдейты и хранилище 9.x
- `Update.php`: `businessConnection`, `businessMessage`, `editedBusinessMessage`, `deletedBusinessMessages`, `managedBot`; расширить union в `getUpdateContent()`.
- `Message::getType()`: новые типы сообщений (gift, unique_gift, checklist, direct_messages_topic и т.д.).
- `UpdateRepository::insertUpdateRequest`, `TelegramUpdate` (`attributeMap`, `rules`), при необходимости новые модели/коллекции для business-апдейтов.
- Фикстуры и тесты `UpdateTest`, `MessageTest`, `UpdateRouterTest`.

**Приёмка фазы 2:** полный набор тестов и статики PASS; фикстуры новых апдейтов разбираются без потерь полей.

---

## Фаза 3. Bot API 10.0–10.4

### 3.1. 10.0 Guest Mode, Live Photos, медиа-опросы
- Guest: `SentGuestMessage`, метод `answerGuestQuery`; `Update.guestMessage`, поля `Message` (`guestBotCallerUser`, `guestBotCallerChat`, `guestQueryId`), `User.supportsGuestQueries`.
- Chat management: `can_react_to_messages`, `deleteAllMessageReactions`, `deleteMessageReaction`, параметр `return_bots` у `getChatAdministrators`.
- Polls media: `PollMedia`, `InputPollMedia`, `InputPollOptionMedia`, `InputMediaSticker/Location/Venue`, поля `Poll`/`PollOption`, параметры `sendPoll`; `members_only`, `country_codes`.
- Live photos: `LivePhoto`, `InputMediaLivePhoto`, `PaidMediaLivePhoto`, `InputPaidMediaLivePhoto`, `sendLivePhoto`, поля `Message`/`ExternalReplyInfo`.
- Managed: `BotAccessSettings`, `getManagedBotAccessSettings`, `setManagedBotAccessSettings`, `getUserPersonalChatMessages`.

### 3.2. 10.1 Rich Messages (большой блок)
- Добавить семейство `RichText*` (~25 типов), `RichText`, `RichBlock*` (~20 типов), `RichBlock`, `RichMessage`, `InputRichMessage`, `InputRichMessageContent`.
- Полиморфные фабрики для `RichText`/`RichBlock`/`InputMessageContent`.
- `Message.richMessage`; методы `sendRichMessage`, `sendRichMessageDraft`, param `rich_message` у `editMessageText`; `PollMedia.link`, `Link`, `InputMediaLink`.
- Join Request Queries: `answerChatJoinRequestQuery`, `sendChatJoinRequestWebApp`, `ChatJoinRequest.queryId`, `User.supportsJoinRequestQueries`, `ChatFullInfo.guardBot`.

### 3.3. 10.2 Ephemeral messages, Communities, Rich blocks
- `EphemeralMessageParameters`, `BotCommand.isEphemeral`, поля `Message.receiverUser`/`ephemeralMessageId`, `ReplyParameters.ephemeralMessageId`; методы `editEphemeralMessageText/Media/Caption/ReplyMarkup`, `deleteEphemeralMessage`; параметры `receiver_user_id`/`callback_query_id`.
- `Community`, `CommunityChatAdded`, `CommunityChatRemoved`, `ChatFullInfo.community`.
- `BotSubscriptionUpdated` + `Update.subscription`.
- Расширить `InputRichMessage` полем `blocks` и блоки 10.2.

### 3.4. 10.3 Rich Buttons/Blocks, Ephemeral refactor, права, клавиатуры
- `RichMessageButton`, `RichTextButton`, `RichBlockButtons`, `InputRichBlockButtons`; `is_compact` для таблиц; `RichBlockExpandableBlockQuotation`/`InputRichBlockExpandableBlockQuotation`, `RichBlockDocument`/`InputRichBlockDocument`.
- `EphemeralMessageParameters` заменить параметры `receiver_user_id`/`callback_query_id` в методах; `replace_callback_query_message`; `can_send_welcome_messages`; `editEphemeralMessage*` обновления.
- `DisabledButton`, `InlineKeyboardButton.disabled`, `force_reply` у `InlineKeyboardMarkup`/`ReplyKeyboardMarkup`.
- `MessageGenerationStopped` + `Update.stopped_message_generation`, `CommunityChatJoined`, `UniqueGiftInfo.text/entities/is_private`; параметры `can_stop`/`keep_on_stop`.

### 3.5. 10.4 Widgets, TON, Chat Share Themes
- Widgets: `Widget`, `WidgetQuery`, `SharedWidgetQuery`, `WidgetQueryType*`, `WidgetQueryWallet`, `InputWidgetMessageContent`, `InputSharedWidgetMessageContent`; методы `sendWidget`, `sendSharedWidget`, `answerWidgetQuery`, `editMessageWidgetData`, `editSharedWidgetData`; новые апдейты `widget_query`, `shared_widget_query` в `Update`.
- TON: `TonWalletCard`, `TonWalletCardSticker`, `TonNft`, `TonNftAttribute`, `TonWalletTransfer`; переименование `StoryAreaPosition` → `AreaPosition`; `ChatFullInfo.tonWalletCard`, `Message.tonWalletTransfer`.
- Chat share themes: `ChatShareTheme*`, `EmojiType*`, `ChatShareThemeBackdrop*`, `getChatShareThemeBackdrops`.
- Gifts: `getUniqueGift`, `deleteBusinessAccountGift`.
- Общее: `RichTextTonAddress`, типы `MessageEntity` `ton_address`/`bank_card_number`, `PaidMessagesWaived`, параметры `custom_description_*` у `verifyUser`/`verifyChat`, `TextQuote.rich_texts`, `ReplyParameters.quote_rich_texts`.

### 3.6. Интеграция, файлы, тесты 10.x
- Расширить `Request::mediaInputHelper()` и `INPUT_FILE_FIELDS` для новых media-полей (`cover`, live photo, widget/rich media, poll media).
- Расширить `ServerResponse` карты для всех новых методов с не-`Message` результатом (по фактическому return type каждого метода).
- Обновить `Update`, `Message`, `UpdateRepository`, `TelegramUpdate`; фикстуры для `guest_message`, `subscription`, `widget_query`, `shared_widget_query`, `stopped_message_generation`.
- Тесты rich-сущностей и фабрик; проверка сериализации вложенных блоков.

**Приёмка фазы 3:** всё зелёное; новые апдейты и сообщения проходят полный цикл разбора и (где поддерживается) сохранения.

---

## Фаза 4. Bot API 10.5

### 4.1. `BotFullInfo` и настройки бота
- Создать `BotFullInfo` (наследник или самостоятельная сущность) с полями `User`-части плюс `activeUsernames`, `inlineQueryPlaceholder`, `needsInlineQueryLocation`, `hasTopicSidebar`.
- Убрать из `User` поля, возвращавшиеся только в `getMe`.
- `ServerResponse`: `getMe` → `BotFullInfo` (сейчас `User` в `ServerResponse.php`).
- Метод `setMySettings` в `ApiSpec`/`Request` (добавить в dummy/limited/input-file списки по необходимости).

### 4.2. Прочие изменения 10.5
- `CallbackQuery.inline_message_id` вместо `message` при соответствующем `callback_query_mode`.
- `WriteAccessAllowed.inviter`.
- Заменить `text` на `blocks` в `RichBlockExpandableBlockQuotation` и `InputRichBlockExpandableBlockQuotation` (ломающее изменение, добавить в чек-лист).
- Фикстуры/тесты `CallbackQueryTest`, `MessageTest`, `ServerResponseTest`, `ApiSpecTest`.

### 4.3. Финальная регрессия
- Полный прогон: phpstan, phpcs, `codecept run` (включая functional, если окружение доступно).
- Обновить `README.md`/`CHANGELOG.md`: заявленная совместимость с Bot API 10.5, ломающие изменения, матрица версий.
- Проверить отсутствие дублей типов и корректность всех `subEntities`/фабрик.
- Итоговый отчёт пользователю; слияние ветки в `master` — вручную по решению пользователя.

---

## Чек-лист ломающих изменений по фазам

- 8.2: удалён `hide_url` из `InlineQueryResultArticle`.
- 9.0: `BusinessConnection.can_reply` → `rights`; `ChatFullInfo.can_send_gift` → `accepted_gift_types`.
- 9.6: `Poll.correct_option_id` → `correct_option_ids` в `Poll` и `sendPoll`.
- 10.3–10.4: параметры ephemeral-методов переведены на `ephemeral_message_parameters`; `StoryAreaPosition` → `AreaPosition`.
- 10.5: разделение `User`/`BotFullInfo`; `text` → `blocks` в expandable-цитатах; `CallbackQuery.message` становится опциональным.

Начинать выполнение следует с шага **0.1–0.3**: без фиксации пробелов 7.x и защитных тестов фазы 8–10 будут накапливать несовместимости.
