<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var common\models\Fluxograma $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="fluxograma-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'nome')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'descricao')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'ativo')->textInput() ?>

    <div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>

<h3>Perguntas</h3>

<p>
    <?= HTML::a('+ Adicionar pergunta',
        ['pergunta/create', 'id_fluxograma' => $model->id],
        ['class' => 'btn btn-success']
    )?>
</p>
