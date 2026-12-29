<?php

namespace backend\modules\api\controllers;

use Yii;
use yii\rest\Controller;
use yii\web\ForbiddenHttpException;
use backend\modules\api\components\CustomAuth;
use common\models\User;
use common\models\UserProfile;

/*
    o perfil de quem está a usar a app. extends Controller porque não é um CRUD:
    cada um só vê e edita o SEU perfil, por isso o url nem leva id (o id sai do token)
*/
class PerfilController extends Controller
{
    public $user = null; //o utilizador autenticado neste pedido (ficha 6)

    public function behaviors()
    {
        $behaviors = parent::behaviors();
        $behaviors['authenticator'] = [
            'class' => CustomAuth::class,
            'auth' => [$this, 'authCustom'],
        ];
        return $behaviors;
    }

    //recebe o token, vê de quem é e guarda o utilizador no $this->user
    public function authCustom($token)
    {
        $user = User::findIdentityByAccessToken($token);
        if ($user !== null) {
            $this->user = $user;
            return $user;
        }
        return null; //token errado -> 401
    }

    //GET api/perfil
    public function actionView()
    {
        $this->exigirPermissao('updatePerfil');

        $perfil = UserProfile::doUtilizador($this->user->id);
        return $this->dadosPerfil($perfil);
    }

    //PUT api/perfil   body: {"nome": "...", "telefone": "...", "data_nascimento": "2001-05-25", "num_utente": "..."}
    public function actionUpdate()
    {
        $this->exigirPermissao('updatePerfil');

        $perfil = UserProfile::doUtilizador($this->user->id);
        //tradução = neste cenário o load() só aceita os 4 campos do perfil, o resto ignora
        $perfil->scenario = UserProfile::SCENARIO_PERFIL;
        $perfil->load(Yii::$app->request->post(), '');

        if (!$perfil->save()) {
            Yii::$app->response->statusCode = 422; //dados inválidos
            return ['errors' => $perfil->getFirstErrors()];
        }

        return $this->dadosPerfil($perfil);
    }

    /* aqui junta o que está em duas tabelas (user e user_profile),
       basicamente o GET e o PUT devolvem sempre o mesmo formato */
    protected function dadosPerfil($perfil)
    {
        return [
            'username' => $this->user->username,
            'email' => $this->user->email,
            'nome' => $perfil->nome,
            'telefone' => $perfil->telefone,
            'data_nascimento' => $perfil->data_nascimento,
            'num_utente' => $perfil->num_utente,
        ];
    }

    //tradução = se este utilizador não tiver a permissão, para tudo e dá 403
    protected function exigirPermissao($permissao)
    {
        if (!Yii::$app->authManager->checkAccess($this->user->id, $permissao)) {
            throw new ForbiddenHttpException('Não tem permissão para fazer isto.');
        }
    }
}
