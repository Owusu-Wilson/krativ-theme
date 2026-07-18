import Alpine from 'alpinejs'

window.Alpine = Alpine

document.addEventListener('DOMContentLoaded', function () {
    let mainNavigation = document.getElementById('primary-navigation')
    let mainNavigationToggle = document.getElementById('primary-menu-toggle')

    if (mainNavigation && mainNavigationToggle) {
        mainNavigationToggle.addEventListener('click', function (e) {
            e.preventDefault()
            let mobileMenu = document.getElementById('mobile-menu')
            if (mobileMenu) {
                let expanded = mainNavigationToggle.getAttribute('aria-expanded') === 'true'
                mobileMenu.classList.toggle('hidden')
                mainNavigationToggle.setAttribute('aria-expanded', String(!expanded))
            }
        })
    }
})

Alpine.start()
