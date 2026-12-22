<?php
use yii\helpers\Html;
use yii\grid\GridView;

/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Histórico';
?>

<div class="pre-triagem-historico">
    <h1><?= Html::encode($this->title) ?></h1>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'emptyText' => 'Ainda não fez nenhuma pré-triagem.',
        /* aqui são as colunas da tabela, basicamente sem isto o gridview mostrava todas as colunas da tabela triagem (ids e tudo) */
        'columns' => [
            [
                'label' => 'Data',
                'value' => function ($triagem) {
                    return Yii::$app->formatter->asDatetime($triagem->data_submissao, 'php:d/m/Y H:i');
                },
            ],
            'queixa_principal',
            [
                'label' => 'Prioridade',
                //tradução = a confirmada pelo médico se já houver, senão a sugerida
                'value' => function ($triagem) {
                    $prioridade = $triagem->prioridadeAtual();
                    if ($prioridade === null) {
                        return '—';
                    }
                    return $prioridade->nome;
                },
            ],
            [
                'label' => 'Estado',
                'value' => function ($triagem) {
                    return $triagem->nomeEstado();
                },
            ],
            [
                /* aqui é o botão "Ver" de cada linha, basicamente leva ao detalhe dessa triagem */
                'class' => 'yii\grid\ActionColumn',
                'template' => '{detalhe}',
                'buttons' => [
                    'detalhe' => function ($url, $triagem) {
                        return Html::a('Ver', ['detalhe', 'id' => $triagem->id], ['class' => 'btn btn-sm btn-outline-primary']);
                    },
                ],
            ],
        ],
    ]) ?>
</div>
