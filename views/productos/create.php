<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Productos $model */

$this->title = 'Crear Producto';
$this->params['breadcrumbs'][] = ['label' => 'Productos', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

$this->registerCss("
    .crud-card {
        background-color: #ffffff;
        border-radius: 12px;
        border: 1px solid #eef0f2;
        padding: 30px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.03);
    }
");
?>
<div class="productos-create container-fluid py-4">

    <div class="mb-4">
        <h1 class="fw-bold m-0 text-dark" style="letter-spacing: -0.5px;"><?= Html::encode($this->title) ?></h1>
        <p class="text-muted small m-0 mt-1">Registra un nuevo artículo en el maestro de mercancías para habilitar su venta y control de stock.</p>
    </div>

    <div class="crud-card">
        <?= $this->render('_form', [
            'model' => $model,
        ]) ?>
    </div>

</div>