<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var common\models\OpcaoResposta $model */

$this->title = 'Create Opcao Resposta';
$this->params['breadcrumbs'][] = ['label' => 'Opcao Respostas', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="opcao-resposta-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
