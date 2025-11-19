<?php
session_start();
require 'includes/header.php';

$total = 0;
foreach($_SESSION['carrito'] as $p)
  $total += $p['precio'];

if ($_SERVER['REQUEST_METHOD']=='POST') {
  $_SESSION['carrito'] = [];
  header("Location: gracias.php");
}
?>

<h2>Finalizar compra</h2>
<p>Total a pagar: <strong>$<?= number_format($total) ?></strong></p>

<form method="post">
  <button class="btn">Confirmar pago</button>
</form>

<?php require 'includes/footer.php'; ?>
