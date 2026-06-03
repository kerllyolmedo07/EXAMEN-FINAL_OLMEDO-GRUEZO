<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\Inventariomovimientos $model */

$this->title = 'Movimiento #' . $model->id_movimiento;
$this->params['breadcrumbs'][] = ['label' => 'Movimientos de Inventario', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);

$this->registerCss("
    .crud-card {
        background-color: #ffffff;
        border-radius: 12px;
        border: 1px solid #eef0f2;
        padding: 30px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.03);
    }
    .custom-detail th {
        width: 25%;
        background-color: #f8f9fa;
        color: #495057;
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.8rem;
        letter-spacing: 0.5px;
    }
    .custom-detail td { font-size: 0.95rem; color: #212529; }
    .badge-mov { font-weight: bold; padding: 4px 8px; border-radius: 12px; font-size: 0.8rem; }
    .bg-ingreso { background-color: #e8f5e9; color: #2e7d32; }
    .bg-egreso { background-color: #ffebee; color: #c62828; }
");
?>
<div class="inventariomovimientos-view container-fluid py-4">

    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <h1 class="fw-bold m-0 text-dark" style="letter-spacing: -0.5px;"><?= Html::encode($this->title) ?></h1>
            <p class="text-muted small m-0 mt-1">Comprobante informativo de la auditoría de inventarios.</p>
        </div>
        <div class="d-flex gap-2">
            <?= Html::a('⬅️ Volver', ['index'], ['class' => 'btn btn-light border fw-semibold px-3', 'style' => 'border-radius: 8px;']) ?>
            <?= Html::a('✏️ Modificar', ['update', 'id_movimiento' => $model->id_movimiento], ['class' => 'btn btn-warning text-dark fw-bold px-3', 'style' => 'border-radius: 8px;']) ?>
            <?= Html::a('🗑️ Eliminar', ['delete', 'id_movimiento' => $model->id_movimiento], [
                'class' => 'btn btn-danger fw-bold px-3',
                'style' => 'background-color: #E30613; border: none; border-radius: 8px;',
                'data' => [
                    'confirm' => '¿Estás seguro de que deseas remover este registro logístico?',
                    'method' => 'post',
                ],
            ]) ?>
        </div>
    </div>

    <div class="crud-card">
        <?= DetailView::widget([
            'model' => $model,
            'options' => ['class' => 'table table-bordered custom-detail align-middle m-0'],
            'attributes' => [
                [
                    'attribute' => 'id_movimiento',
                    'contentOptions' => ['class' => 'fw-bold text-secondary'],
                ],
                [
                    'attribute' => 'id_producto',
                    'label' => 'Producto (Código de Relación)',
                    'contentOptions' => ['class' => 'fw-semibold'],
                ],
                [
                    'attribute' => 'tipo_movimiento',
                    'format' => 'raw',
                    'value' => function($model) {
                        $clase = ($model->tipo_movimiento === 'INGRESO') ? 'bg-ingreso' : 'bg-egreso';
                        return Html::tag('span', $model->tipo_movimiento, ['class' => 'badge-mov ' . $clase]);
                    }
                ],
                [
                    'attribute' => 'cantidad',
                    'contentOptions' => ['class' => 'fw-bold fs-5 text-dark'],
                ],
                [
                    'attribute' => 'fecha_movimiento',
                    'format' => ['datetime', 'php:Y-m-d H:i:s'],
                ],
                [
                    'attribute' => 'motivo',
                    'contentOptions' => ['class' => 'text-muted italic'],
                ],
            ],
        ]) ?>
    </div>

</div>