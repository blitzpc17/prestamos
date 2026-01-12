@extends('layouts.admin')
@section('title','Dashboard | PrestApp')

@section('content')
<div class="admin-wrap">
  <aside class="sidebar">
    <div class="side-head">
      <div class="brand">
        <span class="logo"></span>
        <div>
          <b>PrestApp Admin</b><br>
          <small style="color:var(--muted)">Panel</small>
        </div>
      </div>
      <button class="btn sm" type="button" onclick="toast('UI','Puedes hacer sidebar colapsable después.')">≡</button>
    </div>

    <div class="side-nav">
      <a class="side-link active" href="/admin/dashboard"><span>Dashboard</span><span class="hint">›</span></a>
      <a class="side-link" href="/admin/clientes"><span>Clientes</span><span class="hint">›</span></a>
      <a class="side-link" href="/admin/formularios"><span>Formularios</span><span class="hint">›</span></a>
      <a class="side-link" href="#" onclick="toast('UI','Configuración (pendiente)')"><span>Configuración</span><span class="hint">›</span></a>
      <a class="side-link" href="#" data-logout data-logout-redirect="/admin/login"><span>Salir</span><span class="hint">›</span></a>
    </div>
  </aside>

  <main class="content">

    <!-- TOPBAR -->
    <div class="admin-topbar">
      <div class="admin-topbar-inner">
        <div class="searchbar">
          <input class="input" type="text" placeholder="Buscar clientes, folios, formularios… (UI)">
          <button class="btn sm" type="button" onclick="toast('UI','Buscar (sin lógica)')">Buscar</button>
        </div>

        <div class="profile">
          <button class="btn sm" type="button" data-theme-toggle>🌓 Tema</button>

          <div class="dropdown">
            <button class="btn sm" type="button" data-dropdown-toggle="profile">
              <span class="avatar">A</span>
              <span style="display:flex; flex-direction:column; align-items:flex-start; line-height:1.1">
                <b style="font-size:13px">Admin</b>
                <span class="hint">admin@prestapp.com</span>
              </span>
              <span class="hint">▾</span>
            </button>

            <div class="dropdown-menu" data-dropdown-menu="profile">
              <a href="#" onclick="toast('UI','Perfil (pendiente)')">👤 Perfil</a>
              <a href="#" onclick="toast('UI','Configuración (pendiente)')">⚙️ Configuración</a>
              <div class="hr" style="margin:0"></div>
              <button data-logout data-logout-redirect="/admin/login">🚪 Cerrar sesión</button>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="page-head" style="margin-top:14px">
      <div>
        <h1>Dashboard</h1>
        <p>Resumen de solicitudes y revisiones (solo diseño).</p>
      </div>
      <div class="toolbar">
        <button class="btn" type="button" onclick="toast('Filtro','Aquí luego conectas filtros reales.')">Filtros</button>
        <button class="btn primary" type="button" onclick="toast('Acción','Export UI')">Exportar</button>
      </div>
    </div>

    <div class="kpi-row">
      <div class="mini"><div class="t">Nuevos</div><div class="v">18</div></div>
      <div class="mini"><div class="t">En revisión</div><div class="v">7</div></div>
      <div class="mini"><div class="t">Aprobados</div><div class="v">31</div></div>
      <div class="mini"><div class="t">Rechazados</div><div class="v">4</div></div>
    </div>

    <div style="height:14px"></div>

    <div class="card pad" data-tabs>
      <div class="tabs">
        <button class="tab active" data-tab="queue">Cola de revisión</button>
        <button class="tab" data-tab="recent">Recientes</button>
        <button class="tab" data-tab="flags">Observaciones</button>
      </div>

      <div class="tabpanes">
        <section class="active" data-pane="queue">
          <table class="table">
            <thead>
              <tr>
                <th>Cliente</th><th>Monto</th><th>Documentos</th><th>Estatus</th><th>Acción</th>
              </tr>
