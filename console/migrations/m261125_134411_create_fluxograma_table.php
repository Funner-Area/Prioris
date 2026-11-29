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
            'descricao' => $this->text(),
            'ativo' => $this->boolean()->notNull()->defaultValue(true),
            'data_criacao' => $this->dateTime()->notNull(),
        ], 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%fluxograma}}');
    }
}
