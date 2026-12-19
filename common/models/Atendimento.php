<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "atendimento".
 *
 * @property int $id
 * @property int $id_triagem
 * @property int $id_medico
 * @property int $id_sala
 * @property string|null $decisao
 * @property string $data_hora_chamada
 * @property string|null $data_hora_inicio
 * @property string|null $data_hora_fim
 *
 * @property User $medico
 * @property Sala $sala
 * @property Triagem $triagem
 */
class Atendimento extends \yii\db\ActiveRecord
{

    /**
     * ENUM field values
     */
    const DECISAO_ALTA = 'alta';
    const DECISAO_INTERNAMENTO = 'internamento';
    const DECISAO_TRANSFERENCIA = 'transferencia';
    const DECISAO_OBSERVACAO = 'observacao';

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'atendimento';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['decisao', 'data_hora_inicio', 'data_hora_fim'], 'default', 'value' => null],
            [['id_triagem', 'id_medico', 'id_sala', 'data_hora_chamada'], 'required'],
            [['id_triagem', 'id_medico', 'id_sala'], 'integer'],
            [['decisao'], 'string'],
            [['data_hora_chamada', 'data_hora_inicio', 'data_hora_fim'], 'safe'],
            ['decisao', 'in', 'range' => array_keys(self::optsDecisao())],
            [['id_triagem'], 'unique'],
            [['id_medico'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['id_medico' => 'id']],
            [['id_sala'], 'exist', 'skipOnError' => true, 'targetClass' => Sala::class, 'targetAttribute' => ['id_sala' => 'id']],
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
            'id_medico' => 'Id Medico',
            'id_sala' => 'Id Sala',
            'decisao' => 'Decisao',
            'data_hora_chamada' => 'Data Hora Chamada',
            'data_hora_inicio' => 'Data Hora Inicio',
            'data_hora_fim' => 'Data Hora Fim',
        ];
    }

    /**
     * Gets query for [[Medico]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getMedico()
    {
        return $this->hasOne(User::class, ['id' => 'id_medico']);
    }

    /**
     * Gets query for [[Sala]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getSala()
    {
        return $this->hasOne(Sala::class, ['id' => 'id_sala']);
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


    /**
     * column decisao ENUM value labels
     * @return string[]
     */
    public static function optsDecisao()
    {
        return [
            self::DECISAO_ALTA => 'Alta',
            self::DECISAO_INTERNAMENTO => 'Internamento',
            self::DECISAO_OBSERVACAO => 'Em observação',
            self::DECISAO_TRANSFERENCIA => 'Transferencia',
        ];
    }

    /**
     * @return string
     */
    public function displayDecisao()
    {
        return self::optsDecisao()[$this->decisao];
    }

    /**
     * @return bool
     */
    public function isDecisaoAlta()
    {
        return $this->decisao === self::DECISAO_ALTA;
    }

    public function setDecisaoToAlta()
    {
        $this->decisao = self::DECISAO_ALTA;
    }

    /**
     * @return bool
     */
    public function isDecisaoInternamento()
    {
        return $this->decisao === self::DECISAO_INTERNAMENTO;
    }

    public function setDecisaoToInternamento()
    {
        $this->decisao = self::DECISAO_INTERNAMENTO;
    }

    /**
     * @return bool
     */
    public function isDecisaoTransferencia()
    {
        return $this->decisao === self::DECISAO_TRANSFERENCIA;
    }

    public function setDecisaoToTransferencia()
    {
        $this->decisao = self::DECISAO_TRANSFERENCIA;
    }

    /**
     * @return bool
     */
    public function isDecisaoObservacao()
    {
        return $this->decisao === self::DECISAO_OBSERVACAO;
    }

    public function setDecisaoToObservacao()
    {
        $this->decisao = self::DECISAO_OBSERVACAO;
    }

    public static function decisoes(){
        return [
            self::DECISAO_ALTA => 'Alta',
            self::DECISAO_INTERNAMENTO => 'Internamento',
            self::DECISAO_OBSERVACAO => 'Em observação',
            self::DECISAO_TRANSFERENCIA => 'Transferência',
        ];
    }

    public function nomeDecisao(){
        if($this->decisao === null){
            return '-';
        }

        return self::decisoes()[$this->decisao];
    }
    /*
     * relacao feita a mao (o atendimento foi gerado antes da tabela formulario_clinico existir,
     * se o gerasse outra vez no gii perdia as funcoes que fiz aqui
     */

    public function getFormularioClinico(){
        return $this->hasOne(FormularioClinico::class, ['id_atendimento' => 'id']);
    }

    //traducao = a consulta está a decorrer: ja começou e ainda n acabou
    /*
     * aqui é a regra que decide quando o médico pode mexer nos dados clínicos,
     * basicamente antes de iniciar o utente ainda não chegou e depois de concluir já não se altera nada
     */

    public function isEmCurso(){
        //ainda não começou (o utente ainda não chegou à sala)
        if($this->data_hora_inicio === null){
            return false;
        }

        //já acabou (o atendimento foi concluído)
        if($this->data_hora_fim !== null){
            return false;
        }

        //já começou e ainda não acabou: está a decorrer
        return true;
    }

    /*
     * aqui devolve o formulário deste atendimento, basicamente se ainda não foi preenchido devolve um novo (ainda não gravado) ja ligado a este atendimento
     */

    public function formulario(){
        $formulario = $this->formularioClinico;
        if($formulario === null){
            $formulario = new FormularioClinico();
            $formulario->id_atendimento = $this->id;
        }
        return $formulario;
    }
}
