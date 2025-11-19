<?php require 'includes/header.php'; ?>

<section class="hero">
  <div class="hero-text">
    <h2>Tu salud es nuestra prioridad</h2>
    <p>Encuentra medicamentos, productos de higiene y más.</p>
    <a class="btn" href="productos.php">Ver Productos</a>
  </div>

  <img src="imagenes/salud.png" class="hero-img">
</section>

<h3 class="title">Productos Destacados</h3>

<div class="products-grid">
<?php
require 'includes/db.php';
$res = $conexion->query("SELECT * FROM productos LIMIT 4");
while($p = $res->fetch_assoc()):
?>
  <div class="product-card">
    <img src="<?= $p['imagen'] ?>">
    <h3><?= $p['nombre'] ?></h3>
    <p><?= substr($p['descripcion'],0,80) ?>...</p>
    <span class="price">$<?= number_format($p['precio']) ?></span>
    <a class="btn" href="carrito.php?producto=<?= urlencode($p['nombre']) ?>&precio=<?= $p['precio'] ?>&imagen=<?= urlencode($p['imagen']) ?>">Agregar</a>
  </div>
<?php endwhile; ?>
</div>

<?php require 'includes/footer.php'; ?>
