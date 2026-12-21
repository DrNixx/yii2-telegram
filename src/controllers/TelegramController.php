<?php

namespace onix\telegram\controllers;

use onix\telegram\exceptions\TelegramException;
use onix\telegram\Telegram;
use Yii;
use yii\base\Action;
use yii\base\Exception as BaseException;
use yii\base\InvalidConfigException;
use yii\filters\AccessControl;
use yii\validators\IpValidator;
use yii\web\BadRequestHttpException;
use yii\web\Controller;
use yii\web\ForbiddenHttpException;

class TelegramController extends Controller
{
    /** @var array<string> */
    public array $allowedIPs = ['149.154.160.0/20', '91.108.4.0/22'];

    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'only' => ['handle'],
                'rules' => [
                    [
                        'actions' => ['handle'],
                        'allow' => true,
                        'matchCallback' => function ($rule, $action) {
                            $validator = new IpValidator();
                            $validator->setRanges($this->allowedIPs);
                            return $validator->validate(Yii::$app->getRequest()->getUserIP());
                        }
                    ],
                ],
                'denyCallback' => function ($rule, $action) {
                    throw new ForbiddenHttpException();
                }
            ],
        ];
    }

    /**
     * @inheritDoc
     *
     * @throws BadRequestHttpException
     */
    public function beforeAction($action)
    {
        $this->enableCsrfValidation = false;
        return parent::beforeAction($action);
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
     * Handle webhook requests
     * @throws TelegramException
     * @throws BaseException
     */
    public function actionHandle(): void
    {
        $tg = $this->getTelegram();
        $tg->enableLimiter();
        $tg->handle(Yii::$app->request->rawBody);
    }
}
