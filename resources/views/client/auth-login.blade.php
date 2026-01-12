@extends('layouts.client')
@section('title','Login | PrestApp')

@section('content')
<section class="auth">
  <div class="container">
    <div class="auth-grid">

      <div class="card auth-panel">
        <h2>Inicia sesión</h2>
        <p>Accede para continuar tu solicitud o revisar tu estatus.</p>

        <form class="form">
          <div class="field">
            <div class="label">Correo</div>
            <input class="input" type="email" placeholder="tucorreo@dominio.com">
          </div>

          <div class="field">
            <div class="label">
              Contraseña
              <span class="hint"><button class="btn sm ghost" type="button" data-toggle-password="pwd">Ver</button></span>
            </div>
            <input id="pwd" class="input" type="password" placeholder="••••••••">
          </div>

          <div class="inline" style="justify-content:space-between">
            <label class="chip"><input type="checkbox"> Recuérdame</label>
            <a href="#" class="hint">¿Olvidaste tu contraseña?</a>
          </div>

          <button class="btn primary block" type="button" onclick="toast('Demo','Luego conectas Auth de Laravel.')">Entrar</button>
          <div class="help">¿No tienes cuenta? <a href="#" style="color:#cfe1ff">Regístrate</a></div>
        </form>
      </div>

      <div class="card pad">
        <div class="card-title">
          <h3>¿Por qué pedimos documentos?</h3>
          <span class="pill">Seguridad</span>
        </div>
        <div class="hr"></div>
        <p style="color:var(--muted); line-height:1.7; margin:0">
          Para verificar identidad y cumplir políticas internas: INE (frontal/reverso), selfie y comprobante.
          En el admin se revisa y aprueba/rechaza.
        </p>
      </div>

    </div>
  </div>
</section>
@endsection
