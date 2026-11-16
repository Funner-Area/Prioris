<?php

use common\models\User;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var backend\models\UserSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Users';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="user-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Create User', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([

        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            //'id',
            'username',
            //'auth_key',
            //'password_hash',
            //'password_reset_token',
            'email:email',
            //AQUI OS TRADUZIMOS OS STATUS AO INVES DE APARECER NUMEROS, APARECE LETRAS
            [
                'attribute' => 'status',
                'label' => 'Status',
                'value' => function(User $model){
                    return $model->status == 10 ? 'Ativo' : 'Deletado';
                }
            ],
            //AQUI ELE LISTA AS ROLES DE CADA UTILIZADOR (APENAS UMA ROLE) E CASO NÃO TENHA, NA GRIDVIEW VAI APARECER "-"
            [
                'label' => 'Role',
                'value' => function(User $model){
                    $roles = Yii::$app->authManager->getRolesByUser($model->id);
                    return $roles ? array_keys($roles)[0] : '-';
                }
            ],
            //'status',
            'created_at',
            'updated_at',
            //'verification_token',
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, User $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'id' => $model->id]);
                },

                 'visibleButtons' => [
                     'update' => function(User $model){
                         return $model->id != Yii::$app->user->id; //se o user q clicamos for igual ao nosso, o botão some
                     },
                     'delete' => function(User $model){
                        return $model->id != Yii::$app->user->id;
                     }
                 ]
            ],
        ],
    ]); ?>


</div>
