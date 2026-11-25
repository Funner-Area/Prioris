<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%fluxograma}}`.
 */
class m261125_134411_create_fluxograma_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%fluxograma}}', [
            'id' => $this->primaryKey(),
            'nome' => $this->string(100)->notNull(),
            'descricao' => $this->string(100)->notNull(),
            'ativo' => $this->boolean()->notNull()->defaultValue(true),
            'data_criacao' => $this->dateTime()->notNull(),
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%fluxograma}}');
    }
}
