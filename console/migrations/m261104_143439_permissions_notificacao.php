<?php

use yii\db\Migration;

class m261104_143439_permissions_notificacao extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $auth = Yii::$app->authManager;

        //CRIANDO PERMISSOES
        $viewNotificacao = $auth->createPermission('viewNotificacao');
        $createNotificacao = $auth->createPermission('createNotificacao');
        $updateNotificacao = $auth->createPermission('updateNotificacao');
        $deleteNotificacao = $auth->createPermission('deleteNotificacao');

        //IMPLEMENTANDO PERMISSOES
        $auth->add($viewNotificacao);
        $auth->add($createNotificacao);
        $auth->add($updateNotificacao);
        $auth->add($deleteNotificacao);

        //IMPLEMENTANDO ROLES
        $utente = $auth->getRole('utente');
        $medico = $auth->getRole('medico');
        $admin = $auth->getRole('admin');

        //O UTENTE VE APENAS SUAS NOTIFICACOES
        $auth->addChild($utente, $viewNotificacao);

        //O MEDICO CRIA A NOTIFICAÇÃO PARA O UTENTE
        $auth->addChild($medico, $createNotificacao);

        //O ADMINISTRADOR PODE ATUALIZAR OU DELETAR AS NOTIFICACOES
        $auth->addChild($admin, $updateNotificacao);
        $auth->addChild($admin, $deleteNotificacao);

    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m261104_143439_permissions_notificacao cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m261104_143439_permissions_notificacao cannot be reverted.\n";

        return false;
    }
    */
}
