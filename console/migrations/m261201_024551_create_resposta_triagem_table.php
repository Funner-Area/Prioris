<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%resposta_triagem}}`.
 */
class m261201_024551_create_resposta_triagem_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%resposta_triagem}}', [
        'id' => $this->primaryKey(),
        'id_triagem' => $this->integer()->notNull(),
        'id_pergunta' => $this->integer()->notNull(),
        'id_opcao' => $this->integer()->notNull(),
        'data_resposta' => $this->dateTime()->notNull(),
        ], 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB');

        $this->createIndex('idx-resposta_triagem-triagem-pergunta','{{%resposta_triagem}}', ['id_triagem', 'id_pergunta'], true);
        $this->addForeignKey('fk-resposta_triagem-id_triagem','{{%resposta_triagem}}', 'id_triagem', '{{%triagem}}', 'id', 'RESTRICT', 'CASCADE');
        $this->addForeignKey('fk-resposta_triagem-id_pergunta','{{%resposta_triagem}}', 'id_pergunta', '{{%pergunta}}', 'id', 'RESTRICT', 'CASCADE');
        $this->addForeignKey('fk-resposta_triagem-id_opcao','{{%resposta_triagem}}', 'id_opcao', '{{%opcao_resposta}}', 'id', 'RESTRICT', 'CASCADE');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropForeignKey('fk-resposta_triagem-id_opcao', '{{%resposta_triagem}}');
        $this->dropForeignKey('fk-resposta_triagem-id_pergunta', '{{%resposta_triagem}}');
        $this->dropForeignKey('fk-resposta_triagem-id_triagem', '{{%resposta_triagem}}');
        $this->dropTable('{{%resposta_triagem}}');
    }
}
