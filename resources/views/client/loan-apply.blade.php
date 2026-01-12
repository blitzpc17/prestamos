@extends('layouts.client')
@section('title','Solicitud | PrestApp')

@section('content')
<section class="auth">
  <div class="container">

    <div class="card pad">
      <div class="card-title">
        <div>
          <h3 style="margin:0">Solicitud de préstamo</h3>
          <div class="sub">Solo diseño: aquí después conectas validaciones y guardado.</div>
        </div>
        <span class="pill">KYC + Datos</span>
      </div>

      <div class="hr"></div>

      <div class="stepper" data-stepper>
        <div class="step active" data-step><span class="dot"></span> Datos</div>
        <div class="step" data-step><span class="dot"></span> Domicilio</div>
        <div class="step" data-step><span class="dot"></span> Documentos</div>
      </div>

      <div class="hr"></div>

      <div class="tabpanes">
        <!-- STEP 0 -->
        <section class="active" data-steppane="0">
          <div class="form">
            <div class="row2">
              <div class="field">
                <div class="label">Monto solicitado</div>
                <input class="input" type="number" placeholder="Ej. 8000">
              </div>
              <div class="field">
                <div class="label">Plazo</div>
                <select>
                  <option>4 semanas</option>
                  <option>8 semanas</option>
                  <option>12 semanas</option>
                </select>
              </div>
            </div>

            <div class="row2">
              <div class="field">
                <div class="label">Ocupación</div>
                <select>
                  <option>Empleado</option>
                  <option>Independiente</option>
                  <option>Estudiante</option>
                  <option>Otro</option>
                </select>
              </div>
              <div class="field">
                <div class="label">Ingreso mensual (aprox.)</div>
                <input class="input" type="number" placeholder="Ej. 15000">
              </div>
            </div>

            <div class="field">
              <div class="label">¿Tienes crédito vigente?</div>
              <div class="inline">
                <label class="chip"><input type="radio" name="credit" checked> No</label>
                <label class="chip"><input type="radio" name="credit"> Sí</label>
              </div>
            </div>

            <label class="chip">
              <input type="checkbox"> Confirmo que la información es verdadera
            </label>
          </div>
        </section>

        <!-- STEP 1 -->
        <section data-steppane="1">
          <div class="form">
            <div class="row2">
              <div class="field">
                <div class="label">Calle y número</div>
                <input class="input" type="text" placeholder="Ej. Av. Reforma 123">
              </div>
              <div class="field">
                <div class="label">Colonia</div>
                <input class="input" type="text" placeholder="Ej. Centro">
              </div>
            </div>

            <div class="row2">
              <div class="field">
                <div class="label">Ciudad</div>
                <input class="input" type="text" placeholder="CDMX">
              </div>
              <div class="field">
                <div class="label">Código Postal</div>
                <input class="input" type="text" placeholder="00000">
              </div>
            </div>

            <div class="row2">
              <div class="field">
                <div class="label">Estado</div>
                <select>
                  <option>Selecciona…</option>
                  <option>CDMX</option><option>Estado de México</option><option>Jalisco</option><option>Nuevo León</option>
                </select>
              </div>
              <div class="field">
                <div class="label">Tiempo viviendo ahí</div>
                <select>
                  <option>Menos de 6 meses</option>
                  <option>6-12 meses</option>
                  <option>1-3 años</option>
                  <option>+3 años</option>
                </select>
              </div>
            </div>

            <div class="field">
              <div class="label">Referencia (opcional)</div>
              <input class="input" type="text" placeholder="Nombre y teléfono">
              <div class="help">UI lista para agregar más referencias luego.</div>
            </div>
          </div>
        </section>

        <!-- STEP 2 -->
        <section data-steppane="2">
          <div class="form">
            <div class="row2">
              <div class="field">
                <div class="label">INE (Frontal) <span class="hint">JPG/PNG/PDF</span></div>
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
                <div class="label">INE (Reverso) <span class="hint">JPG/PNG/PDF</span></div>
                <div class="filebox" data-filebox>
                  <div class="meta">
                    <div class="hint">Archivo: <span data-filename>Sin archivo</span></div>
                    <button class="btn sm" type="button" data-clear>Limpiar</button>
                  </div>
                  <input class="input" type="file" accept="image/*,application/pdf">
                  <div class="preview"><img alt="preview"></div>
                </div>
              </div>
            </div>

            <div class="row2">
              <div class="field">
                <div class="label">Selfie <span class="hint">Sin lentes/ gorra (sugerencia)</span></div>
                <div class="filebox" data-filebox>
                  <div class="meta">
                    <div class="hint">Archivo: <span data-filename>Sin archivo</span></div>
                    <button class="btn sm" type="button" data-clear>Limpiar</button>
                  </div>
                  <input class="input" type="file" accept="image/*">
                  <div class="preview"><img alt="preview"></div>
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
              </div>
            </div>

            <div class="feature">
              <b>Aviso</b>
              <p>Esto es UI. Luego puedes agregar: validación de tamaño, formato, recortes, OCR, etc.</p>
            </div>
          </div>
        </section>
      </div>

      <div class="hr"></div>

      <div class="inline" style="justify-content:space-between">
        <button class="btn" type="button" data-stepprev>Anterior</button>
        <div class="inline">
          <button class="btn ghost" type="button" onclick="toast('Guardado','En backend puedes guardar progreso por pasos.')">Guardar progreso</button>
          <button class="btn primary" type="button" data-stepnext>Siguiente</button>
        </div>
      </div>
    </div>

  </div>
</section>
@endsection
