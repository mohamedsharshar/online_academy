/**
 * Livewire Form Draft Plugin — مسارات
 * ──────────────────────────────────────────────────────────────────────────────
 * Extends form-draft.js to also persist Livewire (wire:model) bound fields.
 *
 * Strategy:
 *  - On Livewire "commit" (after any server round-trip), snapshot all current
 *    Livewire component property values into localStorage.
 *  - On page load (DOMContentLoaded), restore the snapshot into the Livewire
 *    component's data via @entangle / direct DOM value injection + input events.
 *  - Clear the snapshot when the component dispatches 'form-saved' or 'draft-clear'.
 *
 * Each Livewire component that opts-in just needs [data-draft-scope="<unique-key>"]
 * on its root element, OR the component name is used automatically.
 *
 * The script also handles plain (non-Livewire) inputs via form-draft.js.
 */

const LIVEWIRE_DRAFT_PREFIX = 'msarat_lw_draft_';
const SNAPSHOT_DEBOUNCE_MS  = 600;

// ── Helpers ──────────────────────────────────────────────────────────────────

function lwDraftKey(scopeKey) {
    return LIVEWIRE_DRAFT_PREFIX + window.location.pathname + '__' + scopeKey;
}

function saveLwDraft(scopeKey, data) {
    try {
        localStorage.setItem(lwDraftKey(scopeKey), JSON.stringify(data));
    } catch {}
}

function loadLwDraft(scopeKey) {
    try {
        return JSON.parse(localStorage.getItem(lwDraftKey(scopeKey)) || 'null');
    } catch { return null; }
}

function clearLwDraft(scopeKey) {
    localStorage.removeItem(lwDraftKey(scopeKey));
}

// ── DOM value reader ─────────────────────────────────────────────────────────

/**
 * Collect all wire:model values from a Livewire component root element.
 * Returns a flat map of { modelName: value }.
 *
 * File inputs (type=file) are intentionally skipped here — their image previews
 * are handled by form-draft.js captureFileField() which fires on the 'change' event
 * and stores a compressed base64 thumbnail in the plain draft store.
 */
function snapshotWireFields(rootEl) {
    const snapshot = {};
    const fields = rootEl.querySelectorAll(
        '[wire\\:model], [wire\\:model\\.live], [wire\\:model\\.lazy], [wire\\:model\\.blur], [wire\\:model\\.defer]'
    );

    fields.forEach(el => {
        const model = (
            el.getAttribute('wire:model') ||
            el.getAttribute('wire:model.live') ||
            el.getAttribute('wire:model.lazy') ||
            el.getAttribute('wire:model.blur') ||
            el.getAttribute('wire:model.defer') ||
            ''
        ).trim();

        if (!model) return;

        // Skip password and file fields
        if (el.type === 'password' || el.type === 'file') return;

        if (el.type === 'checkbox') {
            snapshot[model] = el.checked;
        } else if (el.type === 'radio') {
            if (el.checked) snapshot[model] = el.value;
        } else if (el.tagName === 'SELECT' && el.multiple) {
            snapshot[model] = Array.from(el.selectedOptions).map(o => o.value);
        } else {
            snapshot[model] = el.value;
        }
    });

    return snapshot;
}

/**
 * Restore a snapshot into the DOM elements bound to wire:model.
 * We set the DOM value and fire events — Livewire will pick them up on next interaction.
 */
function restoreWireFields(rootEl, snapshot) {
    if (!snapshot || !Object.keys(snapshot).length) return 0;

    let count = 0;
    const fields = rootEl.querySelectorAll(
        '[wire\\:model], [wire\\:model\\.live], [wire\\:model\\.lazy], [wire\\:model\\.blur], [wire\\:model\\.defer]'
    );

    fields.forEach(el => {
        const model = (
            el.getAttribute('wire:model') ||
            el.getAttribute('wire:model.live') ||
            el.getAttribute('wire:model.lazy') ||
            el.getAttribute('wire:model.blur') ||
            el.getAttribute('wire:model.defer') ||
            ''
        ).trim();

        if (!model || !(model in snapshot)) return;
        if (el.type === 'password' || el.type === 'file') return;

        const value = snapshot[model];

        if (el.type === 'checkbox') {
            const newChecked = Boolean(value);
            if (el.checked !== newChecked) { el.checked = newChecked; count++; }
        } else if (el.type === 'radio') {
            if (el.value === String(value)) { el.checked = true; count++; }
        } else if (el.tagName === 'SELECT' && el.multiple && Array.isArray(value)) {
            Array.from(el.options).forEach(o => { o.selected = value.includes(o.value); });
            count++;
        } else {
            if (el.value !== String(value ?? '')) {
                el.value = String(value ?? '');
                count++;
            }
        }

        // Fire events so Livewire picks up the change
        el.dispatchEvent(new Event('input',  { bubbles: true }));
        el.dispatchEvent(new Event('change', { bubbles: true }));
    });

    return count;
}

