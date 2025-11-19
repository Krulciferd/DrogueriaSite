<?php
session_start();
if (!isset($_SESSION['carrito'])) $_SESSION['carrito'] = [];

if (isset($_GET['producto'])) {
  $_SESSION['carrito'][] = $_GET;
  header("Location: carrito.php");
}

if (isset($_GET['eliminar'])) {
  unset($_SESSION['carrito'][$_GET['eliminar']]);
  $_SESSION['carrito'] = array_values($_SESSION['carrito']);
}

$total = 0;
require 'includes/header.php';
?>

<h2 class="title">Tu Carrito</h2>

<div class="carrito-box">
<?php foreach($_SESSION['carrito'] as $i=>$p): ?>
  <?php $total += $p['precio']; ?>
  <div class="carrito-item">
    <img src="<?= $p['imagen'] ?>">
    <div><?= $p['producto'] ?> — $<?= number_format($p['precio']) ?></div>
    <a class="btn" href="carrito.php?eliminar=<?= $i ?>">Eliminar</a>
  </div>
<?php endforeach; ?>
</div>

<h3>Total: $<?= number_format($total) ?></h3>

<a class="btn" href="pasarela.php">Continuar</a>

<?php require 'includes/footer.php'; ?>
