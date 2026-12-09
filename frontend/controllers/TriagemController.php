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

        //o estado novo vem no POST (o botão "Marcar como ausente" / "Voltar a pôr na fila" manda-o)
        if ($triagem->mudarEstado($this->request->post('estado'), Yii::$app->user->id)) {
            Yii::$app->session->setFlash('success', 'Estado alterado para: ' . $triagem->nomeEstado() . '.');
        } else {
            Yii::$app->session->setFlash('error', implode(' ', $triagem->getFirstErrors()));
        }

        return $this->redirect(['ver', 'id' => $id]);
    }

    /*
        aqui é a fila de atendimento. o Triagem::fila() devolve a query das triagens em_espera
        já ordenada (cor da prioridade e depois hora de chegada) e o ActiveDataProvider é que a executa
        e entrega à GridView da view fila.php
    */
    public function actionFila()
    {
        $dataProvider = new ActiveDataProvider([
            'query' => Triagem::fila(),
            'pagination' => false, //tradução = mostra tudo numa página, a fila não pode estar partida em páginas
            'sort' => false, //a ordem é sempre a do modelo, não deixa ordernar pelos titulos
        ]);

        return $this->render('fila', ['dataProvider' => $dataProvider]);
    }

    /*
        igual à fila mas com o Triagem::porConfirmar(), que são as triagens submetidas
        (o utente já enviou e o médico ainda não confirmou). o risco grave aparece primeiro
    */
    public function actionPorConfirmar()
    {
        $dataProvider = new ActiveDataProvider([
            'query' => Triagem::porConfirmar(),
            'pagination' => false, //tradução = mostra tudo numa página, a fila não pode estar partida em páginas
            'sort' => false, //a ordem é sempre a do modelo, não deixa ordernar pelos titulos
        ]);

        return $this->render('por-confirmar', ['dataProvider' => $dataProvider]);
    }

    /*
        aqui é a página de uma triagem para o médico avaliar.
        basicamente vai buscar a triagem, as respostas que o utente deu e a lista das prioridades
        para o dropdown, e manda tudo para a view ver.php
    */
    public function actionVer($id)
    {
        $triagem = $this->findTriagem($id);
            //tradução = vai buscar a triagem pelo id (se não existir dá 404)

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
                //tradução = para cada prioridade ativa mete no array a chave = id e o valor = nome (ex: [1 => 'Vermelho'])
        }

        return $this->render('ver', [
            'triagem' => $triagem,
            'respostas' => $repostas,
            'prioridades' => $prioridades,
        ]);
    }

    //procura a triagem pelo id, se não existir manda um erro 404 em vez de rebentar a página
    protected function findTriagem($id){
        $triagem = Triagem::findOne($id);

        if($triagem === null){
            throw new NotFoundHttpException('Triagem não encontrada. ');
        }

        return $triagem;
    }

}
