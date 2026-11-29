<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var common\models\OpcaoResposta $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="opcao-resposta-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'id_pergunta')->textInput() ?>

    <?= $form->field($model, 'texto')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'pontuacao')->textInput() ?>

    <?= $form->field($model, 'alerta_grave')->textInput() ?>

    <?= $form->field($model, 'id_pergunta_seguinte')->textInput() ?>

    <?= $form->field($model, 'ativa')->textInput() ?>

    <div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
