<?php

namespace backend\controllers;

use common\models\Fluxograma;
use backend\models\FluxogramaSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\data\ActiveDataProvider;
use common\models\Pergunta;


/**
 * FluxogramaController implements the CRUD actions for Fluxograma model.
 */
class FluxogramaController extends Controller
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
     * Lists all Fluxograma models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new FluxogramaSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single Fluxograma model.
     * @param int $id ID
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id)
    {

        /*
            MASTER/DETAIL: o controlador do PAI prepara a lista dos FILHOS.
            aqui é o fluxograma (pai) que vai buscar as suas perguntas (filhos)
            e manda as duas coisas para a view, para aparecerem juntas na mesma página
        */

        $model = $this->findModel($id);
            //tradução = vai buscar o fluxograma que estamos a ver (o "pai")

        $perguntas = new ActiveDataProvider([
          'query' => Pergunta::find()
            ->where(['id_fluxograma' => $id])
            ->orderBy('ordem'),
                //tradução = procura as perguntas onde o id_fluxograma seja ESTE, ordenadas pela ordem

          'pagination' => false,
        ]);
        /*
            o activedataprovider é o formato que a gridview precisa para desenhar a tabela.
            é como um "pacote" com a query lá dentro, a gridview é que depois vai buscar os dados
        */

        return $this->render('view', [
          'model' => $model,
          'perguntas' => $perguntas,
        ]);
            //tradução = manda o fluxograma ($model) e as perguntas dele ($perguntas) para a view
    }

    /**
     * Creates a new Fluxograma model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new Fluxograma();
        $model->data_criacao = date('Y-m-d H:i:s');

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
     * Updates an existing Fluxograma model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $id ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing Fluxograma model.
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

      return $this->redirect(['index']);
    }

    /**
     * Finds the Fluxograma model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id ID
     * @return Fluxograma the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Fluxograma::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
