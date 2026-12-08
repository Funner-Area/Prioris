<?php

use yii\helpers\Html;
use yii\widgets\DetailView;
use yii\grid\GridView;
use common\models\Fluxograma;

/** @var yii\web\View $this */
/** @var common\models\Fluxograma $model */

$this->title = $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Fluxogramas', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="fluxograma-view">


    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Update', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Delete', ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'Are you sure you want to delete this item?',
                'method' => 'post',
            ],
        ]) ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            'nome',
            'descricao',
            //'ativo',
            [
                'attribute' => 'Ativo',
                'label' => 'Status',

                'value' => function(Fluxograma $model){
                    if($model->ativo == 10){
                        return 'Desativado';
                    } else {
                        return 'Ativo';
                    }
                }
            ],
            'data_criacao',
        ],
    ]) ?>

    <?php
        /*
            até aqui são os dados do fluxograma (o "pai", no DetailView).
            daqui para baixo é o MASTER/DETAIL: as perguntas deste fluxograma (os "filhos").
            é isto que faz "um crud ficar dentro do outro"
        */
    ?>
    <h3>Perguntas</h3>

    <p>
        <?php
            /*
                MASTER/DETAIL: o botão leva o id do pai no url.
                vai para pergunta/create?id_fluxograma=3, assim a pergunta nova já fica
                ligada a este fluxograma sem o admin ter de escrever o id à mão
            */
        ?>
        <?= HTML::a('Adicionar pergunta',
            ['pergunta/create', 'id_fluxograma' => $model->id],
            ['class' => 'btn btn-success']
        )?>
    </p>

    <?php
        /*
            MASTER/DETAIL: a view do pai mostra a tabela dos filhos.
            o $perguntas veio do actionView do FluxogramaController (parte 1)
        */
    ?>
    <?= GridView::widget([
          'dataProvider' => $perguntas,
            //tradução = a lista das perguntas que o controlador mandou
          'columns' => [
            'ordem',
            'texto',
            'obrigatoria:boolean',
            'ativo:boolean',
            [
              'class' => 'yii\grid\ActionColumn',
              'controller' => 'pergunta',
                //tradução = os botões ver/editar/desativar vão para o PerguntaController
                /*
                    sem isto os botões iam para o controlador desta página (o fluxograma),
                    e o "editar" da pergunta 5 abria o fluxograma 5 em vez da pergunta 5
                */
              'template' => '{subir} {descer} {view} {update} {delete}',
                //tradução = os botões que aparecem e por que ordem, o subir e o descer fui eu que inventei
              'buttons' => [
                //seta para subir a pergunta uma posição
                'subir' => function ($url, $model, $key) {
                    return Html::a('↑', ['pergunta/mover', 'id' => $model->id, 'direcao' => 'subir'], [
                        'title' => 'Subir',
                        'data-method' => 'post',
                    ]);
                },
                //seta para descer a pergunta uma posição
                'descer' => function ($url, $model, $key) {
                    return Html::a('↓', ['pergunta/mover', 'id' => $model->id, 'direcao' => 'descer'], [
                        'title' => 'Descer',
                        'data-method' => 'post',
                    ]);
                },
              ],
            ],
          ],
        ])?>
</div>
