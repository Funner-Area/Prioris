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
 *
 * @property Pergunta $pergunta
 * @property Pergunta $perguntaSeguinte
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
            [['id_pergunta'], 'exist', 'skipOnError' => true, 'targetClass' => Pergunta::class, 'targetAttribute' => ['id_pergunta' => 'id']],
            [['id_pergunta_seguinte'], 'exist', 'skipOnError' => true, 'targetClass' => Pergunta::class, 'targetAttribute' => ['id_pergunta_seguinte' => 'id']],
            ['id_pergunta_seguinte', 'validarSeguinte'],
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

    /**
     * Gets query for [[Pergunta]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPergunta()
    {
        return $this->hasOne(Pergunta::class, ['id' => 'id_pergunta']);
    }

    public function validarSeguinte($attribute){
        $atual = Pergunta::findOne($this->id_pergunta);
        $seguinte = Pergunta::findOne($this->id_pergunta_seguinte);

        if(!$seguinte || $seguinte->id_fluxograma != $atual->id_fluxograma || $seguinte->ordem <=$atual->ordem){
            $this->addError($attribute, "a pergunta seguinte tem de ser do mesmo fluxograma e vir depois desta");
        }
    }

    /**
     * Gets query for [[PerguntaSeguinte]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPerguntaSeguinte()
    {
        return $this->hasOne(Pergunta::class, ['id' => 'id_pergunta_seguinte']);
    }

}
