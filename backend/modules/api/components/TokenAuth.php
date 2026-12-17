<?php

namespace backend\modules\api\components;

use Yii;
use common\models\User;
use yii\filters\auth\AuthMethod;

class TokenAuth extends AuthMethod
{
    public function authenticate($user, $request, $response)
    {
        $authHeader = $request->getHeaders()->get('Authorization');

        if (!$authHeader || !preg_match('/^Bearer\s+(.+)$/i', $authHeader, $matches)) {
            return null;
        }

        $token = $matches[1];

        $tokenHash = hash('sha256', $token);

        $registo = Yii::$app->db->createCommand(
            'SELECT * FROM {{%api_access_token}}
             WHERE token_hash = :hash
             AND expires_at > :agora',
            [
                ':hash' => $tokenHash,
                ':agora' => time(),
            ]
        )->queryOne();

        if (!$registo) {
            return null;
        }

        $utilizador = User::findIdentity($registo['user_id']);

        if (!$utilizador) {
            return null;
        }

        $user->switchIdentity($utilizador);

        return $utilizador;
    }
}