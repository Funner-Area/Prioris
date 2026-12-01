<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "resposta_triagem".
 *
 * @property int $id
 * @property int $id_triagem
 * @property int $id_pergunta
 * @property int $id_opcao
 * @property string $data_resposta
 *
 * @property OpcaoResposta $opcao
 * @property Pergunta $pergunta
 * @property Triagem $triagem
 */
class RespostaTriagem extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'resposta_triagem';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_triagem', 'id_pergunta', 'id_opcao', 'data_resposta'], 'required'],
            [['id_triagem', 'id_pergunta', 'id_opcao'], 'integer'],
            [['data_resposta'], 'safe'],
            [['id_triagem', 'id_pergunta'], 'unique', 'targetAttribute' => ['id_triagem', 'id_pergunta']],
            [['id_opcao'], 'exist', 'skipOnError' => true, 'targetClass' => OpcaoResposta::class, 'targetAttribute' => ['id_opcao' => 'id']],
            [['id_pergunta'], 'exist', 'skipOnError' => true, 'targetClass' => Pergunta::class, 'targetAttribute' => ['id_pergunta' => 'id']],
            [['id_triagem'], 'exist', 'skipOnError' => true, 'targetClass' => Triagem::class, 'targetAttribute' => ['id_triagem' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'id_triagem' => 'Id Triagem',
            'id_pergunta' => 'Id Pergunta',
            'id_opcao' => 'Id Opcao',
            'data_resposta' => 'Data Resposta',
        ];
    }

    /**
     * Gets query for [[Opcao]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getOpcao()
    {
        return $this->hasOne(OpcaoResposta::class, ['id' => 'id_opcao']);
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

    /**
     * Gets query for [[Triagem]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTriagem()
    {
        return $this->hasOne(Triagem::class, ['id' => 'id_triagem']);
    }

}
