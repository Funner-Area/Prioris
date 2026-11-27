<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var common\models\Pergunta $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="pergunta-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'id_fluxograma')->textInput() ?>

    <?= $form->field($model, 'texto')->textarea(['rows' => 6]) ?>

    <?= $form->field($model, 'ordem')->textInput() ?>

    <?= $form->field($model, 'obrigatoria')->textInput() ?>

    <?= $form->field($model, 'ativo')->textInput() ?>

    <div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
