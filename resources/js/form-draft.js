/**
 * Form Draft Persistence — مسارات
 * ─────────────────────────────────
 * Automatically saves form input values to localStorage so they survive
 * page reloads. Each page gets its own isolated storage key based on the
 * current URL pathname.
 *
 * Supported elements : input (text/number/email/url/search/tel/date/time/…),
 *                      textarea, select.
 * File inputs        : saves a compressed base64 thumbnail preview + filename.
 *                      On restore, shows the preview image and a "re-upload" hint.
 * Excluded           : password, hidden, submit, button, reset.
 * Livewire-aware     : skips wire:model-bound fields (Livewire manages them)
 *                      unless [data-draft-ignore] is NOT present.
 * Clear triggers     : successful form submit, or call window.clearFormDraft().
 */

const DRAFT_PREFIX      = 'msarat_draft_';
const DEBOUNCE_MS       = 400;
const RESTORE_DELAY     = 80;
const IMG_MAX_PX        = 400;   // max thumbnail dimension stored in draft
const IMG_QUALITY       = 0.6;   // JPEG quality for stored preview
const IMG_MAX_BYTES     = 400_000; // ~400 KB base64 cap per image

// ── Helpers ──────────────────────────────────────────────────────────────────

function draftKey() {
    return DRAFT_PREFIX + window.location.pathname;
}

function loadDraft() {
    try {
        return JSON.parse(localStorage.getItem(draftKey()) || '{}');
    } catch {
        return {};
    }
}

function saveDraft(data) {
    try {
        localStorage.setItem(draftKey(), JSON.stringify(data));
    } catch {
        // storage quota exceeded — silently ignore
    }
}

/** Returns a stable identifier for a form element. Priority: id > name > position. */
function fieldKey(el) {
    if (el.id)   return 'id:' + el.id;
    if (el.name) return 'name:' + el.name;
    const all = Array.from(trackableFields());
    return 'idx:' + all.indexOf(el);
}

/** Selector for all non-file trackable fields. */
function trackableFields() {
    return document.querySelectorAll(
        'input:not([type=password]):not([type=file]):not([type=hidden])' +
        ':not([type=submit]):not([type=button]):not([type=reset])' +
        ':not([type=checkbox]):not([type=radio])' +
        ':not([data-draft-ignore]),' +
        'textarea:not([data-draft-ignore]),' +
        'select:not([data-draft-ignore])'
    );
}

/** Selector for file inputs to track as image previews. */
function fileFields() {
    return document.querySelectorAll(
        'input[type=file][accept*="image"]:not([data-draft-ignore]),' +
        'input[type=file]:not([data-draft-ignore])'
    );
}

// ── Debounce ─────────────────────────────────────────────────────────────────

const timers = new WeakMap();

function debounce(fn, el) {
    if (timers.has(el)) clearTimeout(timers.get(el));
    timers.set(el, setTimeout(fn, DEBOUNCE_MS));
}

// ── Image compression ─────────────────────────────────────────────────────────

/**
 * Compress an image File to a small base64 thumbnail using Canvas.
 * Returns a Promise<{ dataUrl, filename, mimeType }> or null on failure.
 */
function compressImageToBase64(file) {
    return new Promise((resolve) => {
        if (!file || !file.type.startsWith('image/')) {
            resolve(null);
            return;
        }

        const reader = new FileReader();
        reader.onload = (e) => {
            const img = new Image();
            img.onload = () => {
                const canvas = document.createElement('canvas');
                let { width, height } = img;

                // Scale down proportionally
                if (width > IMG_MAX_PX || height > IMG_MAX_PX) {
                    const ratio = Math.min(IMG_MAX_PX / width, IMG_MAX_PX / height);
                    width  = Math.round(width  * ratio);
                    height = Math.round(height * ratio);
                }

                canvas.width  = width;
                canvas.height = height;
                const ctx = canvas.getContext('2d');
                ctx.drawImage(img, 0, 0, width, height);

                const dataUrl = canvas.toDataURL('image/jpeg', IMG_QUALITY);

                // Reject if still too large (base64 overhead)
                if (dataUrl.length > IMG_MAX_BYTES) {
                    resolve(null);
                    return;
                }

                resolve({
                    dataUrl,
                    filename: file.name,
                    mimeType: file.type,
                });
            };
            img.onerror = () => resolve(null);
            img.src = e.target.result;
        };
        reader.onerror = () => resolve(null);
        reader.readAsDataURL(file);
    });
}

// ── Image preview UI ──────────────────────────────────────────────────────────

