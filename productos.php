<?php require 'includes/header.php'; ?>
<h2 class="title">Nuestros Productos</h2>

<div class="products-grid">
<?php
require 'includes/db.php';
$res = $conexion->query("SELECT * FROM productos");
while($p=$res->fetch_assoc()):
?>
  <div class="product-card">
    <img src="<?= $p['imagen'] ?>">
    <h3><?= $p['nombre'] ?></h3>
    <p><?= substr($p['descripcion'],0,100) ?></p>
    <span class="price">$<?= number_format($p['precio']) ?></span>

    <a class="btn" href="detalle.php?id=<?= $p['id'] ?>">Detalles</a>
    <a class="btn" href="carrito.php?producto=<?= urlencode($p['nombre']) ?>&precio=<?= $p['precio'] ?>&imagen=<?= urlencode($p['imagen']) ?>">Agregar</a>
  </div>
<?php endwhile; ?>
</div>

<?php require 'includes/footer.php'; ?>
