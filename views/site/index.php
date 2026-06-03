<?php

/** @var yii\web\View $this */
/** @var app\models\Productos[] $productos */

use yii\helpers\Html;

$this->title = 'Días Loquísimos | Almacenes Tía';

$this->registerCss("
    .hero-banner {
        background: linear-gradient(135deg, #ff3c00 0%, #ff7300 100%);
        border-radius: 16px;
        color: white;
        overflow: hidden;
        position: relative;
    }
    .card-filter { border-radius: 12px; background: white; border: 1px solid #eef0f2; }
    .card-product {
        border-radius: 12px;
        border: 1px solid #eef0f2;
        transition: transform 0.2s, box-shadow 0.2s;
        background: #fff;
        position: relative;
    }
    .card-product:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.05);
    }
    .badge-discount {
        position: absolute;
        top: 12px;
        left: 12px;
        background-color: #E30613;
        color: white;
        font-weight: bold;
        padding: 4px 8px;
        font-size: 0.85rem;
        border-radius: 4px;
        z-index: 10;
    }
    .badge-stock {
        position: absolute;
        top: 12px;
        right: 12px;
        background-color: #28a745;
        color: white;
        font-weight: 600;
        padding: 2px 6px;
        font-size: 0.75rem;
        border-radius: 4px;
        z-index: 10;
    }
    .badge-out-of-stock {
        position: absolute;
        top: 12px;
        right: 12px;
        background-color: #6c757d;
        color: white;
        font-weight: 600;
        padding: 2px 6px;
        font-size: 0.75rem;
        border-radius: 4px;
        z-index: 10;
    }
    .btn-add-cart {
        background-color: #1a5cb8;
        color: white;
        border: none;
        width: 36px;
        height: 36px;
        border-radius: 6px;
        font-weight: bold;
        font-size: 1.2rem;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .btn-add-cart:hover { background-color: #0b4394; color: white; }
    .price-old { color: #999; text-decoration: line-through; font-size: 0.85rem; }
    .price-current { font-size: 1.3rem; font-weight: 800; color: #111; }
    .card-tarjeta-tia { background-color: #E30613; color: white; border-radius: 12px; }
    .product-category-tag { font-size: 0.75rem; text-transform: uppercase; color: #ff5100; font-weight: 700; letter-spacing: 0.5px; }
    .text-truncate-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;  
        overflow: hidden;
    }
    .empty-products-card {
        background: #f8f9fa;
        border: 2px dashed #dee2e6;
        border-radius: 16px;
        padding: 60px 20px;
    }
");
?>

<div class="site-index container-fluid">

    <div class="hero-banner p-5 mb-5 shadow-sm">
        <div class="row align-items-center">
            <div class="col-md-7 ps-lg-5">
                <h1 class="display-3 fw-black text-warning m-0" style="font-weight: 900; letter-spacing: -2px;">DÍAS LOQUÍSIMOS</h1>
                <p class="lead text-white fw-semibold mt-2 mb-4">
                    Aprovecha los descuentos más grandes de la temporada en tecnología y hogar. ¡Solo por tiempo limitado!
                </p>
                <a href="#" class="btn btn-primary btn-lg px-4 fw-bold shadow-sm" style="background-color: #0056b3; border: none;">
                    Ver todas las ofertas
                </a>
            </div>
            <div class="col-md-5 d-none d-md-block text-center position-relative">
                <div style="font-size: 8rem; opacity: 0.15; position: absolute; right: 10%; top: -30px;">🏠📺</div>
                <img src="https://cdn-icons-png.flaticon.com/512/3659/3659899.png" alt="Promo" class="img-fluid" style="max-height: 180px; filter: brightness(0) invert(1);">
            </div>
        </div>
    </div>

    <div class="row">
        
        <div class="col-lg-3 mb-4">
            <div class="card-filter p-4 mb-4 shadow-sm">
                <h4 class="fw-bold mb-4 text-dark">Filtros</h4>
                
                <div class="border-bottom pb-3 mb-3">
                    <div class="d-flex justify-content-between align-items-center fw-bold text-secondary mb-3" style="cursor:pointer">
                        <span>Precio</span>
                        <span>−</span>
                    </div>
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" id="p1">
                        <label class="form-check-input-label small text-muted" for="p1">$0.00 - $100.00</label>
                    </div>
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" id="p2">
                        <label class="form-check-input-label small text-muted" for="p2">$100.00 - $500.00</label>
                    </div>
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" id="p3" checked>
                        <label class="form-check-input-label small text-muted fw-bold text-dark" for="p3">$500.00+</label>
                    </div>
                </div>

                <div>
                    <div class="d-flex justify-content-between align-items-center fw-bold text-secondary" style="cursor:pointer">
                        <span>Fabricante</span>
                        <span>+</span>
                    </div>
                </div>
            </div>

            <div class="card-tarjeta-tia p-4 shadow-sm text-white">
                <div class="fs-3 mb-2">💳</div>
                <h5 class="fw-bold">Tarjeta Tía</h5>
                <p class="small text-white-50">Paga en cuotas y recibe beneficios exclusivos de nuestra cadena.</p>
                <a href="#" class="text-white fw-bold small text-decoration-underline">Solicítala aquí</a>
            </div>
        </div>

        <div class="col-lg-9">
            
            <div class="bg-white p-3 rounded-3 mb-4 d-flex flex-wrap justify-content-between align-items-center border shadow-sm">
                <div class="text-muted small">
                    Mostrando <span class="fw-bold text-dark"><?= count($productos) ?></span> productos en catálogo
                </div>
                <div class="d-flex gap-3 align-items-center">
                    <div class="btn-group btn-group-sm rounded-pill border p-1 bg-light">
                        <button class="btn btn-white rounded-pill px-3 active fw-bold shadow-sm" type="button">Tarjeta</button>
                        <button class="btn btn-light rounded-pill px-3 text-muted" type="button">Efectivo</button>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <span class="small text-muted text-nowrap">Ordenar por:</span>
                        <select class="form-select form-select-sm border-0 fw-bold text-primary bg-transparent">
                            <option>Nombre del Producto</option>
                            <option>Menor Precio</option>
                            <option>Mayor Precio</option>
                        </select>
                    </div>
                </div>
            </div>

            <?php if (empty($productos)): ?>
                <div class="empty-products-card text-center my-4 shadow-sm">
                    <div class="display-1 text-muted mb-3">🛒</div>
                    <h3 class="fw-bold text-dark">¡No hay productos disponibles por el momento!</h3>
                    <p class="text-muted mx-auto" style="max-width: 500px;">
                        Estamos actualizando nuestro stock y preparando las mejores ofertas para ti. Por favor, vuelve a ingresar más tarde.
                    </p>
                    <div class="mt-4">
                        <?= Html::a('🔄 Actualizar Página', ['index'], ['class' => 'btn btn-outline-danger fw-bold px-4', 'style' => 'border-radius: 8px;']) ?>
                    </div>
                </div>
            <?php else: ?>
                <div class="row row-cols-2 row-cols-md-3 row-cols-xl-4 g-3">
                    <?php foreach ($productos as $producto): ?>
                        <div class="col">
                            <div class="card-product h-100 p-3 d-flex flex-column justify-content-between">
                                
                                <span class="badge-discount">OFERTA</span>
                                <?php if ($producto->stock_actual > 0): ?>
                                    <span class="badge-stock">Stock: <?= Html::encode($producto->stock_actual) ?></span>
                                <?php else: ?>
                                    <span class="badge-out-of-stock">Agotado</span>
                                <?php endif; ?>

                                <div class="text-center py-3 my-2 d-flex align-items-center justify-content-center" style="height: 140px;">
                                    <?php if (!empty($producto->foto)): ?>
                                        <img src="data:image/jpeg;base64,<?= base64_encode($producto->foto) ?>" 
                                             alt="<?= Html::encode($producto->nombre_producto) ?>" 
                                             class="img-fluid" 
                                             style="max-height: 120px; max-width: 100%; object-fit: contain; border-radius: 6px;">
                                    <?php else: ?>
                                        <img src="https://placehold.co/200x200/e9ecef/6c757d?text=Sin+Imagen" 
                                             alt="Sin imagen disponible" 
                                             class="img-fluid" 
                                             style="max-height: 120px; object-fit: contain; border-radius: 6px;">
                                    <?php endif; ?>
                                </div>

                                <div>
                                    <div class="product-category-tag mb-1">
                                        <?= $producto->categoria ? Html::encode($producto->categoria->nombre_categoria) : 'General' ?>
                                    </div>
                                    
                                    <h6 class="text-dark small mb-1 text-truncate-2" style="height: 40px; overflow: hidden;" title="<?= Html::encode($producto->nombre_producto) ?>">
                                        <?= Html::encode($producto->nombre_producto) ?>
                                    </h6>
                                    
                                    <div class="small text-muted mb-1" style="font-size: 0.75rem;">
                                        Cód: <?= Html::encode($producto->codigo_barras) ?>
                                    </div>

                                    <div class="price-old">$<?= number_format($producto->precio_venta * 1.25, 2, '.', ',') ?></div>
                                    <div class="d-flex justify-content-between align-items-center mt-1">
                                        <div class="price-current">$<?= number_format($producto->precio_venta, 2, '.', ',') ?></div>
                                        <button class="btn btn-add-cart" <?= $producto->stock_actual <= 0 ? 'disabled title="Sin Stock"' : '' ?>>+</button>
                                    </div>
                                </div>

                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

        </div>
    </div>
</div>