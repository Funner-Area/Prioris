<?php

namespace backend\modules\api\controllers;

use Yii;
use yii\rest\Controller;
use yii\web\ConflictHttpException;
use yii\web\ForbiddenHttpException;
use yii\web\NotFoundHttpException;
use yii\web\UnprocessableEntityHttpException;
use backend\modules\api\components\CustomAuth;
use common\models\User;
use common\models\Fluxograma;
use common\models\OpcaoResposta;
use common\models\Triagem;


class TriagemController extends Controller
{
    public $user = null; //o utilizador autenticado neste pedido (ficha 6)

    #[Override]
    public function behaviors()
    {
        $behaviors = parent::behaviors();
        $behaviors['authenticator'] = [
            'class' => CustomAuth::className(),
            'auth' => [$this, 'authCustom'],
        ];
        return $behaviors;
    }

    //recebe o token, ve de quem e guarda o utilizador no $this->user
    public function authCustom($token){
        $user = User::findIdentityByAccessToken($token);
        if($user !== null){
            $this->user = $user;
            return $user;
        }

        return null; //401
    }
    /*
    RESPONDER AO QUESTIONÁRIO
    */

    //POST: api/triagens/iniciar body: {"id_fluxograma": 1, "sintomas": "..."}

    public function actionIniciar(){
        $this->exigirPermissao('createPreTriagem');

        //só pode ter uma triagem a decorrer de cada vez
        if(Triagem::ativaDoUtente($this->user->id) !== null){
            throw new ConflictHttpException('Já tem uma pré-triagem a decorrer'); //409
        }

        $fluxograma = Fluxograma::findOne(['id' => Yii::$app->request->post('id_fluxograma'), 'ativo' => 1]);

        if($fluxograma === null){
            throw new NotFoundHttpException('Motivo não encontrado.');
        }

        $triagem = Triagem::iniciar($this->user->id, $fluxograma, Yii::$app->request->post('sintomas'));
        if($triagem === null){
            throw new UnprocessableEntityHttpException('Não foi possível iniciar a pré-triagem.'); //422
        }

        Yii::$app->response->statusCode = 201; //criado
        return [
            'id' => $triagem->id,
            'estado' => $triagem->estado,
        ];
    }

    //GET api/triagens/ativa -> a app usa isto para continuar uma triagem que ficou a meio
    public function actionAtiva(){
        $this->exigirPermissao('viewPreTriagem');

        $triagem = Triagem::ativaDoUtente($this->user->id);
        if($triagem === null){
            throw new NotFoundHttpException('Não tem nenhuma pré-triagem a decorrer');
        }
        return $triagem->resumo();
    }

    //GET api/triagens/14/pergunta
    public function actionPergunta($id){
        $this->exigirPermissao('createPreTriagem');
        $triagem = $this->findMinha($id);

        if($triagem->estado !== Triagem::ESTADO_EM_CURSO){
            throw new ConflictHttpException('Esta pré-triagem já não está em curso');
        }
        return $this->proximoPasso($triagem);
    }

    //POST api/triagens/14/responder body: {"id_opcao": 31}
    public function actionResponder($id){
        $this->exigirPermissao('createPreTriagem');
        $triagem = $this->findMinha($id);

        //sem isso dava para continuar a responder a uma triagem que ja foi cancelada
        if($triagem->estado !== Triagem::ESTADO_EM_CURSO){
            throw new ConflictHttpException('Esta pré-triagem já não está em curso');
        }

        $opcao = $triagem->registarResposta(Yii::$app->request->post('id_opcao'));
        if($opcao === false){
            throw new UnprocessableEntityHttpException('Resposta inválida.'); //422
        }

        $dados = $this->proximoPasso($triagem);
        //tradução = se for true a app mostra o aviso do 112
        $dados['alerta_grave'] = (bool) $opcao->alerta_grave;
        return $dados;
    }

