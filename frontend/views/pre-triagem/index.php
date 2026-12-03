<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var common\models\Fluxograma[] $fluxogramas */

$this->title = 'Nova pré-triagem';
?>
<div class="container py-5">

    <h1 class="mb-2"><?= Html::encode($this->title) ?></h1>
    <p class="text-muted mb-4">Qual é o principal motivo da sua vinda?</p>

    <?php if (empty($fluxogramas)): ?>
        <div class="alert alert-info">De momento não há pré-triagem disponível.</div>
    <?php endif; ?>

    <div class="row g-3">
        <?php foreach ($fluxogramas as $fluxograma): ?>
            <div class="col-md-4">
                <div class="card h-100">
                    <div class="card-body">
                        <h5 class="card-title"><?= Html::encode($fluxograma->nome) ?></h5>
                        <p class="card-text text-muted"><?= Html::encode($fluxograma->descricao) ?></p>
                    </div>
                    <div class="card-footer bg-transparent border-0 pb-3">
                        <?= Html::a('Escolher', ['iniciar', 'id_fluxograma' => $fluxograma->id], [
                            'class' => 'btn btn-primary w-100',
                            'data' => ['method' => 'post'], //tem de ser post porque o actionIniciar só aceita post
                        ]) ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

</div>
