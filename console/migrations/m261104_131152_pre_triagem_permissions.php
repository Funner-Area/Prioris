<?php

use yii\db\Migration;

class m261104_131152_pre_triagem_permissions extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $auth = \Yii::$app->authManager;


        //PERM Pré-triagens
        $createPreTriagem = $auth->getPermission('createPreTriagem');
        $viewPreTriagem = $auth->getPermission('viewPreTriagem');
        $deletePreTriagem = $auth->getPermission('deletePreTriagem');

        //ADD Perm
        $auth->add($createPreTriagem);
        $auth->add($viewPreTriagem);
        $auth->add($deletePreTriagem);

        //ATR PERM
        $utente = $auth->getRole('utente');
        $medico = $auth->getRole('medico');
        $admin = $auth->getRole('admin');

        //UTENTE VE E FAZ E VE APENAS A SUA PRE-TRIAGEM
        $auth->addChild($utente, $createPreTriagem);
        $auth->addChild($utente, $viewPreTriagem);

        //O MEDICO VE TODAS PRE-TRIAGENS
        $auth->addChild($medico, $viewPreTriagem);

        //O ADMIN APENAS VE (TODOS) E DELETA
        $auth->addChild($admin, $deletePreTriagem);
        $auth->addChild($admin, $viewPreTriagem);

    }


    public function safeDown()
    {
        $auth = Yii::$app->authManager;
        $auth->removeAll();
    }
}
