<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\Productos $model */

$this->title = $model->nombre_producto;
$this->params['breadcrumbs'][] = ['label' => 'Productos', 'url' => ['index']];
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
    .img-preview-container {
        border: 1px solid #dee2e6;
        border-radius: 12px;
        padding: 10px;
        background-color: #f8f9fa;
        max-width: 220px;
    }
");
?>
<div class="productos-view container-fluid py-4">

    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <h1 class="fw-bold m-0 text-dark" style="letter-spacing: -0.5px;"><?= Html::encode($this->title) ?></h1>
            <p class="text-muted small m-0 mt-1">Ficha del maestro de artículos y disponibilidad de stock en sala.</p>
        </div>
        <div class="d-flex gap-2">
            <?= Html::a('⬅️ Volver', ['index'], ['class' => 'btn btn-light border fw-semibold px-3', 'style' => 'border-radius: 8px;']) ?>
            <?= Html::a('✏️ Modificar', ['update', 'id_producto' => $model->id_producto], ['class' => 'btn btn-warning text-dark fw-bold px-3', 'style' => 'border-radius: 8px;']) ?>
            <?= Html::a('🗑️ Eliminar', ['delete', 'id_producto' => $model->id_producto], [
                'class' => 'btn btn-danger fw-bold px-3',
                'style' => 'background-color: #E30613; border: none; border-radius: 8px;',
                'data' => [
                    'confirm' => '¿Está seguro de que desea remover este artículo de forma definitiva?',
                    'method' => 'post',
                ],
            ]) ?>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8 mb-4">
            <div class="crud-card">
                <?= DetailView::widget([
                    'model' => $model,
                    'options' => ['class' => 'table table-bordered custom-detail align-middle m-0'],
                    'attributes' => [
                        [
                            'attribute' => 'id_producto',
                            'contentOptions' => ['class' => 'fw-bold text-secondary'],
                        ],
                        [
                            'attribute' => 'codigo_barras',
                            'contentOptions' => ['class' => 'font-monospace text-dark fw-semibold'],
                        ],
                        [
                            'attribute' => 'nombre_producto',
                            'contentOptions' => ['class' => 'fw-semibold text-dark fs-6'],
                        ],
                        [
                            'attribute' => 'precio_venta',
                            'contentOptions' => ['class' => 'fw-bold text-success fs-5'],
                            'value' => function($model) {
                                return '$' . number_format($model->precio_venta, 2);
                            }
                        ],
                        [
                            'attribute' => 'stock_actual',
                            'format' => 'raw',
                            'contentOptions' => ['class' => 'fw-bold'],
                            'value' => function($model) {
                                $color = ($model->stock_actual <= 5) ? 'text-danger' : 'text-dark';
                                return Html::tag('span', $model->stock_actual . ' unidades', ['class' => $color]);
                            }
                        ],
                        [
                            'attribute' => 'id_categoria',
                            'label' => 'Categoría Vinculada',
                            'value' => function($model) {
                                return $model->categoria ? $model->categoria->nombre_categoria : 'Sin Categoría';
                            }
                        ],
                    ],
                ]) ?>
            </div>
        </div>

        <div class="col-lg-4 mb-4">
            <div class="crud-card d-flex flex-column align-items-center justify-content-center text-center" style="height: 100%;">
                <h6 class="text-muted fw-bold mb-3 uppercase small" style="letter-spacing: 0.5px;">Imagen del Producto</h6>
                <div class="img-preview-container">
                    <?php 
                    if (!empty($model->foto)) {
                        $base64 = base64_encode($model->foto);
                        echo Html::img("data:image/jpeg;base64,{$base64}", [
                            'class' => 'img-fluid rounded', 
                            'style' => 'max-height: 200px; object-fit: contain;'
                        ]);
                    } else {
                        echo Html::tag('div', '🖼️<br><span class="small text-muted">Fotografía No Asignada</span>', [
                            'class' => 'py-5 text-muted fw-semibold'
                        ]);
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>

</div>