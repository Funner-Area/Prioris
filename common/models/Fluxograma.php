<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "fluxograma".
 *
 * @property int $id
 * @property string $nome
 * @property string|null $descricao
 * @property int $ativo
 * @property string $data_criacao
 *
 * @property Pergunta[] $perguntas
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
            [['descricao'], 'default', 'value' => null],
            [['ativo'], 'default', 'value' => 1],
            [['data_criacao'], 'default', 'value' => date('Y-m-d H:i:s')],
            [['nome', 'data_criacao'], 'required'],
            [['descricao'], 'string'],
            [['ativo'], 'integer'],
            [['data_criacao'], 'safe'],
            [['nome'], 'string', 'max' => 100],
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

    /**
     * Gets query for [[Perguntas]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPerguntas()
    {
        return $this->hasMany(Pergunta::class, ['id_fluxograma' => 'id']);
    }

}
