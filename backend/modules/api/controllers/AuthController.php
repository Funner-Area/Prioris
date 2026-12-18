<?php

namespace backend\modules\api\controllers;

use Yii;
use yii\rest\Controller;
use yii\web\UnauthorizedHttpException;
use common\models\User;

/*
    o login da app. extends Controller (e não ActiveController) porque não é um CRUD de nenhuma tabela.
    não tem autenticação porque aqui ainda ninguém tem token
*/
class AuthController extends Controller
{
    //POST api/auth/login   body: {"username": "...", "password": "..."}
    public function actionLogin()
    {
        $username = Yii::$app->request->post('username');
        $password = Yii::$app->request->post('password');

        //tradução = procura pelo username e, se não encontrar, pelo email
        $user = User::findByUsername($username);
        if ($user === null) {
            $user = User::findOne(['email' => $username, 'status' => User::STATUS_ACTIVE]);
        }

        if ($user === null || !$user->validatePassword($password)) {
            throw new UnauthorizedHttpException('Username ou palavra-passe errados.'); //401
        }

        /* aqui vamos buscar o role (utente, medico ou admin),
           basicamente a app precisa dele para saber que menu mostrar */
        $roles = array_keys(Yii::$app->authManager->getRolesByUser($user->id));
        $role = null;
        if (count($roles) > 0) {
            $role = $roles[0];
        }

        //o token é o auth_key, a app guarda-o nas SharedPreferences e manda-o em todos os pedidos
        return [
            'token' => $user->auth_key,
            'id' => $user->id,
            'username' => $user->username,
            'role' => $role,
        ];
    }
}
