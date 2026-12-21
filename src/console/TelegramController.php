<?php

namespace onix\telegram\console;

use onix\telegram\entities\ServerResponse;
use onix\telegram\exceptions\InvalidWebhookException;
use onix\telegram\exceptions\TelegramException;
use onix\telegram\Telegram;
use Yii;
use yii\base\Exception as BaseException;
use yii\base\InvalidConfigException;
use yii\console\Controller;
use yii\helpers\Json;

/**
 * Manage Telegram bot
 */
class TelegramController extends Controller
{
    /**
     * @param ServerResponse $response
     */
    private function printResponse($response): void
    {
        isset($response->result) ? $this->printData($response) : $this->printError($response);

        $this->stdout("\n");
    }

    /**
     * @param ServerResponse $response
     */
    private function printData($response): void
    {
        $this->stdout(Json::encode($response->result, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT));
    }

    /**
     * @param ServerResponse $response
     */
    private function printError($response): void
    {
        $this->stderr('Error occured: ' . Json::encode($response->printError(true), JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT));
    }

    private function getTelegram(): Telegram
    {
        $telegram = Yii::$app->get('telegram');
        if (!$telegram instanceof Telegram) {
            throw new InvalidConfigException('The "telegram" component must be an instance of ' . Telegram::class . '.');
        }

        return $telegram;
    }

    /**
     * Retrieve information about the current status of a webhook.
     */
    public function actionWebhookInfo(): void
    {
        $tg = $this->getTelegram();

        $webhookinfo = $tg->request->getWebhookInfo();

        $this->printResponse($webhookinfo);
    }

    /**
     * Set Webhook for bot.
     *
     * @throws TelegramException
     */
    public function actionSetWebhook(): void
    {
        $params = isset(Yii::$app->params['telegram']) ? Yii::$app->params['telegram'] : null;

        if (isset(Yii::$app->params['telegram'])) {
            $params = Yii::$app->params['telegram'];

            if (isset($params['webhook'])) {
                $webhook = $params['webhook'];

                if (empty($webhook['url'] ?? null)) {
                    throw new InvalidWebhookException('Invalid webhook');
                }

                $webhook_params = array_filter([
                    'certificate'     => $webhook['certificate'] ?? null,
                    'max_connections' => $webhook['max_connections'] ?? null,
                    'allowed_updates' => $webhook['allowed_updates'] ?? null,
                ], function ($v, $k) {
                    if ($k === 'allowed_updates') {
                        // Special case for allowed_updates, which can be an empty array.
                        return is_array($v);
                    }
                    return !empty($v);
                }, ARRAY_FILTER_USE_BOTH);


                $tg = $this->getTelegram();

                $response = $tg->setWebhook($webhook['url'], $webhook_params);

                $this->printResponse($response);

                return;
            }
        }

        $this->stderr('Application params for telegram bot webhook not set or incorrect');
    }

    /**
     * Delete any assigned webhook.
     *
     * @throws TelegramException
     */
    public function actionDeleteWebhook(): void
    {
        $tg = $this->getTelegram();

        $response = $tg->deleteWebhook();

        $this->printResponse($response);
    }

    /**
     * Receive incoming updates from telegram bot.
     *
     * @throws TelegramException
     * @throws BaseException
     */
    public function actionGetUpdates(): void
    {
        $tg = $this->getTelegram();
        $tg->enableLimiter();
        $response = $tg->handleGetUpdates();

        if (isset($response->result)) {
            $count = count($response->result);
            $this->stdout("{$count} updates proccessed\n");
        } else {
            $this->printError($response);
        }

        $this->stdout("\n");
    }
}
