<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use common\models\User;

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

    <!--CRIA UM DROPDOWN PARA ATRIBUIR ROLE AO CRIAR/EDITAR UTILIZADOR-->
    <?= $form->field($model, 'role')->dropDownList([
            'utente' => 'Utente',
            'admin' => 'Admin',
            'medico' => 'Medico',
    ])?>


    <?php if(!$model->isNewRecord): ?> <!-- isso aqui aparece quando NAO está criando  -->
        <?= $form->field($model, 'status')->dropDownList([
                User::STATUS_ACTIVE => 'Ativo',
                User::STATUS_INACTIVE => 'Inativo',
                User::STATUS_DELETED => 'Deletado'
        ])?>
    <?php endif; ?>

    <div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>
    <br>

    <?php ActiveForm::end(); ?>

</div>
