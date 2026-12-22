<?php
use yii\helpers\Html;
use yii\widgets\LinkPager;
/** @var yii\data\ActiveDataProvider $dataProvider */
/** @var common\models\Notificacao[] $notificacoes */

$this->title = 'Notificação';
?>

<div class="notificacao-index">
    <h1><?= Html::encode($this->title)?></h1>

    <?php if (count($notificacoes) === 0): ?>
        <p class="text-muted">Não tem notificações.</p>
    <?php endif; ?>

    <?php foreach ($notificacoes as $notificacao): ?>
        <div class="card mb-2" style="max-width: 600px">
            <div class="card-body">
                <h5 class="card-title">
                    <?= Html::encode($notificacao->titulo) ?>
                    <?php if (!$notificacao->isLida()): ?>
                        <span class="badge bg-primary">nova</span>
                    <?php endif; ?>
                </h5>
                <p class="card-text"><?= Html::encode($notificacao->mensagem) ?></p>
                <small class="text-muted">
                    <?= Yii::$app->formatter->asDatetime($notificacao->data_criacao, 'php:d/m/Y H:i') ?>
                </small>
            </div>
        </div>
    <?php endforeach; ?>

    <?= LinkPager::widget(['pagination' => $dataProvider->pagination]) ?>
</div>
