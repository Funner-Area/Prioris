<?php

namespace console\controllers;

use common\models\User;
use Yii;
use yii\console\Controller;

class RbacController extends Controller{
    public function actionAssign($role, $username){
        $user = User::findOne(['username' => $username]);

        $auth = Yii::$app->authManager;
        $role = $auth->getRole($role);

        $auth->revokeAll($user->id); //AQUI ELE SERVE PARA TIRAR AS ROLES ANTIGAS PARA DEPOIS O UTILIZADOR FICAR SÓ COM UMA ROLE
        $auth->assign($role, $user->getId());

        echo "deu bom";
    }
}
