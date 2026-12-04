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
 *
 * @property Fluxograma $fluxograma
 * @property OpcaoResposta[] $opcaoRespostas
 * @property OpcaoResposta[] $opcaoRespostas0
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
            [['id_fluxograma'], 'exist', 'skipOnError' => true, 'targetClass' => Fluxograma::class, 'targetAttribute' => ['id_fluxograma' => 'id']],

            [['ordem'], 'unique', 'targetAttribute' => ['id_fluxograma', 'ordem'], 'message' => 'Ja existe uma pergunta com esta ordem neste fluxograma.'],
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

    /**
     * Gets query for [[Fluxograma]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getFluxograma()
    {
        return $this->hasOne(Fluxograma::class, ['id' => 'id_fluxograma']);
    }

    /**
     * Gets query for [[OpcaoRespostas]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getOpcaoRespostas()
    {
        return $this->hasMany(OpcaoResposta::class, ['id_pergunta' => 'id']);
    }

    /**
     * Gets query for [[OpcaoRespostas0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getOpcaoRespostas0()
    {
        return $this->hasMany(OpcaoResposta::class, ['id_pergunta_seguinte' => 'id']);
    }

}
