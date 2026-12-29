<?php

namespace backend\modules\api\controllers;

use Yii;
use yii\rest\ActiveController;
use yii\data\ActiveDataProvider;
use yii\web\ForbiddenHttpException;
use yii\web\NotFoundHttpException;
use backend\modules\api\components\CustomAuth;
use common\models\User;
use common\models\Sala;

/*
    as salas de atendimento. é o PrioridadeController outra vez, com uma diferença:
    aqui nem a lista é pública, porque as salas são um assunto interno (só o admin e o médico veem)
*/
class SalaController extends ActiveController
{
    public $modelClass = 'common\models\Sala';
    public $user = null; //o utilizador autenticado neste pedido (ficha 6)

    public function behaviors()
    {
        $behaviors = parent::behaviors();
        //tradução = não tem 'except', por isso todos os pedidos precisam de token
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

    public function actions()
    {
        $actions = parent::actions();
        unset($actions['delete']); //fazemos o nosso em baixo, que só desativa

        //tradução = a lista só mostra as salas ativas
        $actions['index']['prepareDataProvider'] = function () {
            return new ActiveDataProvider([
                'query' => Sala::find()->where(['ativa' => 1])->orderBy('localizacao'),
                'pagination' => false,
            ]);
        };
        return $actions;
    }

    //o yii chama isto sozinho antes do index, view, create e update
    public function checkAccess($action, $model = null, $params = [])
    {
        $permissoes = [
            'index' => 'viewSala',
            'view' => 'viewSala',
            'create' => 'createSala',
            'update' => 'updateSala',
            'delete' => 'updateSala',
        ];

        if (!isset($permissoes[$action])) {
            return;
        }

        if ($this->user === null || !Yii::$app->authManager->checkAccess($this->user->id, $permissoes[$action])) {
            throw new ForbiddenHttpException('Não tem permissão para fazer isto.'); //403
        }
    }

    //DELETE api/salas/3 -> não apaga, só desativa
    public function actionDelete($id)
    {
        $this->checkAccess('delete');

        $sala = Sala::findOne($id);
        if ($sala === null) {
            throw new NotFoundHttpException('Sala não encontrada.');
        }

        $sala->ativa = 0;
        $sala->save(false);
        return $sala;
    }
}
