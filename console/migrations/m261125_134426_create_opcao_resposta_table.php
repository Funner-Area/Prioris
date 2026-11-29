<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%opcao_resposta}}`.
 */
class m261125_134426_create_opcao_resposta_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%opcao_resposta}}', [
            'id' => $this->primaryKey(),
            'id_pergunta' => $this->integer()->notNull(),
            'texto' => $this->string(255)->notNull(),
            'pontuacao' => $this->integer()->notNull()->defaultValue(0),
            'alerta_grave' => $this->boolean()->notNull()->defaultValue(false),
            'id_pergunta_seguinte' => $this->integer(), // pode ser NULL
            'ativa' => $this->boolean()->notNull()->defaultValue(true),
        ], 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB');

        //a pergunta a que esta opcao pertence
        $this->addForeignKey('fk-opcao_resposta-id_pergunta',
            '{{%opcao_resposta}}', 'id_pergunta',
            '{{%pergunta}}', 'id',
            'RESTRICT', 'CASCADE');

        // a pergunta para onde salta (se a apagarem, fica NULL)
        $this->addForeignKey('fk-opcao_resposta-id_pergunta_seguinte',
            '{{%opcao_resposta}}', 'id_pergunta_seguinte',
            '{{%pergunta}}', 'id',
            'SET NULL', 'CASCADE');

    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropForeignKey('fk-opcao_resposta-id_pergunta_seguinte', '{{%opcao_resposta}}');
        $this->dropForeignKey('fk-opcao_resposta-id_pergunta', '{{%opcao_resposta}}');
        $this->dropTable('{{%opcao_resposta}}');
    }
}
