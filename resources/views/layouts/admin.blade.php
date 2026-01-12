<!doctype html>
<html lang="es" data-theme="dark">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title','Admin | PrestApp')</title>
  <link rel="stylesheet" href="/assets/app.css">
</head>
<body>

@yield('content')

<div class="toast" data-toast>
  <b>Info</b>
  <p></p>
</div>

<script src="/assets/app.js"></script>
</body>
</html>
