<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Categorias $model */

$this->title = 'Modificar Categoría: ' . $model->nombre_categoria;
$this->params['breadcrumbs'][] = ['label' => 'Categorías', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->nombre_categoria, 'url' => ['view', 'id_categoria' => $model->id_categoria]];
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
<div class="categorias-update container-fluid py-4">

    <div class="mb-4">
        <h1 class="fw-bold m-0 text-dark" style="letter-spacing: -0.5px;"><?= Html::encode($this->title) ?></h1>
        <p class="text-muted small m-0 mt-1">Estás editando los datos de la categoría ID #<?= Html::encode($model->id_categoria) ?>.</p>
    </div>

    <div class="crud-card">
        <?= $this->render('_form', [
            'model' => $model,
        ]) ?>
    </div>

</div>