<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "fluxograma".
 *
 * @property int $id
 * @property string $nome
 * @property string $descricao
 * @property int $ativo
 * @property string $data_criacao
 */
class Fluxograma extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'fluxograma';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['ativo'], 'default', 'value' => 1],
            [['nome', 'descricao', 'data_criacao'], 'required'],
            [['ativo'], 'integer'],
            [['data_criacao'], 'safe'],
            [['nome', 'descricao'], 'string', 'max' => 100],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'nome' => 'Nome',
            'descricao' => 'Descricao',
            'ativo' => 'Ativo',
            'data_criacao' => 'Data Criacao',
        ];
    }

}
