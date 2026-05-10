// ============================================================
// admin/assets/js/admin.js
// ============================================================

'use strict';

// ── Mobile sidebar ──────────────────────────────────────────
(function () {
  const toggle  = document.getElementById('mobileMenuToggle');
  const sidebar = document.getElementById('sidebar');
  const overlay = document.getElementById('sidebarOverlay');
  if (!toggle || !sidebar) return;

  function closeSidebar() {
    sidebar.classList.remove('open');
    overlay.classList.remove('active');
    document.body.style.overflow = '';
  }
  function openSidebar() {
    sidebar.classList.add('open');
    overlay.classList.add('active');
    document.body.style.overflow = 'hidden';
  }

  toggle.addEventListener('click', () =>
    sidebar.classList.contains('open') ? closeSidebar() : openSidebar()
  );
  overlay.addEventListener('click', closeSidebar);
  document.querySelectorAll('.sidebar-link').forEach(l =>
    l.addEventListener('click', () => window.innerWidth <= 768 && closeSidebar())
  );
  window.addEventListener('resize', () =>
    window.innerWidth > 768 && sidebar.classList.contains('open') && closeSidebar()
  );
})();

// ── Generic modal helpers ────────────────────────────────────
function openModal(id) { document.getElementById(id)?.classList.add('active'); }
function closeModal(id) { document.getElementById(id)?.classList.remove('active'); }

window.addEventListener('click', e => {
  if (e.target.classList.contains('modal')) e.target.classList.remove('active');
});

// ── Pre-fill modal helpers ───────────────────────────────────
function openEditAchievementModal(ach) {
  document.getElementById('edit_ach_id').value          = ach.id;
  document.getElementById('edit_ach_title').value       = ach.title || '';
  document.getElementById('edit_ach_tournament').value  = ach.tournament || '';
  document.getElementById('edit_ach_placement').value   = ach.placement || '';
  document.getElementById('edit_ach_date').value        = ach.date || '';
  document.getElementById('edit_ach_description').value = ach.description || '';
  openModal('editAchievementModal');
}

function openEditTournamentModal(t) {
  document.getElementById('edit_tournament_id').value        = t.id;
  document.getElementById('edit_tournament_title').value     = t.title || '';
  document.getElementById('edit_tournament_date').value      = t.date || '';
  document.getElementById('edit_tournament_video_url').value = '';
  openModal('editTournamentModal');
}

function openEditNewsModal(n) {
  document.getElementById('edit_news_id').value       = n.id;
  document.getElementById('edit_news_title').value    = n.title || '';
  document.getElementById('edit_news_category').value = n.category || 'UPDATE';
  document.getElementById('edit_news_date').value     = n.date || '';
  document.getElementById('edit_news_content').value  = n.content || '';
  openModal('editNewsModal');
}

function openEditSponsorModal(s) {
  document.getElementById('edit_sponsor_id').value   = s.id;
  document.getElementById('edit_sponsor_name').value = s.name || '';
  document.getElementById('edit_sponsor_url').value  = s.url || '';
  openModal('editSponsorModal');
}

function openResetPasswordModal(username) {
  document.getElementById('reset_username').value = username;
  openModal('resetPasswordModal');
}

// ── Add player modal ─────────────────────────────────────────
const addPlayerBtn = document.getElementById('openAddPlayerModalBtn');
if (addPlayerBtn) addPlayerBtn.addEventListener('click', () => openModal('addPlayerModal'));

