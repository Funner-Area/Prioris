<?php

namespace frontend\controllers;

use Yii;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\data\ActiveDataProvider;
use common\models\Triagem;
use common\models\Prioridade;
use common\models\RespostaTriagem;
use Override;

class TriagemController extends \yii\web\Controller
{

    #[Override]
    public function behaviors()
    {

        return[
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => ['updatePreTriagem'],
                    ],
                ],
            ],

            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'confirmar' => ['POST'],
                    'estado' => ['POST'],
                ],
            ],
        ];
    }
    public function actionConfirmar($id)
    {

        $triagem = $this->findTriagem($id);
        $idPrioridade = $this->request->post('id_prioridade');
        $justificacao = $this->request->post('justificacao');
        if ($triagem->definirPrioridade($idPrioridade, Yii::$app->user->id, $justificacao)) {
            Yii::$app->session->setFlash('success', 'Prioridade guardada.');
            return $this->redirect(['fila']);
        }

        //se deu erro mostra a mensagem que o modelo escreveu
        Yii::$app->session->setFlash('error', implode(' ', $triagem->getFirstErrors()));
        return $this->redirect(['ver', 'id' => $id]);
    }

    public function actionEstado($id)
    {
        $triagem = $this->findTriagem($id);

        $idPrioridade = $this->request->post('id_prioridade');
        $justificacao = $this->request->post('justificacao');

        if($triagem->definirPrioridade($idPrioridade, Yii::$app->user->id, $justificacao)){
            Yii::$app->session->setFlash('sucess', 'Prioridade guardada');
            return $this->redirect(['fila']);
        }

        //se deu erro mostra a mensagem que o modelo escreveu
        Yii::$app->session->setFlash('error', implode(' ', $triagem->getFirstErrors()));
        return $this->redirect(['ver', 'id' => $id]);
    }

    public function actionFila()
    {
        $dataProvider = new ActiveDataProvider([
            'query' => Triagem::porConfirmar(),
            'pagination' => false,
            'sort' => false, //a ordem é sempre a do modelo, não deixa ordernar pelos titulos
        ]);

        return $this->render('fila', ['dataProvider' => $dataProvider]);
    }

    public function actionPorConfirmar()
    {
        $dataProvider = new ActiveDataProvider([
            'query' => Triagem::porConfirmar(),
            'pagination' => false,
            'sort' => false, //a ordem é sempre a do modelo, não deixa ordernar pelos titulos
        ]);

        return $this->render('por-confirmar', ['dataProvider' => $dataProvider]);
    }

    //COMENTAR DEPOIS
    public function actionVer($id)
    {
        $triagem = $this->findTriagem($id);

        //as respostas que o utente deu (master/detail triagem -> respostas)
        $repostas = new ActiveDataProvider([
            'query' => RespostaTriagem::find()->where(['id_triagem' => $id])->orderBy('id'),
            'pagination' => false,
            'sort' => false,
        ]);

        //lista das prioridades para o dropdown [id => nome]
        $prioridades = [];
        foreach (Prioridade::find()->where(['ativa' => 1])->orderBy('nivel')->all() as $p){
            $prioridades[$p->id] = $p->nome;
        }

        return $this->render('ver', [
            'triagem' => $triagem,
            'respostas' => $repostas,
            'prioridades' => $prioridades,
        ]);
    }

    protected function findTriagem($id){
        $triagem = Triagem::findOne($id);

        if($triagem === null){
            throw new NotFoundHttpException('Triagem não encontrada. ');
        }

        return $triagem;
    }

}
