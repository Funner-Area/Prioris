<?php

use yii\db\Migration;

class m261104_134254_permissions_atentimento extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $auth = Yii::$app->authManager;


        //CRIANDO PERMISSOES
        $createAtendimento = $auth->createPermission('$createAtendimento');
        $viewAtendimento = $auth->createPermission('$viewAtendimento');
        $updateAtendimento = $auth->createPermission('$updateAtendimento');

        //ADICIONANDO PERMISSOES
        $auth->add($createAtendimento);
        $auth->add($viewAtendimento);
        $auth->add($updateAtendimento);

        //ADICIONANDO ROLES
        $utente = $auth->getRole('utente');
        $medico = $auth->getRole('medico');
        $admin = $auth->getRole('admin');

        //O UTENTE VE APENAS SEUS ATENDIMENTOS (FICARÁ PRESENTE NO HISTORICO
        $auth->addChild($utente, $viewAtendimento);

        //AQUI O MEDICO REALIZA O ATENDIMENTO
        $auth->addChild($medico, $updateAtendimento);
        $auth->addChild($medico, $createAtendimento);
        $auth->addChild($medico, $viewAtendimento);

        //AQUI O ADMIN VE O ATENDIMENTO
        $auth->addChild($admin, $viewAtendimento);

    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $auth = Yii::$app->authManager;
        $auth->removeAll();
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m261104_134254_permissions_atentimento cannot be reverted.\n";

        return false;
    }
    */
}
