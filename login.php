<?php
session_start();
require 'includes/db.php';

$mensaje='';

if($_SERVER['REQUEST_METHOD']=='POST'){
  $email=$_POST['email'];
  $clave=$_POST['clave'];

  $q=$conexion->prepare("SELECT id,nombres,clave FROM usuarios WHERE email=?");
  $q->bind_param("s",$email);
  $q->execute();
  $r=$q->get_result();

  if($r->num_rows==1){
    $u=$r->fetch_assoc();
    if(password_verify($clave,$u['clave'])){
      $_SESSION['usuario_id']=$u['id'];
      $_SESSION['usuario_nombre']=$u['nombres'];
      header("Location:index.php");
      exit;
    }
    $mensaje="Contraseña incorrecta";
  } else $mensaje="Usuario no encontrado";
}

require 'includes/header.php';
?>

<h2>Ingresar</h2>
<p style="color:red"><?= $mensaje ?></p>

<form method="post" class="form-box">
  <input type="email" name="email" placeholder="Correo" required>
  <input type="password" name="clave" placeholder="Contraseña" required>
  <button class="btn">Entrar</button>
</form>

<p>¿No tienes cuenta? <a href="register.php">Registrarse</a></p>

<?php require 'includes/footer.php'; ?>
