<?php

use yii\helpers\Html;
use common\models\Triagem;
use common\models\Atendimento;

/** @var yii\web\View $this */
/** @var common\models\Triagem $triagem */
/** @var common\models\Atendimento $atendimento */

/*
    aqui é a página de um atendimento, só o médico que chamou o utente consegue abrir (o findMeu no controller).
    basicamente recebe duas coisas do actionVer: a $triagem e o $atendimento dessa triagem
*/

//tradução = o título é "Atendimento: " + o username do utente
$this->title = 'Atendimento: ' . $triagem->utente->username;

/* aqui guardamos o formatter numa variável curta para não escrever Yii::$app->formatter 3 vezes,
   basicamente é ele que transforma "2026-12-18 03:27:00" em "18/12/2026 03:27"
   (e se a data for null mostra "(não definido)") */
$f = Yii::$app->formatter;
?>
<div class="container py-5" style="max-width: 820px">

    <!-- links para voltar atrás: para a fila ou para a lista dos meus atendimentos -->
    <p>
        <?= Html::a('← Fila', ['triagem/fila'], ['class' => 'btn btn-link p-0 me-3']) ?>
        <?= Html::a('← Os meus atendimentos', ['index'], ['class' => 'btn btn-link p-0']) ?>
    </p>

    <!-- Html::encode para não deixar correr código se o username tiver html/js (XSS) -->
    <h1 class="mb-4"><?= Html::encode($this->title) ?></h1>

    <?php //tradução = mostra as mensagens verde/vermelha (os setFlash do controller) ?>
    <?= $this->render('/triagem/_mensagens') ?>

    <?php
        /* aqui se o utente respondeu alguma opção com alerta grave aparece um aviso vermelho,
           basicamente o risco_grave é 1 ou 0 e foi calculado no submeter() da triagem */
    ?>
    <?php if ($triagem->risco_grave): ?>
        <div class="alert alert-danger"><strong>Risco grave:</strong> o utente escolheu respostas com alerta grave.</div>
    <?php endif; ?>

    <?php
        /* aqui os dados do atendimento,
           basicamente vêm de duas tabelas: a triagem (utente, queixa, prioridade, estado)
           e o atendimento (sala, horas, decisão) */
    ?>
    <table class="table">
        <?php //tradução = $triagem->utente vai à tabela user buscar o utente desta triagem (relação getUtente) ?>
        <tr><th style="width: 220px">Utente</th><td><?= Html::encode($triagem->utente->username) ?></td></tr>
        <tr><th>Queixa</th><td><?= Html::encode($triagem->queixa_principal) ?></td></tr>

        <?php //a etiqueta com a cor é a mesma partial que usamos na fila e no por-confirmar ?>
        <tr><th>Prioridade</th><td><?= $this->render('/triagem/_prioridade', ['prioridade' => $triagem->prioridadeConfirmada]) ?></td></tr>

        <?php //tradução = $atendimento->sala vai à tabela sala buscar a sala deste atendimento (relação getSala) ?>
        <tr><th>Sala</th><td><?= Html::encode($atendimento->sala->localizacao) ?></td></tr>
        <tr><th>Estado</th><td><?= Html::encode($triagem->nomeEstado()) ?></td></tr>

        <?php //as 3 horas: quando foi chamado, quando entrou e quando acabou (as duas últimas podem estar vazias) ?>
        <tr><th>Chamado às</th><td><?= $f->asDatetime($atendimento->data_hora_chamada, 'php:d/m/Y H:i') ?></td></tr>
        <tr><th>Início</th><td><?= $f->asDatetime($atendimento->data_hora_inicio, 'php:d/m/Y H:i') ?></td></tr>
        <tr><th>Fim</th><td><?= $f->asDatetime($atendimento->data_hora_fim, 'php:d/m/Y H:i') ?></td></tr>

        <?php //tradução = mostra o nome bonito da decisão ("Alta" em vez de "alta"), ou "-" se ainda não houver ?>
        <tr><th>Decisão</th><td><?= Html::encode($atendimento->nomeDecisao()) ?></td></tr>
    </table>

    <?php //botão para ver o que o utente respondeu na pré-triagem (abre a página ver da triagem) ?>
    <p><?= Html::a('Ver as respostas da pré-triagem', ['triagem/ver', 'id' => $triagem->id], ['class' => 'btn btn-outline-secondary btn-sm']) ?></p>

    <?php
        /* aqui a parte clínica (formulário + exames) só aparece depois de o atendimento começar,
           basicamente antes de "iniciar" o utente ainda não está na sala */
    ?>
    <?php if ($atendimento->data_hora_inicio !== null): ?>
        <?= $this->render('_clinico', [
            'triagem' => $triagem,
            'atendimento' => $atendimento,
        ]) ?>
    <?php endif; ?>

    <?php
        /*
            a página muda conforme a fase do atendimento:
            1ª fase: foi chamado mas ainda não chegou (data_hora_inicio é null) -> botões "iniciar" e "não compareceu"
            2ª fase: a consulta já começou (data_hora_inicio tem hora) -> formulário para concluir com a decisão
            se já estiver concluído o estado já não é em_atendimento, por isso não aparece nenhum dos dois
        */
    ?>

    <?php //tradução = se está em atendimento E ainda não começou ?>
    <?php if ($triagem->estado === Triagem::ESTADO_EM_ATENDIMENTO && $atendimento->data_hora_inicio === null): ?>
        <div class="alert alert-info">À espera que o utente chegue à sala.</div>

        <?php
            /* aqui os botões são links (Html::a) mas com 'method' => 'post',
               basicamente o yii transforma o clique num formulário POST escondido,
               porque o VerbFilter do controller só aceita POST no iniciar e no faltou */
        ?>
        <?= Html::a('O utente chegou: iniciar atendimento', ['iniciar', 'id' => $triagem->id], [
            'class' => 'btn btn-primary me-2',
            'data' => ['method' => 'post'],
        ]) ?>

        <?php //o 'confirm' mostra aquela janela "tem a certeza?" antes de mandar ?>
        <?= Html::a('Não compareceu', ['faltou', 'id' => $triagem->id], [
            'class' => 'btn btn-outline-secondary',
            'data' => [
                'method' => 'post',
                'confirm' => 'Marcar o utente como ausente?',
            ],
        ]) ?>
    <?php endif; ?>

    <?php //tradução = se está em atendimento E já começou ?>
    <?php if ($triagem->estado === Triagem::ESTADO_EM_ATENDIMENTO && $atendimento->data_hora_inicio !== null): ?>
        <div class="card mt-3">
            <div class="card-body">
                <h4 class="card-title">Concluir atendimento</h4>

                <?php
                    /* aqui o formulário manda para o actionConcluir,
                       basicamente o id da triagem vai no url e a decisão escolhida vai no POST com o nome "decisao"
                       (é o $this->request->post('decisao') que está no controller) */
                ?>
                <?= Html::beginForm(['concluir', 'id' => $triagem->id], 'post') ?>
                    <div class="mb-3">
                        <label class="form-label">Decisão</label>
                        <?php //tradução = dropdown com as opções do Atendimento::decisoes() (alta, internamento...) ?>
                        <?= Html::dropDownList('decisao', null, Atendimento::decisoes(), [
                            'class' => 'form-select',
                            'prompt' => 'Escolha a decisão', //a primeira opção vazia, obriga a escolher
                        ]) ?>
                    </div>
                    <?= Html::submitButton('Concluir', [
                        'class' => 'btn btn-success',
                        'data' => ['confirm' => 'Concluir este atendimento?'],
                    ]) ?>
                <?= Html::endForm() ?>
            </div>
        </div>
    <?php endif; ?>

</div>
