<?php

use yii\db\Migration;

class m261101_182633_permissao_perfil extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $auth = \Yii::$app->authManager;

        $utente = $auth->getRole('utente');

        $updatePerfil = $auth->createPermission('updatePerfil');
        $updatePerfil->description = 'Atualizar perfil';
        $auth->add($updatePerfil);

        $auth->addChild($utente, $updatePerfil);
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
        echo "m261101_182633_permissao_perfil cannot be reverted.\n";

        return false;
    }
    */
}