    //POST api/triagens/14/cancelar
    public function actionCancelar($id){
        $this->exigirPermissao('cancelPreTriagem');
        $triagem = $this->findMinha($id);

        if(!$triagem->cancelar()){
            throw new ConflictHttpException('Esta pré-triagem já não pode ser cancelada.');
        }

        return[
            'id' => $triagem->id,
            'estado' => $triagem->estado,
        ];
    }

    /*
    VER AS TRIAGENS
    */

    //GET api/triagens/14/situacao -> estado, prioridade, posição na fila, sala...
    public function actionSituacao($id)
    {
        $this->exigirPermissao('viewPreTriagem');
        return $this->findMinha($id)->resumo();
    }

    //GET api/triagens/historico
    public function actionHistorico(){
        $this->exigirPermissao('viewPreTriagem');
        $lista = [];
        foreach (Triagem::historicoDoUtente($this->user->id)->all() as $triagem){
            $lista[] = $triagem->resumo();
        }
        return $lista;
    }

    /*
     *GET api/triagens/14/respostas
     * MASTER/DETAIL: o pai é a triagem e os filhos são as perguntas que o utente deu
     */
    public function actionRespostas($id){
        $this->exigirPermissao('viewPreTriagem');
        $triagem = $this->findMinha($id);

        return [
            'triagem' => $triagem->resumo(),
            'respostas' => $triagem->listaRespostas(),
        ];
    }

    /*
     * PARTE DO MÉDICO
     */
    //GET api/triagens/por-confirmar
    public function actionPorConfirmar(){
        $this->exigirPermissao('updatePreTriagem');

        $lista = [];
        foreach (Triagem::porConfirmar()->all() as $triagem){
            $lista[] = $this->dadosMedico($triagem);
        }
        return $lista;
    }


    public function actionFila(){
        $this->exigirPermissao('updatePreTriagem');
        $lista = [];
        foreach (Triagem::fila()->all() as $triagem) {
            $dados = $this->dadosMedico($triagem);
            $dados['excedeu_tempo_alvo'] = $triagem->excedeuTempoAlvo();
            $lista[] = $dados;
        }
        return $lista;
    }

    /*
    FUNÇÕES DE AJUDA (são protected, por isso não são endpoints)

    aqui decide o que a app mostra a seguir: outra pergunta, ou o resultado.
    basicamente se já não há perguntas submete a triagem, igual ao que o site faz
    */

    protected function proximoPasso($triagem)
    {
        $pergunta = $triagem->perguntaAtual();
        if ($pergunta === null) {
            $triagem->submeter();
            return [
                'terminou' => true,
                'triagem' => $triagem->resumo(),
            ];
        }

        $listaOpcoes = [];
        $opcoes = OpcaoResposta::find()->where(['id_pergunta' => $pergunta->id, 'ativa' => 1])->all();
        foreach ($opcoes as $opcao) {
            $listaOpcoes[] = [
                'id' => $opcao->id,
                'texto' => $opcao->texto,
            ];
        }
        return [
            'terminou' => false,
            'pergunta' => [
                'id' => $pergunta->id,
                'texto' => $pergunta->texto,
                'opcoes' => $listaOpcoes,
            ],
        ];
    }

    protected function dadosMedico($triagem)
    {
        $dados = $triagem->resumo();
        $dados['utente'] = $triagem->utente->username;
        return $dados;
    }
    //tradução = procura a triagem, mas só se for deste utilizador. a de outra pessoa dá 404, como se não existisse
    protected function findMinha($id)
    {
        $triagem = Triagem::doUtente($id, $this->user->id);
        if ($triagem === null) {
            throw new NotFoundHttpException('Triagem não encontrada.');
        }
        return $triagem;
    }

    //tradução = se este utilizador não tiver a permissão, para tudo e dá 403
    protected function exigirPermissao($permissao)
    {
        if (!Yii::$app->authManager->checkAccess($this->user->id, $permissao)) {
            throw new ForbiddenHttpException('Não tem permissão para fazer isto.');
        }
    }


}
