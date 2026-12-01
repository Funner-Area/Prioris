<?php

namespace backend\controllers;

use common\models\OpcaoResposta;
use backend\models\OpcaoRespostaSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * OpcaoRespostaController implements the CRUD actions for OpcaoResposta model.
 */
class OpcaoRespostaController extends Controller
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
     * Lists all OpcaoResposta models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new OpcaoRespostaSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single OpcaoResposta model.
     * @param int $id ID
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id)
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }

    /**
     * Creates a new OpcaoResposta model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate($id_pergunta)
    {
        /*
            MASTER/DETAIL Pergunta -> Opcoes (parte 4 de 4): o controlador do FILHO recebe o pai.
            o $id_pergunta vem do url (opcao-resposta/create?id_pergunta=5),
            montado pelo botão "Adicionar opção" da view da pergunta
        */
        $model = new OpcaoResposta();
        $model->id_pergunta = $id_pergunta;
            //tradução = liga a opção nova à pergunta de onde viemos

        if ($this->request->isPost) {
            if ($model->load($this->request->post()) && $model->save()) {
                return $this->redirect(['pergunta/view', 'id' => $model->id_pergunta]);
                    //tradução = depois de gravar volta para a pergunta (o "pai")
            }
        } else {
            $model->loadDefaultValues();
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    /**
     * Updates an existing OpcaoResposta model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $id ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            return $this->redirect(['pergunta/view', 'id' => $model->id_pergunta]);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing OpcaoResposta model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $id ID
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id)
    {
        $model = $this->findModel($id);
        $model->ativa = 0;
        $model->save(false);

        return $this->redirect(['pergunta/view', 'id' => $model->id_pergunta]);
    }

    /**
     * Finds the OpcaoResposta model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id ID
     * @return OpcaoResposta the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = OpcaoResposta::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
