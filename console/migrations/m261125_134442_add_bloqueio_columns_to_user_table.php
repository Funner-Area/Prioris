<?php

use yii\db\Migration;

/**
 * Handles adding columns to table `{{%user}}`.
 */
class m261125_134442_add_bloqueio_columns_to_user_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%user}}', 'tentativas_falhadas',
        $this->integer()->notNull()->defaultValue(0));
        $this->addColumn('{{%user}}', 'bloqueado_ate', $this->dateTime());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('{{%user}}', 'bloqueado_ate');
        $this->dropColumn('{{%user}}', 'tentativas_falhadas');
    }
}
