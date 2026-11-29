<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%pergunta}}`.
 */
class m261125_134418_create_pergunta_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%pergunta}}', [
            'id' => $this->primaryKey(),
            'id_fluxograma' => $this->integer()->notNull(),
            'texto' => $this->text()->notNull(),
            'ordem' => $this->integer()->notNull(),
            'obrigatoria' => $this->boolean()->notNull()->defaultValue(true),
            'ativo' => $this->boolean()->notNull()->defaultValue(true),
        ], 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB');

        $this->addForeignKey('fk-pergunta_id_fluxograma',
            '{{%pergunta}}', 'id_fluxograma',
            '{{%fluxograma}}', 'id',
            'RESTRICT', 'CASCADE'
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropForeignKey('fk-pergunta_id_fluxograma', '{{%pergunta}}');
        $this->dropTable('{{%pergunta}}');
    }
}
