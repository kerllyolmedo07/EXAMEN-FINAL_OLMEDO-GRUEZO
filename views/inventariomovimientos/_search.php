<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\InventariomovimientosSearch $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="inventariomovimientos-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
        'options' => [
            'data-pjax' => 1
        ],
    ]); ?>

    <?= $form->field($model, 'id_movimiento') ?>

    <?= $form->field($model, 'id_producto') ?>

    <?= $form->field($model, 'tipo_movimiento') ?>

    <?= $form->field($model, 'cantidad') ?>

    <?= $form->field($model, 'fecha_movimiento') ?>

    <div class="form-group mt-2">
        <?= Html::submitButton('Buscar', ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton('Limpiar Filtros', ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>