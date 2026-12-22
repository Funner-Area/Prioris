<?php

use yii\helpers\Html;

/** @var common\models\Prioridade[] $prioridades */

$this->title = 'O que significa cada cor';
?>
<div class="site-prioridades">
    <h1><?= Html::encode($this->title) ?></h1>

    <table class="table" style="max-width: 600px">
        <tr><th>Cor</th><th>Prioridade</th><th>Tempo-alvo</th></tr>
        <?php foreach ($prioridades as $prioridade): ?>
            <tr>
                <td>
                    <!-- o quadrado com a cor que o admin definiu (ex: #ffcc00) -->
                    <span style="display:inline-block; width:24px; height:24px; border-radius:4px; background: <?= Html::encode($prioridade->cor) ?>"></span>
                </td>
                <td><?= Html::encode($prioridade->nome) ?></td>
                <td><?= $prioridade->tempo_alvo_min ?> min</td>
            </tr>
        <?php endforeach; ?>
    </table>
</div>
