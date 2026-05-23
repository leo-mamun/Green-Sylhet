/**
 * script.js
 * Purpose: Frontend JavaScript for Green Sylhet
 * Location: assets/js/script.js
 */

document.addEventListener('DOMContentLoaded', function () {

    // Auto-dismiss alerts after 5 seconds
    document.querySelectorAll('.auto-dismiss').forEach(function (alert) {
        setTimeout(function () {
            const bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
            bsAlert.close();
        }, 5000);
    });

    // Password strength meter (registration page)
    const passwordInput = document.getElementById('password');
    const strengthBar = document.getElementById('strengthBar');
    const strengthText = document.getElementById('strengthText');

    if (passwordInput && strengthBar) {
        passwordInput.addEventListener('input', function () {
            const val = passwordInput.value;
            let score = 0;
            if (val.length >= 8) score++;
            if (/[A-Z]/.test(val)) score++;
            if (/[0-9]/.test(val)) score++;
            if (/[^A-Za-z0-9]/.test(val)) score++;

            const colors = ['#dc3545', '#fd7e14', '#ffc107', '#28a745'];
            const labels = ['Weak', 'Fair', 'Good', 'Strong'];
            const widths = ['25%', '50%', '75%', '100%'];

            const idx = Math.max(0, score - 1);
            strengthBar.style.width = widths[idx] || '10%';
            strengthBar.style.backgroundColor = colors[idx] || '#dc3545';
            if (strengthText) strengthText.textContent = val.length ? (labels[idx] || 'Too short') : '';
        });
    }

    // Image preview before upload
    document.querySelectorAll('.image-upload').forEach(function (input) {
        input.addEventListener('change', function () {
            const previewId = input.getAttribute('data-preview');
            const preview = document.getElementById(previewId);
            if (!preview || !input.files[0]) return;

            const reader = new FileReader();
            reader.onload = function (e) {
                preview.src = e.target.result;
                preview.classList.add('show');
            };
            reader.readAsDataURL(input.files[0]);
        });
    });

    // Confirm delete account
    const deleteForm = document.getElementById('deleteAccountForm');
    if (deleteForm) {
        deleteForm.addEventListener('submit', function (e) {
            const confirmText = document.getElementById('confirm_delete');
            if (confirmText && confirmText.value !== 'DELETE') {
                e.preventDefault();
                alert('Please type DELETE to confirm account deletion.');
            }
        });
    }
});
