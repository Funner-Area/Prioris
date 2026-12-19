<?php

use yii\helpers\Html;
use yii\widgets\DetailView;
use common\models\Exame;

/** @var yii\web\View $this */
/** @var common\models\Triagem $triagem */
/** @var common\models\Atendimento $atendimento */

/*
    a parte clínica do atendimento (aparece dentro do atendimento/ver).
    basicamente: o formulário (sinais vitais + diagnóstico) e por baixo os exames desse formulário.
    só dá para alterar com a consulta a decorrer, depois de concluída fica só a mostrar
*/
$formulario = $atendimento->formularioClinico;
$emCurso = $atendimento->isEmCurso();
?>

<h3 class="mt-4">Dados clínicos</h3>

<?php if ($formulario === null): ?>
    <?php if ($emCurso): ?>
        <div class="alert alert-warning">Ainda não preencheu o formulário clínico (é obrigatório para concluir).</div>
        <?= Html::a('Preencher formulário clínico', ['formulario', 'id' => $triagem->id], ['class' => 'btn btn-primary']) ?>
    <?php else: ?>
        <p class="text-muted">Sem dados clínicos.</p>
    <?php endif; ?>
<?php else: ?>
    <?php //tradução = o DetailView mostra cada coluna numa linha, com a label do attributeLabels() ?>
    <?= DetailView::widget([
        'model' => $formulario,
        'attributes' => [
            'tensao_arterial',
            'frequencia_cardiaca',
            'frequencia_respiratoria',
            'temperatura',
            'saturacao_oxigenio',
            'diagnostico:ntext', //ntext = respeita as mudanças de linha que o médico escreveu
            'observacao:ntext',
            'data_preenchimento:datetime',
        ],
    ]) ?>

    <?php if ($emCurso): ?>
        <?= Html::a('Editar formulário', ['formulario', 'id' => $triagem->id], ['class' => 'btn btn-outline-primary btn-sm']) ?>
    <?php endif; ?>

    <?php
        /* aqui os exames (master/detail: formulário -> exames),
           basicamente $formulario->exames é a relação hasMany que o Gii gerou */
    ?>
    <h4 class="mt-4">Exames</h4>

    <?php if (count($formulario->exames) === 0): ?>
        <p class="text-muted">Nenhum exame pedido.</p>
    <?php endif; ?>

    <?php foreach ($formulario->exames as $exame): ?>
        <div class="card mb-2">
            <div class="card-body">
                <strong><?= Html::encode($exame->nomeTipo()) ?></strong>

                <?php if ($exame->temResultado()): ?>
                    <?php //já tem resultado: só mostra ?>
                    <div class="mt-1"><?= Yii::$app->formatter->asNtext($exame->resultado_exame) ?></div>

                <?php elseif ($emCurso): ?>
                    <?php //ainda sem resultado: caixa para escrever + botão para tirar o exame ?>
                    <span class="badge bg-secondary ms-2">à espera de resultado</span>

                    <?= Html::beginForm(['resultado-exame', 'id' => $exame->id], 'post', ['class' => 'mt-2']) ?>
                        <?= Html::textarea('resultado_exame', '', ['class' => 'form-control mb-2', 'rows' => 2, 'placeholder' => 'Resultado do exame']) ?>
                        <?= Html::submitButton('Guardar resultado', ['class' => 'btn btn-success btn-sm me-1']) ?>
                        <?= Html::a('Remover', ['remover-exame', 'id' => $exame->id], [
                            'class' => 'btn btn-outline-danger btn-sm',
                            'data' => ['method' => 'post', 'confirm' => 'Remover este exame?'],
                        ]) ?>
                    <?= Html::endForm() ?>

                <?php else: ?>
                    <span class="badge bg-secondary ms-2">sem resultado</span>
                <?php endif; ?>
            </div>
        </div>
    <?php endforeach; ?>

    <?php if ($emCurso): ?>
        <?php //tradução = dropdown com os tipos do Exame::tipos() e botão para pedir ?>
        <?= Html::beginForm(['pedir-exame', 'id' => $triagem->id], 'post', ['class' => 'd-flex gap-2 mt-3', 'style' => 'max-width: 420px']) ?>
            <?= Html::dropDownList('tipo_exame', null, Exame::tipos(), ['class' => 'form-select', 'prompt' => 'Tipo de exame']) ?>
            <?= Html::submitButton('Pedir exame', ['class' => 'btn btn-primary']) ?>
        <?= Html::endForm() ?>
    <?php endif; ?>
<?php endif; ?>
