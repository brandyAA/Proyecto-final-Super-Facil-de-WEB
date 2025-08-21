<?php

error_reporting(E_ALL & ~E_DEPRECATED & ~E_NOTICE);
ini_set('display_errors', 1);

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

require_once 'configuracion.php';

if (isset($_GET['code'])) {
    $token = $client->fetchAccessTokenWithAuthCode($_GET['code']);

    if (!isset($token['error'])) {
        $client->setAccessToken($token['access_token']);
        $_SESSION['access_token'] = $token['access_token'];

        $google_oauth = new Google_Service_Oauth2($client);
        $user_info = $google_oauth->userinfo->get();

        $_SESSION['user_name'] = $user_info->name;
        $_SESSION['user_email'] = $user_info->email;
        $_SESSION['user_picture'] = $user_info->picture ?? 'imagenes/foto.png';
    } else {
        header('Location: index.php');
        exit();
    }
} elseif (!isset($_SESSION['access_token'])) {
    header('Location: index.php');
    exit();
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Perfil - Sistema de Incidencias</title>
  <style>
    body {
      background: linear-gradient(135deg, #667eea, #764ba2);
      font-family: "Segoe UI", Arial, sans-serif;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
      color: #333;
    }

    .card {
      background: #fff;
      padding: 2rem;
      border-radius: 20px;
      box-shadow: 0 10px 25px rgba(0,0,0,0.2);
      max-width: 400px;
      text-align: center;
      animation: fadeIn 0.8s ease-in-out;
    }

    .card img {
      width: 120px;
      height: 120px;
      border-radius: 50%;
      border: 4px solid #667eea;
      margin-bottom: 1rem;
    }

    h2 { margin: 0.5rem 0; color: #444; }
    h3 { margin: 0.3rem 0; font-weight: normal; color: #666; }

    .role {
      display: inline-block;
      margin: 1rem 0;
      padding: 0.4rem 0.8rem;
      border-radius: 12px;
      background: #667eea;
      color: #fff;
      font-size: 0.9rem;
    }

    a.logout, a.action-btn {
      display: inline-block;
      margin-top: 1rem;
      padding: 0.6rem 1.2rem;
      text-decoration: none;
      color: #fff;
      border-radius: 10px;
      transition: background 0.3s;
    }

    a.logout { background: #ff5f5f; }
    a.logout:hover { background: #e04646; }

    a.action-btn { background: #4CAF50; }
    a.action-btn:hover { background: #3e8e41; }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(-20px); }
      to { opacity: 1; transform: translateY(0); }
    }
  </style>
</head>
<body>
  <div class="card">
    <img src="<?php echo $_SESSION['user_picture']; ?>" alt="Foto de perfil">
    <h2>Bienvenido, <?php echo $_SESSION['user_name']; ?> 👋</h2>
    <h3><?php echo $_SESSION['user_email']; ?></h3>

    <!-- Rol dinámico -->
    <div class="role">
      <?php
        if ($_SESSION['user_email'] === "admin@tuapp.com") {
            echo "Validador";
        } else {
            echo "Reportero";
        }
      ?>
    </div>

    <!-- Acciones según rol -->
    <?php if ($_SESSION['user_email'] === "admin@tuapp.com"): ?>
        <a href="super/dashboard.php" class="action-btn">Ir al Panel de Validador</a>
    <?php else: ?>
        <a href="incidencias.php" class="action-btn">Ir a Incidencias</a>
    <?php endif; ?>

    <br>
    <a href="logout.php" class="logout">Cerrar sesión</a>
  </div>
</body>
</html>


