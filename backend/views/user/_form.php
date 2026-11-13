<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var common\models\User $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="user-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'username')->textInput() ?>
    <?= $form->field($model, 'email')->textInput() ?>

    <div class="mb-3">
        <?= Html::label('Password', 'password', ['class' => 'form-label']) ?>
        <?= Html::passwordInput('password', '', [
                'id' => 'password',
                'class' => 'form-control',
                'required' => $model->isNewRecord, // obrigatória só ao criar
        ]) ?>
    </div>

    <!--CRIA UM DROPDOWN PARA ATRIBUIR ROLE AO CRIAR/EDITAR UTILIZADOR -->
    <?= $form->field($model, 'role')->dropDownList([
            'utente' => 'Utente',
            'admin' => 'Admin',
            'medico' => 'Medico',
    ], ['options' => ['utente' => ['selected' => true]]]) ?> <!--AQUI AO CRIAR ELE DEIXA A ROLE DEFAULT-->
    </br>




    <div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>
    <br>
    <?= Html::a('Delete', ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                    'confirm' => 'Tem certeza que quer deletar este utilizador?',
                    'method' => 'post',
            ],
    ]) ?>

    <?php ActiveForm::end(); ?>

</div>
