<?php

use yii\helpers\Html;
use yii\widgets\DetailView;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var common\models\Fluxograma $model */

$this->title = $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Fluxogramas', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="fluxograma-view">


    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Update', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Delete', ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'Are you sure you want to delete this item?',
                'method' => 'post',
            ],
        ]) ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            'nome',
            'descricao',
            'ativo',
            'data_criacao',
        ],
    ]) ?>

    <h3>Perguntas</h3>

    <p>
        <?= HTML::a('Adicionar pergunta',
            ['pergunta/create', 'id_fluxograma' => $model->id],
            ['class' => 'btn btn-success']
        )?>
    </p>

    <?= GridView::widget([
      'dataProvider' => $perguntas,
      'columns' => [
        'ordem',
        'texto',
        'obrigatoria:boolean',
        'ativo:boolean',
        [
          'class' => 'yii\grid\ActionColumn',
          'controller' => 'pergunta',
        ],
      ],
    ])?>
</div>
