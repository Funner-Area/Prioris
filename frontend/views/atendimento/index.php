<?php
use yii\helpers\Html;
use yii\grid\GridView;
use common\models\Atendimento;
use common\models\Triagem;

/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Os meus atendimentos';
?>

<div class ="container py-5">

    <h1 class="mb-4"><?=Html::encode($this->title)?></h1>

    <?= $this->render('/triagem/_mensagens') ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'tableOptions' => ['class' => 'table table-hover align-middle'],
        'summary' => '',
        'emptyText' => 'Ainda não fez nenhum atendimento',
        //os que ainda estão a decorrer ficam em destaque
        'rowOptions' => function (Atendimento $model){
            if($model->triagem->estado === Triagem::ESTADO_EM_ATENDIMENTO){
                return ['class' => 'table-primary'];
            }
            return [];
        },
        'columns' => [
            [
                'label' => 'Chamado',
                'value' => function(Atendimento $model){
                    return Yii::$app->formatter->asDatetime($model->data_hora_chamada, 'php:d/m H:i');
                },
            ],
            [
                'label' => 'Utente',
                'value' => function(Atendimento $model){
                    return $model->triagem->utente->username;
                },
            ],
            [
                'label' => 'Prioridade',
                'format' => 'raw',
                'value' => function(Atendimento $model){
                    return $this->render('/triagem/_prioridade', ['prioridade' => $model->triagem->prioridadeConfirmada]);
                },
            ],
            [
                'label' => 'Sala',
                'value' => function (Atendimento $model) {
                    return $model->sala->localizacao;
                },
            ],
            [
                'label' => 'Estado',
                'value' => function (Atendimento $model) {
                    return $model->triagem->nomeEstado();
                },
            ],
            [
                'label' => 'Decisão',
                'value' => function (Atendimento $model) {
                    return $model->nomeDecisao();
                },
            ],
            [
                'label' => '',
                'format' => 'raw',
                'value' => function (Atendimento $model){
                    return Html::a('Abrir', ['ver', 'id' => $model->id_triagem], ['class' => 'btn btn-outline-primary btn-sm']);
                }
            ],
        ],
    ]); ?>

</div>
