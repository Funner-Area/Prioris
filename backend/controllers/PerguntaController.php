<?php

namespace backend\controllers;

use common\models\Pergunta;
use backend\models\PerguntaSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\data\ActiveDataProvider;
use common\models\OpcaoResposta;

/**
 * PerguntaController implements the CRUD actions for Pergunta model.
 */
class PerguntaController extends Controller
{
    /**
     * @inheritDoc
     */
    public function behaviors()
    {
        return array_merge(
            parent::behaviors(),
            [
                'verbs' => [
                    'class' => VerbFilter::className(),
                    'actions' => [
                        'delete' => ['POST'],
                    ],
                ],
            ]
        );
    }

    /**
     * Lists all Pergunta models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new PerguntaSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single Pergunta model.
     * @param int $id ID
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id)
    {
        /*
            MASTER/DETAIL Pergunta -> Opcoes: igual ao do fluxograma,
            mas agora o pai é a pergunta e os filhos são as opções de resposta
        */
        $model = $this->findModel($id);
            //tradução = vai buscar a pergunta que estamos a ver (o "pai")

        $opcoes = new ActiveDataProvider([
          'query' => OpcaoResposta::find()->where(['id_pergunta' => $id]),
            //tradução = procura as opções onde o id_pergunta seja ESTE
          'pagination' => false,
        ]);

        return $this->render('view', [
          'model' => $this->findModel($id),
          'opcoes' => $opcoes,
        ]);
    }

    /**
     * Creates a new Pergunta model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate($id_fluxograma)
    {
      /*
          MASTER/DETAIL Fluxograma -> Perguntas (parte 4 de 4): o controlador do FILHO recebe o pai.
          o $id_fluxograma vem do url (pergunta/create?id_fluxograma=3), que o botão
          "Adicionar pergunta" da view do fluxograma montou. o Yii vai buscá-lo sozinho
          porque o parâmetro tem o mesmo nome que está no url
      */
      $model = new Pergunta();
      $model->id_fluxograma = $id_fluxograma;
          //tradução = liga a pergunta nova ao fluxograma de onde viemos

      $model->ordem = (int) Pergunta::find()->where(['id_fluxograma' => $id_fluxograma])->max('ordem') + 1;
          //tradução = sugere a ordem: a maior ordem das perguntas deste fluxograma + 1

        if ($this->request->isPost) {
            if ($model->load($this->request->post()) && $model->save()) {
                return $this->redirect(['view', 'id' => $model->id]);
            }
        } else {
            $model->loadDefaultValues();
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    /**
     * Updates an existing Pergunta model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $id ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            return $this->redirect(['fluxograma/view', 'id' => $model->id_fluxograma]);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing Pergunta model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $id ID
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id)
    {
        $model = $this->findModel($id);
        $model->ativo = 0;
        $model->save(false);
        return $this->redirect(['fluxograma/view', 'id' => $model->id_fluxograma]);
    }

    /**
     * Finds the Pergunta model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id ID
     * @return Pergunta the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Pergunta::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
