<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "pergunta".
 *
 * @property int $id
 * @property int $id_fluxograma
 * @property string $texto
 * @property int $ordem
 * @property int $obrigatoria
 * @property int $ativo
 */
class Pergunta extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'pergunta';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['ativo'], 'default', 'value' => 1],
            [['id_fluxograma', 'texto', 'ordem'], 'required'],
            [['id_fluxograma', 'ordem', 'obrigatoria', 'ativo'], 'integer'],
            [['texto'], 'string'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'id_fluxograma' => 'Id Fluxograma',
            'texto' => 'Texto',
            'ordem' => 'Ordem',
            'obrigatoria' => 'Obrigatoria',
            'ativo' => 'Ativo',
        ];
    }

}
