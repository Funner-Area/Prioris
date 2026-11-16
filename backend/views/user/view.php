<?php

use yii\helpers\Html;
use yii\widgets\DetailView;
use common\models\User; //adicionado para o status ativo aparecer

/** @var yii\web\View $this */
/** @var common\models\User $model */

$this->title = $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Users', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="user-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Update', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Delete', ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'Tem certeza que quer deletar este utilizador?',
                'method' => 'post',
            ],
        ]) ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            //'id',
            'username',
            'email',
            'role',
            //'auth_key',
            //'password_hash',
            //'password_reset_token',
            //'status',
            [
                    'attribute' => 'status',
                    'label' => 'Status',
                    'value' => function(User $model){
                        //return $model->status == 10 ? 'Ativo' : 'Deletado';
                        if($model->status == 10){
                            return 'Ativo';
                        } elseif ($model->status == 0){
                            return 'Deletado';
                        } else {
                            return 'Inativo';
                        }
                    }
            ],
            //'created_at',
            //'updated_at',
            //'verification_token',
        ],
    ]) ?>

</div>
