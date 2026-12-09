<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%atendimento}}`.
 */
class m261209_134759_create_atendimento_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%atendimento}}', [
            'id' => $this->primaryKey(),
            'id_triagem' => $this->integer()->notNull()->unique(), //cada triagem só tem um atenidmento
            'id_medico' => $this->integer()->notNull(),
            'id_sala' => $this->integer()->notNull(),
            'decisao' => "ENUM('alta','internamento','transferencia','observacao') NULL", //null até o medico concluir
            'data_hora_chamada' => $this->dateTime()->notNull(),
            'data_hora_inicio' => $this->dateTime(), //null = chamado mas n entrou
            'data_hora_fim' => $this->dateTime(), //null = ainda não acabou
        ], 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB');

        $this->addForeignKey('fk-atendimento-id_triagem', '{{%atendimento}}', 'id_triagem','{{%triagem}}', 'id', 'RESTRICT', 'CASCADE');
        $this->addForeignKey('fk-atendimento-id_medico', '{{%atendimento}}', 'id_medico', '{{%user}}','id', 'RESTRICT', 'CASCADE');
        $this->addForeignKey('fk-atendimento-id_sala', '{{%atendimento}}', 'id_sala', '{{%sala}}', 'id','RESTRICT', 'CASCADE');
    }


    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropForeignKey('fk-atendimento-id_sala', '{{%atendimento}}');
        $this->dropForeignKey('fk-atendimento-id_medico', '{{%atendimento}}');
        $this->dropForeignKey('fk-atendimento-id_triagem', '{{%atendimento}}');
        $this->dropTable('{{%atendimento}}');
    }

}
