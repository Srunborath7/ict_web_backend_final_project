/* ==========================================================================
   ICT Dashboard - Lightweight UI Interactions
   ========================================================================== */

document.addEventListener('DOMContentLoaded', () => {
  // 1. Toggle password visibility
  document.querySelectorAll('[data-toggle-password]').forEach((btn) => {
    btn.addEventListener('click', () => {
      const target = document.querySelector(btn.getAttribute('data-toggle-password'));
      const icon = btn.querySelector('i');
      if (!target || !icon) return;

      const isPassword = target.type === 'password';
      target.type = isPassword ? 'text' : 'password';
      icon.classList.toggle('bi-eye', !isPassword);
      icon.classList.toggle('bi-eye-slash', isPassword);
    });
  });

  // 2. Login form validation
  const loginForm = document.getElementById('loginForm');
  if (loginForm) {
    loginForm.addEventListener('submit', (e) => {
      if (!loginForm.checkValidity()) {
        e.preventDefault();
        e.stopPropagation();
      }
      loginForm.classList.add('was-validated');
    });
  }

  // 3. Register form validation + password match check
  const registerForm = document.getElementById('registerForm');
  if (registerForm) {
    const passInput = document.getElementById('registerPassword');
    const confirmInput = document.getElementById('confirmPassword');
    const errorAlert = document.getElementById('registerError');

    registerForm.addEventListener('submit', (e) => {
      if (errorAlert) errorAlert.classList.add('d-none');

      if (!registerForm.checkValidity()) {
        e.preventDefault();
        e.stopPropagation();
        registerForm.classList.add('was-validated');
        return;
      }

      if (passInput && confirmInput && passInput.value !== confirmInput.value) {
        e.preventDefault();
        e.stopPropagation();
        if (errorAlert) {
          errorAlert.textContent = 'Passwords do not match. Please try again.';
          errorAlert.classList.remove('d-none');
        }
        confirmInput.focus();
      }
    });
  }

  // 4. Mobile sidebar drawer
  const sidebar = document.getElementById('sidebar');
  const backdrop = document.getElementById('sidebarBackdrop');
  const openBtn = document.getElementById('sidebarToggleBtn');
  const closeBtn = document.getElementById('sidebarCloseBtn');

  function toggleSidebar(show) {
    if (!sidebar || !backdrop) return;
    sidebar.classList.toggle('show', show);
    backdrop.classList.toggle('show', show);
  }

  if (openBtn) openBtn.addEventListener('click', () => toggleSidebar(true));
  if (closeBtn) closeBtn.addEventListener('click', () => toggleSidebar(false));
  if (backdrop) backdrop.addEventListener('click', () => toggleSidebar(false));

  // 5. Table search & status filter
  const searchInput = document.getElementById('tableSearch');
  const statusFilter = document.getElementById('statusFilter');
  const tableBody = document.getElementById('studentTableBody');

  function filterRows() {
    if (!tableBody) return;
    const query = (searchInput ? searchInput.value : '').trim().toLowerCase();
    const status = statusFilter ? statusFilter.value : 'all';

    tableBody.querySelectorAll('tr').forEach((row) => {
      const rowText = row.textContent.toLowerCase();
      const rowStatus = row.getAttribute('data-status') || '';
      const matchesQuery = rowText.includes(query);
      const matchesStatus = status === 'all' || rowStatus === status;
      row.style.display = matchesQuery && matchesStatus ? '' : 'none';
    });
  }

  if (searchInput) searchInput.addEventListener('input', filterRows);
  if (statusFilter) statusFilter.addEventListener('change', filterRows);

  // 6. Add Student modal form
  const addStudentForm = document.getElementById('addStudentForm');
  if (addStudentForm && tableBody) {
    addStudentForm.addEventListener('submit', (e) => {
      e.preventDefault();

      const nameVal = document.getElementById('studentName').value.trim();
      const emailVal = document.getElementById('studentEmail').value.trim();
      const courseVal = document.getElementById('studentCourse').value;
      const scheduleVal = document.getElementById('studentSchedule').value;

      if (!nameVal || !emailVal) return;

      const initials = nameVal
        .split(/\s+/)
        .slice(0, 2)
        .map((part) => part.charAt(0).toUpperCase())
        .join('') || 'ST';

      const tr = document.createElement('tr');
      tr.setAttribute('data-status', 'Active');

      // Student cell
      const tdStudent = document.createElement('td');
      const flexWrap = document.createElement('div');
      flexWrap.className = 'd-flex align-items-center gap-2';

      const avatar = document.createElement('div');
      avatar.className = 'avatar-circle';
      avatar.style.width = '34px';
      avatar.style.height = '34px';
      avatar.style.fontSize = '0.78rem';
      avatar.textContent = initials;

      const info = document.createElement('div');
      const nameDiv = document.createElement('div');
      nameDiv.className = 'fw-semibold';
      nameDiv.textContent = nameVal;
      const emailDiv = document.createElement('div');
      emailDiv.className = 'text-muted small';
      emailDiv.textContent = emailVal;

      info.append(nameDiv, emailDiv);
      flexWrap.append(avatar, info);
      tdStudent.appendChild(flexWrap);

      // Course & Schedule cells
      const tdCourse = document.createElement('td');
      tdCourse.textContent = courseVal;

      const tdSchedule = document.createElement('td');
      tdSchedule.textContent = scheduleVal;

      // Status cell
      const tdStatus = document.createElement('td');
      const badge = document.createElement('span');
      badge.className = 'badge badge-soft-success rounded-pill px-3 py-1';
      badge.textContent = 'Active';
      tdStatus.appendChild(badge);

      // Action cell
      const tdAction = document.createElement('td');
      tdAction.className = 'text-end';
      const viewBtn = document.createElement('button');
      viewBtn.className = 'btn btn-sm btn-light border';
      viewBtn.innerHTML = '<i class="bi bi-eye"></i>';
      tdAction.appendChild(viewBtn);

      tr.append(tdStudent, tdCourse, tdSchedule, tdStatus, tdAction);
      tableBody.prepend(tr);

      // Update total count badge
      const countEl = document.getElementById('totalStudentsCount');
      if (countEl) {
        const current = parseInt(countEl.textContent.replace(/,/g, ''), 10);
        if (!Number.isNaN(current)) {
          countEl.textContent = (current + 1).toLocaleString();
        }
      }

      addStudentForm.reset();
      const modalEl = document.getElementById('addStudentModal');
      if (modalEl && window.bootstrap) {
        const modalInstance = window.bootstrap.Modal.getInstance(modalEl);
        if (modalInstance) modalInstance.hide();
      }
      filterRows();
    });
  }
});
