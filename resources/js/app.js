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

// Mixed-media hero. Auto-advances on the saved "Slide Stay Time"; each slide
// enters with its own saved "Slide Transition". Manual navigation and keyboard
// focus restart the timer so a visitor never loses the slide they just picked.
const hero = document.querySelector('[data-teg-carousel]')
if (hero) {
  const slides = [...hero.querySelectorAll('[data-teg-slide]')]
  const navigation = hero.querySelector('[data-teg-navigation]')
  const motion = window.matchMedia('(prefers-reduced-motion: reduce)')
  const stayMs = () => Math.max(2, Number(hero.dataset.duration) || 6) * 1000
  const transitionMs = 700
  let active = 0
  let timer = 0
  let busy = false
  let paused = false

  const clearTimer = () => {
    window.clearTimeout(timer)
    timer = 0
  }
  const schedule = () => {
    clearTimer()
    if (slides.length < 2 || document.hidden || paused) return
    timer = window.setTimeout(() => show(active + 1), stayMs())
  }
  const syncVideo = () => {
    slides.forEach((slide, index) => {
      const video = slide.querySelector('video')
      if (!video) return
      if (index === active && !document.hidden && !motion.matches && !navigator.connection?.saveData) {
        video.play().catch(() => {})
      } else video.pause()
    })
  }
  const setDots = () => {
    hero.querySelectorAll('[data-teg-dot]').forEach((dot, index) => {
      dot.setAttribute('aria-current', String(index === active))
    })
  }
  const finish = (outgoing, incoming) => {
    outgoing.hidden = true
    outgoing.inert = true
    outgoing.classList.remove('is-leaving')
    incoming.classList.remove('is-entering')
    delete hero.dataset.transitioning
    busy = false
    syncVideo()
    schedule()
  }
  const show = (next) => {
    if (busy) return
    const target = (next + slides.length) % slides.length
    if (target === active) {
      schedule()
      return
    }
    const previous = active
    active = target
    clearTimer()
    const outgoing = slides[previous]
    const incoming = slides[active]
    setDots()
    if (motion.matches || slides.length < 2) {
      outgoing.hidden = true
      outgoing.inert = true
      incoming.hidden = false
      incoming.inert = false
      syncVideo()
      schedule()
      return
    }
    busy = true
    hero.dataset.transitioning = 'true'
    hero.style.setProperty('--teg-transition-ms', transitionMs + 'ms')
    outgoing.classList.add('is-leaving')
    incoming.hidden = false
    incoming.inert = false
    incoming.classList.remove('is-entering')
    void incoming.offsetWidth // restart the keyframes on repeat visits
    incoming.classList.add('is-entering')
    window.setTimeout(() => finish(outgoing, incoming), transitionMs)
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
    navigation.addEventListener('mouseenter', () => { paused = true; clearTimer() })
    navigation.addEventListener('mouseleave', () => { paused = false; schedule() })
  }
  hero.addEventListener('focusin', () => { paused = true; clearTimer() })
  hero.addEventListener('focusout', (event) => {
    if (!hero.contains(event.relatedTarget)) {
      paused = false
      schedule()
    }
  })
  document.addEventListener('visibilitychange', () => {
    syncVideo()
    if (document.hidden) clearTimer()
    else schedule()
  })
  motion.addEventListener('change', syncVideo)
  syncVideo()
  schedule()
}
