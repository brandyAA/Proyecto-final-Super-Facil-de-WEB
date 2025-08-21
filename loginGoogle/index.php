<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

require_once 'configuracion.php';
?>





<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Login</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f2f2f2;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }
    .login-container {
      background: #fff;
      padding: 30px 40px;
      border-radius: 10px;
      box-shadow: 0px 4px 20px rgba(0,0,0,0.1);
      width: 350px;
      text-align: center;
    }
    h2 {
      margin-bottom: 20px;
      color: #333;
    }
    .btn {
      display: block;
      width: 100%;
      padding: 12px;
      margin: 10px 0;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      font-size: 16px;
      text-decoration: none;
      color: #fff;
    }
    .btn-google {
      background-color: #4285F4;
    }
    .btn-login {
      background-color: #333;
    }
    input[type="email"],
    input[type="password"] {
      width: 100%;
      padding: 10px;
      margin: 10px 0;
      border-radius: 5px;
      border: 1px solid #ccc;
      font-size: 14px;
    }
  </style>
</head>
<body>

<div class="login-container">
  <h2>Iniciar sesión</h2>

  <!-- Login con Google -->
  <a class="btn btn-google" href="<?php echo $client->createAuthUrl(); ?>">
    Iniciar sesión con Google
  </a>

  <hr style="margin:20px 0; border:0; border-top:1px solid #eee;">

  <!-- Login con correo y contraseña propio -->
  <form action="login_local.php" method="post">
    <input type="email" name="email" placeholder="Correo electrónico" required>
    <input type="password" name="password" placeholder="Contraseña" required>
    <button type="submit" class="btn btn-login">Iniciar sesión</button>
  </form>

  <p style="margin-top:15px; font-size:14px;">
    ¿No tienes cuenta? <a href="register.php">Regístrate aquí</a>
  </p>
</div>

</body>
</html>

