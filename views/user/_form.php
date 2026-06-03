<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
?>

<div class="user-form">
    <?php $form = ActiveForm::begin(['options' => ['class' => 'row g-3']]); ?>

    <div class="col-md-6">
        <?= $form->field($model, 'username', ['labelOptions' => ['class' => 'form-label fw-bold text-secondary small']])
            ->textInput(['maxlength' => true, 'class' => 'form-control tia-filter-input', 'placeholder' => 'Nombre de usuario']) ?>
    </div>

    <div class="col-md-6">
        <?= $form->field($model, 'rol', ['labelOptions' => ['class' => 'form-label fw-bold text-secondary small']])
            ->dropDownList(['usuario' => 'Usuario', 'admin' => 'Administrador'], ['prompt' => '--- Seleccione el Rol ---', 'class' => 'form-select tia-filter-input']) ?>
    </div>

    <div class="col-12">
        <?= $form->field($model, 'password', ['labelOptions' => ['class' => 'form-label fw-bold text-secondary small']])
            ->passwordInput([
                'maxlength' => true, 
                'class' => 'form-control tia-filter-input',
                'placeholder' => $model->isNewRecord ? '********' : 'Dejar en blanco si no desea cambiarla'
            ])->label($model->isNewRecord ? 'Contraseña' : 'Cambiar Contraseña') ?>
    </div>

    <div class="col-12 border-top pt-3 mt-3 d-flex gap-2">
        <?= Html::submitButton('<i class="bi bi-save"></i> Guardar Registro', [
            'class' => 'btn btn-danger fw-bold px-4',
            'style' => 'background-color: #E30613; border: none; border-radius: 8px;'
        ]) ?>
        <?= Html::a('Cancelar', ['index'], [
            'class' => 'btn btn-light fw-semibold px-4 border',
            'style' => 'border-radius: 8px;'
        ]) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div>