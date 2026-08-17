const openMenu = (btnSelector, menuSelector) => {

    const toggleBtn = document.querySelector(btnSelector)
    const menu = document.querySelector(menuSelector)

    if (!toggleBtn || !menu) return

    toggleBtn.addEventListener('click', () => {
        menu.classList.toggle('active')
    })

}
openMenu('.menu__btn', '.menu__content')
openMenu('.about__menu-btn', '.about__menu-nav')
openMenu('.about__menu-btn.mobile', '.about__menu-nav.mobile')
openMenu('.header__mobile-burger', '.header__mobile-content')



