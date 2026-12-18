<?php

namespace backend\modules\api\components;

use Yii;
use yii\filters\auth\AuthMethod;

/*
    autenticação por query parameter, igual à da ficha 6.
    basicamente lê o ?access-token=... e passa-o à função do controller (o authCustom)
*/
class CustomAuth extends AuthMethod
{
    public $auth; //a função do controlador que valida o token

    public function authenticate($user, $request, $response)
    {
        $token = Yii::$app->request->getQueryParam('access-token');

        if ($this->auth) {
            $identity = call_user_func($this->auth, $token);
            if ($identity === null) {
                return null;
            }
            return $identity;
        }
        return null;
    }
}
