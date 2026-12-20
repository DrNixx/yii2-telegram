<?php

namespace onix\telegram\entities;

abstract class Factory
{
    /**
     * @param array<string, mixed> $data
     */
    abstract public static function make(array $data, string $bot_username): Entity;

    public static function resolveEntityClass(string $class, mixed $property, string $bot_username = ''): Entity
    {
        if ($property instanceof Entity && is_a($property, $class)) {
            return $property;
        }

        if (is_subclass_of($class, Factory::class)) {
            if (!is_array($property)) {
                throw new \InvalidArgumentException('Unable to resolve entity of class ' . $class);
            }

            return $class::make($property, $bot_username);
        }

        $entity = new $class($property);
        if ($entity instanceof Entity) {
            return $entity;
        }

        throw new \InvalidArgumentException('Unable to resolve entity of class ' . $class);
    }
}
