<?php
session_start();
include("conexion.php");
?>
<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>EMMSA | Proyectos Eléctricos</title>

<link rel="stylesheet" href="css/style.css">

</head>

<body>

<header>

<div class="contenedor">

<h1>EMMSA</h1>

<nav>

<a href="#">Inicio</a>

<a href="#proyectos">Proyectos</a>

<a href="#cotizacion">Cotización</a>

<a href="#contacto">Contacto</a>

<a href="admin/panel.php" class="btn-admin">Panel Admin</a>

</nav>

</div>

</header>

<section class="hero" img src="img/f1.jpg >

<div class="hero-texto">

<h2>Soluciones Eléctricas Industriales</h2>

<p>

Especialistas en instalaciones eléctricas industriales,
comerciales y residenciales.

</p>

<a href="#cotizacion" class="boton">

Solicitar Cotización

</a>

</div>

</section>

<main>

<section id="proyectos" class="contenedor">

<h2>Nuestros Proyectos</h2>

<div class="cards">

<article class="card">

<img src="img/f1.jpg" alt="Proyecto">

<h3>Instalación Industrial</h3>

<p>

Canalización e instalación eléctrica para planta industrial.

</p>

</article>

<article class="card">

<img src="img/f2.jpg" alt="Proyecto">

<h3>Subestación</h3>

<p>

Construcción de subestaciones eléctricas.

</p>

</article>

<article class="card">

<img src="img/f3.jpg" alt="Proyecto">

<h3>Mantenimiento</h3>

<p>

Mantenimiento preventivo y correctivo.

</p>

</article>

</div>

</section>

<section id="cotizacion" class="contenedor">

<h2>Solicita una Cotización</h2>
<?php
if(isset($_GET["ok"])){
?>
<div style="background:#d4edda;color:#155724;padding:15px;border-radius:5px;margin-bottom:20px;">
    Solicitud enviada correctamente.
</div>
<?php
}
?>

<form id="formulario" action="guardar.php" method="POST">

<label>Nombre</label>

<input
type="text"
id="nombre"
name="nombre"
required>

<label>Correo</label>

<input
type="email"
id="correo"
name="correo"
required>

<label>Teléfono</label>

<input
type="tel"
id="telefono"
name="telefono"
required>

<label>País</label>

<select id="pais" name="pais">

<option>México</option>

<option>Estados Unidos</option>

</select>

<label>Descripción</label>

<textarea
id="mensaje"
name="mensaje"
rows="5"
required>

</textarea>

<button type="submit">

Enviar Solicitud

</button>

</form>

</section>

</main>

<footer id="contacto">

<p>

© 2026 EMMSA | Ingeniería Eléctrica

</p>

</footer>

<script src="js/main.js"></script>

</body>

</html>