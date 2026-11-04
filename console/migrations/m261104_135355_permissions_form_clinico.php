<?php

use yii\db\Migration;

class m261104_135355_permissions_form_clinico extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $auth = Yii::$app->authManager;

        //CRIACAO PERMISSOES
        $createFormClinico = $auth->createPermission('createFormClinico');
        $updateFormClinico = $auth->createPermission('updateFormClinico');
        $viewFormClinico = $auth->createPermission('viewFormClinico');

        //ADICIONANDO PERMISSOES
        $auth->add($createFormClinico);
        $auth->add($updateFormClinico);
        $auth->add($viewFormClinico);

        //IMPLEMENTAÇÃO DAS ROLES
        $utente = $auth->getRole('utente');
        $medico = $auth->getRole('medico');
        $admin = $auth->getRole('admin');

        //MEDICO FAZ TUDO EM RELAÇÃO AO FORMULARIO CLINICO
        $auth->addChild($medico, $createFormClinico);
        $auth->addChild($medico, $updateFormClinico);
        $auth->addChild($medico, $viewFormClinico);

        //O UTENTE VISUALIZA O FORMULARIO CLINICO
        $auth->addChild($utente, $viewFormClinico);

        //O ADMIN VISUALIZA O FORMULARIO CLINICO
        $auth->addChild($admin, $viewFormClinico);
    }


    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m261104_135355_permissions_form_clinico cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m261104_135355_permissions_form_clinico cannot be reverted.\n";

        return false;
    }
    */
}