// ── Scope key resolver ────────────────────────────────────────────────────────

function getScopeKey(rootEl, componentName) {
    return rootEl.dataset.draftScope || componentName || rootEl.id || 'default';
}

// ── Livewire integration ──────────────────────────────────────────────────────

const lwDebounceTimers = new Map();

function initLivewireIntegration() {
    if (typeof window.Livewire === 'undefined') return;

    // After every Livewire commit (server round-trip), snapshot all wire:model values
    window.Livewire.hook('commit', ({ component, commit, respond, succeed, fail }) => {
        succeed(({ snapshot, effect }) => {
            const el   = component.el;
            const key  = getScopeKey(el, component.name);

            if (lwDebounceTimers.has(key)) clearTimeout(lwDebounceTimers.get(key));
            lwDebounceTimers.set(key, setTimeout(() => {
                const data = snapshotWireFields(el);
                if (Object.keys(data).length) saveLwDraft(key, data);
            }, SNAPSHOT_DEBOUNCE_MS));
        });
    });

    // Listen for form-saved / draft-clear events dispatched from Livewire components
    window.addEventListener('form-saved',  clearAllLwDrafts);
    window.addEventListener('draft-clear', clearAllLwDrafts);

    // Also listen for Livewire's own dispatch mechanism
    document.addEventListener('livewire:initialized', () => {
        window.Livewire.on('form-saved',  () => clearAllLwDrafts());
        window.Livewire.on('draft-clear', () => clearAllLwDrafts());
    });
}

function clearAllLwDrafts() {
    const prefix = LIVEWIRE_DRAFT_PREFIX + window.location.pathname;
    Object.keys(localStorage)
        .filter(k => k.startsWith(prefix))
        .forEach(k => localStorage.removeItem(k));

    // Also clear the plain-form draft for this page
    if (typeof window.clearFormDraft === 'function') window.clearFormDraft();
}

// ── Restore on page load ──────────────────────────────────────────────────────

function tryRestoreAllComponents() {
    // Find all Livewire component roots — they have wire:id
    const roots = document.querySelectorAll('[wire\\:id]');
    let totalRestored = 0;

    roots.forEach(rootEl => {
        // Get component name from wire:snapshot or data attribute
        let componentName = '';
        try {
            const snapshotAttr = rootEl.getAttribute('wire:snapshot');
            if (snapshotAttr) {
                const parsed = JSON.parse(snapshotAttr);
                componentName = parsed?.memo?.name || '';
            }
        } catch {}

        const key      = getScopeKey(rootEl, componentName);
        const draft    = loadLwDraft(key);
        const restored = restoreWireFields(rootEl, draft);
        totalRestored += restored;
    });

    return totalRestored;
}

// ── Init ──────────────────────────────────────────────────────────────────────

function initLwDraft() {
    // Wait for Livewire to initialize first
    document.addEventListener('livewire:initialized', () => {
        initLivewireIntegration();

        // Restore after a short delay (Livewire needs to hydrate first)
        setTimeout(() => {
            const count = tryRestoreAllComponents();
            // The main form-draft.js toast will handle the notification
            // (if it already showed, skip duplicate; if not, it handles its own fields)
        }, 150);
    });

    // Expose for manual control
    window.clearLwFormDraft = clearAllLwDrafts;
    window.clearAllDrafts   = () => {
        clearAllLwDrafts();
        if (typeof window.clearFormDraft === 'function') window.clearFormDraft();
    };
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initLwDraft);
} else {
    initLwDraft();
}
