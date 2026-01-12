@extends('layouts.admin')
@section('title','Admin Login | PrestApp')

@section('content')
<section class="auth">
  <div class="container">
    <div class="auth-grid">

      <div class="card auth-panel">
        <span class="badge">🔒 Acceso Administrador · UI</span>
        <h2 style="margin-top:12px">Iniciar sesión</h2>
        <p>Panel para revisión de clientes, documentos y creación de formularios.</p>

        <form class="form" data-admin-login-form data-success-redirect="/admin/dashboard" novalidate>
          <div class="field">
            <div class="label">Usuario / Correo</div>
            <input class="input" type="text" name="username" placeholder="admin@prestapp.com" autocomplete="username" required>
            <div class="error-text"></div>
          </div>

          <div class="field">
            <div class="label">
              Contraseña
              <span class="hint">
                <button class="btn sm ghost" type="button" data-toggle-password="apwd">Ver</button>
              </span>
            </div>
            <input id="apwd" class="input" type="password" name="password" placeholder="••••••••" autocomplete="current-password" required minlength="8">
            <div class="error-text"></div>
          </div>

          <div class="inline" style="justify-content:space-between">
            <label class="chip"><input type="checkbox"> Mantener sesión</label>
            <a class="hint" href="#" onclick="toast('UI','Aquí va recuperación de contraseña')">¿Olvidaste tu contraseña?</a>
          </div>

          <button class="btn primary block" type="submit">Entrar</button>

          <div class="help">
            Tip: separa guard admin con <span class="pill">auth:admin</span> y middleware.
          </div>
        </form>
      </div>

      <div class="card pad">
        <div class="card-title">
          <h3>Acciones comunes</h3>
          <span class="pill">CMS</span>
        </div>
        <div class="hr"></div>
        <div class="grid3" style="grid-template-columns:1fr; gap:10px">
          <div class="feature"><b>Revisión</b><p>Ver INE, selfie y comprobante con observaciones.</p></div>
          <div class="feature"><b>Estatus</b><p>Aprobar, rechazar o pedir re-subida (UI).</p></div>
          <div class="feature"><b>Form Builder</b><p>Crear pantallas nuevas con controles y tabs.</p></div>
        </div>
      </div>

    </div>
  </div>
</section>
@endsection
