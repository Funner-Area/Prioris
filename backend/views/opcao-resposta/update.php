<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var common\models\OpcaoResposta $model */

$this->title = 'Update Opcao Resposta: ' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Opcao Respostas', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="opcao-resposta-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
