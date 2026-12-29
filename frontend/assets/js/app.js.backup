import { apiFetch, ApiError } from './api.js';
import { API_BASE_URL, STORAGE_TOKEN_KEY, STORAGE_USER_KEY } from './config.js';

const $ = (selector, root = document) => root.querySelector(selector);
const $$ = (selector, root = document) => [...root.querySelectorAll(selector)];
const state = { user: readUser(), media: [], filter: 'all', search: '', authMode: 'login', editingId: null, busy: false };

function readUser() {
  try { return JSON.parse(localStorage.getItem(STORAGE_USER_KEY) || 'null'); } catch { return null; }
}
function saveSession(token, user) {
  localStorage.setItem(STORAGE_TOKEN_KEY, token);
  localStorage.setItem(STORAGE_USER_KEY, JSON.stringify(user));
  state.user = user;
  syncHeader();
}
function clearSession() {
  localStorage.removeItem(STORAGE_TOKEN_KEY);
  localStorage.removeItem(STORAGE_USER_KEY);
  state.user = null;
  syncHeader();
}
function syncHeader() {
  const loggedIn = Boolean(localStorage.getItem(STORAGE_TOKEN_KEY) && state.user);
  $('#loginOpen').classList.toggle('hidden', loggedIn);
  $('#registerOpen').classList.toggle('hidden', loggedIn);
  $('#logoutBtn').classList.toggle('hidden', !loggedIn);
  $('#userChip').classList.toggle('hidden', !loggedIn);
  $('#userChip').textContent = loggedIn ? `${state.user.name} · ${state.user.role}` : '';
  $$('.creator-nav').forEach(el => el.classList.toggle('hidden', !loggedIn || state.user.role !== 'creator'));
  $('#bannerJoin').textContent = loggedIn ? 'Explore stories ↗' : 'Become a creator ↗';
}
function toast(message, kind = 'success') {
  const el = document.createElement('div');
  el.className = `toast toast-${kind}`;
  el.textContent = message;
  $('#toastRegion').append(el);
  setTimeout(() => el.remove(), 4200);
}
function setBusy(button, busy, label) {
  button.disabled = busy;
  button.classList.toggle('is-loading', busy);
  if (busy) { button.dataset.originalText = button.innerHTML; button.textContent = label || 'Please wait…'; }
  else if (button.dataset.originalText) { button.innerHTML = button.dataset.originalText; delete button.dataset.originalText; }
}
function showModal(id) { $(`#${id}`).classList.remove('hidden'); document.body.classList.add('modal-open'); }
function closeModal(id) { $(`#${id}`).classList.add('hidden'); if (!$('.modal-backdrop:not(.hidden)')) document.body.classList.remove('modal-open'); }
function showAuth(mode = 'login', message = '') {
  state.authMode = mode;
  setAuthMode(mode);
  $('#authAlert').classList.toggle('hidden', !message);
  $('#authAlert').textContent = message;
  showModal('authModal');
}
function setAuthMode(mode) {
  state.authMode = mode;
  const register = mode === 'register';
  $('#authTitle').innerHTML = register ? 'Create your<br><span class="gradient-text">account.</span>' : 'Your next story<br>starts <span class="gradient-text">here.</span>';
  $('#authSubtitle').textContent = register ? 'Join a universe full of stories.' : 'Log in to continue exploring.';
  $('#nameField').classList.toggle('hidden', !register);
  $('#confirmField').classList.toggle('hidden', !register);
  $('#authPassword').autocomplete = register ? 'new-password' : 'current-password';
  $('#authSubmit').innerHTML = register ? 'Create account <span>→</span>' : 'Log in <span>→</span>';
  $$('.auth-tab').forEach(tab => tab.classList.toggle('active', tab.dataset.authTab === mode));
  clearFieldErrors($('#authForm'));
  $('#authAlert').classList.add('hidden');
  $('#authForm').reset();
}
function clearFieldErrors(form) {
  $$('.field', form).forEach(field => { field.classList.remove('has-error'); $('.field-error', field).textContent = ''; });
  $('#authAlert')?.classList.add('hidden');
  $('#mediaAlert')?.classList.add('hidden');
}
function showFieldErrors(form, errors = {}) {
  Object.entries(errors).forEach(([name, messages]) => {
    const input = form.elements.namedItem(name);
    if (!input) return;
    const field = input.closest('.field');
    if (!field) return;
    field.classList.add('has-error');
    const error = $('.field-error', field);
    if (error) error.textContent = Array.isArray(messages) ? messages[0] : String(messages);
  });
}
function mediaImage(item) {
  return item.file_url ? `<img src="${escapeAttr(item.file_url)}" alt="Cover ${escapeAttr(item.title)}" loading="lazy">` : `<div class="cover-art cover-${escapeAttr(item.type || 'anime')}"><span>${typeIcon(item.type)}</span><small>FLIPPLAY COLLECTION</small><b>${escapeHtml(item.title || 'Untitled')}</b></div>`;
}
function typeIcon(type) { return ({ anime: '✦', manga: '▤', novel: '✧', drama: '◈' })[type] || '✦'; }
function escapeHtml(value) { return String(value ?? '').replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' })[c]); }
function escapeAttr(value) { return escapeHtml(value); }
function visibleMedia() {
  return state.media.filter(item => (state.filter === 'all' || item.type === state.filter) && `${item.title} ${item.creator} ${item.genre}`.toLowerCase().includes(state.search.toLowerCase()));
}
function renderMedia() {
  const items = visibleMedia();
  $('#mediaGrid').innerHTML = items.map(item => `<article class="media-card"><div class="media-cover">${mediaImage(item)}<span class="type-label">${escapeHtml(item.type)}</span></div><div class="media-info"><div class="media-meta"><span>${escapeHtml(item.genre)}</span><span>${escapeHtml(item.release_year)}</span></div><h3>${escapeHtml(item.title)}</h3><p>by ${escapeHtml(item.creator)}</p></div></article>`).join('');
  $('#emptyState').classList.toggle('hidden', items.length !== 0);
  $('#mediaGrid').classList.toggle('hidden', items.length === 0);
  $('#statTitles').textContent = state.media.length.toString().padStart(2, '0');
  $('#mediaCount').textContent = `${state.media.length} ${state.media.length === 1 ? 'story' : 'stories'} in the collection`;
}
async function loadMedia() {
  $('#catalogStatus').textContent = 'Loading collection…';
  $('#catalogStatus').classList.remove('hidden');
  $('#mediaGrid').classList.add('is-loading-grid');
  try {
    const result = await apiFetch('/media');
    state.media = Array.isArray(result.data) ? result.data : [];
    $('#catalogStatus').textContent = state.media.length ? 'CURATED FOR YOUR NEXT ESCAPE' : 'THE COLLECTION IS WAITING FOR ITS FIRST STORY';
    renderMedia();
  } catch (error) {
    $('#catalogStatus').textContent = error.message;
    $('#mediaGrid').innerHTML = '';
    $('#emptyState').classList.remove('hidden');
    $('.empty-state h3').textContent = 'Collection unavailable';
    $('.empty-state p').textContent = 'Pastikan server Laravel aktif, lalu coba muat ulang halaman.';
  } finally { $('#mediaGrid').classList.remove('is-loading-grid'); }
}
function renderStudio() {
  const items = state.media;
  $('#studioCount').textContent = items.length;
  $('#studioList').innerHTML = items.length ? items.map(item => `<div class="studio-row"><div class="studio-thumb">${item.file_url ? `<img src="${escapeAttr(item.file_url)}" alt="">` : typeIcon(item.type)}</div><div class="studio-title"><b>${escapeHtml(item.title)}</b><small>${escapeHtml(item.creator)} · ${escapeHtml(item.genre)} · ${escapeHtml(item.release_year)}</small></div><span class="studio-type">${escapeHtml(item.type)}</span><div class="studio-actions"><button class="icon-btn edit-btn" data-edit="${item.id}" aria-label="Edit ${escapeAttr(item.title)}">✎</button><button class="icon-btn delete-btn" data-delete="${item.id}" aria-label="Hapus ${escapeAttr(item.title)}">⌫</button></div></div>`).join('') : '<div class="studio-empty"><span>✧</span><b>Your studio is a blank canvas.</b><small>Publish your first story to get started.</small></div>';
}
function route() {
  const creatorRequested = location.hash === '#creator';
  const creatorAllowed = Boolean(state.user && state.user.role === 'creator' && localStorage.getItem(STORAGE_TOKEN_KEY));
  $('#creatorView').classList.toggle('hidden', !creatorRequested || !creatorAllowed);
  $('footer').classList.toggle('hidden', creatorRequested && creatorAllowed);
  $('.catalog-section').classList.toggle('hidden', creatorRequested && creatorAllowed);
  $('.hero').classList.toggle('hidden', creatorRequested && creatorAllowed);
  $('.stats-strip').classList.toggle('hidden', creatorRequested && creatorAllowed);
  $('.creator-banner').classList.toggle('hidden', creatorRequested && creatorAllowed);
  if (creatorRequested && !creatorAllowed) {
    history.replaceState(null, '', '#home');
    if (state.user && state.user.role !== 'creator') showAuth('login', 'Creator Studio hanya dapat diakses oleh akun creator.');
    else showAuth('login', 'Silakan login sebagai creator untuk membuka Creator Studio.');
  }
  if (creatorAllowed) renderStudio();
  window.scrollTo({ top: 0, behavior: 'smooth' });
}
async function handleAuth(event) {
  event.preventDefault();
  const form = event.currentTarget;
  clearFieldErrors(form);
  const register = state.authMode === 'register';
  const button = $('#authSubmit');
  const data = Object.fromEntries(new FormData(form).entries());
  if (register && data.password !== data.password_confirmation) {
    showFieldErrors(form, { password_confirmation: ['Konfirmasi password tidak cocok.'] }); return;
  }
  setBusy(button, true, register ? 'Creating account…' : 'Signing in…');
  try {
    if (register) {
      await apiFetch('/auth/register', { method: 'POST', body: JSON.stringify({ name: data.name, email: data.email, password: data.password, password_confirmation: data.password_confirmation }) });
      toast('Account created. Please log in.');
      setAuthMode('login');
      $('#authEmail').value = data.email;
      $('#authAlert').textContent = 'Registrasi berhasil. Silakan login dengan akun baru.';
      $('#authAlert').classList.remove('hidden');
      return;
    }
    const result = await apiFetch('/auth/login', { method: 'POST', body: JSON.stringify({ email: data.email, password: data.password }) });
    saveSession(result.access_token, result.user);
    closeModal('authModal');
    toast(`Welcome back, ${result.user.name}!`);
    await loadMedia();
    if (result.user.role === 'creator') { location.hash = '#creator'; }
    else { location.hash = '#home'; }
  } catch (error) {
    if (error.status === 422) showFieldErrors(form, error.errors);
    else { $('#authAlert').textContent = error.message; $('#authAlert').classList.remove('hidden'); }
  } finally { setBusy(button, false); }
}
function openMediaForm(item = null) {
  state.editingId = item?.id ?? null;
  $('#mediaForm').reset(); clearFieldErrors($('#mediaForm'));
  $('#mediaModalTitle').innerHTML = item ? 'Edit your <span class="gradient-text">story.</span>' : 'Add a new <span class="gradient-text">story.</span>';
  $('#mediaSubmit').innerHTML = item ? 'Save changes <span>↗</span>' : 'Publish story <span>↗</span>';
  if (item) {
    for (const key of ['title', 'creator', 'genre', 'release_year', 'type']) $('#mediaForm').elements.namedItem(key).value = item[key] ?? '';
  }
  $('#uploadTitle').textContent = 'Drop your cover here or browse';
  $('#uploadHint').textContent = item?.file_url ? 'Uploading a new file will replace the current cover.' : 'Recommended: portrait artwork';
  showModal('mediaModal');
}
async function submitMedia(event) {
  event.preventDefault();
  const form = event.currentTarget; clearFieldErrors(form);
  const button = $('#mediaSubmit');
  const data = new FormData(form);
  if (!data.get('file_path')?.size) data.delete('file_path');
  const id = state.editingId;
  setBusy(button, true, id ? 'Saving changes…' : 'Publishing…');
  try {
    await apiFetch(id ? `/creator-studio/media/${id}` : '/creator-studio/media', {
      method: id ? 'POST' : 'POST',
      body: id ? withMethodOverride(data) : data,
    });
    closeModal('mediaModal');
    toast(id ? 'Story updated successfully.' : 'Your story is now live!');
    await loadMedia(); renderStudio();
  } catch (error) {
    if (error.status === 422) showFieldErrors(form, error.errors);
    else if (error.status === 401) handleExpiredSession();
    else if (error.status === 403) toast('Akses ditolak. Hanya creator yang dapat mengelola konten.', 'error');
    else { $('#mediaAlert').textContent = error.message; $('#mediaAlert').classList.remove('hidden'); }
  } finally { setBusy(button, false); }
}
function withMethodOverride(formData) { formData.set('_method', 'PUT'); return formData; }
async function deleteMedia(id) {
  const item = state.media.find(entry => entry.id === id);
  if (!item || !confirm(`Hapus “${item.title}” dari koleksi? Tindakan ini tidak dapat dibatalkan.`)) return;
  try {
    await apiFetch(`/creator-studio/media/${id}`, { method: 'DELETE' });
    toast('Story deleted.'); await loadMedia(); renderStudio();
  } catch (error) {
    if (error.status === 401) handleExpiredSession();
    else toast(error.message, 'error');
  }
}
function handleExpiredSession() {
  clearSession();
  location.hash = '#home';
  showAuth('login', 'Sesi berakhir atau token tidak valid. Silakan login kembali.');
}
async function logout() {
  const token = localStorage.getItem(STORAGE_TOKEN_KEY);
  try { if (token) await apiFetch('/auth/logout', { method: 'POST' }); }
  catch (error) { if (error.status !== 401) toast(error.message, 'error'); }
  clearSession(); location.hash = '#home'; toast('You have been logged out.');
}

$('#authForm').addEventListener('submit', handleAuth);
$('#mediaForm').addEventListener('submit', submitMedia);
$('#loginOpen').addEventListener('click', () => showAuth('login'));
$('#registerOpen').addEventListener('click', () => showAuth('register'));
$('#heroJoin').addEventListener('click', () => showAuth('register'));
$('#bannerJoin').addEventListener('click', () => state.user ? (location.hash = '#catalog') : showAuth('register'));
$('#logoutBtn').addEventListener('click', logout);
$('#addMediaBtn').addEventListener('click', () => openMediaForm());
$$('[data-auth-tab]').forEach(tab => tab.addEventListener('click', () => setAuthMode(tab.dataset.authTab)));
$$('[data-close]').forEach(button => button.addEventListener('click', () => closeModal(button.dataset.close)));
$$('.modal-backdrop').forEach(backdrop => backdrop.addEventListener('click', event => { if (event.target === backdrop) closeModal(backdrop.id); }));
$('#filterRow').addEventListener('click', event => { const button = event.target.closest('[data-filter]'); if (!button) return; state.filter = button.dataset.filter; $$('.filter-pill').forEach(el => el.classList.toggle('active', el === button)); renderMedia(); });
$('#searchInput').addEventListener('input', event => { state.search = event.target.value; renderMedia(); });
$('#resetFilters').addEventListener('click', () => { state.filter = 'all'; state.search = ''; $('#searchInput').value = ''; $$('.filter-pill').forEach(el => el.classList.toggle('active', el.dataset.filter === 'all')); renderMedia(); });
$('#studioList').addEventListener('click', event => { const edit = event.target.closest('[data-edit]'); const del = event.target.closest('[data-delete]'); if (edit) openMediaForm(state.media.find(item => item.id === Number(edit.dataset.edit))); if (del) deleteMedia(Number(del.dataset.delete)); });
$('#mediaFile').addEventListener('change', event => { const file = event.target.files[0]; $('#uploadTitle').textContent = file ? file.name : 'Drop your cover here or browse'; $('#uploadHint').textContent = file ? `${(file.size / 1024 / 1024).toFixed(2)} MB selected` : 'Recommended: portrait artwork'; });
$('#mobileMenu').addEventListener('click', () => $('.main-nav').classList.toggle('mobile-open'));
window.addEventListener('hashchange', route);
window.addEventListener('keydown', event => { if (event.key === 'Escape') $$('.modal-backdrop:not(.hidden)').forEach(modal => closeModal(modal.id)); });

syncHeader();
loadMedia();
route();

// Validasi sesi saat aplikasi dibuka/di-refresh, termasuk token yang sudah kedaluwarsa.
async function restoreSession() {
  const token = localStorage.getItem(STORAGE_TOKEN_KEY);
  if (!token) return;
  try {
    const result = await apiFetch('/auth/me');
    state.user = result.user;
    localStorage.setItem(STORAGE_USER_KEY, JSON.stringify(result.user));
    syncHeader();
    route();
  } catch (error) {
    if (error.status === 401) {
      clearSession();
      if (location.hash === '#creator') location.hash = '#home';
      showAuth('login', 'Sesi berakhir atau token tidak valid. Silakan login kembali.');
    } else {
      toast(error.message, 'error');
    }
  }
}
restoreSession();

// Make the configured endpoint visible in devtools for straightforward troubleshooting.
console.info(`FlipPlay API: ${API_BASE_URL}`);
