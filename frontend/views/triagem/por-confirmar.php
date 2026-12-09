<?php

use yii\helpers\Html;
use yii\grid\GridView;
use common\models\Triagem;

/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */

/*
    aqui é a página onde o médico vê as pré-triagens que os utentes já enviaram
    e que ainda estão à espera que ele confirme a prioridade (estado submetida).
    o $dataProvider vem do actionPorConfirmar e a ordem vem do porConfirmar() do model
*/

$this->title = 'Pré-triagens por confirmar';
?>
<div class="container py-5">

    <h1 class="mb-4"><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_mensagens') ?>
        <!-- tradução = mostra as mensagens do setFlash (sucesso/erro) -->

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'tableOptions' => ['class' => 'table table-hover align-middle'],
        'summary' => '',
            //tradução = tira o "a mostrar 1-5 de 5" que o gridview põe em cima
        'emptyText' => 'Não há pré-triagens por confirmar.',
            //tradução = o texto que aparece quando não há nenhuma

        /*
            o rowOptions é chamado para cada linha e devolve as classes html dessa linha.
            basicamente se a triagem tem risco grave a linha fica vermelha (table-danger do bootstrap),
            senão devolve um array vazio e a linha fica normal
        */
        'rowOptions' => function (Triagem $model) {
            if ($model->risco_grave) {
                return ['class' => 'table-danger'];
            }
            return [];
        },
        'columns' => [
            [
                'label' => 'Chegada',
                'value' => function (Triagem $model) {
                    return date('H:i', strtotime($model->data_submissao));
                        //tradução = pega na data de submissão e mostra só as horas e minutos (ex: 16:53)
                },
            ],
            [
                'label' => 'Utente',
                'value' => function (Triagem $model) {
                    return $model->utente->username;
                        //tradução = vai pela relação getUtente() buscar o user e mostra o username
                },
            ],
            [
                'attribute' => 'queixa_principal',
                'label' => 'Queixa',
            ],
            [
                'label' => 'Prioridade sugerida',
                'format' => 'raw',
                    //raw para o html da etiqueta aparecer como etiqueta e não como texto
                'value' => function (Triagem $model) {
                    return $this->render('_prioridade', ['prioridade' => $model->prioridadeSugerida]);
                        //tradução = usa a partial _prioridade para desenhar a etiqueta com a cor da sugerida
                },
            ],
            [
                'attribute' => 'pontuacao_total',
                'label' => 'Pontos',
            ],
            [
                'label' => 'Risco grave',
                'format' => 'raw',
                'value' => function (Triagem $model) {
                    if ($model->risco_grave) {
                        return '<span class="badge bg-danger">Sim</span>';
                    }
                    return 'Não';
                },
            ],
            [
                'label' => '',
                'format' => 'raw',
                'value' => function (Triagem $model) {
                    return Html::a('Avaliar', ['ver', 'id' => $model->id], ['class' => 'btn btn-primary btn-sm']);
                        //tradução = botão que leva para o triagem/ver desta triagem, onde o médico confirma
                },
            ],
        ],
    ]) ?>

</div>
