<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var common\models\UserProfile $perfil */
/** @var common\models\User $user */

$this->title = 'Perfil';
?>
<div class="perfil-index">
    <h1><?= Html::encode($this->title)?></h1>
    <!-- isto não se pode alterar, por isso só se mostra -->

    <table class="table table-bordered" style="max-width: 500px">
        <tr><th>Username</th><td><?= Html::encode($user->username) ?></td></tr>
        <tr><th>Email</th><td><?= Html::encode($user->email) ?></td></tr>
    </table>

    <div style="max-width: 500px">
        <?php $form = ActiveForm::begin(); ?>
        <?= $form->field($perfil, 'nome') ?>
        <?= $form->field($perfil, 'telefone')->textInput(['maxlength' => 9]) ?>
        <?= $form->field($perfil, 'data_nascimento')->input('date') ?>
        <?php //opcional: o utente pode deixar vazio ?>
        <?= $form->field($perfil, 'num_utente')->textInput(['maxlength' => 9]) ?>
        <?= Html::submitButton('Guardar', ['class' => 'btn btn-primary']) ?>
        <?php ActiveForm::end(); ?>
    </div>

</div>
