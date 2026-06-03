<?php

use app\models\Productos;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use yii\widgets\Pjax;

/** @var yii\web\View $this */
/** @var app\models\ProductosSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Góndola de Productos';
$this->params['breadcrumbs'][] = $this->title;

$this->registerCss("
    .crud-card {
        background-color: #ffffff;
        border-radius: 12px;
        border: 1px solid #eef0f2;
        padding: 25px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.03);
    }
    .custom-table thead { background-color: #f8f9fa; color: #495057; }
    .custom-table th { font-weight: 600; text-transform: uppercase; font-size: 0.82rem; letter-spacing: 0.5px; }
    
    .action-btn {
        padding: 4px 8px;
        font-size: 0.85rem;
        border-radius: 6px;
        margin: 0 2px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        transition: all 0.2s;
        height: 32px;
        width: 32px;
    }
    .action-btn:hover { transform: translateY(-1px); }
    .btn-view { background-color: #e3f2fd; color: #0d6efd; }
    .btn-view:hover { background-color: #0d6efd; color: #ffffff; }
    .btn-update { background-color: #fff3cd; color: #ffc107; }
    .btn-update:hover { background-color: #ffc107; color: #111111; }
    .btn-delete { background-color: #f8d7da; color: #dc3545; }
    .btn-delete:hover { background-color: #dc3545; color: #ffffff; }
    
    .badge-stock { font-weight: 700; padding: 4px 8px; border-radius: 6px; font-size: 0.85rem; }
    
    .custom-table input.form-control { font-size: 0.9rem; padding: 5px 10px; border-radius: 6px; }
    .custom-table input.form-control:focus { border-color: #E30613; box-shadow: 0 0 0 0.2rem rgba(227, 6, 19, 0.15); }
    .empty-state { padding: 40px; text-align: center; color: #6c757d; }
");
?>
<div class="productos-index container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="fw-bold m-0 text-dark" style="letter-spacing: -0.5px;"><?= Html::encode($this->title) ?></h1>
        <p class="m-0">
            <?php // Ocultar botón de creación si es el usuario admin de pruebas ?>
            <?php if (Yii::$app->user->identity->username !== 'admin'): ?>
                <?= Html::a('Crear Producto', ['create'], [
                    'class' => 'btn btn-danger fw-bold px-4 shadow-sm',
                    'style' => 'background-color: #E30613; border: none; border-radius: 8px;'
                ]) ?>
            <?php endif; ?>
        </p>
    </div>

    <div class="crud-card">
        <?php Pjax::begin(); ?>

        <?php
        // Columnas base visibles por cualquier rol
        $columns = [
            [
                'class' => 'yii\grid\SerialColumn',
                'headerOptions' => ['style' => 'width: 50px;', 'class' => 'text-center'],
                'contentOptions' => ['class' => 'text-center text-muted small'],
            ],
            [
                'attribute' => 'id_producto',
                'headerOptions' => ['style' => 'width: 80px;', 'class' => 'text-center'],
                'contentOptions' => ['class' => 'text-center text-secondary small fw-bold'],
            ],
            [
                'attribute' => 'foto',
                'label' => 'Miniatura',
                'headerOptions' => ['style' => 'width: 80px;', 'class' => 'text-center'],
                'contentOptions' => ['class' => 'text-center'],
                'format' => 'raw',
                'value' => function ($model) {
                    if (!empty($model->foto)) {
                        $base64 = base64_encode($model->foto);
                        return Html::img("data:image/jpeg;base64,{$base64}", [
                            'style' => 'width:50px; height:50px; object-fit:cover; border-radius:8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); border:1px solid #eef0f2;'
                        ]);
                    }
                    return Html::tag('span', '🖼️', ['class' => 'fs-4 text-muted', 'title' => 'Sin Foto']);
                },
                'filter' => false,
            ],
            [
                'attribute' => 'codigo_barras',
                'headerOptions' => ['style' => 'width: 150px;'],
                'contentOptions' => ['class' => 'font-monospace text-secondary small'],
            ],
            [
                'attribute' => 'nombre_producto',
                'contentOptions' => ['class' => 'fw-semibold text-dark'],
            ],
            [
                'attribute' => 'precio_venta',
                'headerOptions' => ['style' => 'width: 110px;', 'class' => 'text-end'],
                'contentOptions' => ['class' => 'text-end fw-bold text-success'],
                'value' => function($model) {
                    return '$' . number_format($model->precio_venta, 2);
                }
            ],
            [
                'attribute' => 'stock_actual',
                'headerOptions' => ['style' => 'width: 110px;', 'class' => 'text-center'],
                'contentOptions' => ['class' => 'text-center'],
                'format' => 'raw',
                'value' => function($model) {
                    $badgeClass = ($model->stock_actual <= 5) ? 'bg-danger-subtle text-danger' : 'bg-light text-dark border';
                    return Html::tag('span', $model->stock_actual, ['class' => 'badge-stock ' . $badgeClass]);
                }
            ],
            [
                'attribute' => 'id_categoria',
                'label' => 'Categoría',
                'value' => function ($model) {
                    return $model->categoria ? $model->categoria->nombre_categoria : 'Sin Categoría';
                }
            ],
        ];

        // Añadir columna de acciones solo si NO es el usuario restringido 'admin'
        if (Yii::$app->user->identity->username !== 'admin') {
            $columns[] = [
                'class' => ActionColumn::className(),
                'header' => 'Acciones',
                'headerOptions' => ['style' => 'width: 150px;', 'class' => 'text-center'],
                'contentOptions' => ['class' => 'text-center text-nowrap'],
                'urlCreator' => function ($action, Productos $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'id_producto' => $model->id_producto]);
                },
                'buttons' => [
                    'view' => function ($url, $model, $key) {
                        return Html::a('👁️', $url, ['class' => 'action-btn btn-view', 'title' => 'Ver Ficha', 'data-pjax' => '0']);
                    },
                    'update' => function ($url, $model, $key) {
                        return Html::a('✏️', $url, ['class' => 'action-btn btn-update', 'title' => 'Editar', 'data-pjax' => '0']);
                    },
                    'delete' => function ($url, $model, $key) {
                        return Html::a('🗑️', $url, [
                            'class' => 'action-btn btn-delete',
                            'title' => 'Dar de Baja',
                            'data-confirm' => '¿Está seguro de eliminar este producto de los inventarios?',
                            'data-method' => 'post',
                            'data-pjax' => '0'
                        ]);
                    },
                ],
            ];
        }
        ?>

        <?= GridView::widget([
            'dataProvider' => $dataProvider,
            'filterModel' => $searchModel,
            'tableOptions' => ['class' => 'table table-hover table-striped custom-table align-middle m-0'],
            'options' => ['class' => 'table-responsive'],
            'summary' => '<div class="text-muted small mb-3">Mostrando {begin} - {end} de {totalCount} productos en catálogo</div>',
            'emptyText' => '<div class="empty-state">
                                <div class="fs-2 mb-2">🛒</div>
                                <p class="m-0 fw-semibold">No existen productos registrados con los criterios seleccionados.</p>
                            </div>',
            'pager' => [
                'class' => \yii\bootstrap5\LinkPager::class,
                'options' => ['class' => 'pagination pagination-sm justify-content-end mt-3 mb-0'],
            ],
            'columns' => $columns,
        ]); ?>

        <?php Pjax::end(); ?>
    </div>

</div>