<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Inventariomovimientos $model */

$this->title = 'Actualizar Movimiento: #' . $model->id_movimiento;
$this->params['breadcrumbs'][] = ['label' => 'Movimientos de Inventario', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => 'Detalle #' . $model->id_movimiento, 'url' => ['view', 'id_movimiento' => $model->id_movimiento]];
$this->params['breadcrumbs'][] = 'Actualizar';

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
<div class="inventariomovimientos-update container-fluid py-4">

    <div class="mb-4">
        <h1 class="fw-bold m-0 text-dark" style="letter-spacing: -0.5px;"><?= Html::encode($this->title) ?></h1>
        <p class="text-muted small m-0 mt-1">Modificando la auditoría del flujo logístico de stock correspondiente.</p>
    </div>

    <div class="crud-card">
        <?= $this->render('_form', [
            'model' => $model,
        ]) ?>
    </div>

</div>