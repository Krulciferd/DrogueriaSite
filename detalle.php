<?php
require 'includes/header.php';
require 'includes/db.php';

$id = intval($_GET['id']);
$res = $conexion->query("SELECT * FROM productos WHERE id=$id");
$p = $res->fetch_assoc();
?>

<div class="detail">
  <img src="<?= $p['imagen'] ?>" class="detail-img">

  <div class="detail-info">
    <h2><?= $p['nombre'] ?></h2>
    <p><?= $p['descripcion'] ?></p>
    <span class="price">$<?= number_format($p['precio']) ?></span>

    <a class="btn" href="carrito.php?producto=<?= urlencode($p['nombre']) ?>&precio=<?= $p['precio'] ?>&imagen=<?= urlencode($p['imagen']) ?>">Agregar al carrito</a>

    <a class="btn" href="https://wa.me/573001234567?text=Consulta%20sobre%20<?= urlencode($p['nombre']) ?>" target="_blank">
      Consultar por WhatsApp
    </a>
  </div>
</div>

<?php require 'includes/footer.php'; ?>
