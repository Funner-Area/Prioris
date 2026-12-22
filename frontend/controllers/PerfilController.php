<?php
namespace frontend\controllers;

use Yii;
use yii\web\Controller;
use yii\filters\AccessControl;
use common\models\UserProfile;


class PerfilController extends Controller{
    public function behaviors(){
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => ['updatePerfil'], //utente, medico tem essa permissao;
                    ],
                ],
            ],
        ];

    }

    //ver e editar perfil na mesma pagina
    public function actionIndex(){
        $perfil = UserProfile::doUtilizador(Yii::$app->user->id);
        $perfil->scenario = UserProfile::SCENARIO_PERFIL;

        if($perfil->load(Yii::$app->request->post()) && $perfil->save()){
            Yii::$app->session->setFlash('success', 'Perfil atualizado com sucesso!');
            //tradução = recarrega a página (assim o F5 não volta a mandar o formulário)
            return $this->refresh();
        }

        return $this->render('index', [
            'perfil' => $perfil,
            'user' => Yii::$app->user->identity,
        ]);
    }
}
?>