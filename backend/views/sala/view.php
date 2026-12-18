<?php

use yii\helpers\Html;
use yii\widgets\DetailView;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var common\models\Sala $model */
/** @var yii\data\ActiveDataProvider $medicos */
/** @var array $listaMedicos */

$this->title = $model->localizacao;
$this->params['breadcrumbs'][] = ['label' => 'Salas', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="sala-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Editar', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
    </p>
    <?php foreach (Yii::$app->session->getAllFlashes() as $tipo => $mensagem): ?>
        <?php if ($tipo === 'error'): ?>
            <div class="alert alert-danger"><?= Html::encode($mensagem) ?></div>
        <?php else: ?>
            <div class="alert alert-success"><?= Html::encode($mensagem) ?></div>
        <?php endif; ?>
    <?php endforeach; ?>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            'localizacao',
            'ativa:boolean', //tradução = mostra "Sim"/"Não" em vez de 1/0
        ],
    ]) ?>

    <?php
        /*
        MASTER/DETAIL: os médicos desta sala (os "filhos").
        a ligação está no user_profile.id_sala
        */
    ?>
    <h3>Médicos nesta sala</h3>

    <?= GridView::widget([
        'dataProvider' => $medicos,
        'summary' => '',
        'emptyText' => 'Nenhum médico nesta sala.',
        'columns' => [
            'nome',
            [
                'label' => 'Utilizador',
                //tradução = vai ao user deste perfil (relação getUser) buscar o username
                'value' => function ($perfil) {
                    return $perfil->user->username;
                },
            ],
            [
                'label' => '',
                'format' => 'raw', //raw porque é um botão (html), senão aparecia o código em texto
                'value' => function ($perfil) use ($model) {
                    /* aqui o botão manda um POST para o desassociar,
                       basicamente o id da sala vai no url e o id do médico vai escondido no POST */
                    return Html::a('Tirar da sala', ['desassociar', 'id' => $model->id], [
                        'class' => 'btn btn-danger btn-xs',
                        'data' => [
                            'method' => 'post',
                            'params' => ['id_medico' => $perfil->user_id],
                            'confirm' => 'Tirar este médico da sala?',
                        ],
                    ]);
                },
            ],
        ],
    ]) ?>

    <h3>Associar médico</h3>
    <?php
        /* aqui o formulário para pôr um médico nesta sala,
           basicamente o dropdown tem os médicos todos (o $listaMedicos que vem do controller)
           e manda o escolhido no POST com o nome id_medico */
    ?>
    <?= Html::beginForm(['associar', 'id' => $model->id], 'post', ['class' => 'form-inline']) ?>
        <?= Html::dropDownList('id_medico', null, $listaMedicos, ['class' => 'form-control', 'prompt' => 'Escolha o médico']) ?>
        <?= Html::submitButton('Associar', ['class' => 'btn btn-success']) ?>
    <?= Html::endForm() ?>

</div>
