const accordionInit = (selector, singleOpen = true) => {
    const accordions = document.querySelectorAll(selector)
    if (!accordions.length) return

    accordions.forEach(accordion => {
        const items = accordion.querySelectorAll('.item')
        if (!items.length) return

        items.forEach(item => {
            const header = item.querySelector('.item__header')
            const content = item.querySelector('.item__content')

            if (!header || !content) return

            header.addEventListener('click', () => {
                const isOpen = item.classList.contains('active')

                if (singleOpen) {
                    items.forEach(i => {
                        if (i !== item) {
                            const c = i.querySelector('.item__content')
                            if (!c) return

                            c.style.height = c.scrollHeight + 'px'
                            requestAnimationFrame(() => {
                                c.style.height = '0px'
                            })

                            i.classList.remove('active')
                        }
                    })
                }

                if (isOpen) {
                    content.style.height = content.scrollHeight + 'px'
                    requestAnimationFrame(() => {
                        content.style.height = '0px'
                    })

                    item.classList.remove('active')
                } else {
                    item.classList.add('active')
                    content.style.height = content.scrollHeight + 'px'
                }
            })
        })
    })
}


accordionInit('.services__information .content__list')
