<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="Blog personal: ideas, proyectos, tecnología y aprendizaje.">
  <title><?= e($title) ?> | Bitácora</title>
  <link rel="stylesheet" href="/assets/css/styles.css">
</head>
<body>
<header class="site-header">
  <div class="container nav-wrap">
    <a class="brand" href="/?page=inicio"><span class="brand-mark">B.</span><span>Bitácora<span class="brand-dot">.</span></span></a>
    <nav aria-label="Navegación principal">
      <a class="<?= $page === 'inicio' ? 'active' : '' ?>" href="/?page=inicio">Inicio</a>
      <a class="<?= $page === 'sobre-mi' ? 'active' : '' ?>" href="/?page=sobre-mi">Sobre mí</a>
      <a class="<?= $page === 'blog' ? 'active' : '' ?>" href="/?page=blog">Blog</a>
      <a class="<?= $page === 'contacto' ? 'active' : '' ?>" href="/?page=contacto">Contacto</a>
    </nav>
  </div>
</header>
<main>
