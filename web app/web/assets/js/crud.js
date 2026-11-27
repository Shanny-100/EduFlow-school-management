// Submit record forms to the JSON API; ordinary POST remains available if JavaScript is disabled.
document.addEventListener('submit', async (event) => {
    const form = event.target;
    if (!(form instanceof HTMLFormElement) || !form.elements.namedItem('crud_action')) {
        return;
    }

    const main = form.closest('main[data-api-resource]');
    if (!main) {
        return;
    }

    event.preventDefault();
    const fields = Object.fromEntries(new FormData(form).entries());
    const action = fields.crud_action;
    const method = action === 'create' ? 'POST' : action === 'update' ? 'PUT' : 'DELETE';
    const endpoint = `../../backend/api/${main.dataset.apiResource}.php`;

    try {
        const response = await fetch(endpoint, {
            method,
            credentials: 'same-origin',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(fields),
        });
        const result = await response.json();
        if (!response.ok) {
            throw new Error(result.error || 'The request could not be completed.');
        }

        window.location.reload();
    } catch (error) {
        let notice = main.querySelector('.api-error');
        if (!notice) {
            notice = document.createElement('div');
            notice.className = 'alert error api-error';
            main.insertBefore(notice, main.firstChild);
        }
        notice.textContent = error instanceof Error ? error.message : 'The request could not be completed.';
    }
});
