<?php

use common\models\OpcaoResposta;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var backend\models\OpcaoRespostaSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Opcao Respostas';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="opcao-resposta-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <?php /*
        <p>
            <?= Html::a('Create Opcao Resposta', ['create'], ['class' => 'btn btn-success']) ?>
        </p>
    */ ?>


    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id',
            'id_pergunta',
            'texto',
            'pontuacao',
            'alerta_grave',
            //'id_pergunta_seguinte',
            //'ativa',
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, OpcaoResposta $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'id' => $model->id]);
                 }
            ],
        ],
    ]); ?>


</div>
