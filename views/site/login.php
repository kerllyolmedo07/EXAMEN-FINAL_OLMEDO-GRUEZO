<?php

/** @var yii\web\View $this */
/** @var yii\bootstrap5\ActiveForm $form */
/** @var app\models\LoginForm $model */

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;

$this->title = 'Iniciar Sesión';
$this->params['breadcrumbs'][] = $this->title;

$this->registerCss("
    .login-container {
        min-height: 70vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 40px 15px;
    }
    .login-card {
        background: #ffffff;
        border-radius: 16px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
        border: 1px solid #eef0f2;
        width: 100%;
        max-width: 440px;
        padding: 35px;
        transition: transform 0.2s;
    }
    .brand-icon-wrapper {
        width: 60px;
        height: 60px;
        background-color: #fff1f2;
        color: #e30613;
        font-size: 1.6rem;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        margin: 0 auto 20px auto;
    }
    .form-label {
        font-weight: 600;
        color: #495057;
        font-size: 0.9rem;
        margin-bottom: 6px;
    }
    .custom-input {
        border-radius: 8px !important;
        padding: 12px 14px;
        border: 1px solid #ced4da;
        font-size: 0.95rem;
        transition: all 0.2s;
        background-color: #f8f9fa;
    }
    .custom-input:focus {
        background-color: #ffffff;
        border-color: #E30613 !important;
        box-shadow: 0 0 0 0.25rem rgba(227, 6, 19, 0.15) !important;
    }
    .btn-tia {
        background-color: #E30613 !important;
        border: none !important;
        border-radius: 8px !important;
        padding: 12px;
        font-size: 1rem;
        transition: background-color 0.2s;
    }
    .btn-tia:hover {
        background-color: #b8050f !important;
    }
    .info-box {
        background-color: #f1f3f5;
        border-radius: 8px;
        padding: 12px 15px;
        font-size: 0.82rem;
        color: #6c757d;
        border-left: 4px solid #0d6efd;
    }
");
?>

<div class="login-container">
    <div class="login-card">
        
        <div class="brand-icon-wrapper">
            🔒
        </div>

        <div class="text-center mb-4">
            <h2 class="fw-bold text-dark m-0" style="letter-spacing: -0.5px; font-size: 1.5rem;">¡Bienvenido!</h2>
            <p class="text-muted small m-0 mt-1">Por favor, ingresa tus credenciales para continuar.</p>
        </div>

        <?php $form = ActiveForm::begin([
            'id' => 'login-form',
            'fieldConfig' => [
                'template' => "{label}\n{input}\n{error}",
                'labelOptions' => ['class' => 'form-label'],
                'inputOptions' => ['class' => 'form-control custom-input'],
                'errorOptions' => ['class' => 'invalid-feedback small'],
            ],
        ]); ?>

        <div class="mb-3">
            <?= $form->field($model, 'username')->textInput([
                'autofocus' => true,
                'placeholder' => 'Ingrese su usuario'
            ]) ?>
        </div>

        <div class="mb-3">
            <?= $form->field($model, 'password')->passwordInput([
                'placeholder' => '••••••••'
            ]) ?>
        </div>

        <div class="d-flex justify-content-between align-items-center mb-4">
            <?= $form->field($model, 'rememberMe', [
                'template' => "<div class=\"form-check m-0\">{input} {label}</div>"
            ])->checkbox([
                'class' => 'form-check-input',
                'labelOptions' => ['class' => 'form-check-label small text-secondary', 'style' => 'cursor:pointer;']
            ], false) ?>
            
            <a href="#" class="small text-decoration-none" style="color: #E30613; font-weight: 500;">¿Olvidaste tu contraseña?</a>
        </div>

        <div class="form-group mb-4">
            <?= Html::submitButton('Iniciar Sesión', [
                'class' => 'btn btn-primary btn-tia w-100 fw-bold shadow-sm', 
                'name' => 'login-button'
            ]) ?>
        </div>

        <?php ActiveForm::end(); ?>

        <div class="info-box">
            <div class="d-flex gap-2">
                <div>ℹ️</div>
                <div>
                    Puedes iniciar sesión con <strong>admin/admin</strong> o <strong>demo/demo</strong>.<br>
                    <span class="text-muted" style="font-size: 0.75rem;">MODO DE DESARROLLO ACTIVO</span>
                </div>
            </div>
        </div>

    </div>
</div>