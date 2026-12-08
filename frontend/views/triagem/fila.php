<?php
/** @var yii\web\View $this */

use common\models\Prioridade;
use yii\data\ActiveDataProvider;

/** @var ActiveDataProvider $this */

use yii\helpers\Html;
use yii\grid\GridView;
use common\models\Triagem;

//COMENTAR DEPOIS

$this->title = 'Fila de Atendimento'
?>

<div class ="container py-5">
    <h1 class="mb-4"><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_mensagens') ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'tableOptions' => ['class' => 'table table-hover align-middle'],
        'summary' => '',
        'emptyText' => 'A fila está vazia',
        //quem ja passou o tempo alvo da prioridade fica em destaque
        'rowOptions' => function(Triagem $model){
            if($model->excedeuTempoAlvo()){
                return ['class' => 'table-warning'];
            }
            return [];
        },

        'columns' => [
            [
                'class' => 'yii\grid\SerialColumn',
                'header' => 'Posição',
            ],
            [
                'label' => 'Utente',
                'value' => function (Triagem $model){
                    return $model->utente->username;
                },
            ],
            [
                'attribute' => 'queixa_principal',
                'label' => 'Queixa',
            ],
            [
                'label' => 'Prioridade',
                'format' => 'raw',
                'value' => function (Triagem $model){
                    return $this->render('_prioridade', ['prioridade' => $model->prioridadeConfirmada]);
                },
            ],
            [
                'label' => 'A espera há',
                'format' => 'raw',
                'value' => function (Triagem $model){
                    $texto = $model->minutosEspera() . 'min';
                    if ($model->excedeuTempoAlvo()){
                        $texto .= ' <span class="badge bg-warning text-dark">tempo-alvo excedido</span>';
                    }
                    return $texto;
                }
            ],
            [
                'label' => '',
                'format' => 'raw',
                'value' => function (Triagem $model){
                    return Html::a('Ver', ['ver', 'id' => $model->id], ['class' => 'btn btn-outline-primary btn-sm']);
                },
            ],
        ],
    ])?>
</div>
