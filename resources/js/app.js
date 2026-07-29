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
 * Accepts strings like "13+", "100%", "6", or non-numeric like "Nationwide"
 * (non-numeric values are shown unchanged). Runs once when scrolled into view.
 */
Alpine.data('counter', (raw) => ({
  display: String(raw),
  run() {
    const match = String(raw).match(/^(\d+)(.*)$/)
    if (!match) return
    const target = parseInt(match[1], 10)
    const suffix = match[2]
    const duration = 1600
    const start = performance.now()
    this.display = '0' + suffix
    const tick = (now) => {
      const p = Math.min((now - start) / duration, 1)
      const eased = 1 - Math.pow(1 - p, 4)
      this.display = Math.floor(eased * target) + suffix
      if (p < 1) requestAnimationFrame(tick)
      else this.display = target + suffix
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
