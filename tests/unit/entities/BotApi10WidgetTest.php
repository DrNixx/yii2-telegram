<?php

/** @noinspection PhpIllegalPsrClassPathInspection */

namespace onix\telegram\tests\unit\entities;

use Codeception\Test\Unit;
use onix\telegram\entities\Update;
use onix\telegram\entities\widget\SharedWidgetQuery;
use onix\telegram\entities\widget\Widget;
use onix\telegram\entities\widget\WidgetQuery;
use onix\telegram\entities\widget\WidgetQueryTypeWallet;

class BotApi10WidgetTest extends Unit
{
    public function testWidgetQueryUpdate(): void
    {
        $update = new Update([
            'update_id' => 1,
            'widget_query' => [
                'id' => 'wq-1',
                'type' => ['type' => 'wallet'],
                'user' => ['id' => 42, 'first_name' => 'John'],
                'data' => 'payload',
            ],
        ]);

        self::assertInstanceOf(WidgetQuery::class, $update->widgetQuery);
        self::assertInstanceOf(WidgetQueryTypeWallet::class, $update->widgetQuery->type);
        self::assertSame(42, $update->widgetQuery->user->id);

        $shared = new SharedWidgetQuery([
            'id' => 'swq-1',
            'type' => ['type' => 'button'],
            'user' => ['id' => 42, 'first_name' => 'John'],
        ]);
        self::assertSame('swq-1', $shared->id);

        $widget = new Widget(['id' => 'w-1', 'type' => 'wallet', 'title' => 'Wallet']);
        self::assertSame('Wallet', $widget->title);
    }
}
