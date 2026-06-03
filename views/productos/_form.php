<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use app\models\Categorias;

/** @var yii\web\View $this */
/** @var app\models\Productos $model */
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
    .input-group .btn-barcode {
        background-color: #6c757d;
        color: white;
        border-top-right-radius: 8px !important;
        border-bottom-right-radius: 8px !important;
        font-weight: 500;
    }
    .input-group .btn-barcode:hover {
        background-color: #495057;
    }
");
?>

<div class="productos-form">

    <?php $form = ActiveForm::begin(['options' => ['enctype' => 'multipart/form-data']]); ?>

    <div class="row">
        <div class="col-md-6 mb-4">
            <?= $form->field($model, 'codigo_barras', [
                'labelOptions' => ['class' => 'form-label'],
                'template' => "{label}\n<div class='input-group'>{input}" . 
                              "<button class='btn btn-barcode' type='button' id='btn-generar-barcode' title='Generar Código de Barras'>Generar</button>" .
                              "</div>\n{error}"
            ])->textInput([
                'maxlength' => true, 
                'id' => 'txt-codigo-barras',
                'class' => 'form-control custom-input',
                'placeholder' => 'Escanee o genere un código'
            ]) ?>
        </div>

        <div class="col-md-6 mb-4">
            <?= $form->field($model, 'nombre_producto', [
                'labelOptions' => ['class' => 'form-label'],
            ])->textInput(['maxlength' => true, 'class' => 'form-control custom-input', 'placeholder' => 'Ej: Arroz Súper Extra 1kg']) ?>
        </div>
    </div>

    <div class="row">
        <div class="col-md-4 mb-4">
            <?= $form->field($model, 'precio_venta', [
                'labelOptions' => ['class' => 'form-label'],
            ])->textInput(['type' => 'number', 'step' => '0.01', 'min' => '0.00', 'class' => 'form-control custom-input', 'placeholder' => '0.00']) ?>
        </div>

        <div class="col-md-4 mb-4">
            <?= $form->field($model, 'stock_actual', [
                'labelOptions' => ['class' => 'form-label'],
            ])->textInput(['type' => 'number', 'min' => '0', 'class' => 'form-control custom-input', 'placeholder' => '0']) ?>
        </div>

        <div class="col-md-4 mb-4">
            <?= $form->field($model, 'id_categoria', [
                'labelOptions' => ['class' => 'form-label'],
            ])->dropDownList(
                ArrayHelper::map(Categorias::find()->asArray()->all(), 'id_categoria', 'nombre_categoria'), 
                ['prompt' => '--- Seleccione la Categoría ---', 'class' => 'form-select custom-select']
            ) ?>
        </div>
    </div>

    <div class="row">
        <div class="col-12 mb-4">
            <?= $form->field($model, 'foto', [
                'labelOptions' => ['class' => 'form-label'],
            ])->fileInput(['accept' => 'image/*', 'class' => 'form-control custom-input']) ?>
        </div>
    </div>

    <div class="form-group border-top pt-3 d-flex gap-2">
        <?= Html::submitButton('💾 Guardar Producto', [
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

<?php
$script = <<< JS
$('#btn-generar-barcode').on('click', function() {
    let codigo = '786'; // Prefijo EAN-13 para Ecuador
    for (let i = 0; i < 10; i++) {
        codigo += Math.floor(Math.random() * 10);
    }
    $('#txt-codigo-barras').val(codigo);
});
JS;
$this->registerJs($script);
?>