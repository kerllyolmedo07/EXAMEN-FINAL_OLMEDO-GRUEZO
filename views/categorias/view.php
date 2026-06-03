<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\Categorias $model */

$this->title = $model->nombre_categoria;
$this->params['breadcrumbs'][] = ['label' => 'Categorías', 'url' => ['index']];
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
    .custom-detail td {
        font-size: 0.95rem;
        color: #212529;
    }
");
?>
<div class="categorias-view container-fluid py-4">

    <!-- Fila superior de título y botones de acción rápida -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <h1 class="fw-bold m-0 text-dark" style="letter-spacing: -0.5px;">
                <?= Html::encode($this->title) ?>
            </h1>
            <p class="text-muted small m-0 mt-1">Detalles técnicos e información almacenada del registro.</p>
        </div>
        <div class="d-flex gap-2">
            <?= Html::a('⬅️ Volver', ['index'], ['class' => 'btn btn-light border fw-semibold px-3', 'style' => 'border-radius: 8px;']) ?>
            <?= Html::a('✏️ Modificar', ['update', 'id_categoria' => $model->id_categoria], ['class' => 'btn btn-warning text-dark fw-bold px-3', 'style' => 'border-radius: 8px;']) ?>
            <?= Html::a('🗑️ Eliminar', ['delete', 'id_categoria' => $model->id_categoria], [
                'class' => 'btn btn-danger fw-bold px-3',
                'style' => 'background-color: #E30613; border: none; border-radius: 8px;',
                'data' => [
                    'confirm' => '¿Estás completamente seguro de que deseas eliminar permanentemente esta categoría?',
                    'method' => 'post',
                ],
            ]) ?>
        </div>
    </div>

    <!-- Contenedor Ficha de Información -->
    <div class="crud-card">
        <?= DetailView::widget([
            'model' => $model,
            'options' => ['class' => 'table table-bordered custom-detail align-middle m-0'],
            'attributes' => [
                [
                    'attribute' => 'id_categoria',
                    'captionOptions' => ['class' => 'align-middle'],
                    'contentOptions' => ['class' => 'fw-bold text-secondary'],
                ],
                [
                    'attribute' => 'nombre_categoria',
                    'contentOptions' => ['class' => 'fw-semibold'],
                ],
                [
                    'attribute' => 'descripcion',
                    'format' => 'ntext',
                    'contentOptions' => ['class' => 'text-muted'],
                ],
            ],
        ]) ?>
    </div>

</div>