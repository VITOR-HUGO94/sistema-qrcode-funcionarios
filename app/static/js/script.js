// ---------- script.js melhorado: efeitos e acessibilidade ----------
// Substitua o conteúdo atual por este. Mantém validação e adiciona:
// - modal PDF (abrir/fechar / ESC / foco)
// - ripple effect em botões
// - toast aprimorado
// - debounce para busca
// - copy-to-clipboard para links de certificado
// - lazy-loading autoplay de iframes/imagens
// - animação de entrada para contadores
// - acessibilidade (atributos ARIA)
// - keyboard handlers

document.addEventListener('DOMContentLoaded', () => {
  /* ---------- Helpers ---------- */
  const $ = (sel, ctx = document) => ctx.querySelector(sel);
  const $$ = (sel, ctx = document) => Array.from(ctx.querySelectorAll(sel));

  // Toast refinado
  function showMessage(text, type = 'success', duration = 3000) {
    const containerId = 'app-toast-container';
    let container = document.getElementById(containerId);
    if (!container) {
      container = document.createElement('div');
      container.id = containerId;
      container.style.cssText = 'position:fixed;top:18px;right:18px;z-index:11000;display:flex;flex-direction:column;gap:8px';
      document.body.appendChild(container);
    }
    const el = document.createElement('div');
    el.className = 'app-toast';
    el.setAttribute('role','status');
    el.setAttribute('aria-live','polite');
    el.style.cssText = `
      min-width:220px;padding:12px 14px;border-radius:10px;color:#fff;
      box-shadow:0 8px 28px rgba(10,20,30,0.12);font-weight:600;
      transform:translateY(-6px);opacity:0;transition:transform .28s,opacity .28s
    `;
    el.style.background = (type === 'success') ? '#28a745' : (type === 'warn' ? '#ffc107' : '#dc3545');
    el.textContent = text;
    container.appendChild(el);
    requestAnimationFrame(()=>{
      el.style.opacity = '1';
      el.style.transform = 'translateY(0)';
    });
    setTimeout(()=>{ el.style.opacity = '0'; el.style.transform = 'translateY(-8px)';
      setTimeout(()=> el.remove(), 300);
    }, duration);
  }
  window.showMessage = showMessage;

  /* ---------- Ripple effect para botões ---------- */
  function attachRipple(btn) {
    btn.addEventListener('pointerdown', (ev) => {
      const rect = btn.getBoundingClientRect();
      const ripple = document.createElement('span');
      ripple.className = 'ripple';
      const size = Math.max(rect.width, rect.height) * 1.6;
      ripple.style.width = ripple.style.height = size + 'px';
      ripple.style.left = (ev.clientX - rect.left - size/2) + 'px';
      ripple.style.top = (ev.clientY - rect.top - size/2) + 'px';
      ripple.style.position = 'absolute';
      ripple.style.background = 'rgba(255,255,255,0.35)';
      ripple.style.transform = 'scale(0)';
      ripple.style.borderRadius = '50%';
      ripple.style.pointerEvents = 'none';
      ripple.style.transition = 'transform .6s ease, opacity .6s ease';
      btn.appendChild(ripple);
      requestAnimationFrame(()=> ripple.style.transform = 'scale(1)');
      setTimeout(()=> { ripple.style.opacity = '0'; setTimeout(()=> ripple.remove(), 600); }, 600);
    });
  }
  $$('button, .btn, a.btn').forEach(el=>{
    // ensure position relative for ripple absolute
    if (getComputedStyle(el).position === 'static') el.style.position = 'relative';
    attachRipple(el);
  });

  /* ---------- Form validation (melhorada) ---------- */
  const forms = $$('form');
  forms.forEach(form => {
    form.addEventListener('submit', function(e) {
      const requireds = Array.from(form.querySelectorAll('[required]'));
      let valid = true;
      requireds.forEach(input=>{
        const wrapper = input.closest('label') || input.parentNode;
        const existing = wrapper.querySelector('.error-msg');
        if (!input.value.trim()) {
          valid = false;
          input.setAttribute('aria-invalid', 'true');
          input.style.borderColor = '#dc3545';
          if (!existing) {
            const err = document.createElement('div');
            err.className = 'error-msg';
            err.textContent = 'Este campo é obrigatório.';
            wrapper.appendChild(err);
          }
        } else {
          input.removeAttribute('aria-invalid');
          input.style.borderColor = '';
          if (existing) existing.remove();
        }
      });
      if (!valid) {
        e.preventDefault();
        showMessage('Preencha os campos obrigatórios', 'warn', 2800);
      }
    });
  });

  /* ---------- Confirmation delete (mantido) ---------- */
  $$('.btn-delete').forEach(btn=>{
    btn.addEventListener('click', (e)=>{
      if (!confirm('Tem certeza que deseja excluir este funcionário?')) e.preventDefault();
    });
  });

  /* ---------- Card hover animations (suave via class) ---------- */
  $$('.funcionario-card').forEach(card=>{
    card.addEventListener('mouseenter', ()=> card.classList.add('hover'));
    card.addEventListener('mouseleave', ()=> card.classList.remove('hover'));
  });

  /* ---------- Debounced search (para futuras implementações) ---------- */
  function debounce(fn, wait=250){
    let t;
    return function(...args){ clearTimeout(t); t = setTimeout(()=> fn.apply(this,args), wait); };
  }
  window.searchFuncionarios = debounce(function(term){
    const cards = $$('.funcionario-card');
    const q = (term||'').trim().toLowerCase();
    cards.forEach(card=>{
      const text = card.textContent.toLowerCase();
      card.style.display = text.includes(q) ? '' : 'none';
    });
  }, 240);

  /* ---------- Lazy load images (simples) ---------- */
  const lazyImgs = $$('img[data-src]');
  if ('IntersectionObserver' in window && lazyImgs.length){
    const io = new IntersectionObserver((entries, obs)=>{
      entries.forEach(ent=>{
        if (ent.isIntersecting){
          const img = ent.target;
          img.src = img.dataset.src;
          img.removeAttribute('data-src');
          obs.unobserve(img);
        }
      });
    }, {rootMargin:'120px'});
    lazyImgs.forEach(img => io.observe(img));
  } else {
    // fallback
    lazyImgs.forEach(img => img.src = img.dataset.src);
  }

  /* ---------- Copy to clipboard para certificado ---------- */
  $$('.certificado-link').forEach(btn => {
    btn.setAttribute('role','button');
    btn.addEventListener('click', (e)=>{
      const pdfUrl = btn.datasetPdf || btn.getAttribute('data-pdf') || btn.href;
      if (!pdfUrl) {
        // se for download ou ação server-side, abre normalmente
        return;
      }
      e.preventDefault();
      navigator.clipboard?.writeText(pdfUrl).then(()=>{
        showMessage('Link do certificado copiado!', 'success');
      }).catch(()=>{
        // fallback: abrir em nova aba
        window.open(pdfUrl, '_blank');
      });
    });
  });

/* ---------- Modal PDF (abra com botao com data-pdf ou data-open-pdf) ---------- */
let modal = document.querySelector('.modal');
if (!modal) {
  modal = document.createElement('div');
  modal.className = 'modal';
  modal.innerHTML = `
    <div class="modal-card" role="dialog" aria-modal="true" aria-label="Pré-visualização do certificado">
      <div class="modal-header">
        <button class="modal-close" aria-label="Fechar pré-visualização">✕</button>
      </div>
      <div class="modal-body" tabindex="0"></div>
    </div>
  `;
  document.body.appendChild(modal);
}
const modalBody = modal.querySelector('.modal-body');
const modalClose = modal.querySelector('.modal-close');

function openModalWithPDF(url) {
  modal.classList.add('open');
  // insere iframe de forma segura
  modalBody.innerHTML = `<iframe src="${url}" title="Pré-visualização do certificado" loading="lazy"></iframe>`;
  // foco no close para acessibilidade
  setTimeout(()=> modalClose.focus(), 120);
  document.documentElement.style.overflow = 'hidden';
}
function closeModal() {
  modal.classList.remove('open');
  modalBody.innerHTML = '';
  document.documentElement.style.overflow = '';
}
modalClose.addEventListener('click', closeModal);
modal.addEventListener('click', (e)=> {
  if (e.target === modal) closeModal();
});
document.addEventListener('keydown', (e)=>{
  if (e.key === 'Escape' && modal.classList.contains('open')) closeModal();
});

  // liga botões que tenham data-open-pdf/data-pdf
  $$('[data-open-pdf],[data-pdf]').forEach(el=>{
    el.addEventListener('click', (ev)=>{
      const url = el.getAttribute('data-open-pdf') || el.getAttribute('data-pdf') || el.dataset.pdf;
      if (!url) return;
      ev.preventDefault();
      openModalWithPDF(url);
    });
  });

  /* ---------- Format helpers ---------- */
  window.formatDate = function(dateString){
    try {
      const d = new Date(dateString);
      return d.toLocaleDateString('pt-BR');
    } catch(e){ return dateString; }
  };

  /* ---------- Simple animation for number counters (se houver .counter) ---------- */
  $$('.counter').forEach(el => {
    const end = parseInt(el.textContent.trim().replace(/[^\d]/g,'')) || 0;
    el.textContent = '0';
    let current = 0;
    const step = Math.max(1, Math.floor(end / 60));
    const id = setInterval(()=>{
      current += step;
      if (current >= end) {
        el.textContent = end.toLocaleString('pt-BR');
        clearInterval(id);
      } else {
        el.textContent = current.toLocaleString('pt-BR');
      }
    }, 14);
  });

  /* ---------- Simple preview for image inputs (mantive e melhorei) ---------- */
  $$('input[type="file"][accept*="image"]').forEach(input=>{
    input.addEventListener('change', (e)=>{
      const file = e.target.files[0];
      if (!file) return;
      const reader = new FileReader();
      reader.onload = function(ev){
        let preview = input.closest('.image-field')?.querySelector('.image-preview');
        if (!preview) {
          preview = document.createElement('img');
          preview.className = 'image-preview';
          preview.style.cssText = 'max-width:140px;border-radius:8px;margin-top:8px;box-shadow:0 8px 22px rgba(10,20,30,0.06)';
          input.parentNode.insertBefore(preview, input.nextSibling);
        }
        preview.src = ev.target.result;
      };
      reader.readAsDataURL(file);
    });
  });

  /* ---------- Accessibility small fixes ---------- */
  // Add keyboard focus outlines when navigating with keyboard
  document.body.addEventListener('keydown', (e)=>{
    if (e.key === 'Tab') document.documentElement.classList.add('user-is-tabbing');
  }, {once:true});

  /* ---------- Fallback console friendly message ---------- */
  if (window.location.hash === '#preview-certificate') {
    showMessage('Visualização ativada (hash)', 'success', 2200);
  }

  /* ---------- Login Page Enhancements ---------- */
  function enhanceLoginPage() {
    const loginForm = $('.login-form');
    if (!loginForm) return;

    // Add floating label effect
    const inputs = $$('.login-form input[type="text"], .login-form input[type="password"]');
    inputs.forEach(input => {
        const label = $(`label[for="${input.id}"]`);
        
        if (label) {
            input.addEventListener('focus', () => {
                label.style.color = 'var(--primary, #667eea)';
                input.parentElement.classList.add('focused');
            });
            
            input.addEventListener('blur', () => {
                label.style.color = '#2c3e50';
                if (!input.value) input.parentElement.classList.remove('focused');
            });

            // Check initial state
            if (input.value) input.parentElement.classList.add('focused');
        }
    });

    // Password visibility toggle
    const passwordInput = $('#senha');
    if (passwordInput) {
        // Check if toggle already exists to avoid duplicates
        if ($('.password-toggle')) return;
        
        const toggleBtn = document.createElement('button');
        toggleBtn.type = 'button';
        toggleBtn.className = 'password-toggle';
        toggleBtn.setAttribute('aria-label', 'Mostrar/ocultar senha');
        toggleBtn.innerHTML = '👁';
        toggleBtn.style.cssText = `
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            cursor: pointer;
            font-size: 18px;
            opacity: 0.6;
            transition: opacity 0.3s;
            z-index: 2;
        `;
        
        toggleBtn.addEventListener('mouseenter', () => toggleBtn.style.opacity = '1');
        toggleBtn.addEventListener('mouseleave', () => toggleBtn.style.opacity = '0.6');
        
        toggleBtn.addEventListener('click', () => {
            const type = passwordInput.type === 'password' ? 'text' : 'password';
            passwordInput.type = type;
            toggleBtn.innerHTML = type === 'password' ? '👁' : '👁‍🗨';
            toggleBtn.setAttribute('aria-label', type === 'password' ? 'Mostrar senha' : 'Ocultar senha');
        });

        const passwordGroup = passwordInput.closest('.form-group');
        if (passwordGroup) {
            passwordGroup.style.position = 'relative';
            
            // Add some padding to prevent text overlap
            passwordInput.style.paddingRight = '45px';
            
            passwordGroup.appendChild(toggleBtn);
        }
    }

    // Form submission enhancement
    loginForm.addEventListener('submit', function(e) {
        const btn = this.querySelector('button[type="submit"]');
        if (btn && !btn.disabled) {
            const originalText = btn.innerHTML;
            btn.disabled = true;
            btn.innerHTML = 'Entrando... <span class="spinner"></span>';
            
            // Re-enable button if form submission fails (for demo purposes)
            setTimeout(() => {
                if (btn.disabled) {
                    btn.disabled = false;
                    btn.innerHTML = originalText;
                }
            }, 5000);
        }
    });

    // Input validation with visual feedback
    inputs.forEach(input => {
        input.addEventListener('input', () => {
            if (input.value.trim()) {
                input.style.borderColor = '#28a745';
            } else {
                input.style.borderColor = '#e9ecef';
            }
        });
    });

    // Add enter key submit
    loginForm.addEventListener('keypress', (e) => {
        if (e.key === 'Enter' && !e.target.matches('button')) {
            const submitBtn = loginForm.querySelector('button[type="submit"]');
            if (submitBtn && !submitBtn.disabled) {
                e.preventDefault();
                submitBtn.click();
            }
        }
    });
  }

  // Initialize login enhancements if on login page
  if ($('.login-form')) {
      enhanceLoginPage();
  }

  // fim DOMContentLoaded
});