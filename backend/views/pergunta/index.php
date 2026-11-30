<?php

use common\models\Pergunta;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var backend\models\PerguntaSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Perguntas';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="pergunta-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <?php /*
        <p>
            <?= Html::a('Create Pergunta', ['create'], ['class' => 'btn btn-success']) ?>
        </p>
    */ ?>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id',
            'id_fluxograma',
            'texto:ntext',
            'ordem',
            'obrigatoria',
            //'ativo',
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, Pergunta $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'id' => $model->id]);
                 }
            ],
        ],
    ]); ?>


</div>
