<?php

namespace backend\modules\api\controllers;

use backend\modules\api\components\TokenAuth;

class PrioridadeController extends \yii\rest\ActiveController
{
    public $modelClass = 'app\models\Prioridade';

    public function behaviors()
    {
        $behaviors = parent::behaviors();

        $behaviors['authenticator'] = [
            'class' => TokenAuth::class,
        ];

        return $behaviors;
    }
}