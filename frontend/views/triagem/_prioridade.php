<?php
use yii\helpers\Html;

/** @var common\models\Prioridade|null $prioridade */
//etiqueta com a cor e o nome da prioridade, é usada em várias páginas do médico
if ($prioridade === null) {
    echo '<span class="text-muted">-</span>';
    return;
}
?>
<span class="badge" style="background-color: <?= Html::encode($prioridade->cor) ?>; font-size: .85rem">
    <?= Html::encode($prioridade->nome) ?>
</span>
