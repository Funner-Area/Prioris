<?php

namespace backend\modules\api\controllers;

use common\models\LoginForm;
use frontend\models\SignupForm;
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
        $form = new LoginForm();
        $form->username = Yii::$app->request->post('username');
        $form->password = Yii::$app->request->post('password');

        if(!$form->validate()){
            throw new UnauthorizedHttpException(implode(' ', $form->getFirstErrors())); //401
        }

        return $this->dadosSessao($form->getUser());
    }

    public function actionSignup()
    {
        $form = new SignupForm();
        //tradução = o '' é porque a app manda {"nome": ...} e não {"SignupForm": {"nome": ...}} como o site
        $form->load(Yii::$app->request->post(), '');

        $user = $form->signup();
        if ($user === null) {
            Yii::$app->response->statusCode = 422; //dados inválidos
            return ['errors' => $form->getFirstErrors()];
        }

        Yii::$app->response->statusCode = 201; //criado
        return $this->dadosSessao($user);
    }


    protected function dadosSessao($user)
    {
        return [
            'token' => $user->auth_key,
            'id' => $user->id,
            'username' => $user->username,
            'role' => $user->getRole(),
        ];
    }
}
