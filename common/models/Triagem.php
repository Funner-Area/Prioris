<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "triagem".
 *
 * @property int $id
 * @property int $id_utente
 * @property int $id_fluxograma
 * @property int|null $id_prioridade_sugerida
 * @property int|null $id_prioridade_confirmada
 * @property int|null $id_medico_confirmacao
 * @property int|null $id_medico_alteracao
 * @property string $queixa_principal
 * @property string|null $sintomas
 * @property int $pontuacao_total
 * @property int $risco_grave
 * @property string $estado
 * @property string|null $justificacao_alteracao
 * @property string|null $data_submissao
 * @property string|null $data_triagem
 * @property string|null $data_alteracao
 *
 * @property Fluxograma $fluxograma
 * @property User $medicoAlteracao
 * @property User $medicoConfirmacao
 * @property Notificacao[] $notificacaos
 * @property Pergunta[] $perguntas
 * @property Prioridade $prioridadeConfirmada
 * @property Prioridade $prioridadeSugerida
 * @property RespostaTriagem[] $respostaTriagems
 * @property User $utente
 */
class Triagem extends \yii\db\ActiveRecord
{

    /**
     * ENUM field values
     */
    const ESTADO_EM_CURSO = 'em_curso'; //utente a respondendo o questionario
    const ESTADO_SUBMETIDA = 'submetida'; //respondeu tudo e aguarda resposta do medico
    const ESTADO_EM_ESPERA = 'em_espera'; // medico confirmou e está na fila
    const ESTADO_EM_ATENDIMENTO = 'em_atendimento';
    const ESTADO_CONCLUIDA = 'concluida';
    const ESTADO_AUSENTE = 'ausente';
    const ESTADO_CANCELADA = 'cancelada';

