@extends('layouts.admin')
@section('title','Form Builder | PrestApp')

@section('content')
<div class="admin-wrap">
  <aside class="sidebar">
    <div class="side-head">
      <div class="brand">
        <span class="logo"></span>
        <div>
          <b>PrestApp Admin</b><br>
          <small style="color:var(--muted)">Form Builder</small>
        </div>
      </div>
      <button class="btn sm" type="button" onclick="toast('UI','Aquí podrías colapsar sidebar')">≡</button>
    </div>

    <div class="side-nav">
      <a class="side-link" href="/admin/dashboard"><span>Dashboard</span><span class="hint">›</span></a>
      <a class="side-link" href="/admin/clientes"><span>Clientes</span><span class="hint">›</span></a>
      <a class="side-link active" href="/admin/formularios"><span>Formularios</span><span class="hint">›</span></a>
      <a class="side-link" href="#" data-logout data-logout-redirect="/admin/login"><span>Salir</span><span class="hint">›</span></a>
    </div>
  </aside>

  <main class="content">

    <!-- TOPBAR -->
    <div class="admin-topbar">
      <div class="admin-topbar-inner">
        <div class="searchbar">
          <input class="input" type="text" placeholder="Buscar formularios, campos, tabs… (UI)">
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
        <h1>Constructor de formularios (UI)</h1>
        <p>Ejemplos de controles (inputs, selects, fechas, archivos, radios, checkbox, buttons) + Select2.</p>
      </div>
      <div class="toolbar">
        <button class="btn" type="button" onclick="toast('Borrador','Guardar como borrador (UI)')">Guardar</button>
        <button class="btn primary" type="button" onclick="toast('Publicar','Publicar (UI)')">Publicar</button>
      </div>
    </div>

    <div class="builder">
      <!-- PALETA / CONFIG -->
      <div class="card palette">
        <div class="card-title">
          <h3>Componentes</h3>
          <span class="pill">UI</span>
        </div>
        <div class="hr"></div>

        <div style="display:grid; gap:10px">
          <div class="item"><b>Input</b><span class="hint">text/email/number</span></div>
          <div class="item"><b>Textarea</b><span class="hint">comentarios</span></div>
          <div class="item"><b>Select</b><span class="hint">normal</span></div>
          <div class="item"><b>Select2</b><span class="hint">single/multi/tags</span></div>
          <div class="item"><b>Calendario</b><span class="hint">date/datetime</span></div>
          <div class="item"><b>Subida de archivo</b><span class="hint">INE/selfie</span></div>
          <div class="item"><b>Radio</b><span class="hint">opciones</span></div>
          <div class="item"><b>Checkbox</b><span class="hint">aceptación</span></div>
          <div class="item"><b>Switch</b><span class="hint">toggle</span></div>
          <div class="item"><b>Botones</b><span class="hint">acciones</span></div>
        </div>

        <div class="hr"></div>

        <div class="feature">
          <b>Propiedades (mock)</b>
          <p>
            Label, placeholder, required, help, options, accept, min/max, masks, reglas, etc.
            (Solo UI; luego conectas persistencia y render dinámico).
          </p>
        </div>

        <div class="hr"></div>

        <!-- PANEL DE PROPIEDADES (UI) + VALIDACIONES -->
        <form class="form" data-builder-form novalidate>
          <div class="field">
            <div class="label">Nombre interno del campo <span class="hint">key</span></div>
            <input class="input" type="text" name="field_key" value="full_name" placeholder="ej. full_name" required>
            <div class="help">Se recomienda snake_case para mapear a BD / JSON.</div>
            <div class="error-text"></div>
          </div>

          <div class="row2">
            <div class="field">
              <div class="label">Etiqueta</div>
              <input class="input" type="text" name="field_label" value="Nombre completo" required>
              <div class="error-text"></div>
            </div>
            <div class="field">
              <div class="label">Tipo</div>
              <select name="field_type" required>
                <option value="text">text</option>
                <option value="email">email</option>
                <option value="number">number</option>
                <option value="date">date</option>
                <option value="file">file</option>
                <option value="select">select</option>
                <option value="select2">select2</option>
                <option value="switch">switch</option>
              </select>
              <div class="error-text"></div>
            </div>
          </div>

          <div class="field">
            <div class="label">Placeholder</div>
            <input class="input" type="text" name="field_placeholder" value="Ej. Juan Pérez">
          </div>

          <div class="inline" style="justify-content:space-between">
            <label class="chip"><input type="checkbox" checked> Required</label>
            <label class="chip"><input type="checkbox"> Readonly</label>
            <label class="chip"><input type="checkbox" checked> Visible</label>
          </div>

          <button class="btn block" type="submit">
            Aplicar cambios (UI)
          </button>
        </form>
      </div>

      <!-- CANVAS / PREVIEW -->
      <div class="card canvas">
        <div class="card-title">
          <h3>Vista previa: “Solicitud Préstamo / KYC”</h3>
          <span class="pill">Controles</span>
        </div>
        <div class="hr"></div>

        <div class="canvas-drop">

          <!-- 1) INPUT TEXT -->
          <div class="canvas-field">
            <div class="top">
              <div><b>Input (text)</b> <small>Nombre completo</small></div>
              <div class="actions">
                <button class="iconbtn" type="button" onclick="toast('Editar','Propiedades del campo (UI)')">✎</button>
                <button class="iconbtn" type="button" onclick="toast('Duplicar','Duplicar (UI)')">⎘</button>
                <button class="iconbtn" type="button" onclick="toast('Eliminar','Eliminar (UI)')">🗑</button>
              </div>
            </div>
            <div class="hr"></div>
            <div class="field">
              <div class="label">Nombre completo <span class="hint">required</span></div>
              <input class="input" type="text" placeholder="Ej. Juan Pérez">
              <div class="help">Tal como viene en tu INE.</div>
            </div>
          </div>

          <!-- 2) INPUT EMAIL + NUMBER -->
          <div class="canvas-field">
            <div class="top">
              <div><b>Inputs</b> <small>Email / Número</small></div>
              <div class="actions">
                <button class="iconbtn" type="button">✎</button>
                <button class="iconbtn" type="button">⎘</button>
                <button class="iconbtn" type="button">🗑</button>
              </div>
            </div>
            <div class="hr"></div>
            <div class="row2">
              <div class="field">
                <div class="label">Correo</div>
                <input class="input" type="email" placeholder="tucorreo@dominio.com">
              </div>
              <div class="field">
                <div class="label">Ingreso mensual</div>
                <input class="input" type="number" placeholder="Ej. 15000">
              </div>
            </div>
          </div>

          <!-- 3) TEXTAREA -->
          <div class="canvas-field">
            <div class="top">
              <div><b>Textarea</b> <small>Notas</small></div>
              <div class="actions">
                <button class="iconbtn" type="button">✎</button>
                <button class="iconbtn" type="button">⎘</button>
                <button class="iconbtn" type="button">🗑</button>
              </div>
            </div>
            <div class="hr"></div>
            <div class="field">
              <div class="label">Notas internas (admin) <span class="hint">opcional</span></div>
              <textarea placeholder="Ej. Observaciones del analista..."></textarea>
              <div class="help">Para auditoría o seguimiento.</div>
            </div>
          </div>

          <!-- 4) SELECT NORMAL -->
          <div class="canvas-field">
            <div class="top">
              <div><b>Select (normal)</b> <small>Ocupación</small></div>
              <div class="actions">
                <button class="iconbtn" type="button">✎</button>
                <button class="iconbtn" type="button">⎘</button>
                <button class="iconbtn" type="button">🗑</button>
              </div>
            </div>
            <div class="hr"></div>
            <div class="row2">
              <div class="field">
                <div class="label">Ocupación</div>
                <select>
                  <option>Selecciona…</option>
                  <option>Empleado</option>
                  <option>Independiente</option>
                  <option>Estudiante</option>
                  <option>Otro</option>
                </select>
              </div>
              <div class="field">
                <div class="label">Estado</div>
                <select>
                  <option>Selecciona…</option>
                  <option>CDMX</option>
                  <option>Estado de México</option>
                  <option>Jalisco</option>
                  <option>Nuevo León</option>
                </select>
              </div>
            </div>
          </div>

          <!-- 5) SELECT2 SINGLE + MULTI + TAGS -->
          <div class="canvas-field">
            <div class="top">
              <div><b>Select2</b> <small>Catálogos / Multi / Tags</small></div>
              <div class="actions">
                <button class="iconbtn" type="button">✎</button>
                <button class="iconbtn" type="button">⎘</button>
                <button class="iconbtn" type="button">🗑</button>
              </div>
            </div>
            <div class="hr"></div>

            <div class="row2">
              <div class="field">
                <div class="label">Ciudad (Select2 single)</div>
                <select class="js-select2" data-placeholder="Busca una ciudad…">
                  <option></option>
                  <option>CDMX</option>
                  <option>Guadalajara</option>
                  <option>Monterrey</option>
                  <option>Puebla</option>
                  <option>Toluca</option>
                </select>
                <div class="help">Ideal cuando el catálogo es largo.</div>
              </div>

              <div class="field">
                <div class="label">Documentos faltantes (Select2 multi)</div>
                <select class="js-select2" multiple data-placeholder="Selecciona…">
                  <option>INE frontal</option>
                  <option>INE reverso</option>
                  <option>Selfie</option>
                  <option>Comprobante domicilio</option>
                </select>
                <div class="help">Multi-select para checklist admin.</div>
              </div>
            </div>

            <div class="field">
              <div class="label">Etiquetas (Select2 tags)</div>
              <select class="js-select2-tags" multiple data-placeholder="Escribe y presiona Enter…">
                <option value="borrosa">borrosa</option>
                <option value="cortada">cortada</option>
                <option value="glare">reflejo</option>
              </select>
              <div class="help">Tags para clasificar casos (“fraude”, “re-subida”, “inconsistente”, etc.).</div>
            </div>
          </div>

          <!-- 6) DATE / DATETIME -->
          <div class="canvas-field">
            <div class="top">
              <div><b>Calendario</b> <small>date / datetime-local</small></div>
              <div class="actions">
                <button class="iconbtn" type="button">✎</button>
                <button class="iconbtn" type="button">⎘</button>
                <button class="iconbtn" type="button">🗑</button>
              </div>
            </div>
            <div class="hr"></div>

            <div class="row2">
              <div class="field">
                <div class="label">Fecha de nacimiento</div>
                <input class="input" type="date">
              </div>
              <div class="field">
                <div class="label">Cita / revisión (admin)</div>
                <input class="input" type="datetime-local">
              </div>
            </div>
          </div>

          <!-- 7) RADIO / CHECKBOX -->
          <div class="canvas-field">
            <div class="top">
              <div><b>Radio & Checkbox</b> <small>Opciones</small></div>
              <div class="actions">
                <button class="iconbtn" type="button">✎</button>
                <button class="iconbtn" type="button">⎘</button>
                <button class="iconbtn" type="button">🗑</button>
              </div>
            </div>
            <div class="hr"></div>

            <div class="field">
              <div class="label">¿Tiene crédito vigente?</div>
              <div class="inline">
                <label class="chip"><input type="radio" name="credit_admin" checked> No</label>
                <label class="chip"><input type="radio" name="credit_admin"> Sí</label>
              </div>
              <div class="help">Radios para decisiones binarias.</div>
            </div>

            <div class="field">
              <div class="label">Validaciones (admin)</div>
              <div class="inline">
                <label class="chip"><input type="checkbox" checked> INE legible</label>
                <label class="chip"><input type="checkbox"> Selfie coincide</label>
                <label class="chip"><input type="checkbox"> Domicilio vigente</label>
              </div>
            </div>
          </div>

          <!-- 8) SWITCH BONITO -->
          <div class="canvas-field">
            <div class="top">
              <div><b>Switch</b> <small>Toggle (bonito)</small></div>
              <div class="actions">
                <button class="iconbtn" type="button">✎</button>
                <button class="iconbtn" type="button">⎘</button>
                <button class="iconbtn" type="button">🗑</button>
              </div>
            </div>
            <div class="hr"></div>

            <div class="field">
              <div class="label">Marcar como “Prioritario”</div>

              <div class="inline" style="justify-content:space-between">
                <div class="hint">Activa para mostrar arriba en la cola.</div>

                <label class="switch">
                  <input type="checkbox" checked>
                  <span class="slider"></span>
                </label>
              </div>

              <div class="help">UI switch estilo iOS (sin librerías).</div>
            </div>
          </div>

          <!-- 9) FILE UPLOAD -->
          <div class="canvas-field">
            <div class="top">
              <div><b>Subida de archivos</b> <small>INE / Selfie / Comprobante</small></div>
              <div class="actions">
                <button class="iconbtn" type="button">✎</button>
                <button class="iconbtn" type="button">⎘</button>
                <button class="iconbtn" type="button">🗑</button>
              </div>
            </div>
            <div class="hr"></div>

            <div class="row2">
              <div class="field">
                <div class="label">INE frontal <span class="hint">JPG/PNG/PDF</span></div>
                <div class="filebox" data-filebox>
                  <div class="meta">
                    <div class="hint">Archivo: <span data-filename>Sin archivo</span></div>
                    <button class="btn sm" type="button" data-clear>Limpiar</button>
                  </div>
                  <input class="input" type="file" accept="image/*,application/pdf">
                  <div class="preview"><img alt="preview"></div>
                </div>
              </div>

              <div class="field">
                <div class="label">Selfie <span class="hint">JPG/PNG</span></div>
                <div class="filebox" data-filebox>
                  <div class="meta">
                    <div class="hint">Archivo: <span data-filename>Sin archivo</span></div>
                    <button class="btn sm" type="button" data-clear>Limpiar</button>
                  </div>
                  <input class="input" type="file" accept="image/*">
                  <div class="preview"><img alt="preview"></div>
                </div>
              </div>
            </div>

            <div class="field">
              <div class="label">Comprobante de domicilio <span class="hint">PDF/JPG</span></div>
              <div class="filebox" data-filebox>
                <div class="meta">
                  <div class="hint">Archivo: <span data-filename>Sin archivo</span></div>
                  <button class="btn sm" type="button" data-clear>Limpiar</button>
                </div>
                <input class="input" type="file" accept="image/*,application/pdf">
                <div class="preview"><img alt="preview"></div>
              </div>
              <div class="help">Puedes agregar límite de tamaño y validaciones luego.</div>
            </div>
          </div>

          <!-- 10) BOTONES -->
          <div class="canvas-field">
            <div class="top">
              <div><b>Botones</b> <small>Acciones</small></div>
              <div class="actions">
                <button class="iconbtn" type="button">✎</button>
                <button class="iconbtn" type="button">⎘</button>
                <button class="iconbtn" type="button">🗑</button>
              </div>
            </div>
            <div class="hr"></div>

            <div class="inline">
              <button class="btn" type="button" onclick="toast('UI','Acción secundaria')">Cancelar</button>
              <button class="btn danger" type="button" onclick="toast('UI','Rechazar (solo UI)')">Rechazar</button>
              <button class="btn success" type="button" onclick="toast('UI','Aprobar (solo UI)')">Aprobar</button>
              <button class="btn primary" type="button" onclick="toast('UI','Guardar cambios (solo UI)')">Guardar</button>
            </div>

            <div class="help">En backend: aprobar/rechazar con comentarios y bitácora.</div>
          </div>

          <button class="btn block" type="button" onclick="toast('UI','Aquí luego agregas secciones, tabs o grupos.')">
            + Agregar sección / tab (UI)
          </button>
        </div>
      </div>
    </div>
  </main>
</div>

<!-- Select2 (CDN) - Solo UI -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
<script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
  document.addEventListener('DOMContentLoaded', function(){
    if(!window.jQuery || !jQuery.fn.select2) return;

    jQuery('.js-select2').each(function(){
      const $el = jQuery(this);
      $el.select2({
        width: '100%',
        placeholder: $el.data('placeholder') || 'Selecciona…',
        allowClear: true
      });
    });

    jQuery('.js-select2-tags').each(function(){
      const $el = jQuery(this);
      $el.select2({
        width: '100%',
        placeholder: $el.data('placeholder') || 'Escribe…',
        tags: true,
        tokenSeparators: [','],
      });
    });
  });
</script>
@endsection
