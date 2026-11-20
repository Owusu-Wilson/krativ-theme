import Alpine from 'alpinejs'
import intersect from '@alpinejs/intersect'
import collapse from '@alpinejs/collapse'
import AOS from 'aos'
import 'aos/dist/aos.css'

Alpine.plugin(intersect)
Alpine.plugin(collapse)
window.Alpine = Alpine

/**
 * Count-up component for stat numbers.
 * Accepts strings like "13+", "100%", "24,600m²+", "6", or non-numeric
 * like "Nationwide" (non-numeric values are shown unchanged).
 * Runs once when scrolled into view.
 */
Alpine.data('counter', (raw) => ({
  display: String(raw),
  run() {
    // Respect reduced motion
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
      return
    }
    const match = String(raw).match(/^([\d,]+)(.*)$/)
    if (!match) return
    const target = parseInt(match[1].replace(/,/g, ''), 10)
    const suffix = match[2]
    const format = (n) => n.toLocaleString('en-US') + suffix
    const duration = 1600
    const start = performance.now()
    this.display = format(0)
    const tick = (now) => {
      const p = Math.min((now - start) / duration, 1)
      const eased = 1 - Math.pow(1 - p, 4)
      this.display = format(Math.floor(eased * target))
      if (p < 1) requestAnimationFrame(tick)
      else this.display = format(target)
    }
    requestAnimationFrame(tick)
  },
}))

document.addEventListener('DOMContentLoaded', function () {
  AOS.init({
    duration: 700,
    easing: 'ease-out-cubic',
    once: true,
    offset: 80,
    disable: () => window.matchMedia('(prefers-reduced-motion: reduce)').matches,
  })
})

Alpine.start()

// Mixed-media hero. Manual navigation avoids unsolicited slide changes and extra player UI.
const hero = document.querySelector('[data-teg-carousel]')
if (hero) {
  const slides = [...hero.querySelectorAll('[data-teg-slide]')]
  const navigation = hero.querySelector('[data-teg-navigation]')
  const motion = window.matchMedia('(prefers-reduced-motion: reduce)')
  let active = 0
  const syncVideo = () => {
    slides.forEach((slide, index) => {
      const video = slide.querySelector('video')
      if (!video) return
      if (index === active && !document.hidden && !motion.matches && !navigator.connection?.saveData) {
        video.play().catch(() => {})
      } else video.pause()
    })
  }
  const show = (next) => {
    active = (next + slides.length) % slides.length
    slides.forEach((slide, index) => {
      slide.hidden = index !== active
      slide.inert = index !== active
    })
    hero.querySelectorAll('[data-teg-dot]').forEach((dot, index) => {
      dot.setAttribute('aria-current', String(index === active))
    })
    syncVideo()
  }
  if (navigation) {
    navigation.hidden = false
    hero.querySelectorAll('[data-teg-dot]').forEach((dot, index) => {
      dot.addEventListener('click', () => show(index))
    })
    hero.querySelector('[data-teg-prev]').addEventListener('click', () => show(active - 1))
    hero.querySelector('[data-teg-next]').addEventListener('click', () => show(active + 1))
    navigation.addEventListener('keydown', (event) => {
      if (event.key === 'ArrowLeft' || event.key === 'ArrowRight') {
        event.preventDefault()
        show(active + (event.key === 'ArrowLeft' ? -1 : 1))
      }
    })
  }
  document.addEventListener('visibilitychange', syncVideo)
  motion.addEventListener('change', syncVideo)
  syncVideo()
}
