<?php

namespace onix\telegram\entities\story;

use onix\telegram\entities\reaction\Factory as ReactionTypeFactory;

/**
 * Describes a story area containing a reaction. Currently, a story can have up to 3 suggested reaction areas.
 *
 * @link https://core.telegram.org/bots/api#storyareatypesuggestedreaction
 *
 * @property-read string $type Type of the area, always "suggested_reaction"
 * @property-read \onix\telegram\entities\reaction\ReactionType $reactionType Type of the suggested reaction
 * @property-read bool|null $isDark Optional. True, if the reaction area has a dark background
 * @property-read bool|null $isFlipped Optional. True, if the reaction area has a flipped background
 */
class StoryAreaTypeSuggestedReaction extends StoryAreaType
{
    public function attributes(): array
    {
        return ['type', 'reactionType', 'isDark', 'isFlipped'];
    }

    protected function subEntities(): array
    {
        return ['reactionType' => ReactionTypeFactory::class];
    }

    /**
     * @param array<string, mixed> $config
     */
    public function __construct(array $config = [])
    {
        $config['type'] = 'suggested_reaction';
        parent::__construct($config);
    }
}
