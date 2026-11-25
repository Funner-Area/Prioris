<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%sala}}`.
 */
class m261125_134349_create_sala_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%sala}}', [
            'id' => $this->primaryKey(),
            'localizacao' => $this->string(255)->notNull(),
            'ativa' => $this->boolean()->notNull()->defaultValue(true),
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%sala}}');
    }
}