    const ESTADOS_ATIVOS = [
            self::ESTADO_EM_CURSO,
            self::ESTADO_SUBMETIDA,
            self::ESTADO_EM_ESPERA,
            self::ESTADO_EM_ATENDIMENTO,
    ];

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'triagem';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_prioridade_sugerida', 'id_prioridade_confirmada', 'id_medico_confirmacao', 'id_medico_alteracao', 'sintomas', 'justificacao_alteracao', 'data_submissao', 'data_triagem', 'data_alteracao'], 'default', 'value' => null],
            [['risco_grave'], 'default', 'value' => 0],
            [['estado'], 'default', 'value' => 'em_curso'],
            [['id_utente', 'id_fluxograma', 'queixa_principal'], 'required'],
            [['id_utente', 'id_fluxograma', 'id_prioridade_sugerida', 'id_prioridade_confirmada', 'id_medico_confirmacao', 'id_medico_alteracao', 'pontuacao_total', 'risco_grave'], 'integer'],
            [['sintomas', 'estado', 'justificacao_alteracao'], 'string'],
            [['data_submissao', 'data_triagem', 'data_alteracao'], 'safe'],
            [['queixa_principal'], 'string', 'max' => 255],
            ['estado', 'in', 'range' => array_keys(self::optsEstado())],
            [['id_fluxograma'], 'exist', 'skipOnError' => true, 'targetClass' => Fluxograma::class, 'targetAttribute' => ['id_fluxograma' => 'id']],
            [['id_medico_alteracao'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['id_medico_alteracao' => 'id']],
            [['id_medico_confirmacao'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['id_medico_confirmacao' => 'id']],
            [['id_prioridade_confirmada'], 'exist', 'skipOnError' => true, 'targetClass' => Prioridade::class, 'targetAttribute' => ['id_prioridade_confirmada' => 'id']],
            [['id_prioridade_sugerida'], 'exist', 'skipOnError' => true, 'targetClass' => Prioridade::class, 'targetAttribute' => ['id_prioridade_sugerida' => 'id']],
            [['id_utente'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['id_utente' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'id_utente' => 'Id Utente',
            'id_fluxograma' => 'Id Fluxograma',
            'id_prioridade_sugerida' => 'Id Prioridade Sugerida',
            'id_prioridade_confirmada' => 'Id Prioridade Confirmada',
            'id_medico_confirmacao' => 'Id Medico Confirmacao',
            'id_medico_alteracao' => 'Id Medico Alteracao',
            'queixa_principal' => 'Queixa Principal',
            'sintomas' => 'Sintomas',
            'pontuacao_total' => 'Pontuacao Total',
            'risco_grave' => 'Risco Grave',
            'estado' => 'Estado',
            'justificacao_alteracao' => 'Justificacao Alteracao',
            'data_submissao' => 'Data Submissao',
            'data_triagem' => 'Data Triagem',
            'data_alteracao' => 'Data Alteracao',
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
     * Gets query for [[MedicoAlteracao]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getMedicoAlteracao()
    {
        return $this->hasOne(User::class, ['id' => 'id_medico_alteracao']);
    }

    /**
     * Gets query for [[MedicoConfirmacao]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getMedicoConfirmacao()
    {
        return $this->hasOne(User::class, ['id' => 'id_medico_confirmacao']);
    }

    /**
     * Gets query for [[Notificacaos]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getNotificacaos()
    {
        return $this->hasMany(Notificacao::class, ['id_triagem' => 'id']);
    }

    /**
     * Gets query for [[Perguntas]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPerguntas()
    {
        return $this->hasMany(Pergunta::class, ['id' => 'id_pergunta'])->viaTable('resposta_triagem', ['id_triagem' => 'id']);
    }

    /**
     * Gets query for [[PrioridadeConfirmada]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPrioridadeConfirmada()
    {
        return $this->hasOne(Prioridade::class, ['id' => 'id_prioridade_confirmada']);
    }

    /**
     * Gets query for [[PrioridadeSugerida]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPrioridadeSugerida()
    {
        return $this->hasOne(Prioridade::class, ['id' => 'id_prioridade_sugerida']);
    }

    /**
     * Gets query for [[RespostaTriagems]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getRespostaTriagems()
    {
        return $this->hasMany(RespostaTriagem::class, ['id_triagem' => 'id']);
    }

    /**
     * Gets query for [[Utente]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUtente()
    {
        return $this->hasOne(User::class, ['id' => 'id_utente']);
    }


    /**
     * column estado ENUM value labels
     * @return string[]
     */
    public static function optsEstado()
    {
        return [
            self::ESTADO_EM_CURSO => 'em_curso',
            self::ESTADO_SUBMETIDA => 'submetida',
            self::ESTADO_EM_ESPERA => 'em_espera',
            self::ESTADO_EM_ATENDIMENTO => 'em_atendimento',
            self::ESTADO_CONCLUIDA => 'concluida',
            self::ESTADO_AUSENTE => 'ausente',
            self::ESTADO_CANCELADA => 'cancelada',
        ];
    }

    /**
     * @return string
     */
    public function displayEstado()
    {
        return self::optsEstado()[$this->estado];
    }

    /**
     * @return bool
     */
    public function isEstadoEmcurso()
    {
        return $this->estado === self::ESTADO_EM_CURSO;
    }

    public function setEstadoToEmcurso()
    {
        $this->estado = self::ESTADO_EM_CURSO;
    }

    /**
     * @return bool
     */
    public function isEstadoSubmetida()
    {
        return $this->estado === self::ESTADO_SUBMETIDA;
    }

    public function setEstadoToSubmetida()
    {
        $this->estado = self::ESTADO_SUBMETIDA;
    }

    /**
     * @return bool
     */
    public function isEstadoEmespera()
    {
        return $this->estado === self::ESTADO_EM_ESPERA;
    }

    public function setEstadoToEmespera()
    {
        $this->estado = self::ESTADO_EM_ESPERA;
    }

    /**
     * @return bool
     */
    public function isEstadoEmatendimento()
    {
        return $this->estado === self::ESTADO_EM_ATENDIMENTO;
    }

    public function setEstadoToEmatendimento()
    {
        $this->estado = self::ESTADO_EM_ATENDIMENTO;
    }

    /**
     * @return bool
     */
    public function isEstadoConcluida()
    {
        return $this->estado === self::ESTADO_CONCLUIDA;
    }

    public function setEstadoToConcluida()
    {
        $this->estado = self::ESTADO_CONCLUIDA;
    }

    /**
     * @return bool
     */
    public function isEstadoAusente()
    {
        return $this->estado === self::ESTADO_AUSENTE;
    }

    public function setEstadoToAusente()
    {
        $this->estado = self::ESTADO_AUSENTE;
    }

    /**
     * @return bool
     */
    public function isEstadoCancelada()
    {
        return $this->estado === self::ESTADO_CANCELADA;
    }

    public function setEstadoToCancelada()
    {
        $this->estado = self::ESTADO_CANCELADA;
    }

    public static function ativaDoUtente($idUtente){
        return Triagem::find() -> where(['id_utente' => $idUtente, 'estado' => self::ESTADOS_ATIVOS])->one();
                //tradução = procura uma triagem onde o untete seja este e o estado seja um dos ativos.
        /*
            aqui essa função serve como uma forma de garantir que o utente não faça mais triagens,
            basicamente se o utente tiver uma triagem ativa (as que estão na constante) isso vai impedir que
            ele crie mais triagens
        */
    }

    public static function iniciar($idUtente, Fluxograma $fluxograma){
        $triagem = new self();
        $triagem->id_utente = $idUtente;
        $triagem->id_fluxograma = $fluxograma->id;
        $triagem->queixa_principal = $fluxograma->nome; //queixa é meio que o fluxograma escolhido
        $triagem->estado = self::ESTADO_EM_CURSO;

        return $triagem->save() ? $triagem : null;
    }

    //NAVEGACAO DAS PERGUNTAS
    //
    // TO DO

}
