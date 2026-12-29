<?php

namespace backend\modules\api\controllers;

use Yii;
use yii\rest\ActiveController;
use yii\data\ActiveDataProvider;
use yii\web\ForbiddenHttpException;
use yii\web\NotFoundHttpException;
use backend\modules\api\components\CustomAuth;
use common\models\User;
use common\models\Fluxograma;
use common\models\Pergunta;
use common\models\OpcaoResposta;

/*
    os fluxogramas são os motivos (dor torácica, febre...) que o utente escolhe na app.
    basicamente é igual ao PrioridadeController, mais uma ação nossa: as perguntas de um fluxograma
*/
class FluxogramaController extends ActiveController
{
    public $modelClass = 'common\models\Fluxograma';
    public $user = null; //o utilizador autenticado neste pedido (ficha 6)

    public function behaviors()
    {
        $behaviors = parent::behaviors();
        $behaviors['authenticator'] = [
            'class' => CustomAuth::class,
            'auth' => [$this, 'authCustom'],
            'except' => ['index', 'view', 'perguntas'], //tradução = ver é público, só mexer é que pede token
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

        //o delete automático apagava mesmo a linha, nós só desativamos (fazemos o nosso em baixo)
        unset($actions['delete']);

        //tradução = a lista só mostra os ativos, por ordem alfabética
        $actions['index']['prepareDataProvider'] = function () {
            return new ActiveDataProvider([
                'query' => Fluxograma::find()->where(['ativo' => 1])->orderBy('nome'),
                'pagination' => false,
            ]);
        };
        return $actions;
    }

    //o yii chama isto sozinho antes do create e do update
    public function checkAccess($action, $model = null, $params = [])
    {
        //tradução = para desativar usamos a permissão de editar, porque não existe um deleteFluxograma no rbac
        $permissoes = [
            'create' => 'createFluxograma',
            'update' => 'updateFluxograma',
            'delete' => 'updateFluxograma',
        ];

        if (!isset($permissoes[$action])) {
            return; //index e view são para todos
        }

        if ($this->user === null || !Yii::$app->authManager->checkAccess($this->user->id, $permissoes[$action])) {
            throw new ForbiddenHttpException('Não tem permissão para fazer isto.'); //403
        }
    }

    //DELETE api/fluxogramas/3 -> não apaga, só desativa
    public function actionDelete($id)
    {
        //o nosso delete não é automático, por isso chamamos o checkAccess à mão
        $this->checkAccess('delete');

        $fluxograma = Fluxograma::findOne($id);
        if ($fluxograma === null) {
            throw new NotFoundHttpException('Fluxograma não encontrado.');
        }

        $fluxograma->ativo = 0;
        $fluxograma->save(false);
        return $fluxograma;
    }

    /*
        GET api/fluxogramas/1/perguntas
        MASTER/DETAIL: o pai é o fluxograma e os filhos são as perguntas (e cada pergunta tem as suas opções).
        basicamente vai tudo num JSON só, para a app não ter de fazer um pedido por cada pergunta
    */
    public function actionPerguntas($id)
    {
        $fluxograma = Fluxograma::findOne(['id' => $id, 'ativo' => 1]);
        if ($fluxograma === null) {
            throw new NotFoundHttpException('Fluxograma não encontrado.');
        }

        $listaPerguntas = [];
        $perguntas = Pergunta::find()->where(['id_fluxograma' => $fluxograma->id, 'ativo' => 1])->orderBy('ordem')->all();

        foreach ($perguntas as $pergunta) {
            $listaOpcoes = [];
            $opcoes = OpcaoResposta::find()->where(['id_pergunta' => $pergunta->id, 'ativa' => 1])->all();

            foreach ($opcoes as $opcao) {
                //a pontuação não vai de propósito: se o utente a visse, sabia que respostas dão mais prioridade
                $listaOpcoes[] = [
                    'id' => $opcao->id,
                    'texto' => $opcao->texto,
                ];
            }

            $listaPerguntas[] = [
                'id' => $pergunta->id,
                'ordem' => $pergunta->ordem,
                'texto' => $pergunta->texto,
                'opcoes' => $listaOpcoes,
            ];
        }

        return [
            'id' => $fluxograma->id,
            'nome' => $fluxograma->nome,
            'descricao' => $fluxograma->descricao,
            'perguntas' => $listaPerguntas,
        ];
    }
}
