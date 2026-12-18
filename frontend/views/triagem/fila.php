<?php
/** @var yii\web\View $this */

use common\models\Prioridade;
use yii\data\ActiveDataProvider;

/** @var ActiveDataProvider $this */

use yii\helpers\Html;
use yii\grid\GridView;
use common\models\Triagem;

/*
    aqui é a fila de atendimento do médico: as triagens que ele já confirmou (estado em_espera).
    o $dataProvider vem do actionFila e a ordem vem do fila() do model,
    primeiro pela cor da prioridade (vermelho primeiro) e depois por quem chegou primeiro
*/

$this->title = 'Fila de Atendimento'
?>

<div class ="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="m-0"><?= Html::encode($this->title) ?></h1>

        <?php //chama o primeiro da fila, vai por POST porque cria o atendimento ?>
        <?= Html::a('Chamar próximo', ['atendimento/chamar-proximo'], [
            'class' => 'btn btn-primary btn-lg',
            'data' => ['method' => 'post'],
        ]) ?>
    </div>


    <?= $this->render('_mensagens') ?>
        <!-- tradução = mostra as mensagens do setFlash (ex: "Prioridade guardada.") -->

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'tableOptions' => ['class' => 'table table-hover align-middle'],
        'summary' => '',
            //tradução = tira o "a mostrar 1-5 de 5" que o gridview põe em cima
        'emptyText' => 'A fila está vazia',
        /*
            quem ja passou o tempo alvo da prioridade fica em destaque.
            o rowOptions é chamado para cada linha, se o excedeuTempoAlvo() der true
            a linha fica amarela (table-warning), senão fica normal
        */
        'rowOptions' => function(Triagem $model){
            if($model->excedeuTempoAlvo()){
                return ['class' => 'table-warning'];
            }
            return [];
        },

        'columns' => [
            [
                'class' => 'yii\grid\SerialColumn',
                'header' => 'Posição',
                    /*
                        a SerialColumn numera as linhas 1, 2, 3... pela ordem em que vêm da query,
                        como a query já vem ordenada pela fila, o número é a posição na fila
                    */
            ],
            [
                'label' => 'Utente',
                'value' => function (Triagem $model){
                    return $model->utente->username;
                        //tradução = vai pela relação getUtente() buscar o user e mostra o username
                },
            ],
            [
                'attribute' => 'queixa_principal',
                'label' => 'Queixa',
            ],
            [
                'label' => 'Prioridade',
                'format' => 'raw',
                'value' => function (Triagem $model){
                    return $this->render('_prioridade', ['prioridade' => $model->prioridadeConfirmada]);
                        //tradução = desenha a etiqueta com a cor da prioridade CONFIRMADA (na fila já não é a sugerida)
                },
            ],
            [
                'label' => 'A espera há',
                'format' => 'raw',
                'value' => function (Triagem $model){
                    $texto = $model->minutosEspera() . 'min';
                        //tradução = há quantos minutos o utente enviou a pré-triagem
                    if ($model->excedeuTempoAlvo()){
                        $texto .= ' <span class="badge bg-warning text-dark">tempo-alvo excedido</span>';
                            //tradução = o .= junta o aviso ao fim do texto que já lá estava
                    }
                    return $texto;
                }
            ],
            [
                'label' => '',
                'format' => 'raw',
                'value' => function (Triagem $model){
                    $ver = Html::a('Ver', ['ver', 'id' => $model->id], ['class' => 'btn btn-outline-primary btn-sm']);
                        //tradução = leva para o triagem/ver, onde dá para alterar a prioridade ou marcar ausente
                    $chamar = Html::a('Chamar', ['atendimento/chamar', 'id' => $model->id], ['class' => 'btn btn-primary btn-sm', 'data' => ['method' => 'post'],]);
                    return $ver . $chamar;
                },
            ],
        ],
    ])?>
</div>
