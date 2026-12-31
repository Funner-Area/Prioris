<?php

namespace common\models;

use Yii;
use common\mosquitto\Mosquitto;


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

    /*
        relação feita a mão, como criei a table de atendimentos depois, se eu fizesse overwrite neste ficheiro eu ia perder todos meus metoods

    */
    public function getAtendimento(){
        return $this->hasOne(Atendimento::class, ['id_triagem' => 'id']);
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

    public static function iniciar($idUtente, Fluxograma $fluxograma, $sintomas = null){
        $triagem = new Triagem();
        $triagem->id_utente = $idUtente;
        $triagem->id_fluxograma = $fluxograma->id;
        $triagem->queixa_principal = $fluxograma->nome; //queixa é meio que o fluxograma escolhido
        $triagem->sintomas  = $sintomas;
        $triagem->estado = self::ESTADO_EM_CURSO;

        return $triagem->save() ? $triagem : null;
    }

    public function primeiraPergunta(){
        return Pergunta::find()->where(['id_fluxograma' => $this->id_fluxograma, 'ativo' => 1])->orderBy('ordem')->one();
    }

    public function proximaPergunta(OpcaoResposta $opcao){

        //aqui basicamente a opocao manda saltar para uma pergunta especifica (e a pergunta tem q estar ativa)
        if($opcao -> id_pergunta_seguinte !== null){
            $salto = Pergunta::findOne(['id' => $opcao->id_pergunta_seguinte, 'ativo' => 1]);
            if($salto !== null){
                return $salto;
            }
        }

        //caso contrário segue a ordem normal: a prox pergunta ativa com ordem maior
        $atual = $opcao->pergunta;

        return Pergunta::find()->where(['id_fluxograma' => $this->id_fluxograma, 'ativo' => 1])->andWhere(['>', 'ordem', $atual->ordem])->orderBy('ordem')->one();

    }

    /*
        a pergunta em que o utente está agora.
        calcula-se a partir da ultima resposta gravada, por isso, se o utente fechar o browser a meio, continua exatamente onde estava
    */

    public function perguntaAtual(){
        $ultima = RespostaTriagem::find()->where(['id_triagem' => $this->id])->orderBy(['id' => SORT_DESC])->one();
        //

        if($ultima === null){
            return $this->primeiraPergunta(); //ainda ñ respondeu nada
        }

        return $this->proximaPergunta($ultima->opcao);
    }

    public function registarResposta($idOpcao)
    {
        $pergunta = $this->perguntaAtual();
        if ($pergunta === null) {
            return false; // já não há perguntas
        }

        // a opção tem de ser DESTA pergunta e estar ativa
        // (impede que alguém mande o id de uma opção qualquer pelo F12)
        $opcao = OpcaoResposta::findOne(['id' => $idOpcao, 'id_pergunta' => $pergunta->id, 'ativa' => 1,]);

        if ($opcao === null) {
            return false;
        }

        $resposta = new RespostaTriagem();
        $resposta->id_triagem = $this->id;
        $resposta->id_pergunta = $pergunta->id;
        $resposta->id_opcao = $opcao->id;
        $resposta->data_resposta = date('Y-m-d H:i:s');

        return $resposta->save() ? $opcao : false;
    }

    public function submeter(){
        $opcoes = OpcaoResposta::find()->innerJoin('resposta_triagem', 'resposta_triagem.id_opcao = opcao_resposta.id')->where(['resposta_triagem.id_triagem' => $this->id])->all();

        $pontos = 0;
        $risco = false;

        foreach($this->respostaTriagems  as $resposta){
            $pontos += $resposta->opcao->pontuacao;
            if($resposta->opcao->alerta_grave){
                $risco = true;
            }
        }

        $prioridade = Prioridade::find()->where(['ativa' => 1])->andWhere(['<=', 'pontuacao_min', $pontos])->andWhere(['>=', 'pontuacao_max', $pontos])->one();

        $this->pontuacao_total = $pontos;

        if($risco){
            $this->risco_grave = 1;
        } else {
            $this->risco_grave = 0;
        }

        if($prioridade !== null){
            $this->id_prioridade_sugerida = $prioridade->id;
        } else {
            $this->id_prioridade_sugerida = null;
        }

        $this->estado = self::ESTADO_SUBMETIDA;
        $this->data_submissao = date('Y-m-d H:i:s');

        return $this->save(false);
    }

    public function podeCancelar(){
        return in_array($this->estado, [
            self::ESTADO_EM_CURSO,
        ]);
    }

    public function cancelar()
    {
        if (!$this->podeCancelar()) {
            return false;
        }

        $this->estado = self::ESTADO_CANCELADA;
        $this->data_alteracao = date('Y-m-d H:i:s');

        return $this->save(false);
    }

    public function nomeEstado(){
        $nomes = [
            self::ESTADO_EM_CURSO => 'Em curso',
            self::ESTADO_SUBMETIDA => 'À espera de confirmação',
            self::ESTADO_EM_ESPERA => 'Na fila de espera',
            self::ESTADO_EM_ATENDIMENTO => 'Em atendimento',
            self::ESTADO_CONCLUIDA => 'Concluída',
            self::ESTADO_AUSENTE => 'Ausente',
            self::ESTADO_CANCELADA => 'Cancelada',
        ];
        return $nomes[$this->estado];
    }

    /*
        PARTE DO UTENTE (o que a web e a API usam)
    */
    /* aqui é o que impede um utente de ver a triagem de outro,
        basicamente se mudar o id no url para o de outra pessoa devolve null */

    public static function doUtente($id, $idUtente){
        return Triagem::findOne(['id' => $id, 'id_utente' => $idUtente]);
    }
    public static function historicoDoUtente($idUtente){
        return Triagem::find()->where(['id_utente' => $idUtente])->andWhere(['<>', 'estado', self::ESTADO_EM_CURSO])->orderBy(['id' => SORT_DESC]);

    }

    /* aqui a prioridade que se mostra ao utente, basicamente a confirmada pelo médico se já existir, senão a sugerida pelas respostas */
    public function prioridadeAtual(){
        if($this->prioridadeConfirmada !== null){
            return $this->prioridadeConfirmada;
        }
        return $this->prioridadeSugerida;
    }

    public function isPrioridadeConfirmada(){
        return $this->id_prioridade_confirmada !== null;
    }

    //quanto tempo passou entre o utente enviar e o médico confirmar (null se ainda não foi confirmada)
    public function minutosAteTriagem(){
        if($this->data_submissao === null || $this->data_triagem === null){
            return null;
        }
        return (int) floor((strtotime($this->data_triagem) - strtotime($this->data_submissao)) / 60);
    }

    /*
        o resumo de uma triagem num array.
        basicamente é o que a API vai devolver em JSON para a app (a app não sabe ler objetos do php,
        por isso juntamos aqui tudo o que ela precisa já calculado)
    */

    public function resumo(){
        $dados = [
            'id' => $this->id,
            'queixa' => $this->queixa_principal,
            'sintomas' => $this->sintomas,
            'estado' => $this->estado,
            'nome_estado' => $this->nomeEstado(),
            'risco_grave' => (bool) $this->risco_grave,
            'prioridade_confirmada' => $this->isPrioridadeConfirmada(),
            'prioridade' => null,
            'posicao_fila' => $this->posicaoNaFila(),
            'minutos_espera' => null,
            'data_submissao' => $this->data_submissao,
            'minutos_ate_triagem' => $this->minutosAteTriagem(),
            'sala' => null,
        ];

        $prioridade = $this->prioridadeAtual();
        if($prioridade !== null){
            $dados['prioridade'] = [
                'nome' => $prioridade->nome,
                'cor' => $prioridade->cor,
                'tempo_alvo_min' => $prioridade->tempo_alvo_min,
            ];
        }

        if($this->data_submissao !== null){
            $dados['minutos_espera'] = $this->minutosEspera();
        }

        //se já foi chamado, a app mostra a sala para onde ir
        if($this->atendimento !== null){
            $dados['sala'] = $this->atendimento->sala->localizacao;
        }
        return $dados;

    }

    /* aqui as respostas que o utente deu, pela ordem em que respondeu, basicamente é o "detalhe" da triagem (pai = triagem, filhos = respostas) */
    public function listaRespostas(){
        $lista = [];
        $respostas = RespostaTriagem::find()->where(['id_triagem' => $this->id])->orderBy('id')->all();
        foreach($respostas as $resposta){
            $lista[] = [
                'pergunta' => $resposta->pergunta->texto,
                'resposta' => $resposta->opcao->texto,
                'alerta_grave' => (bool) $resposta->opcao->alerta_grave,
            ];
        }
        return $lista;
    }



    /*
        PARTE DO MEDICO
    */

    /*
        triagens que o utente ja enviou e estao a espera que o medico confirme a prioridade.
        as que têm risco grave aparecem primeirop e depois por ordem de chegada
    */

    public static function porConfirmar(){
        return Triagem::find()->where(['estado' => self::ESTADO_SUBMETIDA])->orderBy(['risco_grave' => SORT_DESC, 'data_submissao' => SORT_ASC]);
    }

    public static function fila(){
        return Triagem::find()->joinWith('prioridadeConfirmada')->where(['triagem.estado' => self::ESTADO_EM_ESPERA])->orderBy(['prioridade.nivel' => SORT_ASC, 'triagem.data_submissao' => SORT_ASC]);
    }

    public function posicaoNaFila(){
        if($this->estado !== self::ESTADO_EM_ESPERA){
            return null;
        }

        $posicao = 1;
        foreach(Triagem::fila()->all() as $triagem){
            if($triagem->id == $this->id){
                return $posicao;
            }
            $posicao++;
        }
        return null;
    }

    public function minutosEspera(){
        if($this->data_submissao === null){
            return 0;
        }
        //AQUI TIVE QUE PESQUISAR:

        //aqui calcula há quantos minutos o utente enviou a pré-triagem. o time() dá a hora de agora em segundos
        //e o strtotime() transforma a data que está na bd em segundos também, assim dá para subtrair as duas e saber
        //quantos segundos passaram. depois divide por 60 para passar para minutos, o floor() arredonda para baixo
        //(porque 23 min e 40 seg ainda não são 24 min) e o (int) tira o .0 para ficar um número inteiro)
        return (int) floor((time () - strtotime($this->data_submissao)) / 60);
    }

    /*
        cada prioridade tem um tempo-alvo (ex: amarelo = 60 min)
        se p utente ja esperou mais do que isso a fila mostra ele em destaque
    */

    public function excedeuTempoAlvo(){
        $prioridade = $this->prioridadeConfirmada;
        if($prioridade === null){
            return false;
        }

        return $this->minutosEspera() > $prioridade->tempo_alvo_min;
    }

    /*
        aqui o médico confirma ou altera a prioridade.
        se escolher uma prioridade diferente da que estava tem de escrever uma justificação,
        e fica guardado quem alterou e quando. se a triagem ainda não estava na fila passa para em_espera
    */
    public function definirPrioridade($idPrioridade, $idMedico, $justificacao){
        //só da para mexer na prioridade antes do atendimento
        if($this->estado !== self::ESTADO_SUBMETIDA && $this->estado !== self::ESTADO_EM_ESPERA){
            $this->addError('estado', 'Esta triagem ja não pode mudar de prioridade');
            return false;
        }

        $prioridade = Prioridade::findOne(['id' => $idPrioridade, 'ativa' => 1]);

        if($prioridade === null){
            $this->addError('id_prioridade_confirmada', 'Escolha uma prioridade válida');
            return false;
        }

        //a prioridade "de antes" é a sugerida se ainda não foi confirmada, ou a confirmada se já está na fila
        if($this->estado === self::ESTADO_SUBMETIDA){
            $anterior = $this->id_prioridade_sugerida;
        } else {
            $anterior = $this->id_prioridade_confirmada;
        }

        $mudou = false;
        if($prioridade->id != $anterior){
            $mudou = true;
        }

        if($mudou && trim((string) $justificacao) === ''){
            $this->addError('justificacao_alteracao', 'Ao alterar a prioridade a justificação é obrigatória');
            return false;
        }

        $eraConfirmacao = false;

        if($this->estado == self::ESTADO_SUBMETIDA){
            $eraConfirmacao = true;
            $this->id_medico_confirmacao = $idMedico;
            $this->data_triagem = date('Y-m-d H:i:s');
            $this->estado = self::ESTADO_EM_ESPERA;
        }

        $this->id_prioridade_confirmada = $prioridade->id;
        $this->id_medico_alteracao = $idMedico;
        $this->data_alteracao = date('Y-m-d H:i:s');

        if($mudou){
            $this->justificacao_alteracao = $justificacao;
        }

        if(!$this->save(false)){
            return false;
        }

        //avisa ao utente do que mudou
        if($eraConfirmacao){
            $this->notificarUtente('estado_alterado', 'Pré-triagem confirmada', 'A sua pré-triagem foi confirmada com a prioridade ' . $prioridade->nome . ' e já está na fila.');

        }elseif($mudou){
            $this->notificarUtente('prioridade_alterada', 'A sua prioridade foi alterada', 'A sua prioridade passou a ' . $prioridade->nome . '.');
        }

        return true;
    }

    /*
        o médico pode marcar o utente como ausente (chamou e ele não estava)
        ou colocar ele de volta na fila se ele aparecer
    */

    public function mudarEstado($novoEstado, $idMedico){
        $permitido = [self::ESTADO_EM_ESPERA, self::ESTADO_AUSENTE];

        if(!in_array($novoEstado, $permitido) || !in_array($this->estado, $permitido)){
            $this->addError('estado', 'Não é possível mudar para esse estado.');
            return false;
        }

        $this->estado = $novoEstado;
        $this->id_medico_alteracao = $idMedico;
        $this->data_alteracao = date('Y-m-d H:i:s');

        if(!$this->save(false)){
            return false;
        }

        $this->notificarUtente('estado_alterado', 'O estado da sua triagem mudou', 'Estado atual: ' . $this->nomeEstado() . '.');
        return true;
    }

    public function notificarUtente($tipo, $titulo, $mensagem){
        $notificacao = new Notificacao();
        $notificacao->id_utente = $this->id_utente;
        $notificacao->id_triagem = $this->id;
        $notificacao->tipo = $tipo;
        $notificacao->titulo = $titulo;
        $notificacao->mensagem = $mensagem;
        $notificacao->data_criacao = date('Y-m-d H:i:s');
        return $notificacao->save();
    }

    /*
        PARTE DO ATENDIMENTO
    */
    /*
        o médico chama o utente que está na fila para a sala dele.
        cria o atendimento, a triagem passa para em_atendimento e o utente é avisado da sala
    */

    public function chamar($idMedico){
        if($this->estado !== self::ESTADO_EM_ESPERA){
            $this->addError('estado', 'Só dá para chamar utentes que estão na fila.');
            return false;
        }

        $temOutro = Atendimento::find()->innerJoin('triagem', 'triagem.id = atendimento.id_triagem')->where(['atendimento.id_medico' => $idMedico, 'triagem.estado' => self::ESTADO_EM_ATENDIMENTO])->exists();

        if($temOutro){
            $this->addError('estado', 'Já tem um utente em atendimento. Conclua esse primeiro');
            return false;
        }

        //o médico tem que ter uma sala, caso contrário o utente não saberá para onde ir quando for chamado

        $perfil = UserProfile::findOne(['user_id' => $idMedico]);
        if($perfil === null || $perfil->id_sala === null){
            $this->addError('estado', 'Ainda não tem uma sala associada. Peça ao administrador.');
            return false;
        }

        //se ja foi chamado antes e faltou, reaproveita o atendimento (o id_triagem é unico)
        $atendimento = $this->atendimento;
        if($atendimento === null){
            $atendimento = new Atendimento();
            $atendimento->id_triagem = $this->id;
        }

        $atendimento->id_medico = $idMedico;
        $atendimento->id_sala = $perfil->id_sala;
        $atendimento->data_hora_chamada = date('Y-m-d H:i:s');
        $atendimento->data_hora_inicio = null;

        if(!$atendimento->save()){
            $this->addError('estado', 'Não foi possível criar o atendimento.');
            return false;
        }

        $this->estado = self::ESTADO_EM_ATENDIMENTO;
        $this->data_alteracao = date('Y-m-d H:i:s');
        $this->save(false);

        $this->notificarUtente(Notificacao::TIPO_CHAMADA, 'Foi chamado!', 'Dirija-se a sala: ' . $perfil->sala->localizacao . '.');
        return true;
    }

    //o utente chegou a sala e o medico inicia a consulta
    public function iniciarAtendimento(){
        $atendimento = $this->atendimento;

        if($this->estado !== self::ESTADO_EM_ATENDIMENTO || $atendimento === null || $atendimento->data_hora_inicio !== null){
            $this->addError('estado', 'Este atendimento não pode ser iniciado.');
            return false;
        }

        $atendimento->data_hora_inicio = date('Y-m-d H:i:s');
        return $atendimento->save(false);
    }

    public function concluirAtendimento($decisao){
        $atendimento = $this->atendimento;

        if($this->estado !== self::ESTADO_EM_ATENDIMENTO || $atendimento === null || $atendimento->data_hora_inicio === null){
            $this->addError('estado', 'Primeiro tem de iniciar o atendimento');
            return false;
        }

        //só aceita uma das decisões que existem
        if(!array_key_exists($decisao, Atendimento::decisoes())){
            $this->addError('estado', 'Escolha uma decisão');
            return false;
        }

        if($atendimento->formularioClinico === null){
            $this->addError('error', 'Preencha o formulário clínico antes de concluir');
            return false;
        }

        $atendimento->decisao = $decisao;
        $atendimento->data_hora_fim = date('Y-m-d H:i:s');
        $atendimento->save(false);

        $this->estado = self::ESTADO_CONCLUIDA;
        $this->data_alteracao = date('Y-m-d H:i:s');
        $this->save(false);

        $this->notificarUtente(Notificacao::TIPO_PRIORIDADE_ALTERADA, 'Atendimento concluido', 'O seu atendimento foi concluido');
        return true;
    }

    //foi chamado mas não apareceu na sala, fica ausente (o medico depois pode voltar a pô-lo na fila)

    public function naoCompareceu($idMedico){
        $atendimento = $this->atendimento;

        if($this->estado !== self::ESTADO_EM_ATENDIMENTO || $atendimento === null || $atendimento->data_hora_inicio !== null){
            $this->addError('estado', 'Só dá para marcar ausente antes de iniciar o atendimento.');
            return false;
        }

        $this->estado = self::ESTADO_AUSENTE;
        $this->id_medico_alteracao = $idMedico;
        $this->data_alteracao = date('Y-m-d H:i:s');
        $this->save(false);

        $this->notificarUtente(Notificacao::TIPO_ESTADO_ALTERADO, 'Não compareceu', 'Foi chamado e não estava presente. Dirija-se à receção.');
        return true;
    }

    public function afterSave($insert, $changedAttributes)
    {
        parent::afterSave($insert, $changedAttributes); // TODO: Change the autogenerated stub

        //enquanto o utente está a responder as perguntas ainda não conta para a fila
        if($this->estado === self::ESTADO_EM_CURSO){
            return;
        }

        //tradução = o changedAttributes só traz os campos que mudaram neste save
        $mudouEstado = array_key_exists('estado', $changedAttributes);
        $mudouPrioridade = array_key_exists('id_prioridade_confirmada', $changedAttributes);

        if ($mudouEstado || $mudouPrioridade) {
            $myObj = new \stdClass();
            $myObj->acao = 'atualizada';
            $myObj->hora = date('H:i:s');
            $myJSON = json_encode($myObj);
            Mosquitto::FazPublishNoMosquitto('prioris/fila', $myJSON);
        }
    }
}
