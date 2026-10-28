<?php

use yii\db\Migration;

class m261028_145928_init_rbac extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        //Pega o usuário autenticado
        $auth = \Yii::$app->authManager;

        //Criar a permissão
        $createUser = $auth->createPermission('createUser');
        $auth->add($createUser);

        //Associa a role para a permissão
        $utente = $auth->createRole('utente');
        $auth->add($utente);
        $auth->addChild($utente, $createUser);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m261028_145928_init_rbac cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m261028_145928_init_rbac cannot be reverted.\n";

        return false;
    }
    */
}
