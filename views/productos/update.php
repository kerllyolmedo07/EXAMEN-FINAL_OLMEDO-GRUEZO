<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Productos $model */

$this->title = 'Modificar Producto: ' . $model->nombre_producto;
$this->params['breadcrumbs'][] = ['label' => 'Productos', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => 'ID #' . $model->id_producto, 'url' => ['view', 'id_producto' => $model->id_producto]];
$this->params['breadcrumbs'][] = 'Modificar';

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
<div class="productos-update container-fluid py-4">

    <div class="mb-4">
        <h1 class="fw-bold m-0 text-dark" style="letter-spacing: -0.5px;"><?= Html::encode($this->title) ?></h1>
        <p class="text-muted small m-0 mt-1">Modificando los parámetros comerciales o logísticos del SKU #<?= Html::encode($model->id_producto) ?>.</p>
    </div>

    <div class="crud-card">
        <?= $this->render('_form', [
            'model' => $model,
        ]) ?>
    </div>

</div>