// ── Roster table (AJAX-driven) ───────────────────────────────
(function () {
  const tbody    = document.getElementById('rosterSortable');
  const pagCont  = document.getElementById('paginationContainer');
  if (!tbody) return;

  const ITEMS_PER_PAGE = 10;
  let allPlayers  = [];
  let filtered    = [];
  let currentPage = 1;
  let currentFilter = 'all';
  let searchQuery   = '';
  let dragSrcEl     = null;

  // Fetch
  fetch('index.php?ajax=get_roster')
    .then(r => r.json())
    .then(data => { allPlayers = data; applyFilterAndSearch(); });

  // Filter buttons
  document.querySelectorAll('.filter-btn').forEach(btn => {
    btn.addEventListener('click', function () {
      document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
      this.classList.add('active');
      currentFilter = this.dataset.filter;
      currentPage   = 1;
      applyFilterAndSearch();
    });
  });

  // Search
  const searchInput = document.getElementById('searchInput');
  const clearBtn    = document.getElementById('clearSearchBtn');
  if (searchInput) {
    searchInput.addEventListener('input', function () {
      searchQuery = this.value.trim().toLowerCase();
      clearBtn && (clearBtn.style.display = searchQuery ? '' : 'none');
      currentPage = 1;
      applyFilterAndSearch();
    });
  }
  if (clearBtn) {
    clearBtn.addEventListener('click', () => {
      searchInput.value = '';
      searchQuery = '';
      clearBtn.style.display = 'none';
      currentPage = 1;
      applyFilterAndSearch();
    });
  }

  // Select all (visible)
  const selectAllCb  = document.getElementById('selectAllCheckbox');
  const selectAllBtn = document.getElementById('selectAllBtn');
  if (selectAllCb) selectAllCb.addEventListener('change', () => toggleAll(selectAllCb.checked));
  if (selectAllBtn) selectAllBtn.addEventListener('click', () => toggleAll(true));

  function toggleAll(state) {
    tbody.querySelectorAll('.row-checkbox').forEach(cb => cb.checked = state);
    if (selectAllCb) selectAllCb.checked = state;
  }

  // Save order
  const saveOrderBtn = document.getElementById('saveOrderBtn');
  if (saveOrderBtn) {
    saveOrderBtn.addEventListener('click', () => {
      const ids = [...tbody.querySelectorAll('tr[data-id]')].map(r => r.dataset.id);
      // Merge filtered order back into allPlayers
      const orderedAll = [...allPlayers].sort((a, b) => {
        const ai = ids.indexOf(a.id), bi = ids.indexOf(b.id);
        if (ai === -1 && bi === -1) return 0;
        if (ai === -1) return 1;
        if (bi === -1) return -1;
        return ai - bi;
      });
      fetch('index.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'update_order=1&roster_order_json=' + encodeURIComponent(JSON.stringify(orderedAll.map(p => p.id)))
      }).then(r => r.text()).then(() => showNotification('Order saved!', 'success'));
    });
  }

  // Mass delete
  const deleteSelectedBtn = document.getElementById('deleteSelectedBtn');
  if (deleteSelectedBtn) {
    deleteSelectedBtn.addEventListener('click', () => {
      const checked = [...tbody.querySelectorAll('.row-checkbox:checked')].map(cb => cb.dataset.id);
      if (!checked.length) return alert('Pilih player terlebih dahulu.');
      if (!confirm(`Hapus ${checked.length} player?`)) return;
      fetch('index.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'mass_delete=1&delete_ids_json=' + encodeURIComponent(JSON.stringify(checked))
      }).then(() => location.reload());
    });
  }

  function applyFilterAndSearch() {
    const STAFF_JOBS = ['analyst','coach','manager'];
    filtered = allPlayers.filter(p => {
      const matchFilter =
        currentFilter === 'all' ||
        (currentFilter === 'staff' && STAFF_JOBS.includes(p.jobRaw ?? p.job)) ||
        (currentFilter !== 'staff' && p.division === currentFilter);
      const matchSearch = !searchQuery ||
        p.ign.includes(searchQuery) ||
        (p.realname || '').includes(searchQuery);
      return matchFilter && matchSearch;
    });

    const count = document.getElementById('rosterCount');
    if (count) count.textContent = `(${filtered.length} players)`;
    renderPage(currentPage);
    renderPagination();
  }

  function renderPage(page) {
    currentPage = Math.max(1, Math.min(page, Math.ceil(filtered.length / ITEMS_PER_PAGE) || 1));
    const start = (currentPage - 1) * ITEMS_PER_PAGE;
    const slice = filtered.slice(start, start + ITEMS_PER_PAGE);
    tbody.innerHTML = slice.map(p => rowHtml(p)).join('');
    attachDragEvents();
  }

  function rowHtml(p) {
    const photo = p.photo
      ? `<img src="../${p.photo}" class="thumb" alt="${p.ignDisplay}">`
      : `<div style="width:48px;height:48px;background:var(--dark3);border:1px solid var(--border);border-radius:8px;display:flex;align-items:center;justify-content:center;font-family:var(--mono);font-size:18px;color:var(--w30)">${p.ignDisplay.charAt(0)}</div>`;

    const ach = (p.fullData?.achievements || [])
      .map(a => `${a.title}|${a.year}`).join('\n');

    const fullDataStr = encodeURIComponent(JSON.stringify(p.fullData));

    return `<tr class="sortable-row" data-id="${p.id}" data-filter="${p.division}" data-job="${p.jobRaw ?? p.job}">
      <td style="text-align:center"><input type="checkbox" class="row-checkbox" data-id="${p.id}" style="width:16px;height:16px;cursor:pointer;margin:0"></td>
      <td><span class="drag-handle" title="Drag to reorder">⋮⋮</span></td>
      <td>${photo}</td>
      <td>
        <div style="font-weight:700">${esc(p.ignDisplay)}</div>
        ${p.realnameDisplay ? `<div style="font-size:11px;color:var(--w50)">${esc(p.realnameDisplay)}</div>` : ''}
      </td>
      <td><span class="badge" style="background:var(--w10);border-color:var(--border)">${esc(p.jobDisplay)}</span></td>
      <td><span style="font-family:var(--mono);font-size:11px">${esc(p.divisionDisplay)}</span></td>
      <td style="font-family:var(--mono);font-size:12px">${esc(p.country)}</td>
      <td class="actions">
        <button type="button" class="btn-edit" onclick="openEditPlayerModal('${p.id}', decodeURIComponent('${fullDataStr}'), '${encodeURIComponent(ach)}')">Edit</button>
        <a href="index.php?page=roster&del_player=${p.id}" class="btn-danger" onclick="return confirm('Hapus ${esc(p.ignDisplay)}?')">Delete</a>
      </td>
    </tr>`;
  }

  function esc(s) {
    return String(s ?? '').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
  }

  function renderPagination() {
    if (!pagCont) return;
    const total = Math.ceil(filtered.length / ITEMS_PER_PAGE);
    if (total <= 1) { pagCont.innerHTML = ''; return; }
    let html = '';
    for (let i = 1; i <= total; i++)
      html += `<a href="#" class="${i === currentPage ? 'active' : ''}" data-page="${i}">${i}</a>`;
    pagCont.innerHTML = html;
    pagCont.querySelectorAll('a').forEach(a =>
      a.addEventListener('click', e => { e.preventDefault(); renderPage(+a.dataset.page); renderPagination(); })
    );
  }

  // ── Drag and drop ──
  function attachDragEvents() {
    tbody.querySelectorAll('.sortable-row').forEach(row => {
      row.setAttribute('draggable', true);
      row.addEventListener('dragstart', function (e) {
        dragSrcEl = this;
        this.classList.add('dragging');
        e.dataTransfer.effectAllowed = 'move';
      });
      row.addEventListener('dragover', function (e) {
        e.preventDefault();
        e.dataTransfer.dropEffect = 'move';
        if (dragSrcEl && dragSrcEl !== this) {
          const rect = this.getBoundingClientRect();
          const next = (e.clientY - rect.top) > rect.height / 2;
          tbody.insertBefore(dragSrcEl, next ? this.nextSibling : this);
        }
      });
      row.addEventListener('dragend', function () {
        this.classList.remove('dragging');
        dragSrcEl = null;
      });
    });
  }
})();

