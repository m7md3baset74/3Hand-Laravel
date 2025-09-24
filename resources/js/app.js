import './bootstrap';


document.addEventListener('DOMContentLoaded', () => {
  // Theme toggle
  const themeToggle = document.getElementById('theme-toggle');
  if (localStorage.getItem('theme') === 'dark') document.documentElement.classList.add('dark');
  themeToggle?.addEventListener('click', () => {
    document.documentElement.classList.toggle('dark');
    localStorage.setItem('theme', document.documentElement.classList.contains('dark') ? 'dark' : 'light');
  });

  // Lang toggle (simple: EN <-> AR + dir)
  const langToggle = document.getElementById('lang-toggle');
  const applyLang = (lang) => {
    if (lang === 'ar') {
      document.documentElement.dir = 'rtl';
      langToggle.textContent = 'AR';
      localStorage.setItem('lang', 'ar');
    } else {
      document.documentElement.dir = 'ltr';
      langToggle.textContent = 'EN';
      localStorage.setItem('lang', 'en');
    }
  };
  applyLang(localStorage.getItem('lang') || 'en');
  langToggle?.addEventListener('click', () => applyLang(localStorage.getItem('lang') === 'ar' ? 'en' : 'ar'));

  // Mobile menu
  document.getElementById('mobile-menu-btn')?.addEventListener('click', () => {
    document.getElementById('mobile-menu')?.classList.toggle('hidden');
  });

  // Keyboard shortcuts: Alt+H -> Home, Alt+U -> Users
  document.addEventListener('keydown', (e) => {
    if (e.altKey && e.key.toLowerCase() === 'h') window.location.href = '/';
    if (e.altKey && e.key.toLowerCase() === 'u') window.location.href = '/users';
  });

  // Users table interactions
  const usersTable = document.getElementById('users-table');
  const tbody = usersTable.querySelector('tbody');
  const addBtn = document.getElementById('add-user-btn');
  const modal = document.getElementById('modal');
  const modalTitle = document.getElementById('modal-title');
  const userForm = document.getElementById('user-form');
  const userName = document.getElementById('user-name');
  const userEmail = document.getElementById('user-email');
  const editingId = document.getElementById('editing-id');
  const cancelBtn = document.getElementById('modal-cancel');
  const bulkDeleteBtn = document.getElementById('bulk-delete-btn');
  const selectAll = document.getElementById('select-all');

  // helpers
  const openModal = (title) => {
    modalTitle.textContent = title;
    modal.classList.remove('hidden');
    modal.classList.add('flex');
  };
  const closeModal = () => {
    modal.classList.add('hidden');
    modal.classList.remove('flex');
    userForm.reset();
    editingId.value = '';
  };

  addBtn?.addEventListener('click', () => {
    openModal('Add User');
  });
  cancelBtn?.addEventListener('click', closeModal);

  // create table row
  const createRow = (id, name, email) => {
    const tr = document.createElement('tr');
    tr.setAttribute('data-id', id);
    tr.className = 'border-t';
    tr.innerHTML = `
      <td class="px-4 py-2"><input class="row-checkbox" type="checkbox"></td>
      <td class="px-4 py-2 name">${name}</td>
      <td class="px-4 py-2 email">${email}</td>
      <td class="px-4 py-2">
        <button class="edit-btn px-2 py-1 bg-yellow-200 rounded">Edit</button>
        <button class="delete-btn px-2 py-1 bg-red-600 text-white rounded">Delete</button>
      </td>
    `;
    return tr;
  };

  // submit (Add or Edit)
  userForm?.addEventListener('submit', (e) => {
    e.preventDefault();
    const name = userName.value.trim();
    const email = userEmail.value.trim();
    const id = editingId.value;
    if (!name || !email) return alert('Please fill name and email.');

    if (id) {
      // Edit existing row
      const row = tbody.querySelector(`tr[data-id="${id}"]`);
      if (row) {
        row.querySelector('.name').textContent = name;
        row.querySelector('.email').textContent = email;
      }
    } else {
      // Add new row (client-side only)
      const newId = Date.now();
      const newRow = createRow(newId, name, email);
      tbody.appendChild(newRow);
      attachRowListeners(newRow);
    }
    closeModal();
  });

  // attach listeners for row buttons (delegation)
  const attachRowListeners = (row) => {
    row.querySelector('.edit-btn')?.addEventListener('click', () => {
      const id = row.getAttribute('data-id');
      editingId.value = id;
      userName.value = row.querySelector('.name').textContent;
      userEmail.value = row.querySelector('.email').textContent;
      openModal('Edit User');
    });
    row.querySelector('.delete-btn')?.addEventListener('click', () => {
      if (confirm('Delete this user?')) row.remove();
      updateBulkState();
    });
    row.querySelector('.row-checkbox')?.addEventListener('change', updateBulkState);
  };

  // initial attach for existing rows
  Array.from(tbody.querySelectorAll('tr')).forEach((r) => attachRowListeners(r));

  // bulk delete
  bulkDeleteBtn?.addEventListener('click', () => {
    if (!confirm('Delete selected users?')) return;
    Array.from(tbody.querySelectorAll('input.row-checkbox:checked')).forEach((cb) => {
      cb.closest('tr')?.remove();
    });
    updateBulkState();
  });

  // select all logic
  selectAll?.addEventListener('change', (e) => {
    const checked = e.target.checked;
    Array.from(tbody.querySelectorAll('input.row-checkbox')).forEach(cb => cb.checked = checked);
    updateBulkState();
  });

  function updateBulkState() {
    const anyChecked = tbody.querySelectorAll('input.row-checkbox:checked').length > 0;
    bulkDeleteBtn.disabled = !anyChecked;
    bulkDeleteBtn.classList.toggle('opacity-60', !anyChecked);
    // update select-all master if needed
    const all = tbody.querySelectorAll('input.row-checkbox').length;
    const checked = tbody.querySelectorAll('input.row-checkbox:checked').length;
    if (all > 0) selectAll.indeterminate = (checked > 0 && checked < all);
    selectAll.checked = (all > 0 && checked === all);
  }
});
