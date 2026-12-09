<?php

use yii\helpers\Html;
use yii\grid\GridView;
use common\models\Triagem;

/** @var yii\web\View $this */
/** @var common\models\Triagem $triagem */
/** @var yii\data\ActiveDataProvider $respostas */
/** @var array $prioridades */

/*
    aqui é a página onde o médico abre uma triagem (vem do botão Avaliar ou do Ver da fila).
    basicamente tem 3 partes: os dados da triagem, as respostas que o utente deu (master/detail)
    e em baixo o formulário para confirmar/alterar a prioridade e os botões do estado.
    o $triagem, o $respostas e o $prioridades vêm do actionVer do TriagemController
*/

$this->title = 'Triagem #' . $triagem->id;

//o dropdown começa na sugerida se ainda não foi confirmada, senão começa na confirmada
if ($triagem->estado === Triagem::ESTADO_SUBMETIDA) {
    $selecionada = $triagem->id_prioridade_sugerida;
    $tituloForm = 'Confirmar prioridade';
} else {
    $selecionada = $triagem->id_prioridade_confirmada;
    $tituloForm = 'Alterar prioridade';
}
?>
<div class="container py-5">

    <p>
        <?= Html::a('← Por confirmar', ['por-confirmar'], ['class' => 'btn btn-link p-0 me-3']) ?>
        <?= Html::a('← Fila', ['fila'], ['class' => 'btn btn-link p-0']) ?>
    </p>

    <h1 class="mb-4"><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_mensagens') ?>
        <!-- tradução = mostra as mensagens do setFlash (ex: erro da justificação) -->

    <!-- se alguma resposta tinha alerta grave avisa o médico logo no topo -->
    <?php if ($triagem->risco_grave): ?>
        <div class="alert alert-danger"><strong>Risco grave:</strong> o utente escolheu respostas com alerta grave.</div>
    <?php endif; ?>

    <!-- dados da triagem, o utente, a prioridadeSugerida e a prioridadeConfirmada vêm pelas relações -->
    <table class="table">
        <tr><th style="width: 220px">Utente</th><td><?= Html::encode($triagem->utente->username) ?></td></tr>
        <tr><th>Queixa</th><td><?= Html::encode($triagem->queixa_principal) ?></td></tr>
        <tr><th>Sintomas</th><td><?= Html::encode($triagem->sintomas) ?></td></tr>
        <tr><th>Enviada em</th><td><?= Html::encode($triagem->data_submissao) ?></td></tr>
        <tr><th>Estado</th><td><?= Html::encode($triagem->nomeEstado()) ?></td></tr>
        <tr><th>Pontos</th><td><?= $triagem->pontuacao_total ?></td></tr>
        <tr><th>Prioridade sugerida</th><td><?= $this->render('_prioridade', ['prioridade' => $triagem->prioridadeSugerida]) ?></td></tr>
        <tr><th>Prioridade confirmada</th><td><?= $this->render('_prioridade', ['prioridade' => $triagem->prioridadeConfirmada]) ?></td></tr>
        <!-- a justificação e a última alteração só aparecem se existirem -->
        <?php if ($triagem->justificacao_alteracao): ?>
            <tr><th>Justificação</th><td><?= Html::encode($triagem->justificacao_alteracao) ?></td></tr>
        <?php endif; ?>
        <?php if ($triagem->medicoAlteracao !== null): ?>
            <tr>
                <th>Última alteração</th>
                <td><?= Html::encode($triagem->medicoAlteracao->username) ?> em <?= Html::encode($triagem->data_alteracao) ?></td>
            </tr>
        <?php endif; ?>
    </table>

    <!--
        as respostas do utente (master/detail): o pai é a triagem e os filhos são as respostas_triagem.
        cada $resposta só tem ids, por isso vai pelas relações pergunta e opcao buscar o texto e os pontos
    -->
    <h3 class="mt-4">Respostas da pré-triagem</h3>
    <?= GridView::widget([
        'dataProvider' => $respostas,
        'tableOptions' => ['class' => 'table table-sm'],
        'summary' => '',
        'columns' => [
            [
                'label' => 'Pergunta',
                'value' => function ($resposta) {
                    return $resposta->pergunta->texto;
                },
            ],
            [
                'label' => 'Resposta',
                'value' => function ($resposta) {
                    return $resposta->opcao->texto;
                },
            ],
            [
                'label' => 'Pontos',
                'value' => function ($resposta) {
                    return $resposta->opcao->pontuacao;
                },
            ],
            [
                'label' => 'Alerta grave',
                'format' => 'raw',
                'value' => function ($resposta) {
                    if ($resposta->opcao->alerta_grave) {
                        return '<span class="badge bg-danger">Sim</span>';
                    }
                    return '';
                },
            ],
        ],
    ]) ?>

    <!--
        confirmar / alterar a prioridade, só aparece se ainda está submetida ou em_espera
        (depois de chamada ou concluída já não dá para mexer na prioridade).
        o form manda o id_prioridade e a justificacao por POST para o actionConfirmar
    -->
    <?php if ($triagem->estado === Triagem::ESTADO_SUBMETIDA || $triagem->estado === Triagem::ESTADO_EM_ESPERA): ?>
        <div class="card mt-4">
            <div class="card-body">
                <h4 class="card-title"><?= $tituloForm ?></h4>

                <?= Html::beginForm(['confirmar', 'id' => $triagem->id], 'post') ?>
                    <div class="mb-3">
                        <label class="form-label">Prioridade</label>
                        <?= Html::dropDownList('id_prioridade', $selecionada, $prioridades, ['class' => 'form-select']) ?>
                            <!-- tradução = dropdown com o nome 'id_prioridade', já com a $selecionada escolhida, e as opções do $prioridades -->
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Justificação (obrigatória se mudar a prioridade)</label>
                        <?= Html::textarea('justificacao', '', ['class' => 'form-control', 'rows' => 3]) ?>
                    </div>
                    <?= Html::submitButton($tituloForm, ['class' => 'btn btn-primary']) ?>
                <?= Html::endForm() ?>
            </div>
        </div>
    <?php endif; ?>

    <!--
        mudar o estado: os botões mandam um POST para o actionEstado com o estado novo nos params.
        em espera só pode ir para ausente, e ausente só pode voltar para em espera
    -->
    <div class="mt-4">
        <?php if ($triagem->estado === Triagem::ESTADO_EM_ESPERA): ?>
            <?= Html::a('Marcar como ausente', ['estado', 'id' => $triagem->id], [
                'class' => 'btn btn-outline-secondary',
                'data' => [
                    'method' => 'post',
                    'params' => ['estado' => Triagem::ESTADO_AUSENTE], //manda o estado novo no POST
                    'confirm' => 'Marcar este utente como ausente?',
                ],
            ]) ?>
        <?php endif; ?>

        <?php if ($triagem->estado === Triagem::ESTADO_AUSENTE): ?>
            <?= Html::a('Voltar a pôr na fila', ['estado', 'id' => $triagem->id], [
                'class' => 'btn btn-outline-primary',
                'data' => [
                    'method' => 'post',
                    'params' => ['estado' => Triagem::ESTADO_EM_ESPERA],
                ],
            ]) ?>
        <?php endif; ?>
    </div>

</div>
