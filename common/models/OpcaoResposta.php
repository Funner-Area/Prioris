<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "opcao_resposta".
 *
 * @property int $id
 * @property int $id_pergunta
 * @property string $texto
 * @property int $pontuacao
 * @property int $alerta_grave
 * @property int|null $id_pergunta_seguinte
 * @property int $ativa
 */
class OpcaoResposta extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'opcao_resposta';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_pergunta_seguinte'], 'default', 'value' => null],
            [['alerta_grave'], 'default', 'value' => 0],
            [['ativa'], 'default', 'value' => 1],
            [['id_pergunta', 'texto'], 'required'],
            [['id_pergunta', 'pontuacao', 'alerta_grave', 'id_pergunta_seguinte', 'ativa'], 'integer'],
            [['texto'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'id_pergunta' => 'Id Pergunta',
            'texto' => 'Texto',
            'pontuacao' => 'Pontuacao',
            'alerta_grave' => 'Alerta Grave',
            'id_pergunta_seguinte' => 'Id Pergunta Seguinte',
            'ativa' => 'Ativa',
        ];
    }

}
