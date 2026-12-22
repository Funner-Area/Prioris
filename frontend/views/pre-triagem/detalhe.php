<?php

use yii\helpers\Html;

/** @var common\models\Triagem $triagem */
/** @var array $resumo */
/** @var array $respostas */

$this->title = 'Triagem #' . $triagem->id;
?>
<div class="pre-triagem-detalhe">
    <h1><?= Html::encode($this->title) ?></h1>

    <!-- aqui é o resumo da triagem, basicamente o mesmo array que a API vai mandar para a app -->
    <table class="table table-bordered" style="max-width: 600px">
        <tr><th>Queixa</th><td><?= Html::encode($resumo['queixa']) ?></td></tr>
        <tr><th>Sintomas</th><td><?= Html::encode($resumo['sintomas']) ?></td></tr>
        <tr><th>Estado</th><td><?= Html::encode($resumo['nome_estado']) ?></td></tr>
        <tr>
            <th>Prioridade</th>
            <td>
                <?php if ($resumo['prioridade'] === null): ?>
                    —
                <?php else: ?>
                    <?= Html::encode($resumo['prioridade']['nome']) ?>
                    <?php //tradução = se o médico ainda não confirmou, avisa que é só a sugerida ?>
                    <?php if (!$resumo['prioridade_confirmada']): ?>
                        <small class="text-muted">(sugerida, falta confirmar)</small>
                    <?php endif; ?>
                <?php endif; ?>
            </td>
        </tr>
        <?php //só aparece depois de o médico confirmar (antes disso vem null) ?>
        <?php if ($resumo['minutos_ate_triagem'] !== null): ?>
            <tr><th>Tempo até ser triado</th><td><?= Html::encode($resumo['minutos_ate_triagem']) ?> min</td></tr>
        <?php endif; ?>
        <?php //só aparece se já foi chamado para uma sala ?>
        <?php if ($resumo['sala'] !== null): ?>
            <tr><th>Sala</th><td><?= Html::encode($resumo['sala']) ?></td></tr>
        <?php endif; ?>
    </table>

    <h3>As suas respostas</h3>
    <!-- aqui são as respostas pela ordem em que respondeu, basicamente vem do listaRespostas() -->
    <table class="table table-striped" style="max-width: 600px">
        <tr><th>Pergunta</th><th>Resposta</th></tr>
        <?php foreach ($respostas as $resposta): ?>
            <tr>
                <td><?= Html::encode($resposta['pergunta']) ?></td>
                <td>
                    <?= Html::encode($resposta['resposta']) ?>
                    <?php //tradução = se esta opção era de risco grave, mostra um aviso vermelho ?>
                    <?php if ($resposta['alerta_grave']): ?>
                        <span class="badge bg-danger">alerta</span>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>

    <?= Html::a('Voltar ao histórico', ['historico'], ['class' => 'btn btn-secondary']) ?>
</div>
