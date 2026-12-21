# Telegram Bot API Compatibility Matrix

Reference: [Telegram Bot API changelog](https://core.telegram.org/bots/api-changelog).

## Current baseline

The codebase has been upgraded sequentially from the **7.0** baseline through **8.x**, **9.x**, **10.0-10.4**
and **10.5**. See the snapshots in `tests/_data/api-spec/` (all manifests are marked as completed and verified
by `ApiCompatibilityTest`).

Target level: **Bot API 10.5** (reached).

## Matrix

| Version | Key types | Key methods | Updates | Status |
|---------|-----------|-------------|---------|--------|
| 7.0 | `ReactionType*`, `LinkPreviewOptions`, `Giveaway*`, `MessageOrigin*', `ForumTopic*` | current `ApiSpec::ACTIONS` | current `Update` fields | Implemented (baseline) |
| 7.1-7.11 | `BusinessConnection`, `BusinessBotRights`, `StarAmount`, `StarTransaction`, `TransactionPartner*`, `PaidMedia*`, `ExternalReplyInfo` | `getBusinessConnection`, business methods, `getStarTransactions`, `sendPaidMedia`, `createInvoiceLink` | business updates | Prerequisites implemented (backlog: RefundedPayment) |
| 8.0-8.3 | `Gift`, `Gifts`, `PreparedInlineMessage`, `StarTransaction` extensions, `TransactionPartner*`, `AffiliateInfo`, `Video.cover` | `editUserStarSubscription`, `setUserEmojiStatus`, `savePreparedInlineMessage`, `getAvailableGifts`, `sendGift`, `verifyUser`, `verifyChat`, `removeUserVerification`, `removeChatVerification` | message fields | Implemented |
| 9.0-9.6 | Business/stories/gifts/premium, checklists, direct messages, suggested posts, topics/profile/tags/dates, managed bots, poll reform | business methods, `postStory`/`editStory`/`deleteStory`, `sendChecklist`/`editMessageChecklist`, `approveSuggestedPost`/`declineSuggestedPost`, `sendMessageDraft`, `getUserGifts`/`getChatGifts`, profile photo methods, tag methods, managed bot methods | `business_connection`, `business_message`, `edited_business_message`, `deleted_business_messages`, `managed_bot` | Implemented |
| 10.0-10.4 | Guest mode, `LivePhoto*`, `PollMedia*`, `RichText*`/`RichBlock*`/`RichMessage*`, ephemeral messages, communities, rich buttons, widgets, TON, chat share themes | `answerGuestQuery`, `sendLivePhoto`, rich message methods, ephemeral methods, widget methods, `getUniqueGift`, `deleteBusinessAccountGift`, `getChatShareThemeBackdrops` | `guest_message`, `subscription`, `widget_query`, `shared_widget_query`, `stopped_message_generation` | Implemented |
| 10.5 | `BotFullInfo`, `WriteAccessAllowed.inviter`, `CallbackQuery.inline_message_id` | `setMySettings` | `callback_query_mode` | Implemented |

## Bot API 7.x prerequisites

The following families from Bot API 7.1-7.11 are closed/implemented:

- Business accounts: `BusinessConnection`, business bot rights and business updates/methods (needed by 9.0) — implemented.
- Telegram Stars: `StarAmount`, `StarTransaction`, `TransactionPartner*`, `getStarTransactions`, `getMyStarBalance` (needed by 8.x/9.x) — implemented.
- Paid media: `PaidMedia*` and `sendPaidMedia` (needed by 9.0/10.x) — implemented.
- `ExternalReplyInfo` and `ReplyParameters` (referenced by 8-10.x message/reply fields) — implemented.
- `createInvoiceLink` — implemented.

Remaining backlog: `RefundedPayment` and remaining 7.x methods/fields not used by 8.x-10.5.

## Scope decision (plan 0.2)

Gaps from Bot API 7.1-7.11 that are prerequisites for 8.x-10.5 (business, Stars/transactions,
paid media, `ExternalReplyInfo`, `createInvoiceLink`, `ReplyParameters`) are implemented before or
together with the phase that needs them. Any 7.x item that is not used by 8.x-10.5 remains tracked
in this document as backlog.

## Snapshots

- `tests/_data/api-spec/v7.0.php`, `v8.php`, `v9.php`, `v10.php`, `v10.5.php` - all manifests are marked
  `'completed' => true` and verified by `ApiCompatibilityTest`.
