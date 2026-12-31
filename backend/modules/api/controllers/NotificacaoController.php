<?php

namespace backend\modules\api\controllers;

use Yii;
use yii\rest\Controller;
use yii\web\ForbiddenHttpException;
use yii\web\NotFoundHttpException;
use backend\modules\api\components\CustomAuth;
use common\models\User;
use common\models\Notificacao;

//as notificações do utilizador (as mesmas que aparecem no site)
class NotificacaoController extends Controller
{
    public $user = null; //o utilizador autenticado neste pedido (ficha 6)

    public function behaviors()
    {
        $behaviors = parent::behaviors();
        $behaviors['authenticator'] = [
            'class' => CustomAuth::class,
            'auth' => [$this, 'authCustom'],
        ];
        return $behaviors;
    }

    //recebe o token, vê de quem é e guarda o utilizador no $this->user
    public function authCustom($token)
    {
        $user = User::findIdentityByAccessToken($token);
        if ($user !== null) {
            $this->user = $user;
            return $user;
        }
        return null; //token errado -> 401
    }

    //GET api/notificacoes
    public function actionIndex()
    {
        $this->exigirPermissao('viewNotificacao');

        $lista = [];
        foreach (Notificacao::doUtente($this->user->id)->all() as $notificacao) {
            $lista[] = $this->dadosNotificacao($notificacao);
        }

        return [
            'por_ler' => (int) Notificacao::porLer($this->user->id),
            'notificacoes' => $lista,
        ];
    }

    //PUT api/notificacoes/7/lida
    public function actionLida($id)
    {
        $this->exigirPermissao('viewNotificacao');

        //tradução = só encontra se for deste utilizador
        $notificacao = Notificacao::findOne(['id' => $id, 'id_utente' => $this->user->id]);
        if ($notificacao === null) {
            throw new NotFoundHttpException('Notificação não encontrada.');
        }

        $notificacao->marcarLida();
        return $this->dadosNotificacao($notificacao);
    }

    protected function dadosNotificacao($notificacao)
    {
        return [
            'id' => $notificacao->id,
            'id_triagem' => $notificacao->id_triagem,
            'tipo' => $notificacao->tipo,
            'titulo' => $notificacao->titulo,
            'mensagem' => $notificacao->mensagem,
            'data_criacao' => $notificacao->data_criacao,
            'lida' => $notificacao->isLida(),
        ];
    }

    //tradução = se este utilizador não tiver a permissão, para tudo e dá 403
    protected function exigirPermissao($permissao)
    {
        if (!Yii::$app->authManager->checkAccess($this->user->id, $permissao)) {
            throw new ForbiddenHttpException('Não tem permissão para fazer isto.');
        }
    }
}
