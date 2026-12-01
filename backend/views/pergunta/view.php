<?php

use yii\helpers\Html;
use yii\widgets\DetailView;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var common\models\Pergunta $model */

$this->title = $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Perguntas', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<p>
  <?= Html::a('Voltar ao fluxograma',
      ['fluxograma/view', 'id' => $model->id_fluxograma],
      ['class' => 'btn btn-default']
  )?>

</p>
<div class="pergunta-view">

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
            'id_fluxograma',
            'texto:ntext',
            'ordem',
            'obrigatoria',
            'ativo',
        ],
    ]) ?>

    <?php
        /*
            daqui para baixo é o MASTER/DETAIL Pergunta -> Opções:
            os dados da pergunta (o "pai") estão em cima no DetailView,
            e aqui por baixo aparecem as opções desta pergunta (os "filhos")
        */
    ?>
    <h3>Opções de resposta</h3>

    <p>
        <?php
            //MASTER/DETAIL (parte 3 de 4): o botão leva o id da pergunta no url (opcao-resposta/create?id_pergunta=5)
        ?>
        <?= Html::a('+ Adicionar opção',
            ['opcao-resposta/create', 'id_pergunta' => $model->id],
            ['class' => 'btn btn-success']) ?>
    </p>

    <?php
        //MASTER/DETAIL (parte 2 de 4): a tabela das opções, o $opcoes veio do actionView do PerguntaController
    ?>
    <?= GridView::widget([
    'dataProvider' => $opcoes,
    'columns' => [
        'texto',
        'pontuacao',
        'alerta_grave:boolean',
        [
            'attribute' => 'id_pergunta_seguinte',
            'label' => 'Salta para',
            'value' => function ($opcao) {
                $seguinte = $opcao->perguntaSeguinte;

                if ($seguinte === null) {
                    return '(segue a ordem)';
                }
                return $seguinte->ordem . '. ' . $seguinte->texto;
            },
        ],
        'ativa:boolean',
        [
            'class' => 'yii\grid\ActionColumn',
            'controller' => 'opcao-resposta',
                //tradução = os botões ver/editar/desativar vão para o OpcaoRespostaController
        ],
    ],
]) ?>

</div>
