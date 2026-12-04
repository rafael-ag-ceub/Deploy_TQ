/* SGCP — comportamentos de interface (sem dependências) */
(function () {
  'use strict';
  var $ = function (s, r) { return (r || document).querySelector(s); };
  var $$ = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };

  /* ---- menu lateral no celular ---- */
  document.addEventListener('click', function (e) {
    if (e.target.closest('[data-open-menu]')) document.body.classList.add('menu-open');
    if (e.target.closest('[data-close-menu]')) document.body.classList.remove('menu-open');
    var f = e.target.closest('[data-close-flash]');
    if (f) f.parentNode.remove();
    if (e.target.closest('[data-print]')) window.print();
    var pop = $('details.pop[open]');
    if (pop && !e.target.closest('details.pop')) pop.removeAttribute('open');
  });
  setTimeout(function () { $$('.flash-success, .flash-info').forEach(function (f) { f.style.transition = 'opacity .5s'; f.style.opacity = 0; setTimeout(function () { f.remove(); }, 600); }); }, 6000);

  /* ---- confirmações de exclusão ---- */
  $$('form[data-confirm]').forEach(function (f) {
    f.addEventListener('submit', function (e) { if (!confirm(f.getAttribute('data-confirm'))) e.preventDefault(); });
  });
  $$('[data-confirm-btn]').forEach(function (b) {
    b.addEventListener('click', function (e) { if (!confirm(b.getAttribute('data-confirm-btn'))) e.preventDefault(); });
  });

  /* ---- selects que enviam o formulário ---- */
  $$('select[data-autosubmit]').forEach(function (s) { s.addEventListener('change', function () { s.form.submit(); }); });

  /* ---- linhas dinâmicas (localidades) ---- */
  document.addEventListener('click', function (e) {
    var add = e.target.closest('[data-add-row]');
    if (add) {
      var tpl = $(add.getAttribute('data-template')), box = $(add.getAttribute('data-add-row'));
      if (tpl && box) box.appendChild(tpl.content.cloneNode(true));
    }
    var rm = e.target.closest('[data-remove-row]');
    if (rm) { var row = rm.closest('.row-item'); if (row.parentNode.querySelectorAll('.row-item').length > 1) row.remove(); else $$('input', row).forEach(function (i) { i.value = ''; }); }
  });

  /* ---- máscaras (apenas formatação, sem validar) ---- */
  var masks = {
    cpf: function (v) { v = v.replace(/\D/g, '').slice(0, 11); return v.replace(/(\d{3})(\d)/, '$1.$2').replace(/(\d{3})(\d)/, '$1.$2').replace(/(\d{3})(\d{1,2})$/, '$1-$2'); },
    cep: function (v) { v = v.replace(/\D/g, '').slice(0, 8); return v.replace(/(\d{5})(\d)/, '$1-$2'); },
    tel: function (v) { v = v.replace(/\D/g, '').slice(0, 11); return v.length > 10 ? v.replace(/(\d{2})(\d{5})(\d)/, '($1) $2-$3') : v.replace(/(\d{2})(\d{4})(\d)/, '($1) $2-$3'); }
  };
  $$('input[data-mask]').forEach(function (i) {
    i.addEventListener('input', function () { i.value = masks[i.getAttribute('data-mask')](i.value); });
  });

  /* ---- candidato: filtra localidades pelo cargo e mostra campo de deficiência ---- */
  var selCargo = $('#sel-cargo'), selLoc = $('#sel-loc');
  if (selCargo && selLoc) {
    var filtrar = function () {
      $$('option[data-cargo]', selLoc).forEach(function (o) {
        var ok = !selCargo.value || o.getAttribute('data-cargo') === selCargo.value;
        o.hidden = !ok; o.disabled = !ok;
      });
      var cur = selLoc.options[selLoc.selectedIndex];
      if (cur && cur.disabled) selLoc.value = '';
    };
    selCargo.addEventListener('change', filtrar); filtrar();
  }
  var pcd = $('#chk-pcd'), boxDef = $('#box-def');
  if (pcd && boxDef) pcd.addEventListener('change', function () { boxDef.hidden = !pcd.checked; });

  /* ---- prova: prática não tem questões; só objetiva tem pontos por questão ---- */
  var tipo = $('#tipo-prova');
  if (tipo) {
    var ajustar = function () {
      var t = tipo.value;
      $$('[data-q]').forEach(function (l) { l.hidden = (t === 'pratica'); });
      $$('[data-pq]').forEach(function (l) { l.hidden = (t !== 'objetiva'); });
      var d = $('#dica-pratica'); if (d) d.hidden = (t !== 'pratica');
    };
    tipo.addEventListener('change', ajustar); ajustar();
  }

  /* ---- lista ordenável por arrastar (critérios de desempate) ---- */
  var sortable = $('#sortable');
  if (sortable) {
    var arrastando = null;
    $$('li[draggable]', sortable).forEach(function (li) {
      li.addEventListener('dragstart', function () { arrastando = li; li.classList.add('dragging'); });
      li.addEventListener('dragend', function () { li.classList.remove('dragging'); arrastando = null; });
      li.addEventListener('dragover', function (e) {
        e.preventDefault();
        if (!arrastando || arrastando === li) return;
        var r = li.getBoundingClientRect();
        sortable.insertBefore(arrastando, (e.clientY - r.top) > r.height / 2 ? li.nextSibling : li);
      });
    });
    var fixo = $('li.fixed', sortable); if (fixo) sortable.appendChild(fixo);
  }

  /* ---- cartão-resposta (OMR): bolhas A-E + colar sequência ---- */
  $$('.omr').forEach(function (box) {
    var name = box.getAttribute('data-name'), ini = parseInt(box.getAttribute('data-ini'), 10) || 1,
        n = parseInt(box.getAttribute('data-n'), 10) || 0, val = (box.getAttribute('data-value') || '').toUpperCase();
    var letras = ['A', 'B', 'C', 'D', 'E'], estado = [];
    for (var i = 0; i < n; i++) estado.push(letras.indexOf(val[i]) >= 0 ? val[i] : '-');
    var hidden = document.createElement('input'); hidden.type = 'hidden'; hidden.name = name; box.appendChild(hidden);
    var tools = document.createElement('div'); tools.className = 'omr-tools';
    var paste = document.createElement('input'); paste.className = 'omr-paste'; paste.placeholder = 'Colar sequência (ex.: ABCDEABCDE…)'; paste.setAttribute('autocomplete', 'off');
    var limpar = document.createElement('button'); limpar.type = 'button'; limpar.className = 'btn btn-sm btn-ghost'; limpar.textContent = 'Limpar';
    tools.appendChild(paste); tools.appendChild(limpar); box.appendChild(tools);
    var grid = document.createElement('div'); grid.className = 'omr-grid'; box.appendChild(grid);
    var botoes = [];
    for (var q = 0; q < n; q++) {
      var row = document.createElement('div'); row.className = 'omr-row';
      var num = document.createElement('span'); num.className = 'omr-q'; num.textContent = ini + q; row.appendChild(num);
      botoes[q] = [];
      letras.forEach(function (L) {
        var b = document.createElement('button'); b.type = 'button'; b.className = 'omr-b'; b.textContent = L; b.setAttribute('data-q', q); b.setAttribute('data-l', L);
        row.appendChild(b); botoes[q].push(b);
      });
      grid.appendChild(row);
    }
    function pintar() {
      estado.forEach(function (l, i) { botoes[i].forEach(function (b) { b.classList.toggle('on', b.getAttribute('data-l') === l); }); });
      hidden.value = estado.join('');
    }
    grid.addEventListener('click', function (e) {
      var b = e.target.closest('.omr-b'); if (!b) return;
      var i = +b.getAttribute('data-q'), l = b.getAttribute('data-l');
      estado[i] = estado[i] === l ? '-' : l; pintar();
    });
    paste.addEventListener('input', function () {
      var s = paste.value.toUpperCase().replace(/[^A-E\-]/g, '');
      for (var i = 0; i < n; i++) estado[i] = s[i] || '-';
      pintar();
    });
    limpar.addEventListener('click', function () { estado = estado.map(function () { return '-'; }); paste.value = ''; pintar(); });
    pintar();
  });

  /* ---- aplicação: ausente esconde o cartão-resposta ---- */
  var formAp = $('#form-aplic');
  if (formAp) {
    var bloco = $('#bloco-respostas');
    var alt = function () { var r = $('input[name=situacao]:checked', formAp); if (bloco) bloco.hidden = r && r.value === 'ausente'; };
    $$('input[name=situacao]', formAp).forEach(function (r) { r.addEventListener('change', alt); }); alt();
  }

  /* ---- recurso: mostra a nova alternativa quando houver mudança de gabarito ---- */
  $$('[data-julgar]').forEach(function (s) {
    var nova = s.form.querySelector('[data-nova]');
    var f = function () { nova.hidden = s.value !== 'alterar'; };
    s.addEventListener('change', f); f();
  });

  /* ---- casos de teste: salva o status sem recarregar ---- */
  $$('tr[data-id]').forEach(function (tr) {
    var sel = $('.ct-status', tr), obs = $('.ct-obs', tr);
    var enviar = function () {
      sel.className = 'ct-status st-' + sel.value;
      var fd = new FormData(); fd.append('id', tr.getAttribute('data-id')); fd.append('status', sel.value); fd.append('obs', obs.value);
      fetch(window.location.pathname.replace(/[^\/]*$/, '') + 'index.php?r=teste/status', { method: 'POST', body: fd, credentials: 'same-origin' }).then(function (r) { return r.json(); }).then(function (j) {
        if (!j.ok) return;
        ['total', 'passou', 'falhou', 'pendente'].forEach(function (k) { var el = document.getElementById('n-' + k); if (el) el.textContent = j.resumo[k]; });
        var bar = $('#stack-bar'); if (bar) { var t = Math.max(1, j.resumo.total); bar.children[0].style.width = j.resumo.passou / t * 100 + '%'; bar.children[1].style.width = j.resumo.falhou / t * 100 + '%'; }
      });
    };
    sel.addEventListener('change', enviar); obs.addEventListener('change', enviar);
  });

  /* ---- números do painel animados ---- */
  var reduzir = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  $$('[data-count]').forEach(function (el) {
    var alvo = parseInt(el.getAttribute('data-count'), 10) || 0;
    if (reduzir || alvo < 2) return;                       // o HTML já traz o número final
    var passo = Math.max(1, Math.ceil(alvo / 30)), atual = 0; el.textContent = 0;
    var t = setInterval(function () { atual = Math.min(alvo, atual + passo); el.textContent = atual; if (atual >= alvo) clearInterval(t); }, 24);
  });
})();
