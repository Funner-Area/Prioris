<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "exame".
 *
 * @property int $id
 * @property int $id_formulario
 * @property string $tipo_exame
 * @property string|null $resultado_exame
 *
 * @property FormularioClinico $formulario
 */
class Exame extends \yii\db\ActiveRecord
{

    /**
     * ENUM field values
     */
    const TIPO_EXAME_ANALISES_SANGUE = 'analises_sangue';
    const TIPO_EXAME_RAIO_X = 'raio_x';
    const TIPO_EXAME_ECG = 'ecg';
    const TIPO_EXAME_TAC = 'tac';
    const TIPO_EXAME_ECOGRAFIA = 'ecografia';
    const TIPO_EXAME_OUTRO = 'outro';

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'exame';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['resultado_exame'], 'default', 'value' => null],
            [['id_formulario', 'tipo_exame'], 'required'],
            [['id_formulario'], 'integer'],
            [['tipo_exame', 'resultado_exame'], 'string'],
            ['tipo_exame', 'in', 'range' => array_keys(self::optsTipoExame())],
            [['id_formulario'], 'exist', 'skipOnError' => true, 'targetClass' => FormularioClinico::class, 'targetAttribute' => ['id_formulario' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'id_formulario' => 'Id Formulario',
            'tipo_exame' => 'Tipo Exame',
            'resultado_exame' => 'Resultado Exame',
        ];
    }

    /**
     * Gets query for [[Formulario]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getFormulario()
    {
        return $this->hasOne(FormularioClinico::class, ['id' => 'id_formulario']);
    }


    /**
     * column tipo_exame ENUM value labels
     * @return string[]
     */
    public static function optsTipoExame()
    {
        return [
            self::TIPO_EXAME_ANALISES_SANGUE => 'analises_sangue',
            self::TIPO_EXAME_RAIO_X => 'raio_x',
            self::TIPO_EXAME_ECG => 'ecg',
            self::TIPO_EXAME_TAC => 'tac',
            self::TIPO_EXAME_ECOGRAFIA => 'ecografia',
            self::TIPO_EXAME_OUTRO => 'outro',
        ];
    }

    /**
     * @return string
     */
    public function displayTipoExame()
    {
        return self::optsTipoExame()[$this->tipo_exame];
    }

    /**
     * @return bool
     */
    public function isTipoExameAnalisessangue()
    {
        return $this->tipo_exame === self::TIPO_EXAME_ANALISES_SANGUE;
    }

    public function setTipoExameToAnalisessangue()
    {
        $this->tipo_exame = self::TIPO_EXAME_ANALISES_SANGUE;
    }

    /**
     * @return bool
     */
    public function isTipoExameRaiox()
    {
        return $this->tipo_exame === self::TIPO_EXAME_RAIO_X;
    }

    public function setTipoExameToRaiox()
    {
        $this->tipo_exame = self::TIPO_EXAME_RAIO_X;
    }

    /**
     * @return bool
     */
    public function isTipoExameEcg()
    {
        return $this->tipo_exame === self::TIPO_EXAME_ECG;
    }

    public function setTipoExameToEcg()
    {
        $this->tipo_exame = self::TIPO_EXAME_ECG;
    }

    /**
     * @return bool
     */
    public function isTipoExameTac()
    {
        return $this->tipo_exame === self::TIPO_EXAME_TAC;
    }

    public function setTipoExameToTac()
    {
        $this->tipo_exame = self::TIPO_EXAME_TAC;
    }

    /**
     * @return bool
     */
    public function isTipoExameEcografia()
    {
        return $this->tipo_exame === self::TIPO_EXAME_ECOGRAFIA;
    }

    public function setTipoExameToEcografia()
    {
        $this->tipo_exame = self::TIPO_EXAME_ECOGRAFIA;
    }

    /**
     * @return bool
     */
    public function isTipoExameOutro()
    {
        return $this->tipo_exame === self::TIPO_EXAME_OUTRO;
    }

    public function setTipoExameToOutro()
    {
        $this->tipo_exame = self::TIPO_EXAME_OUTRO;
    }

    public static function tipos(){
        return [
            'analises_sangue' => 'Análises ao sangue',
            'raio_x' => 'Raio x',
            'ecg' => 'Ecg',
            'tac' => 'Tac',
            'ecografia' => 'Ecografia',
            'outro' => 'Outro',
        ];
    }

    public function nomeTipo(){
        return self::tipos()[$this->tipo_exame];
    }

    /*
     * aqui o exame tem resultado se o texto não estiver vazio, basicamente null ou só espaços contam como "ainda a espera"
     */

    public function temResultado(){
        //ainda não foi escrito nada (é assim que fica quando o exame é pedido)
        if($this->resultado_exame === null){
            return false;
        }

        //tradução = se tirando os espaços o texto ficar vazio, também conta como sem resultado
        if(trim($this->resultado_exame) === ''){
            return false;
        }

        //passou os dois testes: tem resultado
        return true;
    }

    public function registarResultado($texto){
        if(trim((string) $texto) === ''){
            $this->addError('resultado_exame', 'Escreva o resultado do exame.');
            return false;
        }
        $this->resultado_exame = $texto;
        return $this->save(false);
    }
}
