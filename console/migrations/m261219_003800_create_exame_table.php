<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%exame}}`.
 */
class m261219_003800_create_exame_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%exame}}', [
            'id' => $this->primaryKey(),
            'id_formulario' => $this->integer()->notNull(), //um formulário pode ter vários exames
            'tipo_exame' => "ENUM('analises_sangue','raio_x','ecg','tac','ecografia','outro') NOT NULL",
            'resultado_exame' => $this->text(), //null = pedido mas ainda sem resultado
        ], 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB');

        $this->addForeignKey('fk-exame-id_formulario', '{{%exame}}', 'id_formulario','{{%formulario_clinico}}', 'id', 'RESTRICT', 'CASCADE');

    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropForeignKey('fk-exame-id_formulario', '{{%exame}}');
        $this->dropTable('{{%exame}}');
    }
}
