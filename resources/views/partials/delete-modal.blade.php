<!-- Global Delete Confirmation Modal -->
<div id="globalDeleteModal" class="modal-overlay" style="display:none;">
    <div class="modal-box">
        <h3 style="margin-bottom:10px;">
            <i class="fa-solid fa-triangle-exclamation" style="color:red;"></i>
            Konfirmasi Hapus
        </h3>

        <p id="globalDeleteMessage">Apakah Anda yakin ingin menghapus item ini?</p>

        <form id="globalDeleteForm" method="POST" style="margin-top:15px;">
            @csrf
            @method('DELETE')

            <div style="margin-top:15px; display:flex; justify-content:center; gap:8px;">
                <button type="button" class="btn btn-danger" onclick="confirmGlobalDelete()">
                    <i class="fa-solid fa-trash"></i> Ya, Hapus
                </button>

                <button type="button" class="btn btn-secondary" onclick="closeGlobalDelete()">
                    Batal
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Global Notification Modal -->
<div id="notificationModal" class="modal-overlay" style="display:none;">
    <div class="modal-box">
        <h3 id="notificationTitle" style="margin-bottom:10px;">
            <i id="notificationIcon" class="fa-solid fa-circle-check" style="color:green;"></i>
            <span id="notificationTitleText">Berhasil</span>
        </h3>
        <p id="notificationMessage">Operasi berhasil dilakukan</p>
        <div style="margin-top:15px;">
            <button type="button" class="btn btn-primary" onclick="closeNotification()">
                OK
            </button>
        </div>
    </div>
</div>

<style>
.modal-overlay { position: fixed; inset: 0; background: rgba(0,0,0,0.4); display: flex; align-items: center; justify-content: center; z-index: 9999; }
.modal-box { background: #fff; padding: 25px; border-radius: 10px; width: 380px; text-align: center; }
.notification-success { color: #28a745; }
.notification-error { color: #dc3545; }
.notification-info { color: #17a2b8; }
</style>

<script>
    // store the reference to the form we will submit
    let __globalDeleteTargetForm = null;

    function openDeleteModal(target, message = null) {
        // target can be a DOM element (button inside form) or a string (action URL)
        __globalDeleteTargetForm = null;

        if (typeof target === 'object' && target !== null) {
            // element passed (e.g., button)
            // find closest form ancestor
            const f = target.closest('form');
            if (f) {
                __globalDeleteTargetForm = f;
                document.getElementById('globalDeleteForm').action = f.action || '';
            }
        }

        if (typeof target === 'string') {
            // URL passed
            document.getElementById('globalDeleteForm').action = target;
            // try to locate a form with that action on page and use it as reference (for submission of tokens)
            const f = document.querySelector("form[action='" + target + "']");
            if (f) __globalDeleteTargetForm = f;
        }

        // if message provided, set it
        if (message) document.getElementById('globalDeleteMessage').innerText = message;
        else document.getElementById('globalDeleteMessage').innerText = 'Apakah Anda yakin ingin menghapus item ini?';

        document.getElementById('globalDeleteModal').style.display = 'flex';
    }

    function closeGlobalDelete() {
        document.getElementById('globalDeleteModal').style.display = 'none';
        document.getElementById('globalDeleteMessage').innerText = 'Apakah Anda yakin ingin menghapus item ini?';
        document.getElementById('globalDeleteForm').action = '';
        __globalDeleteTargetForm = null;
    }

    function confirmGlobalDelete() {
        // If we found an existing form on the page with CSRF tokens etc., submit it directly
        if (__globalDeleteTargetForm) {
            __globalDeleteTargetForm.submit();
            return;
        }

        // otherwise, build a temporary form and submit it (include CSRF token from meta if present)
        const action = document.getElementById('globalDeleteForm').action;
        if (!action) return;

        const tmpForm = document.createElement('form');
        tmpForm.method = 'POST';
        tmpForm.action = action;

        // CSRF token from meta (if present)
        const meta = document.querySelector('meta[name="csrf-token"]');
        if (meta) {
            const input = document.createElement('input');
            input.type = 'hidden'; input.name = '_token'; input.value = meta.getAttribute('content');
            tmpForm.appendChild(input);
        }

        const methodInput = document.createElement('input');
        methodInput.type = 'hidden'; methodInput.name = '_method'; methodInput.value = 'DELETE';
        tmpForm.appendChild(methodInput);

        tmpForm.style.display = 'none';
        document.body.appendChild(tmpForm);
        tmpForm.submit();
    }

    // Notification functions for add/edit/delete actions
    function showNotification(type, title, message) {
        const modal = document.getElementById('notificationModal');
        const titleEl = document.getElementById('notificationTitleText');
        const msgEl = document.getElementById('notificationMessage');
        const iconEl = document.getElementById('notificationIcon');

        titleEl.innerText = title;
        msgEl.innerText = message;

        // Set icon and color based on type
        if (type === 'success') {
            iconEl.className = 'fa-solid fa-circle-check';
            iconEl.style.color = '#28a745';
        } else if (type === 'error') {
            iconEl.className = 'fa-solid fa-circle-xmark';
            iconEl.style.color = '#dc3545';
        } else if (type === 'warning') {
            iconEl.className = 'fa-solid fa-triangle-exclamation';
            iconEl.style.color = '#ffc107';
        } else {
            iconEl.className = 'fa-solid fa-info-circle';
            iconEl.style.color = '#17a2b8';
        }

        modal.style.display = 'flex';
    }

    function closeNotification() {
        document.getElementById('notificationModal').style.display = 'none';
    }

    // Specific notification functions
    function notifyAdd(itemName = 'Data') {
        showNotification('success', 'Berhasil!', itemName + ' berhasil ditambahkan');
    }

    function notifyUpdate(itemName = 'Data') {
        showNotification('success', 'Berhasil!', itemName + ' berhasil diperbarui');
    }

    function notifyDelete(itemName = 'Data') {
        showNotification('success', 'Berhasil!', itemName + ' berhasil dihapus');
    }

    function notifyError(message = 'Terjadi kesalahan') {
        showNotification('error', 'Gagal!', message);
    }

    // Close notification when clicking outside modal
    document.addEventListener('click', function(e) {
        const notif = document.getElementById('notificationModal');
        if (e.target === notif) {
            closeNotification();
        }
    });
</script>