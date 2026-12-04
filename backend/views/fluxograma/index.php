<?php

use common\models\Fluxograma;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var backend\models\FluxogramaSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Fluxogramas';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="fluxograma-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Create Fluxograma', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            //'id',
            'nome',
            'descricao',
            [
                'attribute' => 'Ativo',
                'label' => 'Status',
                'value' => function(Fluxograma $model){
                    return $model->ativo == 10 ? 'Desativado' : 'Ativado';
                }
            ],
            'data_criacao',
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, Fluxograma $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'id' => $model->id]);
                 }
            ],
        ],
    ]); ?>


</div>
