<?php

namespace common\models;

use Codeception\Example;
use Yii;
use common\models\Exame;

/**
 * This is the model class for table "formulario_clinico".
 *
 * @property int $id
 * @property int $id_atendimento
 * @property string|null $tensao_arterial
 * @property int|null $frequencia_cardiaca
 * @property int|null $frequencia_respiratoria
 * @property float|null $temperatura
 * @property int|null $saturacao_oxigenio
 * @property string|null $diagnostico
 * @property string|null $observacao
 * @property string $data_preenchimento
 *
 * @property Atendimento $atendimento
 * @property Exame[] $exames
 */
class FormularioClinico extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'formulario_clinico';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['tensao_arterial', 'frequencia_cardiaca', 'frequencia_respiratoria', 'temperatura', 'saturacao_oxigenio', 'diagnostico', 'observacao'], 'default', 'value' => null],
            [['id_atendimento', 'data_preenchimento'], 'required'],
            [['id_atendimento', 'frequencia_cardiaca', 'frequencia_respiratoria', 'saturacao_oxigenio'], 'integer'],
            [['temperatura'], 'number'],
            [['diagnostico', 'observacao'], 'string'],
            [['data_preenchimento'], 'safe'],
            [['tensao_arterial'], 'string', 'max' => 10],
            [['id_atendimento'], 'unique'],
            [['id_atendimento'], 'exist', 'skipOnError' => true, 'targetClass' => Atendimento::class, 'targetAttribute' => ['id_atendimento' => 'id']],
            ['tensao_arterial', 'match', 'pattern' => '/^[0-9]{2,3}\/[0-9]{2,3}$/', 'message' => 'Escreva no formato 120/80.'],
            ['frequencia_cardiaca', 'integer', 'min' => 20, 'max' => 250],
            ['frequencia_respiratoria', 'integer', 'min' => 5, 'max' => 60],
            ['temperatura', 'number', 'min' => 30, 'max' => 45],
            ['saturacao_oxigenio', 'integer', 'min' => 50, 'max' => 100],
            ['diagnostico', 'required', 'message' => 'O diagnóstico é obrigatório.'],

        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'id_atendimento' => 'Atendimento',
            'tensao_arterial' => 'Tensão arterial (mmHg)',
            'frequencia_cardiaca' => 'Freq. cardíaca (bpm)',
            'frequencia_respiratoria' => 'Freq. respiratória (rpm)',
            'temperatura' => 'Temperatura (°C)',
            'saturacao_oxigenio' => 'Saturação de oxigénio (%)',
            'diagnostico' => 'Diagnóstico',
            'observacao' => 'Observações',
            'data_preenchimento' => 'Preenchido em',
        ];
    }

    /**
     * Gets query for [[Atendimento]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAtendimento()
    {
        return $this->hasOne(Atendimento::class, ['id' => 'id_atendimento']);
    }

    /**
     * Gets query for [[Exames]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getExames()
    {
        return $this->hasMany(Exame::class, ['id_formulario' => 'id']);
    }

    /*
    guarda o que o médico escreveu no formulário.
    basicamente faz o load do POST, mas antes guarda o id_atendimento: se alguém mandar outro id pelo F12,
    voltamos a pôr o certo (assim ninguém consegue escrever no formulário de outro atendimento)
    */

    public function guardar($dados){
        $idAtendimento = $this->id_atendimento; //guardamos o id antes do load

        if(!$this->load($dados)){
            return false; //nao veio nada no form
        }

        $this->id_atendimento = $idAtendimento;
        $this->data_preenchimento = date('Y-m-d H:i:s');

        //tradução = o save() valida as rules (formato da tensão, mínimos e máximos...) e só grava se estiver tudo bem

        return $this->save();
    }

    //tradução = cria um exame novo (sem resultado) para este formulário
    public function pedirExame($tipo){
        if(!array_key_exists($tipo, Exame::tipos())){
            $this->addError('id', 'Escolha um tipo de exame.');
            return false;
        }

        $exame = new Exame();
        $exame->id_formulario = $this->id;
        $exame->tipo_exame = $tipo;
        return $exame->save();
    }
}
