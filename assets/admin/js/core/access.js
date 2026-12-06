/* Shared permission editor: module verbs plus the pages a role or user may open. */
(function (root) {
    'use strict';

    const U = root.TMH.util;

    const MODULES = [
        ['content', 'Content', 'Doctors, departments, blog, gallery, FAQs'],
        ['pages', 'Pages', 'Home, About, Contact, Careers pages, counters'],
        ['careers', 'Careers', 'Vacancies and applications'],
        ['growth', 'Growth', 'Enquiries, appointments, navigation, redirects'],
        ['system', 'System', 'Dashboard, analytics, settings, activity log'],
    ];
    const ACTIONS = ['view', 'create', 'edit', 'delete', 'publish'];
    const HIDDEN = ['profile', 'users'];

    const moduleOf = (key) => ((root.TMH.api.me() || {}).screenModules || {})[key] || '';

    function pages() {
        return (root.TMH_NAV || []).map((group) => ({
            label: group.label,
            items: group.items.filter((i) => !HIDDEN.includes(i.key) && moduleOf(i.key)),
        })).filter((g) => g.items.length);
    }

    function allPageKeys() {
        return pages().flatMap((g) => g.items.map((i) => i.key));
    }

    function html() {
        return `
            <div class="table-wrap">
                <table class="perm-matrix">
                    <thead><tr>
                        <th style="text-align:left">Module</th>
                        ${ACTIONS.map((a) => `<th>${U.esc(a[0].toUpperCase() + a.slice(1))}</th>`).join('')}
                    </tr></thead>
                    <tbody>
                        ${MODULES.map(([key, label, note]) => `<tr>
                            <th scope="row">${U.esc(label)}<small>${U.esc(note)}</small></th>
                            ${ACTIONS.map((a) => `<td><input type="checkbox" name="perm.${key}.${a}"
                                aria-label="${U.esc(`${a} ${label}`)}"></td>`).join('')}
                        </tr>`).join('')}
                    </tbody>
                </table>
            </div>
            <div class="form-section__head mt-4">
                <h3><i class="fa-solid fa-table-list" style="color:var(--brand-red)"></i> Page access</h3>
                <p>Tick the admin pages this access can open. A page also needs View on its module.
                   Users &amp; Roles stays with super admins.</p>
            </div>
            <div class="access-pages">
                ${pages().map((g) => `
                    <fieldset class="access-group">
                        <legend>
                            <label><input type="checkbox" data-page-group="${U.esc(g.label)}"> ${U.esc(g.label)}</label>
                        </legend>
                        ${g.items.map((i) => `
                            <label class="access-page" data-module="${U.esc(moduleOf(i.key))}">
                                <input type="checkbox" name="page.${U.esc(i.key)}" data-group="${U.esc(g.label)}">
                                <i class="fa-solid ${U.esc(i.icon)}"></i> ${U.esc(i.label)}
                            </label>`).join('')}
                    </fieldset>`).join('')}
            </div>`;
    }

    function toFlat(permissions) {
        const p = permissions || {};
        const flat = {};
        MODULES.forEach(([key]) => {
            const granted = p[key] || [];
            ACTIONS.forEach((a) => { flat[`perm.${key}.${a}`] = granted.includes(a); });
        });
        const list = Array.isArray(p.screens) ? p.screens : null;
        allPageKeys().forEach((k) => {
            flat[`page.${k}`] = list ? list.includes(k) : (p[moduleOf(k)] || []).includes('view');
        });
        return flat;
    }

    function fromFlat(data) {
        const out = {};
        MODULES.forEach(([key]) => { out[key] = ACTIONS.filter((a) => data[`perm.${key}.${a}`]); });
        out.screens = allPageKeys().filter((k) => data[`page.${k}`]);
        return out;
    }

    function apply(scope, permissions) {
        Object.entries(toFlat(permissions)).forEach(([name, on]) => {
            const box = scope.querySelector(`[name="${CSS.escape(name)}"]`);
            if (box) box.checked = on;
        });
        sync(scope);
    }

    function sync(scope) {
        scope.querySelectorAll('[data-page-group]').forEach((g) => {
            const boxes = [...scope.querySelectorAll(`[data-group="${CSS.escape(g.dataset.pageGroup)}"]`)];
            const on = boxes.filter((b) => b.checked).length;
            g.checked = on === boxes.length;
            g.indeterminate = on > 0 && on < boxes.length;
        });
        scope.querySelectorAll('.access-page').forEach((row) => {
            const view = scope.querySelector(`[name="perm.${row.dataset.module}.view"]`);
            row.classList.toggle('is-off', !!view && !view.checked);
        });
    }

    function wire(scope, onChange) {
        const done = () => { sync(scope); if (onChange) onChange(); };
        scope.querySelectorAll('.perm-matrix input[type="checkbox"]').forEach((box) => {
            box.addEventListener('change', () => {
                const [, module, action] = box.name.split('.');
                const view = scope.querySelector(`[name="perm.${module}.view"]`);
                if (action !== 'view' && box.checked && view) view.checked = true;
                if (action === 'view' && !box.checked) {
                    ACTIONS.filter((a) => a !== 'view').forEach((a) => {
                        const other = scope.querySelector(`[name="perm.${module}.${a}"]`);
                        if (other) other.checked = false;
                    });
                }
                done();
            });
        });
        scope.querySelectorAll('.access-page input').forEach((box) => {
            box.addEventListener('change', () => {
                const module = box.closest('.access-page').dataset.module;
                const view = scope.querySelector(`[name="perm.${module}.view"]`);
                if (box.checked && view) view.checked = true;
                done();
            });
        });
        scope.querySelectorAll('[data-page-group]').forEach((g) => {
            g.addEventListener('change', () => {
                scope.querySelectorAll(`[data-group="${CSS.escape(g.dataset.pageGroup)}"]`).forEach((b) => {
                    b.checked = g.checked;
                    const view = scope.querySelector(`[name="perm.${b.closest('.access-page').dataset.module}.view"]`);
                    if (g.checked && view) view.checked = true;
                });
                done();
            });
        });
        sync(scope);
    }

    function summary(permissions) {
        const p = permissions || {};
        const keys = Array.isArray(p.screens) ? p.screens : allPageKeys().filter((k) => (p[moduleOf(k)] || []).includes('view'));
        return keys.filter((k) => (p[moduleOf(k)] || []).includes('view')).length;
    }

    root.TMH.access = { MODULES, ACTIONS, html, toFlat, fromFlat, apply, wire, summary, allPageKeys };
}(window));
