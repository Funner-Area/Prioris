<?php

namespace frontend\controllers;

use Yii;
use common\models\Exame;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\ForbiddenHttpException;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\data\ActiveDataProvider;
use common\models\Triagem;
use common\models\Atendimento;

class AtendimentoController extends \yii\web\Controller
{
    #[Override]
    public function behaviors()
    {
        return [
            //só o médico faz atendimentos (o updateAtendimentos só ele é que tem)
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => ['updateAtendimento'],
                    ],
                ],
            ],

            //tudo o que mexe na bd só aceita post
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'chamar' => ['POST'],
                    'chamar-proximo' => ['POST'],
                    'iniciar' => ['POST'],
                    'concluir' => ['POST'],
                    'faltou' => ['POST'],
                    'pedir-exame' => ['POST'],
                    'resultado-exame' => ['POST'],
                    'remover-exame' => ['POST'],
                ],
            ],
        ];
    }

    //chamar um utente específico (botão "Chamar" de cada linha da fila)

    //preencher ou editar o formulário clínico (recebe o id da TRIAGEM, como o ver/iniciar/concluir)
    public function actionFormulario($id){
        $triagem = $this->findMeu($id);
        $atendimento = $triagem->atendimento;

        if(!$atendimento->isEmCurso()){
            Yii::$app->session->setFlash('error', 'Só dá para preencher o formulário com o atendimento a decorrer');
            return $this->redirect(['ver', 'id' => $id]);
        }

        $formulario = $atendimento->formulario();
        //tradução = se veio um POST e gravou bem, volta ao atendimento; senão mostra o formulário (com os erros, se houver)
        if($this->request->isPost && $formulario->guardar($this->request->post())){
            Yii::$app->session->setFlash('success', 'Formulario clinico guardado com sucesso');
            return $this->redirect(['ver', 'id' => $id]);
        }
        return $this->render('formulario', [
            'triagem' => $triagem,
            'formulario' => $formulario,
        ]);
    }

    //pedir um exame (recebe o id da triagem o tipo vem no POST)
    public function actionPedirExame($id){
        $triagem = $this->findMeu($id);
        $atendimento = $triagem->atendimento;
        $formulario = $atendimento->formularioClinico;

        if(!$atendimento->isEmCurso() || $formulario === null){
            Yii::$app->session->setFlash('error', 'Primeiro preencha o formulário clínico');
            return $this->redirect(['ver', 'id' => $id]);
        }

        if($formulario->pedirExame($this->request->post('tipo_exame'))){
            Yii::$app->session->setFlash('success', 'Exame clinico pedido com sucesso');
        }else{
            Yii::$app->session->setFlash('error', implode(" ", $formulario->getFirstErrors()));
        }
        return $this->redirect(['ver', 'id' => $id]);
    }

    public function actionResultadoExame($id){
        $exame = $this->findExame($id);

        if($exame->registarResultado($this->request->post('resultado_exame'))){
            Yii::$app->session->setFlash('success', 'Resultado guardado');
        }else {
            Yii::$app->session->setFlash('error', implode(" ", $exame->getFirstErrors()));
        }
        return $this->redirect(['ver', 'id' => $exame->formulario->atendimento->id_triagem]);
    }

    /*
     * aqui tira um exame pedido por engano,
     * basicamente só deixa se ainda não tiver resultado (um exame ja feito faz parte do histórico do utente)
     */

    public function actionRemoverExame($id){
        $exame = $this->findExame($id);
        $idTriagem = $exame->formulario->atendimento->id_triagem;

        if($exame->temResultado()){
            Yii::$app->session->setFlash('error', 'Não dá para remover um exame que ja tem resultado');
        } else {
            $exame->delete();
            Yii::$app->session->setFlash('success', 'Exame removido com sucesso');
        }
        return $this->redirect(['ver', 'id' => $idTriagem]);
    }
    /*
        igual ao findMeu, mas para os exames.
        basicamente sobe do exame até ao atendimento (exame -> formulário -> atendimento)
        e confirma que é deste médico e que a consulta ainda está a decorrer
 */
    protected function findExame($id){
        $exame = Exame::findOne($id);
        if($exame === null){
            throw new NotFoundHttpException('Exame não encontrado');
        }

        $atendimento = $exame->formulario->atendimento;

        if($atendimento->id_medico != Yii::$app->user->id){
            throw new ForbiddenHttpException('Este atendimento não é seu.');
        }
        if (!$atendimento->isEmCurso()){
            throw new ForbiddenHttpException('Este atendimento já terminou');
        }
        return $exame;
    }

    public function actionChamar($id)
    {
        $triagem = $this->findTriagem($id);
        return $this->fazerChamada($triagem);
    }

    public function fazerChamada(Triagem $triagem){
        if ($triagem->chamar(Yii::$app->user->id)) {
            Yii::$app->session->setFlash('success', 'Utente ' . $triagem->utente->username . ' chamado.');
            return $this->redirect(['ver', 'id' => $triagem->id]);
        }

        Yii::$app->session->setFlash('error', implode(' ', $triagem->getFirstErrors()));
        return $this->redirect(['triagem/fila']);

    }

    public function actionChamarProximo()
    {
        $triagem = Triagem::fila()->one();

        if($triagem === null){
            Yii::$app->session->setFlash('error', 'A fila está vazia.');
            return $this->redirect(['triagem/fila']);
        }

        return $this->fazerChamada($triagem);
    }

    public function actionConcluir($id)
    {
        $triagem = $this->findMeu($id);
        if ($triagem->concluirAtendimento($this->request->post('decisao'))) {
            Yii::$app->session->setFlash('success', 'Atendimento concluído.');
            return $this->redirect(['index']);
        }

        Yii::$app->session->setFlash('error', implode(' ', $triagem->getFirstErrors()));
        return $this->redirect(['ver', 'id' => $id]);
    }

    public function actionFaltou($id)
    {
        $triagem = $this->findMeu($id);
        if ($triagem->naoCompareceu(Yii::$app->user->id)) {
            Yii::$app->session->setFlash('success', 'Utente marcado como ausente.');
            return $this->redirect(['triagem/fila']);
        }

        Yii::$app->session->setFlash('error', implode(' ', $triagem->getFirstErrors()));
        return $this->redirect(['ver', 'id' => $id]);

    }

    public function actionIndex()
    {
        $dataProvider = new ActiveDataProvider([
            'query' => Atendimento::find()->where(['id_medico' => \Yii::$app->user->id])->orderBy(['data_hora_chamada' => SORT_DESC]),
            'pagination' => ['pageSize' => 20],
            'sort' => false,
        ]);

        return $this->render('index', ['dataProvider' => $dataProvider]);
    }

    public function actionIniciar($id)
    {
        $triagem = $this->findMeu($id);
        if (!$triagem->iniciarAtendimento()) {
            Yii::$app->session->setFlash('error', implode(' ', $triagem->getFirstErrors()));
        }
        return $this->redirect(['ver', 'id' => $id]);
    }

    //a página de um atendimento (recebe o id da TRIAGEM)
    public function actionVer($id)
    {
        $triagem = $this->findMeu($id);
        return $this->render ('ver', [
            'triagem' => $triagem,
            'atendimento' => $triagem->atendimento,
        ]);
    }

    public function findTriagem($id){
        $triagem = Triagem::findOne($id);

        if($triagem === null){
            throw new NotFoundHttpException('Triagem não encontrada.');
        }
        return $triagem;
    }

    //só deixa mexer no atendimento o médico que chamou o utente
    protected function findMeu($id)
    {
        $triagem = $this->findTriagem($id);
        $atendimento = $triagem->atendimento;
        if ($atendimento === null || $atendimento->id_medico != Yii::$app->user->id) {
            throw new ForbiddenHttpException('Este atendimento não é seu.');
        }
        return $triagem;
    }


}
