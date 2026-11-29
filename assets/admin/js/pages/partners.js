(function () {
    'use strict';

    const { util: U, store, fields: F, form: formLib, layout, toast } = window.TMH;
    const SITE = window.TMH.api.base;
    const TYPES = { scheme: 'Govt. scheme', insurer: 'Insurer', tpa: 'TPA' };
    const TONES = [
        { value: '', label: 'Automatic' }, { value: 'c1', label: 'Orange' }, { value: 'c2', label: 'Coral' },
        { value: 'c3', label: 'Green' }, { value: 'c4', label: 'Blue' }, { value: 'deep', label: 'Indigo' },
    ];

    window.TMH.boot(init);

    async function init() {
        document.getElementById('pageHead').innerHTML = layout.pageHead({
            crumb: [{ label: 'Content' }, { label: 'Insurance partners' }],
            title: 'Insurance partners',
            sub: 'Government schemes, insurers and TPAs the hospital is cashless with. The home page strip, the partner carousel, the “Check your cover” dialog and the facilities page all read this list.',
            actions: `
                <a class="btn btn--ghost" href="${SITE}#insurance" target="_blank" rel="noopener">
                    <i class="fa-solid fa-arrow-up-right-from-square"></i> View on site</a>
                <button type="button" class="btn btn--primary" id="addBtn">
                    <i class="fa-solid fa-plus"></i> Add partner</button>`,
        });
        document.getElementById('addBtn').addEventListener('click', () => edit(null));
        await render();
    }

    async function render() {
        const rows = (await store.all('partners')).sort((a, b) => (a.order || 0) - (b.order || 0));
        const live = rows.filter((r) => r.status === 'published');
        const count = (t) => live.filter((r) => r.type === t).length;

        document.getElementById('view').innerHTML = `
            ${U.statStrip([
                ['fa-shield-heart', 'red', live.length, 'Live partners', `${rows.length} in the list`],
                ['fa-landmark', 'navy', count('scheme'), 'Govt. schemes', 'Shown as large coloured tiles'],
                ['fa-building-shield', 'blue', count('insurer'), 'Insurers', 'In the logo grid'],
                ['fa-handshake', 'magenta', count('tpa'), 'TPAs', 'In the logo grid'],
            ])}
            <article class="card anim-item">
                <div class="card__head">
                    <div><h3>All partners</h3><p>Click a card to edit it. Drag to reorder — the site prints them in this sequence.</p></div>
                    <span class="pill"><i class="fa-solid fa-up-down"></i> Drag to reorder</span>
                </div>
                ${rows.length ? `<div class="tile-grid" id="grid">${rows.map(cardHtml).join('')}</div>` : `
                <div class="empty">
                    <div class="empty__art"><i class="fa-solid fa-shield-heart"></i></div>
                    <h3>No partners yet</h3>
                    <p>Add the schemes and insurers the hospital accepts cashless.</p>
                    <button type="button" class="btn btn--primary" id="emptyAdd"><i class="fa-solid fa-plus"></i> Add partner</button>
                </div>`}
            </article>`;

        U.stagger(document.getElementById('view'));
        wire(rows);
    }

    function cardHtml(row) {
        return `
        <article class="tile ${row.status !== 'published' ? 'tile--muted' : ''}" data-id="${U.esc(row.id)}" tabindex="0" role="button" aria-label="Edit ${U.esc(row.name)}">
            <span class="drag-handle tile__grip" aria-hidden="true"><i class="fa-solid fa-grip-vertical"></i></span>
            <div class="tile__icon" style="background:#fff;border:1px solid var(--hairline);overflow:hidden">
                ${row.logo ? `<img src="${U.esc(row.logo)}" alt="" style="width:100%;height:100%;object-fit:contain;padding:4px">` : '<i class="fa-solid fa-shield-heart"></i>'}
            </div>
            <div class="tile__body">
                <h4>${U.esc(row.name)}</h4>
                <p>${U.esc(row.nowCalled || row.note || '')}</p>
            </div>
            <div class="tile__foot">
                ${U.statusTag(row.status)}
                <span class="pill pill--soft">${U.esc(TYPES[row.type] || row.type)}</span>
                <span class="grow"></span>
                <button type="button" class="icon-btn" data-edit="${U.esc(row.id)}" aria-label="Edit"><i class="fa-solid fa-pen"></i></button>
                <button type="button" class="icon-btn" data-toggle="${U.esc(row.id)}" aria-label="${row.status === 'published' ? 'Hide' : 'Publish'}">
                    <i class="fa-solid ${row.status === 'published' ? 'fa-eye-slash' : 'fa-cloud-arrow-up'}"></i></button>
                <button type="button" class="icon-btn" data-del="${U.esc(row.id)}" aria-label="Delete"><i class="fa-solid fa-trash-can"></i></button>
            </div>
        </article>`;
    }

    function wire(rows) {
        const byId = (id) => rows.find((r) => r.id === id);
        const view = document.getElementById('view');
        document.getElementById('emptyAdd')?.addEventListener('click', () => edit(null));
        view.querySelectorAll('[data-edit]').forEach((b) => b.addEventListener('click', (e) => { e.stopPropagation(); edit(byId(b.dataset.edit)); }));
        view.querySelectorAll('[data-toggle]').forEach((b) => b.addEventListener('click', (e) => { e.stopPropagation(); toggle(byId(b.dataset.toggle)); }));
        view.querySelectorAll('[data-del]').forEach((b) => b.addEventListener('click', (e) => { e.stopPropagation(); remove(byId(b.dataset.del)); }));
        view.querySelectorAll('.tile').forEach((tile) => {
            tile.addEventListener('click', (e) => { if (!e.target.closest('.icon-btn')) edit(byId(tile.dataset.id)); });
            tile.addEventListener('keydown', (e) => { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); edit(byId(tile.dataset.id)); } });
        });
        U.sortable(document.getElementById('grid'), '.tile', async (ids) => {
            await store.reorder('partners', ids);
            toast.success('Order saved', { id: 'ptn-order' });
            render();
        });
    }

    async function edit(record) {
        const data = await formLib.editModal({
            title: record ? `Edit ${record.name}` : 'Add a partner',
            subtitle: 'What the public cards and the cover checker show.',
            icon: 'fa-shield-heart',
            record,
            defaults: { status: 'published', type: 'insurer', tone: '' },
            html: F.section({
                fields: [
                    F.text({ name: 'name', label: 'Name', required: true, placeholder: 'Swasthya Sathi' }),
                    F.select({ name: 'type', label: 'Type', required: true, options: Object.entries(TYPES).map(([value, label]) => ({ value, label })) }),
                    F.text({ name: 'nowCalled', label: 'Now called', placeholder: 'Now Bajaj General Insurance', hint: 'Optional — for a renamed insurer or TPA.' }),
                    F.select({ name: 'tone', label: 'Tile colour', options: TONES, hint: 'Government schemes show as a coloured tile.' }),
                    F.media({ name: 'logo', label: 'Logo', hint: 'A transparent PNG on a white background works best.' }),
                    F.textarea({ name: 'note', label: 'Short description', rows: 2, wide: true, placeholder: 'West Bengal government health cover for families.' }),
                    F.textarea({ name: 'bring', label: 'What to bring', rows: 2, wide: true, placeholder: 'the Swasthya Sathi card and Aadhaar of the patient',
                        hint: 'Shown in “Check your cover”: “Bring … to the insurance desk.” Used for schemes.' }),
                    F.status({}),
                ],
            }),
        });
        if (!data) return;
        if (record) {
            await store.update('partners', record.id, data);
            toast.success(`${data.name} updated`);
        } else {
            await store.create('partners', data);
            toast.success(`${data.name} added`, { body: 'It goes to the end of the list — drag it where it belongs.' });
        }
        render();
    }

    async function toggle(row) {
        const next = row.status === 'published' ? 'hidden' : 'published';
        await store.update('partners', row.id, { status: next });
        toast.success(`${row.name} ${next === 'published' ? 'published' : 'hidden'}`);
        render();
    }

    async function remove(row) {
        const ok = await window.TMH.confirm({
            title: `Delete “${row.name}”?`,
            body: 'It disappears from every cashless list on the site. Hiding it keeps the record instead.',
            danger: true,
            confirmLabel: 'Delete partner',
        });
        if (!ok) return;
        const removed = await store.remove('partners', row.id);
        toast.success(`${row.name} deleted`, {
            undo: async () => { await store.restore('partners', removed.row, removed.index); render(); },
        });
        render();
    }
}());
