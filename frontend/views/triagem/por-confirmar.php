<?php

use yii\helpers\Html;
use yii\grid\GridView;
use common\models\Triagem;

/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Pré-triagens por confirmar';
?>
<div class="container py-5">

    <h1 class="mb-4"><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_mensagens') ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'tableOptions' => ['class' => 'table table-hover align-middle'],
        'summary' => '',
        'emptyText' => 'Não há pré-triagens por confirmar.',
        //as que têm risco grave ficam com a linha a vermelho
        'rowOptions' => function (Triagem $model) {
            if ($model->risco_grave) {
                return ['class' => 'table-danger'];
            }
            return [];
        },
        'columns' => [
            [
                'label' => 'Chegada',
                'value' => function (Triagem $model) {
                    return date('H:i', strtotime($model->data_submissao));
                },
            ],
            [
                'label' => 'Utente',
                'value' => function (Triagem $model) {
                    return $model->utente->username;
                },
            ],
            [
                'attribute' => 'queixa_principal',
                'label' => 'Queixa',
            ],
            [
                'label' => 'Prioridade sugerida',
                'format' => 'raw',
                'value' => function (Triagem $model) {
                    return $this->render('_prioridade', ['prioridade' => $model->prioridadeSugerida]);
                },
            ],
            [
                'attribute' => 'pontuacao_total',
                'label' => 'Pontos',
            ],
            [
                'label' => 'Risco grave',
                'format' => 'raw',
                'value' => function (Triagem $model) {
                    if ($model->risco_grave) {
                        return '<span class="badge bg-danger">Sim</span>';
                    }
                    return 'Não';
                },
            ],
            [
                'label' => '',
                'format' => 'raw',
                'value' => function (Triagem $model) {
                    return Html::a('Avaliar', ['ver', 'id' => $model->id], ['class' => 'btn btn-primary btn-sm']);
                },
            ],
        ],
    ]) ?>

</div>
