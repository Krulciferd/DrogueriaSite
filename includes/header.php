<?php
if (session_status() == PHP_SESSION_NONE) session_start();
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Droguería La Manuelita</title>
<link rel="stylesheet" href="/drogueria/css/style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.1/css/all.min.css">
</head>
<body>

<header class="site-header">
  <div class="brand">
    <img src="/drogueria/imagenes/logo.png">
    <div>
      <h1>Droguería La Manuelita</h1>
      <span class="slogan">Salud y confianza al alcance</span>
    </div>
  </div>

  <nav class="main-nav">
    <a href="/drogueria/index.php">Inicio</a>
    <a href="/drogueria/productos.php">Productos</a>
    <a href="/drogueria/carrito.php">Carrito</a>
    <a href="/drogueria/contacto.php">Contacto</a>

    <?php if(isset($_SESSION['usuario_nombre'])): ?>
      <a>Hola, <?= htmlspecialchars($_SESSION['usuario_nombre']) ?></a>
      <a href="/drogueria/logout.php">Salir</a>
    <?php else: ?>
      <a href="/drogueria/login.php">Ingresar</a>
    <?php endif; ?>
  </nav>

  <a href="https://wa.me/573001234567" class="whatsapp-header" target="_blank">
    <img src="/drogueria/imagenes/w.png"> WhatsApp
  </a>
</header>

<main class="container">
