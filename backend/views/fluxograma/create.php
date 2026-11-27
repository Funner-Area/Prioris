<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var common\models\Fluxograma $model */

$this->title = 'Create Fluxograma';
$this->params['breadcrumbs'][] = ['label' => 'Fluxogramas', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="fluxograma-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
