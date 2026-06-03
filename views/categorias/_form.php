<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\Categorias $model */
/** @var yii\widgets\ActiveForm $form */

$this->registerCss("
    .form-label {
        font-weight: 600;
        color: #495057;
        font-size: 0.9rem;
    }
    .custom-input {
        border-radius: 8px !important;
        padding: 10px 14px;
        border: 1px solid #ced4da;
        font-size: 0.95rem;
        transition: all 0.2s;
    }
    .custom-input:focus {
        border-color: #E30613 !important;
        box-shadow: 0 0 0 0.25rem rgba(227, 6, 19, 0.15) !important;
    }
");
?>

<div class="categorias-form">

    <?php $form = ActiveForm::begin([
        'options' => ['class' => 'needs-validation']
    ]); ?>

    <div class="row">
        <div class="col-md-6 mb-4">
            <?= $form->field($model, 'nombre_categoria', [
                'labelOptions' => ['class' => 'form-label'],
            ])->textInput([
                'maxlength' => true, 
                'class' => 'form-control custom-input',
                'placeholder' => 'Ej. Línea Blanca, Tecnología...'
            ]) ?>
        </div>
    </div>

    <div class="row">
        <div class="col-12 mb-4">
            <?= $form->field($model, 'descripcion', [
                'labelOptions' => ['class' => 'form-label'],
            ])->textarea([
                'rows' => 4, 
                'class' => 'form-control custom-input',
                'placeholder' => 'Añade una descripción detallada sobre los artículos de esta categoría...'
            ]) ?>
        </div>
    </div>

    <div class="form-group border-top pt-3 d-flex gap-2">
        <?= Html::submitButton('💾 Guardar Categoría', [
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