<?php

use app\models\Inventariomovimientos;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use yii\widgets\Pjax;

/** @var yii\web\View $this */
/** @var app\models\InventariomovimientosSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Movimientos de Inventario';
$this->params['breadcrumbs'][] = $this->title;

$this->registerCss("
    .crud-card {
        background-color: #ffffff;
        border-radius: 12px;
        border: 1px solid #eef0f2;
        padding: 25px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.03);
    }
    .custom-table { border-collapse: separate; border-spacing: 0; }
    .custom-table Baltic { background-color: #f8f9fa; color: #495057; }
    .custom-table th { font-weight: 600; text-transform: uppercase; font-size: 0.85rem; letter-spacing: 0.5px; }
    .badge-mov { font-weight: bold; padding: 5px 10px; border-radius: 20px; font-size: 0.75rem; display: inline-block; }
    .bg-ingreso { background-color: #e8f5e9; color: #2e7d32; }
    .bg-egreso { background-color: #ffebee; color: #c62828; }
    
    .action-btn {
        padding: 4px 8px;
        font-size: 0.85rem;
        border-radius: 6px;
        margin: 0 2px;
        display: inline-flex;
        align-items: center;
        text-decoration: none;
        transition: all 0.2s;
    }
    .action-btn:hover { transform: translateY(-1px); }
    .btn-view { background-color: #e3f2fd; color: #0d6efd; }
    .btn-view:hover { background-color: #0d6efd; color: #ffffff; }
    .btn-update { background-color: #fff3cd; color: #ffc107; }
    .btn-update:hover { background-color: #ffc107; color: #111111; }
    .btn-delete { background-color: #f8d7da; color: #dc3545; }
    .btn-delete:hover { background-color: #dc3545; color: #ffffff; }
    
    .custom-table input.form-control { font-size: 0.9rem; padding: 5px 10px; border-radius: 6px; }
    .custom-table input.form-control:focus { border-color: #E30613; box-shadow: 0 0 0 0.2rem rgba(227, 6, 19, 0.15); }
    .empty-state { padding: 40px; text-align: center; color: #6c757d; }
");
?>
<div class="inventariomovimientos-index container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="fw-bold m-0 text-dark" style="letter-spacing: -0.5px;"><?= Html::encode($this->title) ?></h1>
        <p class="m-0">
            <?php // Ocultar el botón si es el usuario admin de pruebas ?>
            <?php if (Yii::$app->user->identity->username !== 'admin'): ?>
                <?= Html::a('Registrar Movimiento', ['create'], [
                    'class' => 'btn btn-danger fw-bold px-4 shadow-sm', 
                    'style' => 'background-color: #E30613; border: none; border-radius: 8px;'
                ]) ?>
            <?php endif; ?>
        </p>
    </div>

    <div class="crud-card">
        <?php Pjax::begin(); ?>

        <?php
        // Columnas accesibles para todos los usuarios
        $columns = [
            [
                'class' => 'yii\grid\SerialColumn',
                'headerOptions' => ['style' => 'width: 60px;', 'class' => 'text-center'],
                'contentOptions' => ['class' => 'text-center text-muted small'],
            ],
            [
                'attribute' => 'id_movimiento',
                'headerOptions' => ['style' => 'width: 100px;'],
                'contentOptions' => ['class' => 'fw-bold text-secondary'],
            ],
            [
                'attribute' => 'id_producto',
                'label' => 'Producto (ID)',
                'contentOptions' => ['class' => 'fw-semibold text-dark'],
            ],
            [
                'attribute' => 'tipo_movimiento',
                'filter' => ['INGRESO' => 'INGRESO', 'EGRESO' => 'EGRESO'],
                'headerOptions' => ['style' => 'width: 160px;'],
                'format' => 'raw',
                'value' => function ($model) {
                    $clase = ($model->tipo_movimiento === 'INGRESO') ? 'bg-ingreso' : 'bg-egreso';
                    $icono = ($model->tipo_movimiento === 'INGRESO') ? '📥 ' : '📤 ';
                    return Html::tag('span', $icono . $model->tipo_movimiento, ['class' => 'badge-mov ' . $clase]);
                }
            ],
            [
                'attribute' => 'amount', // Nota: ajusté a 'cantidad' siguiendo tu modelo interno si 'amount' da error
                'attribute' => 'cantidad',
                'headerOptions' => ['style' => 'width: 120px;', 'class' => 'text-center'],
                'contentOptions' => ['class' => 'text-center fw-bold text-dark'],
            ],
            [
                'attribute' => 'fecha_movimiento',
                'format' => ['datetime', 'php:Y-m-d H:i'],
                'contentOptions' => ['class' => 'text-muted small'],
            ],
        ];

        // Añadir columna de operaciones únicamente si no es el usuario restringido
        if (Yii::$app->user->identity->username !== 'admin') {
            $columns[] = [
                'class' => ActionColumn::className(),
                'header' => 'Acciones',
                'headerOptions' => ['style' => 'width: 150px;', 'class' => 'text-center'],
                'contentOptions' => ['class' => 'text-center'],
                'urlCreator' => function ($action, Inventariomovimientos $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'id_movimiento' => $model->id_movimiento]);
                },
                'buttons' => [
                    'view' => function ($url, $model, $key) {
                        return Html::a('👁️', $url, ['class' => 'action-btn btn-view', 'title' => 'Detalle del flujo', 'data-pjax' => '0']);
                    },
                    'update' => function ($url, $model, $key) {
                        return Html::a('✏️', $url, ['class' => 'action-btn btn-update', 'title' => 'Corregir', 'data-pjax' => '0']);
                    },
                    'delete' => function ($url, $model, $key) {
                        return Html::a('🗑️', $url, [
                            'class' => 'action-btn btn-delete',
                            'title' => 'Anular',
                            'data-confirm' => '¿Estás seguro de que deseas eliminar este registro de movimiento?',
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
            'summary' => '<div class="text-muted small mb-3">Mostrando {begin} - {end} de {totalCount} registros de stock</div>',
            'emptyText' => '<div class="empty-state">
                                <div class="fs-2 mb-2">📊</div>
                                <p class="m-0 fw-semibold">No se han auditado movimientos de inventario en este período.</p>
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