/**
 * Inject a restored-preview UI next to a file input.
 * Shows the compressed thumbnail + filename + a "re-upload" notice.
 */
function injectImagePreview(fileInput, { dataUrl, filename }) {
    // Remove existing preview if any
    const existingPreview = fileInput.parentElement.querySelector('[data-draft-img-preview]');
    if (existingPreview) existingPreview.remove();

    const wrapper = document.createElement('div');
    wrapper.setAttribute('data-draft-img-preview', '1');
    wrapper.setAttribute('wire:ignore', '');
    wrapper.style.cssText = [
        'position:relative',
        'display:inline-flex',
        'flex-direction:column',
        'align-items:center',
        'gap:6px',
        'margin:8px auto',
    ].join(';');

    // Thumbnail image
    const img = document.createElement('img');
    img.src = dataUrl;
    img.alt = filename;
    img.style.cssText = [
        'max-height:128px',
        'max-width:100%',
        'border-radius:8px',
        'object-fit:cover',
        'opacity:0.85',
        'border:2px dashed #4DB8C8',
    ].join(';');

    // Badge overlay
    const badge = document.createElement('div');
    badge.style.cssText = [
        'display:flex',
        'align-items:center',
        'gap:5px',
        'background:rgba(77,184,200,0.15)',
        'border:1px solid #4DB8C8',
        'border-radius:20px',
        'padding:3px 10px',
        'font-size:11px',
        'color:#4DB8C8',
        'font-family:inherit',
    ].join(';');
    badge.innerHTML = `
        <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
            <path d="M12 2v6m0 0 3-3m-3 3L9 5"/><rect x="2" y="13" width="20" height="9" rx="2"/>
        </svg>
        مسودة — أعد اختيار الصورة
        <span style="font-size:10px;opacity:.7;max-width:120px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">${filename}</span>
    `;

    wrapper.appendChild(img);
    wrapper.appendChild(badge);

    // Insert before the file input (inside its container)
    const container = fileInput.closest('.space-y-1, .text-center, [class*="justify-center"]') || fileInput.parentElement;
    container.insertBefore(wrapper, container.firstChild);
}

// ── File draft capture ────────────────────────────────────────────────────────

async function captureFileField(el) {
    const file = el.files && el.files[0];
    if (!file) return;

    const compressed = await compressImageToBase64(file);
    if (!compressed) return;

    const draft = loadDraft();
    draft['__img__' + fieldKey(el)] = compressed;
    saveDraft(draft);
}

function restoreFileFields(draft) {
    let count = 0;
    fileFields().forEach(el => {
        const imgKey   = '__img__' + fieldKey(el);
        const imgData  = draft[imgKey];
        if (!imgData || !imgData.dataUrl) return;

        injectImagePreview(el, imgData);
        count++;
    });
    return count;
}

function attachFileListeners() {
    fileFields().forEach(el => {
        if (el.dataset.draftFileBound) return;
        el.dataset.draftFileBound = '1';

        el.addEventListener('change', () => {
            // Remove the old draft preview since user picked a new file
            const existingPreview = el.parentElement && el.parentElement.querySelector('[data-draft-img-preview]');
            if (existingPreview) existingPreview.remove();

            captureFileField(el);
        });
    });
}

// ── Core logic ────────────────────────────────────────────────────────────────

function captureField(el) {
    const draft = loadDraft();
    const key   = fieldKey(el);

    if (el.tagName === 'SELECT' && el.multiple) {
        draft[key] = Array.from(el.selectedOptions).map(o => o.value);
    } else {
        draft[key] = el.value;
    }

    saveDraft(draft);
}

function restoreField(el, draft) {
    const key   = fieldKey(el);
    const value = draft[key];

    if (value === undefined || value === null) return;

    if (el.tagName === 'SELECT' && el.multiple && Array.isArray(value)) {
        Array.from(el.options).forEach(opt => {
            opt.selected = value.includes(opt.value);
        });
    } else if (el.tagName === 'SELECT') {
        if ([...el.options].some(o => o.value === value)) {
            el.value = value;
        }
    } else {
        el.value = value;
    }

    el.dispatchEvent(new Event('input',  { bubbles: true }));
    el.dispatchEvent(new Event('change', { bubbles: true }));
}

function attachListeners() {
    trackableFields().forEach(el => {
        if (el.dataset.draftBound) return;
        el.dataset.draftBound = '1';

        el.addEventListener('input',  () => debounce(() => captureField(el), el));
        el.addEventListener('change', () => debounce(() => captureField(el), el));
    });

    attachFileListeners();
}

