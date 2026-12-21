<?php

namespace onix\telegram;

use onix\telegram\entities\Entity;
use onix\telegram\entities\Update;
use onix\telegram\entities\User;

class AdminManager
{
    private Telegram $_telegram;

    public function __construct(Telegram $telegram)
    {
        $this->_telegram = $telegram;
    }

    /**
     * Enable a single admin account.
     *
     * @param int|string $admin_id
     */
    public function enableAdmin(int|string $admin_id): void
    {
        $admin_id = intval($admin_id);
        if ($admin_id <= 0) {
            \Yii::error('Invalid value "' . $admin_id . '" for admin.', 'telegram');
        } elseif (!in_array($admin_id, $this->_telegram->admins, true)) {
            $this->_telegram->admins[] = $admin_id;
        }
    }

    /**
     * Enable a list of admin accounts.
     *
     * @param array<int, int|string> $admin_ids
     */
    public function enableAdmins(array $admin_ids): void
    {
        foreach ($admin_ids as $admin_id) {
            $this->enableAdmin($admin_id);
        }
    }

    /**
     * @return int[]
     */
    public function getAdminList(): array
    {
        return $this->_telegram->admins;
    }

    /**
     * Check if the passed user is an admin.
     *
     * If $user_id is not passed, the passed $update (or the current update of Telegram if $update === null) is checked.
     */
    public function isAdmin(?int $user_id = null, ?Update $update = null): bool
    {
        $update = $update ?? $this->_telegram->getCurrentUpdate();
        if ($user_id === null && $update !== null) {
            //Try to figure out if the user is an admin
            $update_props = [
                'message',
                'editedMessage',
                'channelPost',
                'editedChannelPost',
                'inlineQuery',
                'chosenInlineResult',
                'callbackQuery',
            ];

            foreach ($update_props as $prop) {
                $object = $update->__get($prop);
                if (!$object instanceof Entity) {
                    continue;
                }

                $from = $object->__get('from');
                if ($from instanceof User) {
                    $user_id = $from->id;
                    break;
                }
            }
        }

        return $user_id !== null && in_array($user_id, $this->_telegram->admins, true);
    }
}
