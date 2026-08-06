<?php
session_start();
?>
<html lang="es">

<head>
 <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="estilos.css">
</head>
<body class="theme-blue">


 <div class="card mx-auto card-blue" style="width: 20rem;">
  <div class="card-body">
    <h5 class="card-title text-center">Bienvenido, de nuevo</h5>
  </div>
</div>

<nav class="navbar navbar-expand-lg navbar-blue mt-3">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">Menú</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="#">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="perfil.php">Ver Perfil</a>
        </li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Pokemones
          </a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="pokemones.php">Ver Pokemones</a></li>
            <li><a class="dropdown-item" href="#">Another action</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item" href="#">Something else here</a></li>
          </ul>
        </li>
      </ul>
      <form class="d-flex" role="search">
        <input class="form-control me-2" type="search" placeholder="Buscar" aria-label="Buscar"/>
        <button class="btn btn-blue" type="submit">Buscar</button>
      </form>
    </div>
  </div>
</nav>









</body>
<script src="bootstrap/js/bootstrap.min.js"></script>
</html>