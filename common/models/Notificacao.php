<?php

namespace common\models;

use Yii;
use common\mosquitto\Mosquitto;


/**
 * This is the model class for table "notificacao".
 *
 * @property int $id
 * @property int $id_utente
 * @property int|null $id_triagem
 * @property string $tipo
 * @property string $titulo
 * @property string $mensagem
 * @property string $data_criacao
 * @property string|null $data_envio
 * @property string|null $data_leitura
 *
 * @property Triagem $triagem
 * @property User $utente
 */
class Notificacao extends \yii\db\ActiveRecord
{

    /**
     * ENUM field values
     */
    const TIPO_PRIORIDADE_ALTERADA = 'prioridade_alterada';
    const TIPO_ESTADO_ALTERADO = 'estado_alterado';
    const TIPO_CHAMADA = 'chamada';

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'notificacao';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_triagem', 'data_envio', 'data_leitura'], 'default', 'value' => null],
            [['id_utente', 'tipo', 'titulo', 'mensagem', 'data_criacao'], 'required'],
            [['id_utente', 'id_triagem'], 'integer'],
            [['tipo', 'mensagem'], 'string'],
            [['data_criacao', 'data_envio', 'data_leitura'], 'safe'],
            [['titulo'], 'string', 'max' => 100],
            ['tipo', 'in', 'range' => array_keys(self::optsTipo())],
            [['id_triagem'], 'exist', 'skipOnError' => true, 'targetClass' => Triagem::class, 'targetAttribute' => ['id_triagem' => 'id']],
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
            'id_triagem' => 'Id Triagem',
            'tipo' => 'Tipo',
            'titulo' => 'Titulo',
            'mensagem' => 'Mensagem',
            'data_criacao' => 'Data Criacao',
            'data_envio' => 'Data Envio',
            'data_leitura' => 'Data Leitura',
        ];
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
     * Gets query for [[Utente]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUtente()
    {
        return $this->hasOne(User::class, ['id' => 'id_utente']);
    }


    /**
     * column tipo ENUM value labels
     * @return string[]
     */
    public static function optsTipo()
    {
        return [
            self::TIPO_PRIORIDADE_ALTERADA => 'prioridade_alterada',
            self::TIPO_ESTADO_ALTERADO => 'estado_alterado',
            self::TIPO_CHAMADA => 'chamada',
        ];
    }

    /**
     * @return string
     */
    public function displayTipo()
    {
        return self::optsTipo()[$this->tipo];
    }

    /**
     * @return bool
     */
    public function isTipoPrioridadealterada()
    {
        return $this->tipo === self::TIPO_PRIORIDADE_ALTERADA;
    }

    public function setTipoToPrioridadealterada()
    {
        $this->tipo = self::TIPO_PRIORIDADE_ALTERADA;
    }

    /**
     * @return bool
     */
    public function isTipoEstadoalterado()
    {
        return $this->tipo === self::TIPO_ESTADO_ALTERADO;
    }

    public function setTipoToEstadoalterado()
    {
        $this->tipo = self::TIPO_ESTADO_ALTERADO;
    }

    /**
     * @return bool
     */
    public function isTipoChamada()
    {
        return $this->tipo === self::TIPO_CHAMADA;
    }

    public function setTipoToChamada()
    {
        $this->tipo = self::TIPO_CHAMADA;
    }

    //tradução = as notificações deste utente, as mais recentes primeiro (devolve a query)
    public static function doUtente($idUtente){
        return Notificacao::find()->where(['id_utente' => $idUtente])->orderBy(['data_criacao' => SORT_DESC]);
    }

    //traducao = quantas notificacoes deste utente ainda nao foram lidas
    public static function porLer($idUtente){
        return Notificacao::find()->where(['id_utente' => $idUtente, 'data_leitura' => null])->count();
    }

    /* aqui a notificação está lida se tiver data de leitura, basicamente usamos a data em vez de um true/false, assim também sabemos QUANDO foi lida */
    public function isLida(){
        return $this->data_leitura !== null;
    }

    public function marcarLida(){
        if($this->isLida()){
            return true;
        }
        $this->data_leitura = date('Y-m-d H:i:s');
        return $this->save(false);
    }

    /* aqui marca todas as do utente como lidas de uma vez, basicamente o updateAll faz um único UPDATE na bd em vez de um save() por cada uma */
    public static function marcarTodasLidas($idUtente){
        return Notificacao::updateAll(['data_leitura' => date('Y-m-d H:i:s')], ['id_utente' => $idUtente, 'data_leitura' => null]);
    }

    /*
     * yii chama sozinho a segyur a cada save() (é o evento que demos na aula de messaging)
     * basicamente quando se cria uma notificacao, avisa no canal desse utente que há uma nova.
     * na mensagem n vai texto: quem quiser ler tem de pedir a API, com o token
     */
    public function afterSave($insert, $changedAttributes){
        parent::afterSave($insert, $changedAttributes);

        //trad: se não é uma notificação nova(ex: só foi marcada como lida) não avisa a ninguem
        if(!$insert){
            return;
        }

        $myObj = new \stdClass();
        $myObj->id = $this->id;
        $myObj->tipo = $this->tipo;
        $myObj->titulo = $this->titulo;
        $myJSON = json_encode($myObj);

        Mosquitto::FazPublishNoMosquitto('prioris/utente/' . $this->id_utente, $myJSON);
    }

}
