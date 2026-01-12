/* public/assets/app.js */
(function(){
  // Tabs
  document.querySelectorAll('[data-tabs]').forEach(group => {
    const tabs = group.querySelectorAll('[data-tab]');
    const panes = group.querySelectorAll('[data-pane]');
    tabs.forEach(btn => btn.addEventListener('click', () => {
      const key = btn.getAttribute('data-tab');
      tabs.forEach(t => t.classList.toggle('active', t === btn));
      panes.forEach(p => p.classList.toggle('active', p.getAttribute('data-pane') === key));
    }));
  });

  // Password toggles
  document.querySelectorAll('[data-toggle-password]').forEach(btn => {
    btn.addEventListener('click', () => {
      const id = btn.getAttribute('data-toggle-password');
      const input = document.getElementById(id);
      if(!input) return;
      const isPwd = input.type === 'password';
      input.type = isPwd ? 'text' : 'password';
      btn.textContent = isPwd ? 'Ocultar' : 'Ver';
    });
  });

  // File preview (images)
  document.querySelectorAll('[data-filebox]').forEach(box => {
    const input = box.querySelector('input[type="file"]');
    const preview = box.querySelector('.preview');
    const img = preview ? preview.querySelector('img') : null;
    const nameEl = box.querySelector('[data-filename]');
    const clearBtn = box.querySelector('[data-clear]');
    if(!input) return;

    input.addEventListener('change', () => {
      const f = input.files && input.files[0];
      if(nameEl) nameEl.textContent = f ? f.name : 'Sin archivo';
      if(!f || !preview || !img) {
        if(preview) preview.style.display = 'none';
        return;
      }
      if(f.type && f.type.startsWith('image/')){
        const url = URL.createObjectURL(f);
        img.src = url;
        preview.style.display = 'block';
      } else {
        preview.style.display = 'none';
      }
    });

    if(clearBtn){
      clearBtn.addEventListener('click', () => {
        input.value = '';
        if(nameEl) nameEl.textContent = 'Sin archivo';
        if(preview) preview.style.display = 'none';
      });
    }
  });

  // Simple stepper UI (front only)
  document.querySelectorAll('[data-stepper]').forEach(root => {
    const steps = Array.from(root.querySelectorAll('[data-step]'));
    const panes = Array.from(document.querySelectorAll('[data-steppane]'));
    const next = document.querySelector('[data-stepnext]');
    const prev = document.querySelector('[data-stepprev]');
    let idx = 0;

    const render = () => {
      steps.forEach((s,i)=>s.classList.toggle('active', i===idx));
      panes.forEach(p => p.classList.toggle('active', Number(p.getAttribute('data-steppane'))===idx));
      if(prev) prev.disabled = idx===0;
      if(next) next.textContent = (idx === steps.length-1) ? 'Finalizar' : 'Siguiente';
    };
    render();

    if(next) next.addEventListener('click', () => {
      toast('Demo', 'Esto es solo diseño. Aquí luego conectas validación y guardado.');
      idx = Math.min(idx+1, steps.length-1);
      render();
    });
    if(prev) prev.addEventListener('click', () => {
      idx = Math.max(idx-1, 0);
      render();
    });
  });

  // Toast
  window.toast = function(title, msg){
    const t = document.querySelector('[data-toast]');
    if(!t) return;
    t.querySelector('b').textContent = title || 'Info';
    t.querySelector('p').textContent = msg || '';
    t.style.display = 'block';
    clearTimeout(window.__toastTimer);
    window.__toastTimer = setTimeout(()=> t.style.display='none', 2600);
  };
})();

