const aboutTriggerShow = (sectionSelector) => {
    const section = document.querySelector(sectionSelector);
    if (!section) return

    const advantages = section.querySelector('.content__info-advantages');
    if (!advantages) return

    const bird = section.querySelector('.bird');

    const observer = new IntersectionObserver((entries) => {

        entries.forEach(entry => {

            if (entry.isIntersecting) {

                advantages.classList.add('active');

                setTimeout(() => {
                    bird.classList.add('active');
                }, 600);

                observer.unobserve(section);

            }

        });

    }, {threshold: 0.3});

    observer.observe(section);

}

const animateAboutImage = (selector) => {
    const section = document.querySelector(selector)
    if (!section) return

    const triggerToggle = section.querySelector('.content__image-info')
    if (!triggerToggle) return

    const animateContainer = section.querySelector('.content__image')
    if (!animateContainer) return

    const toggle = () => {
        animateContainer.classList.toggle('active')
    }

    triggerToggle.addEventListener('click', toggle)

}

const createCardSlider = (selector) => {
    const container = document.querySelector(selector);
    if (!container) return;

    const items = [...container.querySelectorAll('a')];
    if (!items.length) return;

    const VISIBLE_COUNT = 3;
    const ANIMATION_DURATION = 450;

    let activeIndex = 0;
    let isAnimating = false;

    const getOffset = () => {
        return window.innerWidth <= 767 ? 15 : 20;
    };

    const normalize = (index) => {
        const length = items.length;
        return ((index % length) + length) % length;
    };

    const setTransition = (item, value) => {
        item.style.transition = value;
    };

    const resetItemState = (item) => {
        item.style.opacity = '1';
        item.style.pointerEvents = 'auto';
        item.style.visibility = 'visible';
    };

    const render = (newActiveIndex = activeIndex) => {
        const OFFSET = getOffset();

        activeIndex = normalize(newActiveIndex);

        items.forEach((item, i) => {
            const relativeIndex = normalize(i - activeIndex);

            if (relativeIndex >= VISIBLE_COUNT) {
                item.style.opacity = '0';
                item.style.pointerEvents = 'none';
                item.style.visibility = 'hidden';
                item.style.zIndex = '0';
                item.style.transform = `
                    translate(${OFFSET * 2}px, ${OFFSET * 2}px)
                    scale(0.9)
                    rotate(0deg)
                `;
                return;
            }

            const offset = relativeIndex * OFFSET;
            const scale = 1 - relativeIndex * 0.03;

            item.style.visibility = 'visible';
            item.style.pointerEvents = 'auto';
            item.style.opacity = '1';
            item.style.zIndex = String(10 - relativeIndex);
            item.style.transform = `
                translate(${offset}px, ${offset}px)
                scale(${scale})
                rotate(0deg)
            `;
        });
    };

    const animateTo = (nextIndex, direction = 'next') => {
        if (isAnimating) return;

        const normalizedNextIndex = normalize(nextIndex);
        if (normalizedNextIndex === activeIndex) return;

        isAnimating = true;

        const currentTopCard = items[activeIndex];

        if (!currentTopCard) {
            render(normalizedNextIndex);
            isAnimating = false;
            return;
        }

        currentTopCard.style.zIndex = '30';
        currentTopCard.style.pointerEvents = 'none';
        currentTopCard.style.visibility = 'visible';
        currentTopCard.style.opacity = '1';

        setTransition(
            currentTopCard,
            `transform ${ANIMATION_DURATION}ms ease, opacity ${ANIMATION_DURATION}ms ease`
        );

        const dir = direction === 'prev' ? -1 : 1;

        currentTopCard.style.transform = `
            translate(${120 * dir}px, 40px)
            rotate(${12 * dir}deg)
            scale(0.92)
        `;

        currentTopCard.style.opacity = '0';

        setTimeout(() => {
            setTransition(currentTopCard, 'none');
            resetItemState(currentTopCard);

            render(normalizedNextIndex);

            requestAnimationFrame(() => {
                items.forEach((item) => {
                    setTransition(
                        item,
                        `transform ${ANIMATION_DURATION}ms ease, opacity ${ANIMATION_DURATION}ms ease`
                    );
                });

                isAnimating = false;
            });
        }, ANIMATION_DURATION);
    };


    window.addEventListener('resize', () => {
        render();
    });

    render(activeIndex);

    requestAnimationFrame(() => {
        items.forEach((item) => {
            setTransition(
                item,
                `transform ${ANIMATION_DURATION}ms ease, opacity ${ANIMATION_DURATION}ms ease`
            );
        });
    });

    return {
        animateTo,
    };
};

