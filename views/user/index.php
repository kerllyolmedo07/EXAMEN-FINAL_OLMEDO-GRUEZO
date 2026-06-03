<?php

use app\models\User;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use yii\widgets\Pjax;

/** @var yii\web\View $this */
/** @var app\models\UserSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Usuarios';

// REGISTRO DE ICONOS (CDN para asegurar que se vean sin dependencias extra)
$this->registerCssFile('https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css');

$this->registerCss("
    body { background-color: #f8f9fa; }
    .main-title { font-size: 1.5rem; font-weight: 700; color: #212529; }
    .sub-title { font-size: 0.9rem; color: #6c757d; }
    .btn-tia-danger { background-color: #E30613; color: white; font-weight: 600; border-radius: 8px; padding: 10px 20px; border: none; transition: background 0.2s ease; }
    .btn-tia-danger:hover { background-color: #b8050f; color: white; }
    .tia-card { background: #ffffff; border-radius: 12px; border: 1px solid #e9ecef; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.02); padding: 24px; margin-bottom: 24px; }
    .summary-text { font-size: 0.9rem; color: #495057; font-weight: 500; }
    .table-tia thead th { background-color: #fcfcfc !important; color: #495057 !important; font-weight: 600 !important; text-transform: uppercase; font-size: 0.78rem; letter-spacing: 0.5px; border-bottom: 2px solid #ebebeb !important; padding: 12px 16px !important; }
    .table-tia tbody td { padding: 14px 16px !important; vertical-align: middle; color: #333333; font-size: 0.9rem; border-bottom: 1px solid #f1f3f5 !important; }
    .avatar-circle { width: 32px; height: 32px; background-color: #d1ecf1; color: #0c5460; font-weight: 700; font-size: 0.8rem; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; margin-right: 10px; }
    .font-hash { font-family: monospace; font-size: 0.82rem; color: #0056b3; }
    .tia-filter-input { border-radius: 6px !important; border: 1px solid #ced4da !important; padding: 6px 12px !important; font-size: 0.85rem !important; }
    .tia-filter-input:focus { border-color: #E30613 !important; box-shadow: 0 0 0 0.2rem rgba(227, 6, 19, 0.15) !important; }
    .action-btn { width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center; border-radius: 50%; margin: 0 2px; transition: transform 0.2s; text-decoration: none; }
    .action-btn:hover { transform: scale(1.1); text-decoration: none; }
    .btn-view { background-color: #e8f0fe; color: #1a73e8; }
    .btn-update { background-color: #fef7e0; color: #f4b400; }
    .btn-delete { background-color: #fce8e6; color: #d93025; }
    .stat-card { background: #ffffff; border-radius: 12px; border: 1px solid #e9ecef; padding: 20px; display: flex; align-items: center; }
    .stat-icon { width: 48px; height: 48px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-right: 15px; font-size: 1.25rem; }
    .stat-val { font-size: 1.4rem; font-weight: 700; color: #212529; margin: 0; }
    .stat-lbl { font-size: 0.82rem; color: #6c757d; margin: 0; }
    .pagination .page-item.active .page-link { background-color: #E30613 !important; border-color: #E30613 !important; }
");
?>
<div class="user-index container-fluid px-4 py-3">

    <div class="d-flex justify-content-between align-items-center mb-1">
        <div>
            <h1 class="main-title m-0"><?= Html::encode($this->title) ?></h1>
            <p class="sub-title m-0">Administración y control de accesos al sistema.</p>
        </div>
        <div>
            <?php if (!Yii::$app->user->isGuest && Yii::$app->user->identity->username === 'admin'): ?>
                <?= Html::a('<i class="bi bi-plus-circle me-1"></i> Nuevo Usuario', ['create'], ['class' => 'btn btn-tia-danger d-flex align-items-center']) ?>
            <?php endif; ?>
        </div>
    </div>

    <hr class="text-muted opacity-24 my-3">

    <?php Pjax::begin(); ?>

    <div class="tia-card">
        <?php
        $columns = [
            ['attribute' => 'id', 'label' => 'ID', 'headerOptions' => ['style' => 'width: 80px; text-align: center;'], 'contentOptions' => ['style' => 'text-align: center; font-weight: 600;']],
            [
                'attribute' => 'username', 'label' => 'USUARIO', 'format' => 'raw',
                'value' => function ($model) {
                    return '<div class="d-flex align-items-center"><div class="avatar-circle">' . substr(strtoupper($model->username), 0, 2) . '</div>' . Html::encode($model->username) . '</div>';
                },
                'filterInputOptions' => ['class' => 'form-control tia-filter-input', 'placeholder' => 'Filtrar usuario...']
            ],
            [
                'attribute' => 'password_hash', 'label' => 'PASSWORD HASH', 'format' => 'raw',
                'value' => fn($model) => '<span class="font-hash">' . substr($model->password_hash, 0, 15) . '...</span>'
            ],
            [
                'attribute' => 'auth_key', 'label' => 'AUTH KEY', 'format' => 'raw',
                'value' => fn($model) => '<span class="text-muted small">' . substr($model->auth_key, 0, 10) . '...</span>'
            ],
        ];

        if (!Yii::$app->user->isGuest && Yii::$app->user->identity->username === 'admin') {
            $columns[] = [
                'class' => ActionColumn::className(),
                'header' => 'ACCIONES',
                'headerOptions' => ['style' => 'text-align: center;'],
                'contentOptions' => ['style' => 'text-align: center;'],
                'template' => '{view} {update} {delete}',
                'buttons' => [
                    'view'   => fn($url) => Html::a('<i class="bi bi-eye-fill"></i>', $url, ['class' => 'action-btn btn-view']),
                    'update' => fn($url) => Html::a('<i class="bi bi-pencil-fill"></i>', $url, ['class' => 'action-btn btn-update']),
                    'delete' => fn($url) => Html::a('<i class="bi bi-trash-fill"></i>', $url, ['class' => 'action-btn btn-delete', 'data-method' => 'post', 'data-confirm' => '¿Seguro?']),
                ],
            ];
        }
        ?>

        <?= GridView::widget([
            'dataProvider' => $dataProvider,
            'filterModel' => $searchModel,
            'tableOptions' => ['class' => 'table table-hover table-striped align-middle table-tia m-0'],
            'summary' => '<div class="summary-text mb-3">Mostrando <span class="text-dark fw-bold">{begin}-{end}</span> de <span class="text-dark fw-bold">{totalCount}</span> usuarios</div>',
            'columns' => $columns,
            'pager' => ['class' => \yii\bootstrap5\LinkPager::class, 'options' => ['class' => 'pagination justify-content-end mt-3']],
        ]); ?>
    </div>

    <div class="row g-3">
        <div class="col-md-4"><div class="stat-card"><div class="stat-icon" style="background-color: #e8f0fe; color: #1a73e8;"><i class="bi bi-people-fill"></i></div><div><h5 class="stat-val"><?= $dataProvider->getTotalCount() ?></h5><p class="stat-lbl">Total Usuarios</p></div></div></div>
        <div class="col-md-4"><div class="stat-card"><div class="stat-icon" style="background-color: #e6f4ea; color: #137333;"><i class="bi bi-person-check-fill"></i></div><div><h5 class="stat-val"><?= $dataProvider->getTotalCount() ?></h5><p class="stat-lbl">Activos Hoy</p></div></div></div>
        <div class="col-md-4"><div class="stat-card"><div class="stat-icon" style="background-color: #fce8e6; color: #c5221f;"><i class="bi bi-shield-lock-fill"></i></div><div><h5 class="stat-val">1</h5><p class="stat-lbl">Administradores</p></div></div></div>
    </div>

    <?php Pjax::end(); ?>
</div>