/* =========================================================
   ADMIN UX: Theme toggle, dropdown, validations (front only)
========================================================= */
(function(){
  // Theme
  function setTheme(theme){
    document.documentElement.setAttribute('data-theme', theme);
    try { localStorage.setItem('theme', theme); } catch(e){}
  }
  function initTheme(){
    let saved = null;
    try { saved = localStorage.getItem('theme'); } catch(e){}
    if(saved === 'light' || saved === 'dark') return setTheme(saved);
    setTheme('dark');
  }
  initTheme();

  document.addEventListener('click', (e) => {
    // Dropdown toggle
    const toggle = e.target.closest('[data-dropdown-toggle]');
    if(toggle){
      const id = toggle.getAttribute('data-dropdown-toggle');
      const menu = document.querySelector(`[data-dropdown-menu="${id}"]`);
      if(menu){
        const open = menu.style.display === 'block';
        document.querySelectorAll('[data-dropdown-menu]').forEach(m => m.style.display = 'none');
        menu.style.display = open ? 'none' : 'block';
      }
      return;
    }

    // Close dropdown if clicking outside
    if(!e.target.closest('.dropdown')){
      document.querySelectorAll('[data-dropdown-menu]').forEach(m => m.style.display = 'none');
    }

    // Theme toggle button
    const themeBtn = e.target.closest('[data-theme-toggle]');
    if(themeBtn){
      const current = document.documentElement.getAttribute('data-theme') || 'dark';
      setTheme(current === 'dark' ? 'light' : 'dark');
      toast('Tema', `Cambiado a ${document.documentElement.getAttribute('data-theme')}`);
    }
  });

  // Helpers for validation UI
  function setFieldState(fieldEl, state, message){
    if(!fieldEl) return;
    fieldEl.classList.remove('error','success');
    const msgEl = fieldEl.querySelector('.error-text');
    if(state === 'error'){
      fieldEl.classList.add('error');
      if(msgEl) msgEl.textContent = message || 'Campo inválido';
    }else if(state === 'success'){
      fieldEl.classList.add('success');
      if(msgEl) msgEl.textContent = '';
    }else{
      if(msgEl) msgEl.textContent = '';
    }
  }

  // Admin Login validation
  document.querySelectorAll('[data-admin-login-form]').forEach(form => {
    const user = form.querySelector('[name="username"]');
    const pass = form.querySelector('[name="password"]');

    form.addEventListener('submit', (ev) => {
      ev.preventDefault();

      let ok = true;

      // username
      const fUser = user?.closest('.field');
      const u = (user?.value || '').trim();
      if(u.length < 3){
        setFieldState(fUser, 'error', 'Ingresa un usuario o correo válido (mín. 3 caracteres).');
        ok = false;
      }else{
        setFieldState(fUser, 'success');
      }

      // password
      const fPass = pass?.closest('.field');
      const p = (pass?.value || '');
      if(p.length < 8){
        setFieldState(fPass, 'error', 'La contraseña debe tener al menos 8 caracteres.');
        ok = false;
      }else{
        setFieldState(fPass, 'success');
      }

      if(ok){
        toast('Demo', 'Login válido (solo UI). Aquí conectas Auth Admin.');
        const go = form.getAttribute('data-success-redirect');
        if(go) window.location.href = go;
      }
    });

    // live validation on blur (sin enviar)
    [user, pass].forEach(inp=>{
      inp?.addEventListener('blur', ()=> {
        // Revalidamos pintando estados
        let ok = true;

        const fUser = user?.closest('.field');
        const u = (user?.value || '').trim();
        if(u.length < 3){
          setFieldState(fUser, 'error', 'Ingresa un usuario o correo válido (mín. 3 caracteres).');
          ok = false;
        }else{
          setFieldState(fUser, 'success');
        }

        const fPass = pass?.closest('.field');
        const p = (pass?.value || '');
        if(p.length < 8){
          setFieldState(fPass, 'error', 'La contraseña debe tener al menos 8 caracteres.');
          ok = false;
        }else{
          setFieldState(fPass, 'success');
        }

        return ok;
      });
    });
  });

  // Form Builder validation (UI)
  document.querySelectorAll('[data-builder-form]').forEach(form => {
    const key = form.querySelector('[name="field_key"]');
    const label = form.querySelector('[name="field_label"]');
    const type = form.querySelector('[name="field_type"]');

    form.addEventListener('submit', (ev) => {
      ev.preventDefault();
      let ok = true;

      // key: snake_case
      const fKey = key?.closest('.field');
      const vKey = (key?.value || '').trim();
      const snake = /^[a-z][a-z0-9_]*$/;
      if(!snake.test(vKey)){
        setFieldState(fKey, 'error', 'Usa snake_case: letras, números y guión bajo. Ej: full_name');
        ok = false;
      }else{
        setFieldState(fKey, 'success');
      }

      const fLabel = label?.closest('.field');
      const vLabel = (label?.value || '').trim();
      if(vLabel.length < 2){
        setFieldState(fLabel, 'error', 'La etiqueta es requerida.');
        ok = false;
      }else{
        setFieldState(fLabel, 'success');
      }

      const fType = type?.closest('.field');
      if(!(type?.value || '').trim()){
        setFieldState(fType, 'error', 'Selecciona un tipo.');
        ok = false;
      }else{
        setFieldState(fType, 'success');
      }

      if(ok){
        toast('OK', 'Propiedades válidas (UI). Aquí luego guardas y renderizas dinámico.');
      }
    });
  });

  // Logout (UI)
  document.querySelectorAll('[data-logout]').forEach(btn => {
    btn.addEventListener('click', (e) => {
      e.preventDefault();
      toast('Demo', 'Cerrar sesión (UI). Conecta POST /admin/logout con CSRF.');
      const to = btn.getAttribute('data-logout-redirect');
      if(to) window.location.href = to;
    });
  });
})();
