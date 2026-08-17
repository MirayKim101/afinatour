const setListHeight = (listSelector, itemSelector) => {
    const list = document.querySelector(listSelector);
    if (!list) return;

    const items = list.querySelectorAll(itemSelector);
    const gap = 40;

    if (items.length >= 2) {
        const height =
            items[0].offsetHeight +
            items[1].offsetHeight +
            gap;

        list.style.maxHeight = height + 'px';
    }
}


setListHeight('.list', '.special__item');
window.addEventListener('resize', () => {
    setListHeight('.list', '.special__item');
});
