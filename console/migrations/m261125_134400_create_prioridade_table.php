<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%prioridade}}`.
 */
class m261125_134400_create_prioridade_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%prioridade}}', [
            'id' => $this->primaryKey(),
            'nome' => $this->string(255)->notNull(),
            'cor' => $this->string(7)->notNull(),
            'nivel' => $this->integer()->notNull()->unique(),
            'pontuacao_min' => $this->integer()->notNull(),
            'pontuacao_max' => $this->integer()->notNull(),
            'tempo_alvo_min' => $this->integer()->notNull(),
            'descricao' => $this->string(255),
            'ativa' => $this->boolean()->notNull()->defaultValue(true),
        ], 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%prioridade}}');
    }
}
