<?php

/** @var yii\web\View $this */
/** @var string $content */

use app\assets\AppAsset;
use app\widgets\Alert;
use yii\bootstrap5\Breadcrumbs;
use yii\bootstrap5\Html;
use yii\bootstrap5\Nav;
use yii\bootstrap5\NavBar;

AppAsset::register($this);

$this->registerCsrfMetaTags();
$this->registerMetaTag(['charset' => Yii::$app->charset], 'charset');
$this->registerMetaTag(['name' => 'viewport', 'content' => 'width=device-width, initial-scale=1, shrink-to-fit=no']);
$this->registerLinkTag(['rel' => 'icon', 'type' => 'image/x-icon', 'href' => Yii::getAlias('@web/favicon.ico')]);

// Estilos personalizados rápidos para simular la app de Tía
// Estilos personalizados actualizados
    $this->registerCss("
        body { background-color: #f8f9fa; font-family: 'Segoe UI', Roboto, sans-serif; }
        .bg-tia-red { background-color: #E30613 !important; }
        .navbar-dark .navbar-nav .nav-link { color: rgba(255,255,255,0.9) !important; font-weight: 500; }
        .navbar-dark .navbar-nav .nav-link:hover { color: #fff !important; }
        
        /* Ajuste de tamaño para el logo de Tía */
        .navbar-brand { 
            font-weight: 800; 
            font-size: 2.2rem; 
            letter-spacing: -1.5px; 
            padding: 0;
            margin-right: 2rem;
            line-height: 1;
        }
        
        .search-input { border-radius: 20px 0 0 20px !important; border: none; }
        .search-btn { border-radius: 0 20px 20px 0 !important; background-color: #0056b3; border: none; color: white; }
        #main { padding-top: 140px; }
        .sub-navbar { background-color: #b3000b; font-size: 0.9rem; }
        .sub-navbar a { color: white; text-decoration: none; padding: 8px 12px; display: inline-block; }
        .sub-navbar a:hover { background-color: rgba(0,0,0,0.1); }
    ");
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>" class="h-100">
<head>
    <title><?= Html::encode($this->title) ?></title>
    <?php $this->head() ?>
</head>
<body class="d-flex flex-column h-100">
<?php $this->beginBody() ?>

<header id="header" class="fixed-top shadow-sm">
    <?php
    NavBar::begin([
        'brandLabel' => 'Tía',
        'brandUrl' => Yii::$app->homeUrl,
        'options' => ['class' => 'navbar-expand-md navbar-dark bg-tia-red pt-3 pb-3']
    ]);
    ?>
    
    <div class="mx-auto my-2 my-md-0 d-flex w-50 justify-content-center">
        <div class="input-group">
            <input type="text" class="form-control search-input" placeholder="¿Qué estás buscando hoy?" aria-label="Buscar">
            <button class="btn search-btn px-4" type="button">
                <i class="bi bi-search"></i> 🔍
            </button>
        </div>
    </div>

    <?php
    $isGuest = Yii::$app->user->isGuest;
    $urlCategorias = $isGuest ? ['/site/login'] : ['/categorias/index'];
    $urlProductos  = $isGuest ? ['/site/login'] : ['/productos/index'];
    $urlMovimientos = $isGuest ? ['/site/login'] : ['/inventariomovimientos/index'];
    $urlUsuarios    = $isGuest ? ['/site/login'] : ['/user/index'];

    $menuItems = [
        ['label' => 'Inicio', 'url' => ['/site/index']],
        [
            'label' => 'Gestionar Comercio',
            'url' => '#',
            'items' => [
                ['label' => 'Categorías', 'url' => $urlCategorias],
                ['label' => 'Productos', 'url' => $urlProductos],
                ['label' => 'Movimientos de Inventario', 'url' => $urlMovimientos],
            ],
        ],
        ['label' => 'Usuarios', 'url' => $urlUsuarios],
    ];

    if ($isGuest) {
        $menuItems[] = ['label' => '👤 Login', 'url' => ['/site/login']];
    } else {
        $menuItems[] = '<li class="nav-item">'
            . Html::beginForm(['/site/logout'])
            . Html::submitButton(
                'Salir (' . Yii::$app->user->identity->username . ')',
                ['class' => 'nav-link btn btn-link logout text-white border-0']
            )
            . Html::endForm()
            . '</li>';
    }

    echo Nav::widget([
        'options' => ['class' => 'navbar-nav ms-auto align-items-center'],
        'items' => $menuItems,
    ]);
    
    NavBar::end();
    ?>
    
    <div class="sub-navbar text-white d-none d-md-block">
        <div class="container d-flex justify-content-between align-items-center py-1">
            <div>
                <a href="#" class="fw-bold text-decoration-underline">Lo mejor del Fútbol</a>
                <a href="#">Ofertas</a>
                <a href="#">Tecnología</a>
                <a href="#">Línea Blanca</a>
            </div>
            <div class="small">
                📍 Método de entrega: <span class="fw-bold text-warning">Retiro en Tienda</span>
            </div>
        </div>
    </div>
</header>

<main id="main" class="flex-shrink-0" role="main">
    <div class="container-fluid px-4">
        <?php if (!empty($this->params['breadcrumbs'])): ?>
            <?= Breadcrumbs::widget(['links' => $this->params['breadcrumbs']]) ?>
        <?php endif ?>
        <?= Alert::widget() ?>
        <?= $content ?>
    </div>
</main>

<footer id="footer" class="mt-auto py-5 bg-white border-top text-dark">
    <div class="container">
        <div class="row gy-4">
            <div class="col-lg-4">
                <h3 class="fw-bold text-danger">Tía</h3>
                <p class="text-muted small">La cadena de supermercados más grande del Ecuador, brindando calidad y economía a tu hogar por más de 60 años.</p>
            </div>
            <div class="col-6 col-lg-2">
                <h5>Información</h5>
                <ul class="list-unstyled text-muted small">
                    <li>Nosotros</li>
                    <li>Locales</li>
                    <li>Trabaja con nosotros</li>
                </ul>
            </div>
            <div class="col-6 col-lg-2">
                <h5>Ayuda</h5>
                <ul class="list-unstyled text-muted small">
                    <li>Términos y Condiciones</li>
                    <li>Política de Privacidad</li>
                    <li>Preguntas Frecuentes</li>
                </ul>
            </div>
            <div class="col-lg-4">
                <h5>Suscríbete</h5>
                <p class="text-muted small">Recibe las mejores ofertas en tu correo.</p>
                <div class="input-group">
                    <input type="email" class="form-control" placeholder="Tu email">
                    <button class="btn btn-danger" type="button">OK</button>
                </div>
            </div>
        </div>
        <hr class="my-4">
        <div class="d-flex justify-content-between text-muted small">
            <div>&copy; Almacenes Tía S.A. <?= date('Y') ?></div>
            <div><?= Yii::powered() ?></div>
        </div>
    </div>
</footer>

<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>