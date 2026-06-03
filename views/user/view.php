<?php
use yii\helpers\Html;
use yii\widgets\DetailView;
\yii\web\YiiAsset::register($this);
?>

<div class="user-view container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="fw-bold m-0 text-dark"><?= Html::encode($this->title) ?></h1>
            <p class="text-muted small">Detalles y configuración de acceso.</p>
        </div>
        <div class="d-flex gap-2">
            <?= Html::a('⬅️ Volver', ['index'], ['class' => 'btn btn-light border fw-semibold px-3', 'style' => 'border-radius: 8px;']) ?>
            <?= Html::a('✏️ Modificar', ['update', 'id' => $model->id], ['class' => 'btn btn-warning fw-bold px-3', 'style' => 'border-radius: 8px;']) ?>
            <?= Html::a('🗑️ Eliminar', ['delete', 'id' => $model->id], [
                'class' => 'btn btn-danger fw-bold px-3',
                'style' => 'background-color: #E30613; border: none; border-radius: 8px;',
                'data' => ['confirm' => '¿Está seguro?', 'method' => 'post'],
            ]) ?>
        </div>
    </div>

    <div class="crud-card">
        <?= DetailView::widget([
            'model' => $model,
            'options' => ['class' => 'table table-bordered custom-detail align-middle m-0'],
            'attributes' => [
                'id',
                'username',
                ['attribute' => 'password_hash', 'contentOptions' => ['class' => 'font-hash']],
                'auth_key',
                'access_token',
            ],
        ]) ?>
    </div>
</div>