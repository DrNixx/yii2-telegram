<?php

/** @noinspection PhpIllegalPsrClassPathInspection */

namespace onix\telegram\tests\unit\entities;

use Codeception\Test\Unit;
use onix\telegram\entities\BotFullInfo;
use onix\telegram\entities\CallbackQuery;
use onix\telegram\entities\Message;
use onix\telegram\entities\ServerResponse;
use onix\telegram\entities\WriteAccessAllowed;
use onix\telegram\Telegram;
use Yii;
use yii\helpers\Json;

class BotApi105Test extends Unit
{
    private function setRequestAction(string $action): void
    {
        /** @var Telegram $telegram */
        $telegram = Yii::$app->get('telegram');
        $request = $telegram->request;
        $change = function () use ($action) {
            /** @noinspection PhpUndefinedFieldInspection */
            $this->_current_action = $action;
        };
        $change->bindTo($request, get_class($request))();
    }

    public function testGetMeReturnsBotFullInfo(): void
    {
        $this->setRequestAction('getMe');

        $payload = '{
            "ok": true,
            "result": {
                "id": 123,
                "is_bot": true,
                "first_name": "Bot",
                "username": "my_bot",
                "can_join_groups": true,
                "can_read_all_group_messages": false,
                "supports_inline_queries": true,
                "supports_guest_queries": true,
                "supports_join_request_queries": true,
                "active_usernames": ["my_bot", "my_alt_bot"],
                "inline_query_placeholder": "Search",
                "needs_inline_query_location": true,
                "has_topic_sidebar": true
            }
        }';

        $server = new ServerResponse(Json::decode($payload, true));
        self::assertInstanceOf(BotFullInfo::class, $server->result);
        /** @var BotFullInfo $bot */
        $bot = $server->result;
        self::assertTrue($bot->canJoinGroups);
        self::assertTrue($bot->supportsInlineQueries);
        self::assertSame(['my_bot', 'my_alt_bot'], $bot->activeUsernames);
        self::assertSame('Search', $bot->inlineQueryPlaceholder);
        self::assertTrue($bot->hasTopicSidebar);
    }

    public function testCallbackQueryInlineMessageIdAndWriteAccess(): void
    {
        $query = new CallbackQuery([
            'id' => 'cq-1',
            'from' => ['id' => 1, 'first_name' => 'A'],
            'inline_message_id' => 'inline-1',
            'chat_instance' => 'ci-1',
        ]);
        self::assertSame('inline-1', $query->inlineMessageId);

        $message = new Message([
            'message_id' => 1,
            'date' => 1700000000,
            'chat' => ['id' => 1, 'type' => 'private'],
            'write_access_allowed' => [
                'from_attachment_menu' => true,
                'inviter' => ['id' => 42, 'first_name' => 'John'],
            ],
        ]);

        self::assertInstanceOf(WriteAccessAllowed::class, $message->writeAccessAllowed);
        self::assertTrue($message->writeAccessAllowed->fromAttachmentMenu);
        self::assertSame(42, $message->writeAccessAllowed->inviter->id);
    }
}
