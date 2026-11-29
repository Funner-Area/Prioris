<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var backend\models\OpcaoRespostaSearch $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="opcao-resposta-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?= $form->field($model, 'id') ?>

    <?= $form->field($model, 'id_pergunta') ?>

    <?= $form->field($model, 'texto') ?>

    <?= $form->field($model, 'pontuacao') ?>

    <?= $form->field($model, 'alerta_grave') ?>

    <?php // echo $form->field($model, 'id_pergunta_seguinte') ?>

    <?php // echo $form->field($model, 'ativa') ?>

    <div class="form-group">
        <?= Html::submitButton('Search', ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton('Reset', ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
