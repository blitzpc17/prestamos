<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title', 'PrestApp')</title>
  <link rel="stylesheet" href="/assets/app.css">
</head>
<body>

<header class="topbar">
  <div class="container topbar-inner">
    <a class="brand" href="#">
      <span class="logo"></span>
      <div>
        <b>PrestApp</b><br>
        <small style="color:var(--muted)">Préstamos rápidos</small>
      </div>
    </a>

    <nav class="nav">
      <a href="#">Inicio</a>
      <a href="#">Solicitud</a>
      <a href="#">Ayuda</a>
      <a class="btn sm" href="#">Iniciar sesión</a>
      <a class="btn sm primary" href="#">Registrarme</a>
    </nav>
  </div>
</header>

@yield('content')

<footer class="footer">
  <div class="container">
    <div class="row">
      <div>
        <b>PrestApp</b>
        <div style="margin-top:6px">
          <small>© <?= date('Y') ?>. Diseño UI listo para Laravel.</small>
        </div>
      </div>
      <div style="display:flex; gap:14px; flex-wrap:wrap">
        <a href="#">Términos</a>
        <a href="#">Privacidad</a>
        <a href="#">Soporte</a>
      </div>
    </div>
  </div>
</footer>

<div class="toast" data-toast>
  <b>Info</b>
  <p></p>
</div>

<script src="/assets/app.js"></script>
</body>
</html>
