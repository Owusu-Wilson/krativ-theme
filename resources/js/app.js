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
