<?php

namespace frontend\controllers;

use Yii;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\ForbiddenHttpException;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\data\ActiveDataProvider;
use common\models\Triagem;
use common\models\Atendimento;

class AtendimentoController extends \yii\web\Controller
{
    #[Override]
    public function behaviors()
    {
        return [
            //só o médico faz atendimentos (o updateAtendimentos só ele é que tem)
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => ['updateAtendimento'],
                    ],
                ],
            ],

            //tudo o que mexe na bd só aceita post
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'chamar' => ['POST'],
                    'chamar-proximo' => ['POST'],
                    'iniciar' => ['POST'],
                    'concluir' => ['POST'],
                    'faltou' => ['POST'],

                ],
            ],
        ];
    }

    //chamar um utente específico (botão "Chamar" de cada linha da fila)
    public function actionChamar($id)
    {
        $triagem = $this->findTriagem($id);
        return $this->fazerChamada($triagem);
    }

    public function fazerChamada(Triagem $triagem){
        if ($triagem->chamar(Yii::$app->user->id)) {
            Yii::$app->session->setFlash('success', 'Utente ' . $triagem->utente->username . ' chamado.');
            return $this->redirect(['ver', 'id' => $triagem->id]);
        }

        Yii::$app->session->setFlash('error', implode(' ', $triagem->getFirstErrors()));
        return $this->redirect(['triagem/fila']);

    }

    public function actionChamarProximo()
    {
        $triagem = Triagem::fila()->one();

        if($triagem === null){
            Yii::$app->session->setFlash('error', 'A fila está vazia.');
            return $this->redirect(['triagem/fila']);
        }

        return $this->fazerChamada($triagem);
    }

    public function actionConcluir($id)
    {
        $triagem = $this->findMeu($id);
        if ($triagem->concluirAtendimento($this->request->post('decisao'))) {
            Yii::$app->session->setFlash('success', 'Atendimento concluído.');
            return $this->redirect(['index']);
        }

        Yii::$app->session->setFlash('error', implode(' ', $triagem->getFirstErrors()));
        return $this->redirect(['ver', 'id' => $id]);
    }

    public function actionFaltou($id)
    {
        $triagem = $this->findMeu($id);
        if ($triagem->naoCompareceu(Yii::$app->user->id)) {
            Yii::$app->session->setFlash('success', 'Utente marcado como ausente.');
            return $this->redirect(['triagem/fila']);
        }

        Yii::$app->session->setFlash('error', implode(' ', $triagem->getFirstErrors()));
        return $this->redirect(['ver', 'id' => $id]);

    }

    public function actionIndex()
    {
        $dataProvider = new ActiveDataProvider([
            'query' => Atendimento::find()->where(['id_medico' => \Yii::$app->user->id])->orderBy(['data_hora_chamada' => SORT_DESC]),
            'pagination' => ['pageSize' => 20],
            'sort' => false,
        ]);

        return $this->render('index', ['dataProvider' => $dataProvider]);
    }

    public function actionIniciar($id)
    {
        $triagem = $this->findMeu($id);
        if (!$triagem->iniciarAtendimento()) {
            Yii::$app->session->setFlash('error', implode(' ', $triagem->getFirstErrors()));
        }
        return $this->redirect(['ver', 'id' => $id]);
    }

    //a página de um atendimento (recebe o id da TRIAGEM)
    public function actionVer($id)
    {
        $triagem = $this->findMeu($id);
        return $this->render ('ver', [
            'triagem' => $triagem,
            'atendimento' => $triagem->atendimento,
        ]);
    }

    public function findTriagem($id){
        $triagem = Triagem::findOne($id);

        if($triagem === null){
            throw new NotFoundHttpException('Triagem não encontrada.');
        }
        return $triagem;
    }

    //só deixa mexer no atendimento o médico que chamou o utente
    protected function findMeu($id)
    {
        $triagem = $this->findTriagem($id);
        $atendimento = $triagem->atendimento;
        if ($atendimento === null || $atendimento->id_medico != Yii::$app->user->id) {
            throw new ForbiddenHttpException('Este atendimento não é seu.');
        }
        return $triagem;
    }


}
