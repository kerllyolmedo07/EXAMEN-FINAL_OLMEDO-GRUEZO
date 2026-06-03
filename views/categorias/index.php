<?php

use app\models\Categorias;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use yii\widgets\Pjax;

/** @var yii\web\View $this */
/** @var app\models\CategoriasSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Categorías';
$this->params['breadcrumbs'][] = $this->title;

// Estilos personalizados integrados sin alterar archivos externos
$this->registerCss("
    .crud-card {
        background-color: #ffffff;
        border-radius: 12px;
        border: 1px solid #eef0f2;
        padding: 25px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.03);
    }
    .custom-table thead {
        background-color: #f8f9fa;
        color: #495057;
        border-bottom: 2px solid #dee2e6;
    }
    .custom-table th {
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.85rem;
        letter-spacing: 0.5px;
    }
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
    
    /* Estilo refinado para los inputs de filtro del GridView */
    .custom-table input.form-control {
        font-size: 0.9rem;
        padding: 5px 10px;
        border-radius: 6px;
        border: 1px solid #ced4da;
    }
    .custom-table input.form-control:focus {
        border-color: #E30613;
        box-shadow: 0 0 0 0.2rem rgba(227, 6, 19, 0.15);
    }
    .empty-state {
        padding: 40px;
        text-align: center;
        color: #6c757d;
    }
");
?>
<div class="categorias-index container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="fw-bold m-0 text-dark" style="letter-spacing: -0.5px;">
            <?= Html::encode($this->title) ?>
        </h1>
        <p class="m-0">
            <?php // Si NO es el usuario admin limitado, le mostramos el botón de crear ?>
            <?php if (Yii::$app->user->identity->username !== 'admin'): ?>
                <?= Html::a('Nueva Categoría', ['create'], ['class' => 'btn btn-danger fw-bold px-4 shadow-sm', 'style' => 'background-color: #E30613; border: none; border-radius: 8px;']) ?>
            <?php endif; ?>
        </p>
    </div>

    <div class="crud-card">
        <?php Pjax::begin(); ?>

        <?php
        // Definimos las columnas base que todo el mundo puede ver
        $columns = [
            [
                'class' => 'yii\grid\SerialColumn',
                'headerOptions' => ['style' => 'width: 60px;', 'class' => 'text-center'],
                'contentOptions' => ['class' => 'text-center text-muted small'],
            ],
            [
                'attribute' => 'id_categoria',
                'headerOptions' => ['style' => 'width: 140px;'],
                'contentOptions' => ['class' => 'fw-bold text-secondary'],
            ],
            [
                'attribute' => 'nombre_categoria',
                'contentOptions' => ['class' => 'fw-semibold text-dark'],
            ],
            [
                'attribute' => 'descripcion',
                'format' => 'ntext',
                'contentOptions' => ['class' => 'text-muted small'],
            ],
        ];

        // SI NO ES EL USUARIO 'ADMIN', agregamos la columna de acciones (Ver, Editar, Borrar)
        if (Yii::$app->user->identity->username !== 'admin') {
            $columns[] = [
                'class' => ActionColumn::className(),
                'header' => 'Acciones',
                'headerOptions' => ['style' => 'width: 150px;', 'class' => 'text-center'],
                'contentOptions' => ['class' => 'text-center'],
                'urlCreator' => function ($action, Categorias $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'id_categoria' => $model->id_categoria]);
                },
                'buttons' => [
                    'view' => function ($url, $model, $key) {
                        return Html::a('👁️', $url, [
                            'class' => 'action-btn btn-view',
                            'title' => 'Ver Detalles',
                            'data-pjax' => '0',
                        ]);
                    },
                    'update' => function ($url, $model, $key) {
                        return Html::a('✏️', $url, [
                            'class' => 'action-btn btn-update',
                            'title' => 'Modificar',
                            'data-pjax' => '0',
                        ]);
                    },
                    'delete' => function ($url, $model, $key) {
                        return Html::a('🗑️', $url, [
                            'class' => 'action-btn btn-delete',
                            'title' => 'Eliminar',
                            'data-confirm' => '¿Estás seguro de que deseas eliminar esta categoría?',
                            'data-method' => 'post',
                            'data-pjax' => '0',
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
            'summary' => '<div class="text-muted small mb-3">Mostrando {begin} - {end} de {totalCount} categorías</div>',
            'emptyText' => '<div class="empty-state">
                                <div class="fs-2 mb-2">📦</div>
                                <p class="m-0 fw-semibold">No se encontraron categorías registradas en el sistema.</p>
                            </div>',
            'pager' => [
                'class' => \yii\bootstrap5\LinkPager::class,
                'options' => ['class' => 'pagination pagination-sm justify-content-end mt-3 mb-0'],
            ],
            'columns' => $columns, // <-- Usamos el juego de columnas dinámico
        ]); ?>

        <?php Pjax::end(); ?>
    </div>

</div>