<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var common\models\Triagem $triagem */
/** @var common\models\Pergunta $pergunta */
/** @var common\models\OpcaoResposta[] $opcoes */
/** @var int $numero */

$this->title = 'Pré-triagem: ' . $triagem->queixa_principal;
?>
<div class="container py-5" style="max-width: 720px">

    <!-- aviso do 112, aparece quando ele escolhe uma opção com alerta grave -->
    <?php if (Yii::$app->session->getFlash('alerta112')): ?>
        <div class="alert alert-danger">
            <strong>Atenção:</strong> as suas respostas indicam uma situação que pode ser grave.
            Se se sentir em perigo, ligue já para o
            <a href="tel:112" class="alert-link">112</a>.
            Pode continuar a pré-triagem.
        </div>
    <?php endif; ?>

    <?php if ($erro = Yii::$app->session->getFlash('error')): ?>
        <div class="alert alert-warning"><?= Html::encode($erro) ?></div>
    <?php endif; ?>

    <p class="text-muted mb-1"><?= Html::encode($triagem->queixa_principal) ?> · Pergunta <?= $numero ?></p>
    <h2 class="mb-4"><?= Html::encode($pergunta->texto) ?></h2>

    <!-- cada opção é um botão, o que ele carregar manda o id da opção -->
    <?= Html::beginForm(['pergunta', 'id' => $triagem->id], 'post') ?>
        <div class="d-grid gap-2">
            <?php foreach ($opcoes as $opcao): ?>
                <?= Html::submitButton(Html::encode($opcao->texto), [
                    'name' => 'id_opcao',
                    'value' => $opcao->id,
                    'class' => 'btn btn-outline-primary btn-lg text-start',
                ]) ?>
            <?php endforeach; ?>
        </div>
    <?= Html::endForm() ?>

    <hr class="my-4">

    <?= Html::a('Cancelar pré-triagem', ['cancelar', 'id' => $triagem->id], [
        'class' => 'btn btn-link text-danger p-0',
        'data' => [
            'method' => 'post',
            'confirm' => 'Tem a certeza que quer cancelar a pré-triagem?',
        ],
    ]) ?>

</div>
