<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%formulario_clinico}}`.
 */
class m261219_003748_create_formulario_clinico_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%formulario_clinico}}', [
            'id' => $this->primaryKey(),
            'id_atendimento' => $this->integer()->notNull()->unique(), //cada atendimento só tem um formulário
            'tensao_arterial' => $this->string(10),
            'frequencia_cardiaca' => $this->integer(),
            'frequencia_respiratoria' => $this->integer(),
            'temperatura' => $this->decimal(4, 1), //ex 37.4 (4 algarismos no total, 1 dps da virgula)
            'saturacao_oxigenio' => $this->integer(), // em %
            'diagnostico' => $this->text(),
            'observacao' => $this->text(),
            'data_preenchimento' => $this->dateTime()->notNull(),
        ], 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB');

        $this->addForeignKey('fk-formulario_clinico-id_atendimento', '{{%formulario_clinico}}', 'id_atendimento', '{{%atendimento}}', 'id', 'RESTRICT', 'CASCADE');

    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropForeignKey('fk-formulario_clinico-id_atendimento', '{{%formulario_clinico}}');
        $this->dropTable('{{%formulario_clinico}}');
    }
}