const createYearPicker = (selector, onChange) => {
    const root = document.querySelector(selector)
    if (!root) return

    const list = root.querySelector('#list')
    const btnUp = root.querySelector('#up')
    const btnDown = root.querySelector('#down')
    const viewport = root.querySelector('.picker__viewport')

    if (!list || !btnUp || !btnDown || !viewport) return

    const imageItems = document.querySelectorAll('.info__images .image')
    const years = [...imageItems].map(item => item.dataset.year)

    if (!years.length) return

    let activeIndex = 0
    let scroll = 0
    let isAnimating = false

    const visibleCount = 9

    const getConfig = () => {
        const isMobile = window.innerWidth <= 767

        return {
            baseFontSize: isMobile ? 40 : 100,
            step: isMobile ? 10 : 20,
            itemHeight: isMobile ? 57 : 104
        }
    }

    const normalize = (index) => {
        const length = years.length
        return ((index % length) + length) % length
    }

    const createItems = () => {
        for (let i = 0; i < visibleCount; i++) {
            const el = document.createElement('div')
            el.className = 'picker__item'
            list.appendChild(el)
        }
    }

    let items = []

    const cacheItems = () => {
        items = [...list.querySelectorAll('.picker__item')]
    }

    const easeOutCubic = (t) => {
        return 1 - Math.pow(1 - t, 3)
    }

    const render = () => {
        const {baseFontSize, step, itemHeight} = getConfig()

        const baseIndex = Math.floor(scroll)

        const viewportHeight = viewport.offsetHeight
        const centerOffset = viewportHeight / 2 - itemHeight / 2

        items.forEach((el, i) => {
            const index = baseIndex + i - Math.floor(visibleCount / 2)
            const realIndex = normalize(index)

            const offset = index - scroll

            const y = offset * itemHeight
            const rotate = offset * 8

            const fontSize = Math.max(16, baseFontSize - Math.abs(offset) * step)

            const opticalFix = (baseFontSize - fontSize) / 2

            const opacity = Math.max(0.2, 1 - Math.abs(offset) * 0.25)

            const isActive = Math.round(offset) === 0

            el.innerText = years[realIndex]

            el.style.transform = `
                translateY(${y + centerOffset + opticalFix}px)
                rotateX(${rotate}deg)
            `

            el.style.fontSize = `${fontSize}px`
            el.style.opacity = opacity

            el.classList.toggle('active', isActive)
        })
    }

    const animateTo = (target) => {
        if (isAnimating) return

        isAnimating = true

        const start = scroll
        const duration = 300
        const startTime = performance.now()

        const tick = (now) => {
            const elapsed = now - startTime
            const progress = Math.min(elapsed / duration, 1)

            const eased = easeOutCubic(progress)

            scroll = start + (target - start) * eased

            render()

            if (progress < 1) {
                requestAnimationFrame(tick)
            } else {
                scroll = target
                render()
                isAnimating = false

                onChange && onChange(normalize(Math.round(target)))
            }
        }

        requestAnimationFrame(tick)
    }

    const bindEvents = () => {
        btnUp.onclick = () => {
            if (isAnimating) return
            activeIndex--
            animateTo(activeIndex)
            onChange && onChange(normalize(activeIndex), 'prev')
        }

        btnDown.onclick = () => {
            if (isAnimating) return
            activeIndex++
            animateTo(activeIndex)
            onChange && onChange(normalize(activeIndex), 'next')
        }
    }

    const handleResize = () => {
        render()
    }

    window.addEventListener('resize', handleResize)

    const init = () => {
        createItems()
        cacheItems()
        bindEvents()
        render()

        onChange && onChange(activeIndex)
    }

    init()
}

const cardSlider = createCardSlider('.about__slider .info__images');

createYearPicker('.about__slider .picker', (index, direction) => {
    cardSlider.animateTo(index, direction);
});

aboutTriggerShow('.about__index');

animateAboutImage('.about')


const showText = () => {
    const btnMore = document.querySelector('.about .text__more')
    const container = document.querySelector('.about .text__caption')

    if (!btnMore || !container) return

    const paragraphs = container.querySelectorAll('p')

    if (paragraphs.length < 4) {
        btnMore.style.display = 'none'
        return
    }

    btnMore.addEventListener('click', () => {
        container.classList.toggle('active')

        if (container.classList.contains('active')) {
            btnMore.firstChild.textContent = 'Скрыть '
        } else {
            btnMore.firstChild.textContent = 'Читать далее '
        }
    })
}

showText()
