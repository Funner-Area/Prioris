<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var common\models\Triagem $triagem */
/** @var common\models\FormularioClinico $formulario */

$this->title = 'Formulário clínico: ' . $triagem->utente->username;
?>
<div class="container py-5" style="max-width: 720px">

    <p><?= Html::a('← Voltar ao atendimento', ['ver', 'id' => $triagem->id], ['class' => 'btn btn-link p-0']) ?></p>

    <h1 class="mb-4"><?= Html::encode($this->title) ?></h1>

    <?php
        /* aqui é um ActiveForm normal, igual aos do Gii,
           basicamente os nomes dos campos e as labels vêm do model FormularioClinico
           e se uma regra falhar (ex: tensão "12-8") o erro aparece por baixo do campo */
    ?>
    <?php $form = ActiveForm::begin(); ?>

    <h4>Sinais vitais</h4>
    <div class="row">
        <div class="col-md-4"><?= $form->field($formulario, 'tensao_arterial')->textInput(['placeholder' => '120/80']) ?></div>
        <div class="col-md-4"><?= $form->field($formulario, 'frequencia_cardiaca')->input('number') ?></div>
        <div class="col-md-4"><?= $form->field($formulario, 'frequencia_respiratoria')->input('number') ?></div>
        <?php //o step 0.1 deixa escrever 37.5 (sem ele o browser só aceita números inteiros) ?>
        <div class="col-md-4"><?= $form->field($formulario, 'temperatura')->input('number', ['step' => '0.1']) ?></div>
        <div class="col-md-4"><?= $form->field($formulario, 'saturacao_oxigenio')->input('number') ?></div>
    </div>

    <h4 class="mt-3">Avaliação</h4>
    <?= $form->field($formulario, 'diagnostico')->textarea(['rows' => 3]) ?>
    <?= $form->field($formulario, 'observacao')->textarea(['rows' => 3]) ?>

    <?= Html::submitButton('Guardar', ['class' => 'btn btn-success']) ?>

    <?php ActiveForm::end(); ?>
</div>
