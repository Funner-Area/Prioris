<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "sala".
 *
 * @property int $id
 * @property string $localizacao
 * @property int $ativa
 */
class Sala extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'sala';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['ativa'], 'default', 'value' => 1],
            [['localizacao'], 'required'],
            [['ativa'], 'integer'],
            [['localizacao'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'localizacao' => 'Localizacao',
            'ativa' => 'Ativa',
        ];
    }

}
