@extends('layouts.client')
@section('title','Registro | PrestApp')

@section('content')
<section class="auth">
  <div class="container">
    <div class="auth-grid">

      <div class="card auth-panel">
        <h2>Crea tu cuenta</h2>
        <p>Empezamos con tus datos básicos. Luego subes documentos.</p>

        <form class="form">
          <div class="row2">
            <div class="field">
              <div class="label">Nombre</div>
              <input class="input" type="text" placeholder="Juan">
            </div>
            <div class="field">
              <div class="label">Apellidos</div>
              <input class="input" type="text" placeholder="Pérez López">
            </div>
          </div>

          <div class="row2">
            <div class="field">
              <div class="label">Teléfono</div>
              <input class="input" type="tel" placeholder="55 0000 0000">
            </div>
            <div class="field">
              <div class="label">Fecha de nacimiento</div>
              <input class="input" type="date">
            </div>
          </div>

          <div class="field">
            <div class="label">Correo</div>
            <input class="input" type="email" placeholder="tucorreo@dominio.com">
          </div>

          <div class="field">
            <div class="label">
              Contraseña
              <span class="hint"><button class="btn sm ghost" type="button" data-toggle-password="pwd2">Ver</button></span>
            </div>
            <input id="pwd2" class="input" type="password" placeholder="Mínimo 8 caracteres">
            <div class="help">Tip UI: luego agregas medidor de fuerza.</div>
          </div>

          <label class="chip">
            <input type="checkbox">
            Acepto Términos y Privacidad
          </label>

          <button class="btn primary block" type="button" onclick="toast('Demo','Luego conectas Register + email verification.')">Crear cuenta</button>
        </form>
      </div>

      <div class="card pad">
        <div class="card-title">
          <h3>Siguiente paso</h3>
          <span class="pill">KYC</span>
        </div>
        <div class="hr"></div>
        <p style="color:var(--muted); line-height:1.7; margin:0">
          Después del registro, el usuario completa su perfil y sube:
          INE frontal, INE reverso, selfie y comprobante de domicilio.
        </p>
      </div>

    </div>
  </div>
</section>
@endsection
