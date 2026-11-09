<?php

use yii\db\Migration;

class m261104_132500_prioridade_atribuida_sugerida extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $auth = \Yii::$app->authManager;

        //CRIANDO PERMISSOES
        $createPrioridade = $auth->createPermission('createPrioridade');
        $viewPrioridade = $auth->createPermission('viewPrioridade');
        $desativarPrioridade = $auth->createPermission('deletePrioridade');
        $updatePrioridade = $auth->createPermission('updatePrioridade');

        //ADICIONANDO PERMISSOES
        $auth->add($createPrioridade);
        $auth->add($viewPrioridade);
        $auth->add($updatePrioridade);
        $auth->add($desativarPrioridade);

        //PEGANDO AS ROLES
        $utente = $auth->getRole('utente');
        $medico = $auth->getRole('medico');
        $admin = $auth->getRole('admin');

        //ADMIN PODE CRIAR OU DESATIVAR A PRIORIDADE
        $auth->addChild($admin, $createPrioridade);
        $auth->addChild($admin, $desativarPrioridade);

        //CASO O MÉDICO DESEJAR A ATRIBUIR
        $auth->addChild($medico, $updatePrioridade);

        //APENAS O SEU
        $auth->addChild($utente, $viewPrioridade);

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
        echo "m261104_132500_prioridade_atribuida_sugerida cannot be reverted.\n";

        return false;
    }
    */
}
