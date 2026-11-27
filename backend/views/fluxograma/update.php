<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var common\models\Fluxograma $model */

$this->title = 'Update Fluxograma: ' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Fluxogramas', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="fluxograma-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
