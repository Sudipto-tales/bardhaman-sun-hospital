/* =========================================================
   Home page — section editor.

   One collapsible card per [data-section] block in
   the home page. Sections can be hidden or reordered; the
   fields inside are whatever that block actually renders.

   Blocks that draw from another list (doctors, articles, lab
   tests, testimonials, FAQs) expose their heading and a limit
   here, and link out to the list itself. A screen that lets
   you edit the same doctor in two places is a screen that
   will disagree with itself.
   ========================================================= */
(function () {
    'use strict';

    const { util: U, store, fields: F, form: formLib, layout, toast, media } = window.TMH;

    /* The public site's root, absolute — see core/layout.js. */
    const SITE = window.TMH.api.base;

    let page = null;
    let ctrl = null;
    let order = null;

    window.TMH.boot(init);

    async function init() {
        page = await store.get('pages', 'home');

        document.getElementById('pageHead').innerHTML = layout.pageHead({
            crumb: [{ label: 'Pages', href: 'pages' }, { label: 'Home Page' }],
            title: 'Home',
            accent: 'Page',
            sub: 'Fifteen sections, in the order they appear on the home page. Drag a card to move a section; switch it off to hide it.',
            actions: `
                <a class="btn btn--ghost" href="${SITE}" target="_blank" rel="noopener">
                    <i class="fa-solid fa-arrow-up-right-from-square"></i> View page</a>`,
        });

        document.getElementById('view').innerHTML = markup();

        F.wireSections(document, (keys) => {
            order = keys;
            toast.info('Section order changed', { body: 'Save to apply it to the public page.' });
        });

        ctrl = formLib.create({
            el: '#pageForm',
            bar: '#formBar',
            onCancel: () => location.reload(),
            onSave: save,
        });

        ctrl.bind(U.flattenSections(page));
        media.wire(document);
    }

    const S = (key) => U.sectionData(page, key);
    const on = (key) => U.sectionEnabled(page, key);

    /* A block whose content lives in another list. */
    const linked = (label, href, note) => F.mirror({
        label: 'Content source', value: note, href, source: label,
    });

    const SECTIONS = {
        hero: () => F.sect({
            key: 'hero', label: 'Welcome banner', open: true, enabled: true,
            sub: 'The video hero with the door-opening animation. The hospital name comes from General settings.',
            fields: [
                F.text({ name: 'hero.welcome', label: 'Small line above the name', placeholder: 'Welcome to' }),
                F.textarea({ name: 'hero.lead', label: 'Standfirst', rows: 2,
                    hint: '{beds} and {doctors} are replaced with the live numbers.' }),
                F.text({ name: 'hero.primaryLabel', label: 'Booking button label' }),
                F.text({ name: 'hero.ghostLabel', label: 'Doctors button label' }),
            ],
        }),
        today: () => F.sect({
            key: 'today', label: 'Today at the hospital', enabled: on('today'),
            sub: 'Live open/closed tiles: emergency, OPD, lab, visiting hours.',
            fields: [
                F.text({ name: 'today.title', label: 'Heading' }),
                F.text({ name: 'today.lead', label: 'Standfirst' }),
                linked('Counters & Numbers', 'stats', 'Ambulance and ICU numbers come from the counters'),
            ],
        }),
        about: () => F.sect({
            key: 'about', label: 'About & mission', enabled: on('about'),
            fields: [
                F.text({ name: 'about.title', label: 'Heading', wide: true }),
                F.textarea({ name: 'about.body', label: 'Intro paragraph', rows: 3 }),
                F.repeater({ name: 'about.mission', label: 'Mission points', cols: 1, addLabel: 'Add a point',
                    fields: [{ key: 'text', placeholder: 'To provide hope, care & cure.' }] }),
                F.textarea({ name: 'about.vision', label: 'Vision statement', rows: 3 }),
            ],
        }),
        specialities: () => F.sect({
            key: 'specialities', label: 'Specialities explorer', enabled: on('specialities'),
            fields: [
                F.text({ name: 'specialities.title', label: 'Heading', hint: '{count} is replaced with the number of departments.' }),
                F.text({ name: 'specialities.lead', label: 'Standfirst' }),
                linked('Departments', 'departments', `${store.allSync('departments').length} departments`),
            ],
        }),
        facilities: () => F.sect({
            key: 'facilities', label: 'Facilities', enabled: on('facilities'),
            fields: [
                F.text({ name: 'facilities.title', label: 'Heading' }),
                F.text({ name: 'facilities.lead', label: 'Standfirst' }),
                linked('Facilities', 'facilities', `${store.allSync('facilities').length} facilities — the first seven show as tiles`),
            ],
        }),
        doctors: () => F.sect({
            key: 'doctors', label: 'Doctors strip', enabled: on('doctors'),
            fields: [
                F.text({ name: 'doctors.title', label: 'Heading', wide: true }),
                linked('Doctors', 'doctors', `${store.allSync('doctors').filter((d) => d.status === 'published').length} published doctors`),
            ],
        }),
        visit: () => F.sect({
            key: 'visit', label: 'Your visit, step by step', enabled: on('visit'),
            fields: [
                F.text({ name: 'visit.title', label: 'Heading' }),
                F.text({ name: 'visit.lead', label: 'Standfirst' }),
                F.repeater({ name: 'visit.steps', label: 'Steps', cols: 2, max: 5, addLabel: 'Add a step',
                    fields: [{ key: 'title', label: 'Step' }, { key: 'text', type: 'textarea', label: 'Text' }] }),
            ],
        }),
        packages: () => F.sect({
            key: 'packages', label: 'Health checks & lab tests', enabled: on('packages'),
            fields: [
                F.text({ name: 'packages.title', label: 'Heading' }),
                F.text({ name: 'packages.lead', label: 'Standfirst' }),
                linked('Lab Tests', 'lab-tests', `${store.allSync('lab-tests').length} tests and packages`),
            ],
        }),
        insurance: () => F.sect({
            key: 'insurance', label: 'Cashless partners', enabled: on('insurance'),
            fields: [
                F.text({ name: 'insurance.title', label: 'Heading' }),
                F.text({ name: 'insurance.lead', label: 'Standfirst' }),
                linked('Partners', 'partners', 'Logos and schemes come from the Partners list'),
            ],
        }),
        stories: () => F.sect({
            key: 'stories', label: 'Patient reviews', enabled: on('stories'),
            fields: [
                F.text({ name: 'stories.title', label: 'Heading', wide: true }),
                linked('Testimonials', 'testimonials', `${store.allSync('testimonials').length} testimonials`),
            ],
        }),
        emergency: () => F.sect({
            key: 'emergency', label: 'Emergency & map', enabled: on('emergency'),
            fields: [
                F.text({ name: 'emergency.title', label: 'Heading', wide: true }),
                F.repeater({ name: 'emergency.steps', label: 'Steps', cols: 2, max: 4, addLabel: 'Add a step',
                    fields: [{ key: 'title', label: 'Step' }, { key: 'text', type: 'textarea', label: 'Text' }] }),
                linked('Contact Details', 'settings-contact', 'Number and map come from Settings'),
            ],
        }),
        articles: () => F.sect({
            key: 'articles', label: 'Health tips', enabled: on('articles'),
            fields: [
                F.text({ name: 'articles.title', label: 'Heading' }),
                F.number({ name: 'articles.limit', label: 'How many to show', min: 1, max: 12 }),
                linked('Blog', 'blog', `${store.allSync('posts').filter((p) => p.status === 'published').length} published posts`),
            ],
        }),
        faq: () => F.sect({
            key: 'faq', label: 'FAQ', enabled: on('faq'),
            fields: [
                F.text({ name: 'faq.title', label: 'Heading', wide: true }),
                linked('FAQs', 'faqs', `${store.allSync('faqs').filter((f) => f.group === 'home').length} questions in the Home group`),
            ],
        }),
        contact: () => F.sect({
            key: 'contact', label: 'Booking form', enabled: on('contact'),
            fields: [
                F.text({ name: 'contact.title', label: 'Heading' }),
                F.textarea({ name: 'contact.lead', label: 'Standfirst', rows: 2 }),
                linked('Appointments', 'appointments', 'Requests land in Appointments and Enquiries'),
            ],
        }),
        partners: () => F.sect({
            key: 'partners', label: 'Partner logos carousel', enabled: on('partners'),
            fields: [F.text({ name: 'partners.title', label: 'Heading', wide: true })],
        }),
    };

    function markup() {
        const keys = (page.sections || []).map((x) => x.key).filter((k) => SECTIONS[k]);
        Object.keys(SECTIONS).forEach((k) => { if (!keys.includes(k)) keys.push(k); });
        return `
        <form id="pageForm" novalidate>
            ${keys.map((k) => SECTIONS[k]()).join('')}

            <article class="card mt-6">
                ${F.seo({ optional: true, titlePlaceholder: 'The Sun Hospital — Multispeciality Hospital in Bardhaman' })}
                ${F.bar({ singleSave: true, saveLabel: 'Save home page' })}
            </article>
        </form>`;
    }

    async function save(flat) {
        const next = U.applySections(page, flat, order);
        page = await store.update('pages', 'home', next);
        order = null;
        const hidden = page.sections.filter((s) => !s.enabled).length;
        toast.success('Home page saved', {
            body: hidden ? `${hidden} section${hidden === 1 ? '' : 's'} hidden from visitors.` : '',
            action: { label: 'View page', href: `${SITE}` },
        });
    }
}());
