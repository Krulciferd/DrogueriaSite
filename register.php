<?php
session_start();
require 'includes/db.php';

$mensaje='';

if($_SERVER['REQUEST_METHOD']=='POST'){
  $n=$_POST['nombres'];
  $email=$_POST['email'];
  $clave=$_POST['clave'];

  $hash=password_hash($clave,PASSWORD_DEFAULT);

  $q=$conexion->prepare("INSERT INTO usuarios(nombres,email,clave) VALUES (?,?,?)");
  $q->bind_param("sss",$n,$email,$hash);

  if($q->execute()){
    $_SESSION['usuario_nombre']=$n;
    $_SESSION['usuario_id']=$q->insert_id;
    header("Location:index.php");
  } else $mensaje="Error: el correo ya está registrado";
}

require 'includes/header.php';
?>

<h2>Registro</h2>
<p style="color:red"><?= $mensaje ?></p>

<form method="post" class="form-box">
  <input name="nombres" placeholder="Nombre completo" required>
  <input name="email" type="email" placeholder="Correo" required>
  <input name="clave" type="password" placeholder="Contraseña" required>
  <button class="btn">Registrarme</button>
</form>

<?php require 'includes/footer.php'; ?>
