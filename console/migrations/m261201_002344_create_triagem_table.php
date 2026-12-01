<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%triagem}}`.
 */
class m261201_002344_create_triagem_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%triagem}}', [
            'id' => $this->primaryKey(),
            'id_utente' => $this->integer()->notNull(),
            'id_fluxograma' => $this->integer()->notNull(),
            'id_prioridade_sugerida' => $this->integer(),
            'id_prioridade_confirmada' => $this->integer(),
            'id_medico_confirmacao' => $this->integer(),
            'id_medico_alteracao' => $this->integer(),
            'queixa_principal' => $this->string(255)->notNull(),
            'sintomas' => $this->text(),
            'pontuacao_total' => $this->integer()->notNull()->defaultValue(0),
            'risco_grave' => $this->boolean()->notNull()->defaultValue(false),
            'estado' => "ENUM('em_curso', 'submetida', 'em_espera', 'em_atendimento', 'concluida', 'ausente', 'cancelada') NOT NULL DEFAULT 'em_curso'",
            'justificacao_alteracao' => $this->text(),
            'data_submissao' => $this->dateTime(),
            'data_triagem' => $this->dateTime(),
            'data_alteracao' => $this->dateTime(),
        ], 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB');

        $this->createIndex('idx-triagem-estado', '{{%triagem}}', 'estado');

        $this->addForeignKey('fk-triagem-id_utente', '{{%triagem}}', 'id_utente', '{{%user}}', 'id', 'RESTRICT', 'CASCADE' );
        $this->addForeignKey('fk-triagem-id_medico_confirmacao', '{{%triagem}}', 'id_medico_confirmacao', '{{%user}}', 'id', 'RESTRICT', 'CASCADE');
        $this->addForeignKey('fk-triagem-id_medico_alteracao', '{{%triagem}}', 'id_medico_alteracao', '{{%user}}', 'id', 'RESTRICT', 'CASCADE');

        $this->addForeignKey('fk-triagem-id_prioridade_sugerida', '{{%triagem}}', 'id_prioridade_sugerida', '{{%prioridade}}', 'id', 'RESTRICT', 'CASCADE');
        $this->addForeignKey('fk-triagem-id_prioridade_confirmada', '{{%triagem}}', 'id_prioridade_confirmada', '{{%prioridade}}', 'id', 'RESTRICT', 'CASCADE');

        $this->addForeignKey('fk-triagem-id_fluxograma', '{{%triagem}}', 'id_fluxograma', '{{%fluxograma}}', 'id', 'RESTRICT', 'CASCADE');


    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropForeignKey('fk-triagem-id_fluxograma', '{{%triagem}}');
        $this->dropForeignKey('fk-triagem-id_prioridade_confirmada', '{{%triagem}}');
        $this->dropForeignKey('fk-triagem-id_prioridade_sugerida', '{{%triagem}}');
        $this->dropForeignKey('fk-triagem-id_medico_alteracao', '{{%triagem}}');
        $this->dropForeignKey('fk-triagem-id_medico_confirmacao', '{{%triagem}}');
        $this->dropForeignKey('fk-triagem-id_utente', '{{%triagem}}');
        $this->dropTable('{{%triagem}}');
    }
}