// ── Open edit player modal ───────────────────────────────────
function openEditPlayerModal(id, fullDataStr, achStr) {
  try {
    const p   = JSON.parse(fullDataStr);
    const ach = decodeURIComponent(achStr);
    document.getElementById('edit_id').value           = id;
    document.getElementById('edit_ign').value          = p.ign || '';
    document.getElementById('edit_realname').value     = p.real_name || '';
    document.getElementById('edit_job').value          = p.job || 'player';
    document.getElementById('edit_division').value     = p.division || 'warfare';
    document.getElementById('edit_country').value      = p.country || '';
    document.getElementById('edit_bio').value          = p.bio || '';
    document.getElementById('edit_instagram').value    = p.social_instagram || '';
    document.getElementById('edit_twitter').value      = p.social_twitter || '';
    document.getElementById('edit_tiktok').value       = p.social_tiktok || '';
    document.getElementById('edit_twitch').value       = p.social_twitch || '';
    document.getElementById('edit_achievements').value = ach;
    openModal('editModal');
  } catch (err) { console.error('openEditPlayerModal error:', err); }
}

// ── Toast notification ────────────────────────────────────────
function showNotification(msg, type = 'success') {
  const n = document.createElement('div');
  n.className = `notification ${type}`;
  n.textContent = msg;
  document.body.appendChild(n);
  setTimeout(() => n.remove(), 3000);
}
