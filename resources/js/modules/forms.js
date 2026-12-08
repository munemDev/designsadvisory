// Progressive enhancement for all forms: prevent double submission, show a loading state,
// and keep server-side validation authoritative (no client-only success messages).
export function initForms() {
    document.querySelectorAll('form[data-once]').forEach((form) => {
        form.addEventListener('submit', (e) => {
            if (form.dataset.submitting === '1') {
                e.preventDefault();
                return;
            }
            if (!form.checkValidity()) return;
            form.dataset.submitting = '1';
            const btn = form.querySelector('[type=submit]');
            if (btn) {
                btn.disabled = true;
                btn.dataset.label = btn.innerHTML;
                btn.innerHTML = '<span class="spinner-border spinner-border-sm" aria-hidden="true"></span> <span>' + (btn.dataset.loading || 'Sending…') + '</span>';
            }
        });
    });
    // Restore buttons when navigating back (bfcache).
    window.addEventListener('pageshow', () => {
        document.querySelectorAll('form[data-once]').forEach((f) => {
            f.dataset.submitting = '';
            const btn = f.querySelector('[type=submit]');
            if (btn && btn.dataset.label) { btn.disabled = false; btn.innerHTML = btn.dataset.label; }
        });
    });
    // Time-trap: record when the form became interactive (checked server-side together with the honeypot).
    document.querySelectorAll('input[name="_ts"]').forEach((i) => (i.value = Math.floor(Date.now() / 1000)));

    // Lead modal: prefill service/package from the trigger button.
    const leadModal = document.getElementById('leadModal');
    if (leadModal) {
        leadModal.addEventListener('show.bs.modal', (e) => {
            const t = e.relatedTarget;
            if (!t) return;
            const svc = leadModal.querySelector('[name=service]');
            const pkg = leadModal.querySelector('[name=package]');
            const type = leadModal.querySelector('[name=type]');
            if (svc && t.dataset.service) svc.value = t.dataset.service;
            if (pkg) pkg.value = t.dataset.package || '';
            if (type) type.value = t.dataset.leadType || 'discuss';
            const title = leadModal.querySelector('[data-modal-title]');
            if (title && t.dataset.title) title.textContent = t.dataset.title;
        });
    }
}

// Re-open a modal form that came back with validation errors.
const reopen = document.body.dataset.openModal;
if (reopen && document.getElementById(reopen)) {
    window.addEventListener('load', () => window.bootstrap.Modal.getOrCreateInstance(document.getElementById(reopen)).show());
}
