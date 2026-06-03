<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use app\models\Productos;

/** @var yii\web\View $this */
/** @var app\models\Inventariomovimientos $model */
/** @var yii\widgets\ActiveForm $form */

$this->registerCss("
    .form-label {
        font-weight: 600;
        color: #495057;
        font-size: 0.9rem;
    }
    .custom-input, .custom-select {
        border-radius: 8px !important;
        padding: 10px 14px;
        border: 1px solid #ced4da;
        font-size: 0.95rem;
        transition: all 0.2s;
    }
    .custom-input:focus, .custom-select:focus {
        border-color: #E30613 !important;
        box-shadow: 0 0 0 0.25rem rgba(227, 6, 19, 0.15) !important;
    }
");
?>

<div class="inventariomovimientos-form">

    <?php $form = ActiveForm::begin(); ?>

    <div class="row">
        <div class="col-md-6 mb-4">
        <?= $form->field($model, 'id_producto', [
            'labelOptions' => ['class' => 'form-label'],
        ])->dropDownList(
            ArrayHelper::map(Productos::find()->asArray()->all(), 'id_producto', 'nombre_producto'),
            ['prompt' => '--- Seleccione un Producto ---', 'class' => 'form-select custom-select']
        ) ?>
        </div>

        <div class="col-md-6 mb-4">
            <?= $form->field($model, 'tipo_movimiento', [
                'labelOptions' => ['class' => 'form-label'],
            ])->dropDownList([ 
                'INGRESO' => '📥 INGRESO', 
                'EGRESO' => '📤 EGRESO', 
            ], ['prompt' => '--- Seleccione el Tipo ---', 'class' => 'form-select custom-select']) ?>
        </div>
    </div>

    <div class="row">
        <div class="col-md-4 mb-4">
            <?= $form->field($model, 'cantidad', [
                'labelOptions' => ['class' => 'form-label'],
            ])->textInput(['type' => 'number', 'min' => 1, 'class' => 'form-control custom-input']) ?>
        </div>

        <div class="col-md-8 mb-4">
            <?= $form->field($model, 'motivo', [
                'labelOptions' => ['class' => 'form-label'],
            ])->textInput(['maxlength' => true, 'placeholder' => 'Ej: Abastecimiento inicial, Merma, etc.', 'class' => 'form-control custom-input']) ?>
        </div>
    </div>

    <div class="form-group border-top pt-3 d-flex gap-2">
        <?= Html::submitButton('💾 Guardar Movimiento', [
            'class' => 'btn btn-danger fw-bold px-4 py-2',
            'style' => 'background-color: #E30613; border: none; border-radius: 8px;'
        ]) ?>
        <?= Html::a('Cancelar', ['index'], [
            'class' => 'btn btn-light fw-semibold px-4 py-2 border',
            'style' => 'border-radius: 8px;'
        ]) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>