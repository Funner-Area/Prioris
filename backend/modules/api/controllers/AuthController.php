<?php

namespace backend\modules\api\controllers;

use Yii;
use common\models\User;
use yii\rest\Controller;
use yii\web\Response;

class AuthController extends Controller
{
    public function actionLogin()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        // Receber os dados enviados pelo Android
        $dados = Yii::$app->request->bodyParams;

        $username = trim($dados['username'] ?? '');
        $password = $dados['password'] ?? '';

        // Validar campos obrigatórios
        if ($username === '' || $password === '') {
            Yii::$app->response->statusCode = 400;

            return [
                'success' => false,
                'message' => 'Username e password são obrigatórios.'
            ];
        }

        // Procurar utilizador ativo
        $user = User::findByUsername($username);

        // Validar password
        if (!$user || !$user->validatePassword($password)) {
            Yii::$app->response->statusCode = 401;

            return [
                'success' => false,
                'message' => 'Username ou password incorretos.'
            ];
        }

        // Gerar token aleatório
        $token = bin2hex(random_bytes(32));

        // Definir validade de 24 horas
        $expira = time() + (24 * 60 * 60);

        // Guardar apenas o hash do token
        Yii::$app->db->createCommand()->insert(
            '{{%api_access_token}}',
            [
                'user_id' => $user->id,
                'token_hash' => hash('sha256', $token),
                'expires_at' => $expira,
                'created_at' => time(),
            ]
        )->execute();

        // Devolver resposta
        return [
            'success' => true,
            'message' => 'Login efetuado com sucesso.',
            'token' => $token,
            'token_type' => 'Bearer',
            'expires_at' => $expira,
            'user' => [
                'id' => $user->id,
                'username' => $user->username,
                'email' => $user->email,
            ]
        ];
    }


    public function behaviors()
    {
        $behaviors = parent::behaviors();

        $behaviors['authenticator'] = [
            'class' => \backend\modules\api\components\TokenAuth::class,
            'except' => ['login'],
        ];

        return $behaviors;
    }



    public function actionLogout()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        $authHeader = Yii::$app->request->headers->get('Authorization');

        if (!$authHeader || !preg_match('/^Bearer\s+(.+)$/i', $authHeader, $matches)) {
            Yii::$app->response->statusCode = 401;

            return [
                'success' => false,
                'message' => 'Token não fornecido.'
            ];
        }

        $token = trim($matches[1]);

        $apagados = Yii::$app->db->createCommand()->delete(
            '{{%api_access_token}}',
            [
                'token_hash' => hash('sha256', $token),
            ]
        )->execute();

        if ($apagados === 0) {
            Yii::$app->response->statusCode = 401;

            return [
                'success' => false,
                'message' => 'Token não encontrado.'
            ];
        }

        return [
            'success' => true,
            'message' => 'Logout efetuado com sucesso.'
        ];
    }

    public function actionMe()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        $user = Yii::$app->user->identity;

        return [
            'success' => true,
            'user' => [
                'id' => $user->id,
                'username' => $user->username,
                'email' => $user->email,
            ]
        ];
    }

    public function actionRefresh()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        // Receber o token atual
        $authHeader = Yii::$app->request->headers->get('Authorization');

        if (!$authHeader || !preg_match('/^Bearer\s+(.+)$/i', $authHeader, $matches)) {
            Yii::$app->response->statusCode = 401;

            return [
                'success' => false,
                'message' => 'Token não fornecido.'
            ];
        }

        $token = trim($matches[1]);

        // Procurar o token na base de dados
        $registo = Yii::$app->db->createCommand(
            'SELECT * FROM {{%api_access_token}}
         WHERE token_hash = :hash
         AND expires_at > :agora',
            [
                ':hash' => hash('sha256', $token),
                ':agora' => time(),
            ]
        )->queryOne();

        if (!$registo) {
            Yii::$app->response->statusCode = 401;

            return [
                'success' => false,
                'message' => 'Token inválido ou expirado.'
            ];
        }

        // Gerar novo token
        $novoToken = bin2hex(random_bytes(32));
        $expira = time() + (24 * 60 * 60);

        // Substituir o token antigo
        Yii::$app->db->createCommand()->update(
            '{{%api_access_token}}',
            [
                'token_hash' => hash('sha256', $novoToken),
                'expires_at' => $expira,
            ],
            ['id' => $registo['id']]
        )->execute();

        return [
            'success' => true,
            'message' => 'Token renovado com sucesso.',
            'token' => $novoToken,
            'token_type' => 'Bearer',
            'expires_at' => $expira,
        ];
    }

}