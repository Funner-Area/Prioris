<?php

use yii\helpers\Html;
use common\models\Triagem;

/** @var yii\web\View $this */
/** @var common\models\Triagem $triagem */

$this->title = 'Resultado da pré-triagem';
/*
    aqui é a página que o utente vê depois de enviar a pré-triagem.
    basicamente vai mudando conforme o médico mexe na triagem: primeiro mostra a prioridade sugerida
    (provisória), depois de confirmada mostra a confirmada, o estado e a posição na fila.
    o $triagem vem do actionResultado do PreTriagemController
*/

//se o médico ja confirmou mostra a confirmada, senão mostra a sugerida (que ainda é provisória)
$prioridade = $triagem->prioridadeConfirmada;
    //tradução = vai pela relação buscar a prioridade confirmada (null se o médico ainda não confirmou)
$confirmada = true;
    //esta variável serve para depois saber que texto mostrar ("confirmada" ou "sugerida")
if ($prioridade === null) {
    $prioridade = $triagem->prioridadeSugerida;
    $confirmada = false;
}
?>
<div class="container py-5" style="max-width: 720px">

    <h1 class="mb-4"><?= Html::encode($this->title) ?></h1>

    <!-- se alguma resposta teve alerta grave o aviso do 112 aparece aqui também -->
    <?php if ($triagem->risco_grave): ?>
        <div class="alert alert-danger">
            <strong>Atenção:</strong> as suas respostas indicam uma situação que pode ser grave.
            Se se sentir em perigo, ligue já para o <a href="tel:112" class="alert-link">112</a>.
        </div>
    <?php endif; ?>

    <?php if ($triagem->estado === Triagem::ESTADO_CANCELADA): ?>
        <div class="alert alert-secondary">Esta pré-triagem foi cancelada.</div>
        <!-- se foi cancelada não mostra prioridade nenhuma, por isso é o primeiro if -->

    <?php elseif ($prioridade !== null): ?>
        <!-- mostra a cor e o nome, para não depender só da cor -->
        <div class="card mb-3">
            <div class="card-body d-flex align-items-center gap-3">
                <!-- a bolinha com a cor da prioridade, a cor vem da coluna cor da tabela prioridade -->
                <span style="display:inline-block; width:48px; height:48px; border-radius:50%;
                             background-color: <?= Html::encode($prioridade->cor) ?>"></span>
                <div>
                    <?php if ($confirmada): ?>
                        <div class="text-muted small">Prioridade confirmada</div>
                    <?php else: ?>
                        <div class="text-muted small">Prioridade sugerida</div>
                    <?php endif; ?>
                    <div class="fs-3 fw-bold"><?= Html::encode($prioridade->nome) ?></div>
                    <div class="text-muted">Tempo-alvo de atendimento: <?= $prioridade->tempo_alvo_min ?> min</div>
                </div>
            </div>
        </div>

        <!-- enquanto o médico não confirmar avisa que é provisória -->
        <?php if (!$confirmada): ?>
            <p class="text-muted">
                Esta prioridade é <strong>provisória</strong> e vai ser confirmada por um profissional de saúde.
            </p>
        <?php endif; ?>

    <?php else: ?>
        <!-- se não encontrou prioridade para os pontos (não devia acontecer) mostra só esta mensagem -->
        <div class="alert alert-info">
            A sua pré-triagem foi submetida e vai ser avaliada por um profissional de saúde.
        </div>
    <?php endif; ?>

    <!-- estado e posição na fila. o nomeEstado() transforma em_espera em "Na fila de espera" -->
    <?php if ($triagem->estado !== Triagem::ESTADO_CANCELADA): ?>
        <p><strong>Estado:</strong> <?= Html::encode($triagem->nomeEstado()) ?></p>
    <?php endif; ?>

    <!-- o posicaoNaFila() só devolve número quando está em_espera, nos outros estados dá null e isto não aparece -->
    <?php if ($triagem->posicaoNaFila() !== null): ?>
        <div class="alert alert-primary">
            Está na posição <strong><?= $triagem->posicaoNaFila() ?></strong> da fila de atendimento.
        </div>
    <?php endif; ?>

    <!-- o médico marcou como ausente (chamou e ele não estava) -->
    <?php if ($triagem->estado === Triagem::ESTADO_AUSENTE): ?>
        <div class="alert alert-warning">
            Foi chamado e não estava presente. Dirija-se à receção.
        </div>
    <?php endif; ?>

    <!-- depois de cancelar já pode fazer outra, porque a cancelada já não conta como ativa -->
    <?php if ($triagem->estado === Triagem::ESTADO_CANCELADA): ?>
        <?= Html::a('Fazer nova pré-triagem', ['index'], ['class' => 'btn btn-primary']) ?>
    <?php endif; ?>

</div>
