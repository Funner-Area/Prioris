<?php

namespace backend\controllers;

use common\models\User;
use backend\models\UserSearch;
use Yii;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * UserController implements the CRUD actions for User model.
 */
class UserController extends Controller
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
     * Lists all User models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new UserSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single User model.
     * @param int $id
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id)
    {


        $model = $this->findModel($id);

        $auth = Yii::$app->authManager;
        $roles = $auth->getRolesByUser($model->id);
        $model->role = !empty($roles) ? key($roles) : null;

        return $this->render('view', [
            'model' => $model,
        ]);
    }

    /**
     * Creates a new User model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new User();
        $model->setScenario('create');

        $model->status = User::STATUS_ACTIVE; //PARA FICAREM PRE-DEFINIDOS NO DROPDOWN
        $model->role = 'utente'; //PARA FICAREM PRE-DEFINIDOS NO DROPDOWN

        $auth = Yii::$app->authManager;

        if ($this->request->isPost) {
            $password = $this->request->post('password');

            if ($model->load($this->request->post())) {
                if(empty($password)){
                    Yii::$app->getSession()->setFlash('error', 'É obrigatório preencher todos os campos!');
                } else{
                    $model->setPassword($password);
                    $model->generateAuthKey();

                    if($model->save()){
                        $auth->assign($auth->getRole($model->role), $model->id);
                        return $this->redirect(['view', 'id' => $model->id]);
                    }
                }
            }
        } else {
            $model->loadDefaultValues();
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    /**
     * Updates an existing User model
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $id
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
    {
        if($id == Yii::$app->user->id){ //compara o id do user que vamos alterar com o nosso, se for igual ao nosso, dará erro
            Yii::$app->getSession()->setFlash('error', 'Não pode se editar');
            return $this->redirect(['index']);
        }

        $model = $this->findModel($id);
        //aqui define as regras do update
        $model->scenario = 'update';
        $auth = Yii::$app->authManager;


        $roles = $auth->getRolesByUser($id);
        $model->role = $roles ? array_keys($roles)[0] : null;

        if ($this->request->isPost && $model->load($this->request->post())) {
            $password = $this->request->post('password');
            //se tiver vazio ele mantém a password
            if (!empty($password)) {
                $model->setPassword($password);
            }

            if ($model->save()) {
                //aqui pega o que escolhemos na dropdown, tira todas os roles que tinha e da uma role nova
                if($model->role){
                    $auth->revokeAll($model->id);
                    $auth->assign($auth->getRole($model->role), $model->id);
                }

                //manda para paginas de detalhes do utilizador
                return $this->redirect(['view', 'id' => $model->id]);
            }
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing User model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $id
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */

    //o softdelete ta no model em si
    public function actionDelete($id)
    {

        if($id == Yii::$app->user->id){ //compara o id do user que vamos deletar com o nosso, se for igual ao nosso, dará erro
            Yii::$app->getSession()->setFlash('error', 'Não pode se deletar');
            return $this->redirect(['index']);
        }
        $this->findModel($id)->delete();
        return $this->redirect(['index']);
    }

    /**
     * Finds the User model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id
     * @return User the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = User::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
