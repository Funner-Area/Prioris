<?php
namespace frontend\controllers;

use Yii;
use yii\web\Controller;
use yii\filters\AccessControl;
use yii\data\ActiveDataProvider;
use common\models\Notificacao;

class NotificacaoController extends Controller{
    public function behaviors(){
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => ['viewNotificacao'],
                    ],
                ],
            ],
        ];
    }

    public function actionIndex(){
        $idUtente = Yii::$app->user->identity->id;
        /* aqui primeiro buscamos as notificações e só depois marcamos como lidas, basicamente assim nesta visita ainda aparecem como "nova" e na próxima já não */

        $dataProvider = new ActiveDataProvider([
            'query' => Notificacao::doUtente($idUtente),
            'pagination' => ['pageSize' => 20],
        ]);

        $notificacoes = $dataProvider->getModels();

        Notificacao::marcarTodasLidas($idUtente);
        return $this->render('index', [
            'dataProvider' => $dataProvider,
            'notificacoes' => $notificacoes,
        ]);
    }
}
?>