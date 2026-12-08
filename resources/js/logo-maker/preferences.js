/** Enforces the "choose up to N" limits on preference groups, with an accessible message. */
export default function initPreferences(root) {
    const msg = root.querySelector('[data-limit-msg]');
    root.querySelectorAll('[data-max]').forEach((group) => {
        const max = Number(group.dataset.max);
        const boxes = [...group.querySelectorAll('input[type=checkbox]')];
        const legend = group.closest('fieldset')?.querySelector('legend')?.firstChild?.textContent?.trim() || 'this group';
        const sync = () => {
            const count = boxes.filter((b) => b.checked).length;
            boxes.forEach((b) => {
                b.disabled = !b.checked && count >= max;
                b.closest('label')?.classList.toggle('opacity-50', b.disabled);
            });
            return count;
        };
        group.addEventListener('change', (e) => {
            if (sync() >= max && e.target.checked && msg) msg.textContent = `You can choose up to ${max} for ${legend}.`;
        });
        sync();
    });
    // Skip should not be blocked by disabled inputs.
    root.querySelector('button[name=skip]')?.addEventListener('click', () => {
        root.querySelectorAll('input[type=checkbox]').forEach((b) => { b.disabled = false; });
    });
}
