/**
 * EstateVault — Public & Admin Scripts
 */

document.addEventListener('DOMContentLoaded', () => {
    initEnquiryForm();
    initImagePreview();
    initDeleteConfirm();
    initAIGenerate();
});

/* ---------- AJAX Enquiry (Property Detail Page) ---------- */
function initEnquiryForm() {
    const form = document.getElementById('enquiryForm');
    if (!form) return;

    form.addEventListener('submit', async (e) => {
        e.preventDefault();

        const alertBox = document.getElementById('enquiryAlert');
        const submitBtn = form.querySelector('[type="submit"]');
        const originalText = submitBtn.innerHTML;

        if (!form.checkValidity()) {
            form.classList.add('was-validated');
            return;
        }

        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Sending...';

        const formData = new FormData(form);

        try {
            const basePath = form.dataset.base || '';
            const res = await fetch(basePath + 'ajax/enquiry.php', {
                method: 'POST',
                body: formData,
            });
            const data = await res.json();

            alertBox.classList.remove('d-none', 'alert-success', 'alert-danger');
            alertBox.classList.add('alert', data.success ? 'alert-success' : 'alert-danger');
            alertBox.textContent = data.message;
            alertBox.style.display = 'block';

            if (data.success) {
                form.reset();
                form.classList.remove('was-validated');
                setTimeout(() => {
                    const modal = bootstrap.Modal.getInstance(document.getElementById('enquiryModal'));
                    if (modal) modal.hide();
                    alertBox.style.display = 'none';
                }, 2500);
            }
        } catch {
            alertBox.classList.remove('d-none');
            alertBox.classList.add('alert', 'alert-danger');
            alertBox.textContent = 'Network error. Please try again.';
            alertBox.style.display = 'block';
        } finally {
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalText;
        }
    });
}

/* ---------- Image Preview (Admin Add/Edit) ---------- */
function initImagePreview() {
    const input = document.getElementById('propertyImage');
    const preview = document.getElementById('imagePreview');
    if (!input || !preview) return;

    input.addEventListener('change', () => {
        const file = input.files[0];
        if (file && file.type.startsWith('image/')) {
            preview.src = URL.createObjectURL(file);
            preview.style.display = 'block';
        } else {
            preview.style.display = 'none';
            preview.src = '';
        }
    });
}

/* ---------- Delete Confirmation ---------- */
function initDeleteConfirm() {
    document.querySelectorAll('[data-confirm-delete]').forEach((el) => {
        el.addEventListener('click', (e) => {
            if (!confirm('Are you sure you want to delete this property? This action cannot be undone.')) {
                e.preventDefault();
            }
        });
    });
}

/* ---------- AI Description Generator (Admin) ---------- */
function initAIGenerate() {
    const btn = document.getElementById('generateAI');
    if (!btn) return;

    btn.addEventListener('click', async () => {
        const title = document.getElementById('title')?.value?.trim();
        const city = document.getElementById('city')?.value?.trim();
        const type = document.getElementById('property_type')?.value?.trim();
        const textarea = document.getElementById('description');
        const statusEl = document.getElementById('aiStatus');

        if (!title || !city || !type) {
            showAiStatus(statusEl, 'Please enter title, city, and property type first.', 'danger');
            return;
        }

        btn.disabled = true;
        const originalHtml = btn.innerHTML;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Generating...';
        showAiStatus(statusEl, 'AI is writing your description...', 'info');

        try {
            const res = await fetch('../ajax/ai-generate.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ title, city, property_type: type }),
            });
            const data = await res.json();

            if (data.success && data.description) {
                textarea.value = data.description;
                showAiStatus(statusEl, 'Description generated successfully!', 'success');
            } else {
                showAiStatus(statusEl, data.message || 'AI generation failed.', 'danger');
            }
        } catch {
            showAiStatus(statusEl, 'Could not reach AI service. Check your API key.', 'danger');
        } finally {
            btn.disabled = false;
            btn.innerHTML = originalHtml;
        }
    });
}

function showAiStatus(el, message, type) {
    if (!el) return;
    el.className = `small mt-2 text-${type}`;
    el.textContent = message;
}
