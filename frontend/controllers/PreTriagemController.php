<?php

namespace frontend\controllers;

use Yii;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use common\models\Triagem;
use common\models\Fluxograma;
use common\models\OpcaoResposta;
use common\models\RespostaTriagem;
use yii\data\ActiveDataProvider;



class PreTriagemController extends Controller
{
    public function behaviors()
    {
        return [
            //aqui é o ACF, cada ação só pode ser usada por quem tem a permissão do rbac
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'actions' => ['index', 'iniciar', 'pergunta'],
                        'roles' => ['createPreTriagem'],
                    ],
                    [
                        'allow' => true,
                        'actions' => ['resultado', 'historico', 'detalhe'],
                        'roles' => ['viewPreTriagem'],
                    ],
                    [
                        'allow' => true,
                        'actions' => ['cancelar'],
                        'roles' => ['cancelPreTriagem'],
                    ],
                ],
            ],
            //o iniciar e o cancelar mexem na bd, então só aceitam POST
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'iniciar' => ['POST'],
                    'cancelar' => ['POST'],
                ],
            ],
        ];
    }

    public function actionIndex()
    {
        $ativa = Triagem::ativaDoUtente(Yii::$app->user->id);

        /*
            se o utente já tiver uma triagem a decorrer não deixa começar outra,
            basicamente manda ele direto para ela (para a pergunta onde parou ou para o resultado)
        */
        if ($ativa !== null) {
            if ($ativa->estado === Triagem::ESTADO_EM_CURSO) {
                return $this->redirect(['pergunta', 'id' => $ativa->id]);
            }
            return $this->redirect(['resultado', 'id' => $ativa->id]);
        }

        //tradução = procura os fluxogramas ativos ordenados pelo nome
        $fluxogramas = Fluxograma::find()
            ->where(['ativo' => 1])
            ->orderBy('nome')
            ->all();

        return $this->render('index', ['fluxogramas' => $fluxogramas]);
    }

    public function actionIniciar($id_fluxograma)
    {
        //confirma outra vez que não tem nenhuma ativa, caso ele tente entrar direto pelo url
        if (Triagem::ativaDoUtente(Yii::$app->user->id) !== null) {
            Yii::$app->session->setFlash('warning', 'Já tem uma pré-triagem a decorrer.');
            return $this->redirect(['index']);
        }

        $fluxograma = Fluxograma::findOne(['id' => $id_fluxograma, 'ativo' => 1]);
        if ($fluxograma === null) {
            throw new NotFoundHttpException('Motivo não encontrado.');
        }

        //cria a triagem (fica em_curso) e depois manda para a primeira pergunta
        $triagem = Triagem::iniciar(Yii::$app->user->id, $fluxograma, Yii::$app->request->post('sintomas'));
        if ($triagem === null) {
            Yii::$app->session->setFlash('error', 'Não foi possível iniciar a pré-triagem.');
            return $this->redirect(['index']);
        }

        return $this->redirect(['pergunta', 'id' => $triagem->id]);
    }

    //a lista das triagens antigas do utente
    public function actionHistorico(){
        $dataProvider = new ActiveDataProvider([
            'query' => Triagem::historicoDoUtente(Yii::$app->user->id),
            'pagination' => ['pageSize' => 10],
        ]);

        return $this->render('historico', [
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionDetalhe($id){
        $triagem = Triagem::doUtente($id, Yii::$app->user->id);

        //tradução = se não existir ou não for dele, dá 404 (não dizemos que existe de outra pessoa)
        if ($triagem === null) {
            throw new NotFoundHttpException('Triagem não encontrada.');
        }

        return $this->render('detalhe', [
            'triagem' => $triagem,
            'resumo' => $triagem->resumo(),
            'respostas' => $triagem->listaRespostas(),
        ]);


    }

    public function actionPergunta($id)
    {
        $triagem = $this->findTriagem($id);

        //se a triagem já não está em curso (já foi submetida ou cancelada) vai para o resultado
        if ($triagem->estado !== Triagem::ESTADO_EM_CURSO) {
            return $this->redirect(['resultado', 'id' => $triagem->id]);
        }

        //aqui é quando ele carrega numa opção, o botão manda o id da opção escolhida
        if ($this->request->isPost) {
            $opcao = $triagem->registarResposta($this->request->post('id_opcao'));

            if ($opcao === false) {
                Yii::$app->session->setFlash('error', 'Resposta inválida. Tente novamente.');
            } elseif ($opcao->alerta_grave) {
                //mostra o aviso do 112 mas deixa continuar a triagem
                Yii::$app->session->setFlash('alerta112', true);
            }

            /*
                depois de gravar volta para a mesma página com GET,
                assim se ele carregar no F5 não manda a mesma resposta outra vez
            */
            return $this->refresh();
        }

        $pergunta = $triagem->perguntaAtual();

        //se não há mais perguntas acabou o questionário, calcula a prioridade e mostra o resultado
        if ($pergunta === null) {
            $triagem->submeter();
            return $this->redirect(['resultado', 'id' => $triagem->id]);
        }

        $opcoes = OpcaoResposta::find()
            ->where(['id_pergunta' => $pergunta->id, 'ativa' => 1])
            ->all();

        //número da pergunta para aparecer na página (as que já respondeu + 1)
        $numero = RespostaTriagem::find()->where(['id_triagem' => $triagem->id])->count() + 1;

        return $this->render('pergunta', [
            'triagem' => $triagem,
            'pergunta' => $pergunta,
            'opcoes' => $opcoes,
            'numero' => $numero,
        ]);
    }

    public function actionResultado($id)
    {
        $triagem = $this->findTriagem($id);

        //se ainda está a responder volta para as perguntas
        if ($triagem->estado === Triagem::ESTADO_EM_CURSO) {
            return $this->redirect(['pergunta', 'id' => $triagem->id]);
        }

        return $this->render('resultado', ['triagem' => $triagem]);
    }

    public function actionCancelar($id)
    {
        $triagem = $this->findTriagem($id);

        if ($triagem->cancelar()) {
            Yii::$app->session->setFlash('success', 'Pré-triagem cancelada.');
        } else {
            Yii::$app->session->setFlash('error', 'Esta pré-triagem já não pode ser cancelada.');
        }

        return $this->redirect(['index']);
    }

    /*
        procura a triagem pelo id e também pelo id do utente que está logado,
        basicamente assim ninguém consegue ver a triagem de outra pessoa só mudando o id no url
    */
    protected function findTriagem($id)
    {
        $triagem = Triagem::findOne(['id' => $id, 'id_utente' => Yii::$app->user->id]);

        if ($triagem === null) {
            throw new NotFoundHttpException('Pré-triagem não encontrada.');
        }
        return $triagem;
    }
}
