@extends('layouts.client')
@section('title','Inicio | PrestApp')

@section('content')
<section class="hero">
  <div class="container">
    <div class="hero-grid">
      <div class="card pad">
        <span class="badge">⚡ Respuesta rápida · 📱 100% en línea · 🔒 Seguro</span>
        <h1>Solicita tu préstamo en minutos, con verificación de identidad.</h1>
        <p>
          Sube tu INE (frontal y reverso), una selfie y comprobante de domicilio.
          Diseñado para un flujo claro y compatible con un panel administrador.
        </p>
        <div class="inline">
          <a class="btn primary" href="#">Crear cuenta</a>
          <a class="btn" href="#">Iniciar sesión</a>
          <button class="btn ghost" onclick="toast('Tip','Aquí puedes poner simulador, FAQ o requisitos.')">Ver requisitos</button>
        </div>

        <div class="kpis">
          <div class="kpi">
            <div class="n">$1,000 – $20,000</div>
            <div class="l">Monto de ejemplo</div>
          </div>
          <div class="kpi">
            <div class="n">24–48 hrs</div>
            <div class="l">Revisión (ejemplo)</div>
          </div>
          <div class="kpi">
            <div class="n">3 pasos</div>
            <div class="l">Registro · Verificación · Solicitud</div>
          </div>
        </div>
      </div>

      <div class="card pad">
        <div class="card-title">
          <h3>Simulador (UI)</h3>
          <span class="pill">Demo</span>
        </div>
        <div class="hr"></div>

        <div class="form">
          <div class="field">
            <div class="label">Monto</div>
            <input class="input" type="number" placeholder="Ej. 5000">
          </div>

          <div class="row2">
            <div class="field">
              <div class="label">Plazo</div>
              <select>
                <option>4 semanas</option>
                <option>8 semanas</option>
                <option>12 semanas</option>
              </select>
            </div>
            <div class="field">
              <div class="label">Fecha de pago</div>
              <input class="input" type="date">
            </div>
          </div>

          <div class="feature">
            <b>Resumen</b>
            <p>Pago estimado, comisión, etc. (solo diseño).</p>
          </div>

          <button class="btn success block" onclick="toast('Listo','Aquí luego conectas el cálculo real.')">Continuar</button>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="features">
  <div class="container">
    <div class="grid3">
      <div class="feature">
        <b>Onboarding claro</b>
        <p>Formularios con controles listos: inputs, selects, radios, checkbox, fechas y archivos.</p>
      </div>
      <div class="feature">
        <b>KYC / Documentos</b>
        <p>INE frontal/reverso, selfie y comprobante con vista previa. Pensado para revisión en admin.</p>
      </div>
      <div class="feature">
        <b>Panel Admin</b>
        <p>Dashboard con tabs, tabla de clientes, detalle, estados y “form builder” UI para nuevos formularios.</p>
      </div>
    </div>
  </div>
</section>
@endsection
