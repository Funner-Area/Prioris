<?php

/** @var yii\web\View $this */

use yii\helpers\Html;

$this->title = 'About';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="site-about">
    <h1><?= Html::encode($this->title) ?></h1>

    <p>O <strong>Prioris</strong> é um sistema de gestão de triagem e filas de espera para serviços de saúde.
        O objetivo é garantir que cada utente é atendido pela ordem certa, de acordo com a gravidade do seu caso,
        e não apenas pela ordem de chegada.</p>

    <p>Antes de chegar, o utente faz uma pré-triagem online, respondendo a algumas perguntas sobre os seus sintomas.
        Com base nessa informação, o sistema sugere uma prioridade, que depois é confirmada ou ajustada pelo médico.
        O utente pode acompanhar o seu estado e recebe uma notificação quando estiver perto da sua vez.</p>

    <p>O Prioris tem três tipos de utilizador:</p>
    <ul>
        <li><strong>Utente</strong>: faz a pré-triagem e acompanha a sua prioridade;</li>
        <li><strong>Médico</strong>: consulta as pré-triagens, atribui prioridades e regista os atendimentos;</li>
        <li><strong>Administrador</strong>: gere os utilizadores e o funcionamento do sistema.</li>
    </ul>

    <p>O sistema está disponível na web e numa aplicação Android.</p>
</div>