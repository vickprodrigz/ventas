<?php
?>
<html lang="es">

<head>
 <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="estilos.css">
</head>
<body class="theme-blue">

 <div class="card form-center mx-auto">
    <div class="card-body">
                <div class="pokemon-container">
                    <img id="pokemon" src="https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/4.png" alt="Charmander" class="pokemon-img pokemon-animate pokemon-blue pokemon-fade">
                </div>
        <h2 class="card-title text-center">Bienvenido a mi sitio web</h2>

<form action="procesar.php" method="post">

        <div class="mb-3">
            <label class="form-label">Nombre</label>
            <input class="form-control" type="text" name="nombre" placeholder="Ingresar nombre" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Contraseña</label>
            <input class="form-control" type="password" name="clave" placeholder="Ingresar contraseña" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input class="form-control" type="email" name="correo" placeholder="email@ejemplo.com" required>
        </div>

        <div class="text-center">
            <input class="btn btn-login" type="submit" value="Enviar">
        </div>

</form>

    </div>
 </div>

</body>
<script>
    (function(){
        const images = [
            { src: 'https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/4.png', alt: 'Charmander' },
            { src: 'https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/5.png', alt: 'Charmeleon' },
            { src: 'https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/6.png', alt: 'Charizard' }
        ];
        const img = document.getElementById('pokemon');
        let idx = 0;
        setInterval(() => {
            img.classList.add('hidden');
            setTimeout(() => {
                idx = (idx + 1) % images.length;
                img.src = images[idx].src;
                img.alt = images[idx].alt;
                img.classList.remove('hidden');
            }, 650);
        }, 3000);
    })();
</script>
<script src="bootstrap/js/bootstrap.min.js"></script>

</html>