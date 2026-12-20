<?php

namespace onix\telegram\models;

use onix\telegram\entities\chatBoost\ChatBoost;
use onix\telegram\entities\chatBoost\ChatBoostUpdated as ChatBoostUpdatedEntity;

/**
 * @property object $_id
 * @property int $chatId Chat which was boosted
 * @property ChatBoost $boost Information about the chat boost
 */
class ChatBoostUpdated extends TelegramActiveRecord
{
    protected ?string $entityClass = ChatBoostUpdatedEntity::class;

    /** @var string[] */
    protected array $ownAttributes = ['_id'];

    /** @var array<string, string|string[]> */
    protected array $attributeMap = [
        'chat' => 'chatId',
    ];

    /**
     * @inheritdoc
     */
    public static function collectionName(): string
    {
        return 'telegram_chat_boost_updated';
    }

    /**
     * @inheritdoc
     */
    public function rules(): array
    {
        return [
            [['chatId'], 'integer'],
            [['boost'], 'safe'],
        ];
    }
}
