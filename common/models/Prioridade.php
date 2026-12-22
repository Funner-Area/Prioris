<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "prioridade".
 *
 * @property int $id
 * @property string $nome
 * @property string $cor
 * @property int $nivel
 * @property int $pontuacao_min
 * @property int $pontuacao_max
 * @property int $tempo_alvo_min
 * @property string|null $descricao
 * @property int $ativa
 */
class Prioridade extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'prioridade';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['descricao'], 'default', 'value' => null],
            [['ativa'], 'default', 'value' => 1],
            [['nome', 'cor', 'nivel', 'pontuacao_min', 'pontuacao_max', 'tempo_alvo_min'], 'required'],
            [['nivel', 'pontuacao_min', 'pontuacao_max', 'tempo_alvo_min', 'ativa'], 'integer'],
            [['nome', 'descricao'], 'string', 'max' => 255],
            [['cor'], 'string', 'max' => 7],
            [['nivel'], 'unique'],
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
            'cor' => 'Cor',
            'nivel' => 'Nivel',
            'pontuacao_min' => 'Pontuacao Min',
            'pontuacao_max' => 'Pontuacao Max',
            'tempo_alvo_min' => 'Tempo Alvo Min',
            'descricao' => 'Descricao',
            'ativa' => 'Ativa',
        ];
    }

    /* aqui são as prioridades ativas, da mais urgente para a menos urgente,
       basicamente as desativadas pelo admin não aparecem */
    public static function ativas(){
        return Prioridade::find()->where(['ativa' => 1])->orderBy('nivel')->all();
    }

}
