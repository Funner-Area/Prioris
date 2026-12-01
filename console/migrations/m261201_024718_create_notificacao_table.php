<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%notificacao}}`.
 */
class m261201_024718_create_notificacao_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%notificacao}}', [
            'id' => $this->primaryKey(),
            'id_utente' => $this->integer()->notNull(),
            'id_triagem' => $this->integer(), // null se nao for sobre uma triagem
            'tipo' => "ENUM('prioridade_alterada','estado_alterado','chamada') NOT NULL",
            'titulo' => $this->string(100)->notNull(),
            'mensagem' => $this->text()->notNull(),
            'data_criacao' => $this->dateTime()->notNull(),
            'data_envio' => $this->dateTime(),
            'data_leitura' => $this->dateTime(), // mull = não lida
        ], 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB');

        $this->addForeignKey('fk-notificacao-id_utente','{{%notificacao}}', 'id_utente', '{{%user}}', 'id', 'RESTRICT', 'CASCADE');
        $this->addForeignKey('fk-notificacao-id_triagem','{{%notificacao}}', 'id_triagem', '{{%triagem}}', 'id', 'SET NULL', 'CASCADE');

    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropForeignKey('fk-notificacao-id_triagem', '{{%notificacao}}');
        $this->dropForeignKey('fk-notificacao-id_utente', '{{%notificacao}}');
        $this->dropTable('{{%notificacao}}');
    }
}