// ── Toast ─────────────────────────────────────────────────────────────────────

function showDraftRestoredToast() {
    if (document.getElementById('draft-toast')) return;

    const toast = document.createElement('div');
    toast.id = 'draft-toast';
    toast.setAttribute('role', 'status');
    toast.setAttribute('aria-live', 'polite');
    toast.style.cssText = [
        'position:fixed',
        'bottom:24px',
        'left:50%',
        'transform:translateX(-50%) translateY(20px)',
        'background:rgba(30,41,59,0.92)',
        'color:#e2e8f0',
        'padding:10px 20px',
        'border-radius:999px',
        'font-size:13px',
        'font-family:inherit',
        'display:flex',
        'align-items:center',
        'gap:8px',
        'z-index:99999',
        'box-shadow:0 4px 20px rgba(0,0,0,0.25)',
        'opacity:0',
        'transition:opacity 0.3s ease, transform 0.3s ease',
        'pointer-events:none',
        'white-space:nowrap',
    ].join(';');

    toast.innerHTML = `
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#4DB8C8" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
            <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/>
            <polyline points="17 21 17 13 7 13 7 21"/>
            <polyline points="7 3 7 8 15 8"/>
        </svg>
        تم استعادة المسودة المحفوظة
        <button onclick="window.clearFormDraft();this.closest('#draft-toast').remove();"
            style="background:transparent;border:none;color:#94a3b8;cursor:pointer;font-size:16px;line-height:1;padding:0 0 0 6px;pointer-events:auto;" title="مسح المسودة">×</button>
    `;

    document.body.appendChild(toast);

    requestAnimationFrame(() => {
        toast.style.opacity  = '1';
        toast.style.transform = 'translateX(-50%) translateY(0)';
    });

    setTimeout(() => {
        toast.style.opacity   = '0';
        toast.style.transform = 'translateX(-50%) translateY(20px)';
        setTimeout(() => toast.remove(), 350);
    }, 5000);
}

// ── Restore all ────────────────────────────────────────────────────────────────

function restoreAll() {
    const draft = loadDraft();
    if (!Object.keys(draft).length) return;

    let restoredCount = 0;

    // Restore text/select fields
    trackableFields().forEach(el => {
        const key = fieldKey(el);
        if (draft[key] !== undefined && draft[key] !== null && draft[key] !== '') {
            restoreField(el, draft);
            restoredCount++;
        }
    });

    // Restore image previews (file inputs)
    restoredCount += restoreFileFields(draft);

    if (restoredCount > 0) {
        showDraftRestoredToast();
    }
}

// ── Clear ─────────────────────────────────────────────────────────────────────

function clearFormDraft(pathname) {
    const key = DRAFT_PREFIX + (pathname || window.location.pathname);
    localStorage.removeItem(key);

    // Remove any injected image previews from the DOM
    document.querySelectorAll('[data-draft-img-preview]').forEach(el => el.remove());
}

// ── MutationObserver ──────────────────────────────────────────────────────────

const observer = new MutationObserver((mutations) => {
    let added = false;
    mutations.forEach(m => {
        if (m.addedNodes.length > 0) added = true;
    });
    
    attachListeners();
    
    if (added) {
        // Debounce restore to avoid thrashing during heavy DOM morphs
        if (window._draftRestoreTimer) clearTimeout(window._draftRestoreTimer);
        window._draftRestoreTimer = setTimeout(() => {
            restoreAll();
        }, 50);
    }
});

// ── Submission auto-clear ─────────────────────────────────────────────────────

function watchSubmissions() {
    document.addEventListener('submit', function (e) {
        const form = e.target;
        if (!form || form.dataset.draftNoClear) return;
        clearFormDraft();
    });

    if (typeof window.Livewire !== 'undefined') {
        document.addEventListener('livewire:navigated', () => {
            setTimeout(() => {
                attachListeners();
                restoreAll();
            }, RESTORE_DELAY);
        });

        window.addEventListener('form-saved',  () => clearFormDraft());
        window.addEventListener('draft-clear', () => clearFormDraft());
    }
}

// ── Init ──────────────────────────────────────────────────────────────────────

function init() {
    setTimeout(restoreAll, RESTORE_DELAY);

    attachListeners();

    observer.observe(document.body, {
        childList: true,
        subtree:   true,
    });

    watchSubmissions();

    window.clearFormDraft   = clearFormDraft;
    window.restoreFormDraft = restoreAll;
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
} else {
    init();
}
