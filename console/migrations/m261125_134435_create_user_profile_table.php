<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%user_profile}}`.
 */
class m261125_134435_create_user_profile_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('{{%user_profile}}', [
            'user_id' => $this->integer()->notNull(),
            'nome' => $this->string(255)->notNull(),
            'telefone' => $this->string(20),
            'data_nascimento' => $this->date(),
            'num_utente' => $this->string(9)->unique(), // so utentes
            'num_cedula' => $this->string(20)->unique(), // só médicos
            'id_sala' => $this->integer(), // só médicos
        ], 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB');

        $this->addPrimaryKey(
            'pk-user_profile',
            '{{%user_profile}}',
            'user_id'
        );

        $this->addForeignKey(
            'fk-user_profile-user_id',
            '{{%user_profile}}',
            'user_id',
            '{{%user}}',
            'id',
            'CASCADE',
            'CASCADE'
        );

        $this->addForeignKey(
            'fk-user_profile-id_sala',
            '{{%user_profile}}',
            'id_sala',
            '{{%sala}}',
            'id',
            'SET NULL',
            'CASCADE'
        );
    }

    public function safeDown()
    {
        $this->dropTable('{{%user_profile}}');
    }
}
