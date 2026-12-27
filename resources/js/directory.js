const search = document.querySelector('.directory-search');
const items = document.querySelector('#directory-items');

if (search && items) {
    const input = search.querySelector('input');
    const clear = search.querySelector('[data-clear]');
    const groups = items.querySelectorAll('.directory-group');
    const normalize = value => value.toLowerCase().replace(/[^a-z0-9]/g, '');

    function filter() {
        const query = normalize(input.value);
        let matches = 0;
        for (const group of groups) {
            let inGroup = 0;
            const groupMatch = normalize(group.querySelector('h2').textContent).includes(query);
            for (const item of group.querySelectorAll('.directory-list > a')) {
                item.hidden = !groupMatch && !normalize(item.textContent).includes(query);
                if (!item.hidden) inGroup++;
            }
            group.hidden = !inGroup;
            matches += inGroup;
        }
        clear.hidden = !input.value;
        items.querySelector('.no-results').hidden = !!matches;
        search.querySelector('[role="status"]').textContent = matches + (matches === 1 ? ' match' : ' matches');
    }

    input.addEventListener('input', filter);
    clear.addEventListener('click', () => {
        input.value = '';
        filter();
        input.focus();
    });
    search.hidden = false;
    filter();
}
