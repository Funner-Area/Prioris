<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use common\models\Pergunta;
use yii\helpers\ArrayHelper;

/** @var yii\web\View $this */
/** @var common\models\OpcaoResposta $model */
/** @var yii\widgets\ActiveForm $form */
$pergunta = $model->pergunta;

$perguntas = Pergunta::find()->where(['id_fluxograma' => $pergunta->id_fluxograma, 'ativo' => 1])
    ->andWhere(['>', 'ordem', $pergunta->ordem])
    ->orderBy('ordem')
    ->all();

$perguntasSeguintes = [];
foreach($perguntas as $p){
    $perguntasSeguintes[$p->id] = $p->ordem . '. ' . $p->texto;
}

?>

<div class="opcao-resposta-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'texto')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'pontuacao')->input('number') ?>

    <?= $form->field($model, 'alerta_grave')->checkbox() ?>

    <?= $form->field($model, 'id_pergunta_seguinte')->dropDownList(
        $perguntasSeguintes,
        ['prompt' => 'Siga a ordem normal']
    )->label('Pergunta Seguinte') ?>

    <?= $form->field($model, 'ativa')->checkbox() ?>

    <div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
