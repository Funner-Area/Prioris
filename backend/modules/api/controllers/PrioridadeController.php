<?php

namespace backend\modules\api\controllers;

use Yii;
use yii\rest\ActiveController;
use yii\data\ActiveDataProvider;
use yii\web\ForbiddenHttpException;
use yii\web\NotFoundHttpException;
use backend\modules\api\components\CustomAuth;
use common\models\User;
use common\models\Prioridade;

class PrioridadeController extends ActiveController
{
    public $modelClass = 'common\models\Prioridade';
    public $user = null; //o utilizador autenticado neste pedido (ficha 6)

    public function behaviors()
    {
        $behaviors = parent::behaviors();
        $behaviors['authenticator'] = [
            'class' => CustomAuth::class,
            'auth' => [$this, 'authCustom'],
            'except' => ['index', 'view'], //a legenda das cores é pública, os GET não pedem token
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

        //o delete automático fazia DELETE FROM, nós só queremos desativar (fazemos o nosso em baixo)
        unset($actions['delete']);

        //tradução = a lista só mostra as ativas, da mais urgente para a menos urgente
        $actions['index']['prepareDataProvider'] = function () {
            return new ActiveDataProvider([
                'query' => Prioridade::find()->where(['ativa' => 1])->orderBy('nivel'),
                'pagination' => false,
            ]);
        };
        return $actions;
    }

    /*
        autorização (ficha 6): o yii chama isto sozinho antes do create e do update.
        basicamente pergunta ao rbac (as mesmas permissões da web) se este utilizador pode
    */
    public function checkAccess($action, $model = null, $params = [])
    {
        $permissoes = [
            'create' => 'createPrioridade',
            'update' => 'updatePrioridade',
            'delete' => 'deletePrioridade',
        ];

        if (!isset($permissoes[$action])) {
            return; //index e view são para todos
        }

        if ($this->user === null || !Yii::$app->authManager->checkAccess($this->user->id, $permissoes[$action])) {
            throw new ForbiddenHttpException('Não tem permissão para fazer isto.'); //403
        }
    }

    //DELETE api/prioridades/3 -> não apaga, só desativa
    public function actionDelete($id)
    {
        //o nosso delete não é automático, por isso chamamos o checkAccess à mão
        $this->checkAccess('delete');

        $prioridade = Prioridade::findOne($id);
        if ($prioridade === null) {
            throw new NotFoundHttpException('Prioridade não encontrada.');
        }

        $prioridade->ativa = 0;
        $prioridade->save(false);
        return $prioridade;
    }
}
