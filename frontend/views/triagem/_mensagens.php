<?php
use yii\helpers\Html;
//mostra as mensagens de sucesso e erro que o controller mandou (setFlash)
foreach (['success' => 'success', 'error' => 'danger'] as $tipo => $cor) {
    $mensagem = Yii::$app->session->getFlash($tipo);
    if ($mensagem) {
        echo '<div class="alert alert-' . $cor . '">' . Html::encode($mensagem) . '</div>';
    }
}
