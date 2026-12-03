<?php

use yii\db\Migration;

class m261115_193648_rbac extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $auth = Yii::$app->authManager;

        //ROLES
        $utente = $auth->createRole('utente');
        $utente->description = 'Doente registrado no sistema';
        $auth->add($utente);

        $medico = $auth->createRole('medico');
        $medico->description = 'Quem gere o sistema e triagem';
        $auth->add($medico);

        $admin = $auth->createRole('admin');
        $admin->description = 'Quem gere tudo';
        $auth->add($admin);

        //BACK OFFICE
        $acessoBackOffice = $auth->createPermission('acessoBackOffice');
        $acessoBackOffice->description = 'Acessar o back office';
        $auth->add($acessoBackOffice);

        //o médico não entra no backoffice, só no front e na app
        // $auth->addChild($medico, $acessoBackOffice);
        $auth->addChild($admin, $acessoBackOffice);

        //PERFIL
        $updatePerfil = $auth->createPermission('updatePerfil');
        $updatePerfil->description = 'Atualizar perfil';
        $auth->add($updatePerfil);

        //todos editam o proprio perfil
        $auth->addChild($utente, $updatePerfil);
        $auth->addChild($medico, $updatePerfil);
        $auth->addChild($admin, $updatePerfil);

        //PRE-TRIAGEM
        $createPreTriagem = $auth->createPermission('createPreTriagem');
        $viewPreTriagem = $auth->createPermission('viewPreTriagem');
        $deletePreTriagem = $auth->createPermission('deletePreTriagem');
        $updatePreTriagem = $auth->createPermission('updatePreTriagem');
        $updatePreTriagem->description = 'Alterar estado e confirmar/alterar prioridade da triagem';
        $cancelPreTriagem = $auth->createPermission('cancelPreTriagem');
        $cancelPreTriagem->description = 'Cancelar pre-triagem em curso';

        $auth->add($createPreTriagem);
        $auth->add($viewPreTriagem);
        $auth->add($deletePreTriagem);
        $auth->add($updatePreTriagem);
        $auth->add($cancelPreTriagem);

        //utente faz, ve e cancela so a dele
        $auth->addChild($utente, $createPreTriagem);
        $auth->addChild($utente, $viewPreTriagem);
        $auth->addChild($utente, $cancelPreTriagem);

        //medico ve todas e muda o estado e a prioridade
        $auth->addChild($medico, $viewPreTriagem);
        $auth->addChild($medico, $updatePreTriagem);

        //admin ve e deleta
        //as triagens não se apagam e o admin não pode ver dados clínicos
        // $auth->addChild($admin, $deletePreTriagem);
        // $auth->addChild($admin, $viewPreTriagem);

        //PRIORIDADE
        $createPrioridade = $auth->createPermission('createPrioridade');
        $viewPrioridade = $auth->createPermission('viewPrioridade');
        $updatePrioridade = $auth->createPermission('updatePrioridade');
        $deletePrioridade = $auth->createPermission('deletePrioridade');

        $auth->add($createPrioridade);
        $auth->add($viewPrioridade);
        $auth->add($updatePrioridade);
        $auth->add($deletePrioridade);

        //admin cria, ve e desativa
        $auth->addChild($admin, $createPrioridade);
        $auth->addChild($admin, $viewPrioridade);
        $auth->addChild($admin, $deletePrioridade);
        $auth->addChild($admin, $updatePrioridade); //o admin também pode editar as prioridades

        //medico ve e atribui
        $auth->addChild($medico, $viewPrioridade);
        $auth->addChild($medico, $updatePrioridade);

        //utente ve a dele
        $auth->addChild($utente, $viewPrioridade);

        //ATENDIMENTO
        $createAtendimento = $auth->createPermission('createAtendimento');
        $viewAtendimento = $auth->createPermission('viewAtendimento');
        $updateAtendimento = $auth->createPermission('updateAtendimento');

        $auth->add($createAtendimento);
        $auth->add($viewAtendimento);
        $auth->add($updateAtendimento);

        //utente ve os dele no historico
        $auth->addChild($utente, $viewAtendimento);

        //medico faz o atendimento
        $auth->addChild($medico, $updateAtendimento);
        $auth->addChild($medico, $createAtendimento);
        $auth->addChild($medico, $viewAtendimento);

        //admin so ve
        //o admin não vê dados clínicos
        // $auth->addChild($admin, $viewAtendimento);

        //FORMULARIO CLINICO
        $createFormClinico = $auth->createPermission('createFormClinico');
        $updateFormClinico = $auth->createPermission('updateFormClinico');
        $viewFormClinico = $auth->createPermission('viewFormClinico');

        $auth->add($createFormClinico);
        $auth->add($updateFormClinico);
        $auth->add($viewFormClinico);

        //medico faz tudo
        $auth->addChild($medico, $createFormClinico);
        $auth->addChild($medico, $updateFormClinico);
        $auth->addChild($medico, $viewFormClinico);

        //utente e admin so veem
        $auth->addChild($utente, $viewFormClinico);
        //o admin não vê dados clínicos
        // $auth->addChild($admin, $viewFormClinico);

        //NOTIFICACAO
        $viewNotificacao = $auth->createPermission('viewNotificacao');
        $createNotificacao = $auth->createPermission('createNotificacao');
        $updateNotificacao = $auth->createPermission('updateNotificacao');
        $deleteNotificacao = $auth->createPermission('deleteNotificacao');

        $auth->add($viewNotificacao);
        $auth->add($createNotificacao);
        $auth->add($updateNotificacao);
        $auth->add($deleteNotificacao);

        //utente ve as dele
        $auth->addChild($utente, $viewNotificacao);

        //medico cria e ve
        $auth->addChild($medico, $createNotificacao);
        $auth->addChild($medico, $viewNotificacao);

        //admin ve, atualiza e deleta
        $auth->addChild($admin, $viewNotificacao);
        $auth->addChild($admin, $updateNotificacao);
        $auth->addChild($admin, $deleteNotificacao);

        //SALA
        $createSala = $auth->createPermission('createSala');
        $viewSala = $auth->createPermission('viewSala');
        $updateSala = $auth->createPermission('updateSala');
        $associarSala = $auth->createPermission('associarSala');

        $auth->add($createSala);
        $auth->add($viewSala);
        $auth->add($updateSala);
        $auth->add($associarSala);

        //admin gere as salas e associa os medicos
        $auth->addChild($admin, $createSala);
        $auth->addChild($admin, $viewSala);
        $auth->addChild($admin, $updateSala);
        $auth->addChild($admin, $associarSala);

        //medico ve as salas
        $auth->addChild($medico, $viewSala);

        //FLUXOGRAMA
        $createFluxograma = $auth->createPermission('createFluxograma');
        $viewFluxograma = $auth->createPermission('viewFluxograma');
        $updateFluxograma = $auth->createPermission('updateFluxograma');

        $auth->add($createFluxograma);
        $auth->add($viewFluxograma);
        $auth->add($updateFluxograma);

        //so admin
        $auth->addChild($admin, $createFluxograma);
        $auth->addChild($admin, $viewFluxograma);
        $auth->addChild($admin, $updateFluxograma);

        //PERGUNTA
        $createPergunta = $auth->createPermission('createPergunta');
        $viewPergunta = $auth->createPermission('viewPergunta');
        $updatePergunta = $auth->createPermission('updatePergunta');

        $auth->add($createPergunta);
        $auth->add($viewPergunta);
        $auth->add($updatePergunta);

        //so admin
        $auth->addChild($admin, $createPergunta);
        $auth->addChild($admin, $viewPergunta);
        $auth->addChild($admin, $updatePergunta);

        //OPCAO DE RESPOSTA
        $createOpcaoResposta = $auth->createPermission('createOpcaoResposta');
        $viewOpcaoResposta = $auth->createPermission('viewOpcaoResposta');
        $updateOpcaoResposta = $auth->createPermission('updateOpcaoResposta');

        $auth->add($createOpcaoResposta);
        $auth->add($viewOpcaoResposta);
        $auth->add($updateOpcaoResposta);

        //so admin
        $auth->addChild($admin, $createOpcaoResposta);
        $auth->addChild($admin, $viewOpcaoResposta);
        $auth->addChild($admin, $updateOpcaoResposta);

        //RESPOSTA DA TRIAGEM
        $createRespostaTriagem = $auth->createPermission('createRespostaTriagem');
        $viewRespostaTriagem = $auth->createPermission('viewRespostaTriagem');

        $auth->add($createRespostaTriagem);
        $auth->add($viewRespostaTriagem);

        //utente responde e ve as dele
        $auth->addChild($utente, $createRespostaTriagem);
        $auth->addChild($utente, $viewRespostaTriagem);

        //medico ve
        $auth->addChild($medico, $viewRespostaTriagem);

        //UTILIZADOR
        $createUtilizador = $auth->createPermission('createUtilizador');
        $viewUtilizador = $auth->createPermission('viewUtilizador');
        $updateUtilizador = $auth->createPermission('updateUtilizador');
        $atribuirRole = $auth->createPermission('atribuirRole');

        $auth->add($createUtilizador);
        $auth->add($viewUtilizador);
        $auth->add($updateUtilizador);
        $auth->add($atribuirRole);

        //admin cria, edita, desativa e da roles
        $auth->addChild($admin, $createUtilizador);
        $auth->addChild($admin, $viewUtilizador);
        $auth->addChild($admin, $updateUtilizador);
        $auth->addChild($admin, $atribuirRole);

        //medico ve
        $auth->addChild($medico, $viewUtilizador);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m261115_193648_rbac cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m261115_193648_rbac cannot be reverted.\n";

        return false;
    }
    */
}
