<?php

use yii\db\Migration;

class m261101_181559_create_roles extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $auth = \Yii::$app->authManager;

        //UTENTE
        $utente = $auth->createRole('utente');
        $utente->description = 'Doente registrado no sistema';
        $auth->add($utente);

        //MEDICO
        $medico = $auth->createRole('medico');
        $medico->description = 'Quem gere o sistema e triagem';
        $auth->add($medico);

        //ADMIN
        $admin = $auth->createRole('admin');
        $admin->description = 'Quem gere tudo';
        $auth->add($admin);

        $acessoBackOffice = $auth->createPermission('acessoBackOffice');
        $acessoBackOffice->description = 'Acessoa o back office';
        $auth->add($acessoBackOffice);

        $auth->addChild($medico, $acessoBackOffice);
        $auth->addChild($admin, $acessoBackOffice);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $auth = \Yii::$app->authManager;
        $auth->removeAll();
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m261101_181559_create_roles cannot be reverted.\n";

        return false;
    }
    */
}
