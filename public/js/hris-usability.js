(function () {
    function initProfiles() {
        const tabs = document.querySelector('[data-profile-tabs]');
        if (!tabs) return;
        const buttons = Array.from(tabs.querySelectorAll('[data-profile-tab]'));
        const panels = Array.from(document.querySelectorAll('[data-profile-panel]'));
        function select(name) {
            if (!buttons.some(button => button.dataset.profileTab === name)) name = 'summary';
            buttons.forEach(button => button.setAttribute('aria-pressed', String(button.dataset.profileTab === name)));
            panels.forEach(panel => { panel.hidden = panel.dataset.profilePanel !== name; });
        }
        tabs.hidden = false;
        select(location.hash.replace('#profil-', ''));
        buttons.forEach(button => button.addEventListener('click', function () {
            history.replaceState(null, '', '#profil-' + button.dataset.profileTab);
            select(button.dataset.profileTab);
        }));
        window.addEventListener('hashchange', () => select(location.hash.replace('#profil-', '')));
    }
    function initCards() {
        document.querySelectorAll('table[data-mobile-cards]').forEach(function (table) {
            const labels = Array.from(table.tHead?.rows[0]?.cells || []).map(cell => cell.textContent.trim() || 'Aksi');
            Array.from(table.tBodies).forEach(body => Array.from(body.rows).forEach(row => {
                if (row.cells.length !== labels.length) return;
                Array.from(row.cells).forEach((cell, index) => { cell.dataset.label = labels[index]; });
            }));
            table.classList.add('cards-ready');
        });
    }
    function initForms() {
        const errors = window.hrisFormErrors || {};
        let firstInvalid = null;
        document.querySelectorAll('form').forEach(function (form) {
            if ((form.getAttribute('method') || 'get').toLowerCase() === 'get') return;
            const handled = new Set();
            form.querySelectorAll('input[name]:not([type=hidden]),select[name],textarea[name]').forEach(function (field) {
                const name = field.name.replace(/\[\]$/, '');
                if (!name) return;
                const label = field.closest('label') || field.parentElement.querySelector(':scope > label');
                if (label && !label.contains(field)) {
                    if (!field.id) field.id = 'field-' + name.replace(/[^a-zA-Z0-9_-]/g, '-') + '-' + Math.random().toString(36).slice(2, 8);
                    if (!label.htmlFor) label.htmlFor = field.id;
                    if (field.required && !label.textContent.includes('*') && !label.querySelector('.required-mark')) {
                        const mark = document.createElement('span');
                        mark.className = 'required-mark';
                        mark.textContent = ' *';
                        mark.setAttribute('aria-hidden', 'true');
                        label.appendChild(mark);
                    }
                }
                const key = Object.keys(errors).find(k => k === name || k.startsWith(name + '.'));
                if (!key || handled.has(name)) return;
                handled.add(name);
                field.setAttribute('aria-invalid', 'true');
                if (!firstInvalid) firstInvalid = field;
                if (field.nextElementSibling?.matches('[role=alert]')) return;
                const message = document.createElement('p');
                message.className = 'field-error';
                message.id = 'error-' + name.replace(/[^a-zA-Z0-9_-]/g, '-');
                message.setAttribute('role', 'alert');
                message.textContent = errors[key][0];
                field.insertAdjacentElement('afterend', message);
                field.setAttribute('aria-describedby', message.id);
            });
        });
        if (firstInvalid) {
            const panel = firstInvalid.closest('[data-profile-panel]');
            if (panel?.hidden) {
                const button = Array.from(document.querySelectorAll('[data-profile-tab]'))
                    .find(b => b.dataset.profileTab === panel.dataset.profilePanel);
                if (button) button.click();
            }
            let parent = firstInvalid.parentElement;
            while (parent) {
                if (parent.tagName === 'DETAILS') parent.open = true;
                parent = parent.parentElement;
            }
            firstInvalid.focus({ preventScroll: true });
            firstInvalid.scrollIntoView({ block: 'center' });
        }
    }
    function initFormSections() {
        document.querySelectorAll('[data-form-sections]').forEach(function (form) {
            const sections = Array.from(form.querySelectorAll(':scope > section'));
            if (sections.length < 2) return;
            const nav = document.createElement('nav');
            nav.className = 'workspace-jumps';
            nav.setAttribute('aria-label', 'Bagian formulir');
            sections.forEach(function (section, index) {
                const heading = section.querySelector('h2');
                if (!heading) return;
                if (!section.id) section.id = 'form-section-' + (index + 1);
                const link = document.createElement('a');
                link.href = '#' + section.id;
                link.textContent = heading.textContent.trim();
                nav.appendChild(link);
            });
            form.prepend(nav);
        });
    }
    function initApprovalFilter() {
        const filter = document.querySelector('[data-approval-filter]');
        if (!filter) return;
        filter.addEventListener('change', function () {
            document.querySelectorAll('[data-approval-type]').forEach(row => {
                row.hidden = Boolean(filter.value && row.dataset.approvalType !== filter.value);
            });
        });
    }
    document.addEventListener('DOMContentLoaded', function () {
        initProfiles();
        initCards();
        initForms();
        initFormSections();
        initApprovalFilter();
    });
}());
