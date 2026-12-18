<?php

namespace backend\controllers;

use common\models\Sala;
use backend\models\SalaSearch;
use common\models\UserProfile;
use common\models\User;
use Yii;
use yii\data\ActiveDataProvider;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * SalaController implements the CRUD actions for Sala model.
 */
class SalaController extends Controller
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
                        'associar' => ['POST'],
                        'desassociar' => ['POST'],
                    ],
                ],
            ]
        );
    }

    /**
     * Lists all Sala models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new SalaSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single Sala model.
     * @param int $id ID
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id)
    {

        $model = $this->findModel($id);

        //MASTER/DETAIL sala -> médicos: os perfis que têm esta sala
        $medicos = new ActiveDataProvider([
            'query' => UserProfile::find()->where(['id_sala' => $id]),
            'pagination' => false,
        ]);

        $listaMedicos = [];
        $ids = Yii::$app->authManager->getUserIdsByRole('medico');
        foreach(User::find()->where(['id' => $ids])->all() as $user){
            $listaMedicos[$user->id] = $user->username;
        }

        return $this->render('view', [
            'model' => $model,
            'medicos' => $medicos,
            'listaMedicos' => $listaMedicos,
        ]);
    }

    public function actionAssociar($id){
        $this->findModel($id);
        $idMedico = $this->request->post('id_medico');

        if(!in_array($idMedico, Yii::$app->authManager->getUserIdsByRole('medico'))){
            Yii::$app->session->setFlash('error', 'Escolha um médico.');
            return $this->redirect(['view', 'id' => $id]);
        }

        $perfil = UserProfile::findOne(['user_id' => $idMedico]);

        if($perfil === null){
            $perfil = new UserProfile();
            $perfil->user_id = $idMedico;
            $perfil->nome = User::findOne($idMedico)->username;
        }
        $perfil->id_sala = $id;
        $perfil->save(false);

        Yii::$app->session->setFlash('success', 'Médico associado à sala.');
        return $this->redirect(['view', 'id' => $id]);
    }

    //tira o médico desta sala
    public function actionDesassociar($id){
        $perfil = UserProfile::findOne(['user_id' => $this->request->post('id_medico'), 'id_sala' => $id]);

        if($perfil !== null){
            $perfil->id_sala = null;
            $perfil->save(false);
        }

        return $this->redirect(['view', 'id' => $id]);

    }

    /**
     * Creates a new Sala model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new Sala();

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
     * Updates an existing Sala model.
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
     * Deletes an existing Sala model.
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

      return $this->redirect(['index']);
    }

    /**
     * Finds the Sala model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id ID
     * @return Sala the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Sala::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
