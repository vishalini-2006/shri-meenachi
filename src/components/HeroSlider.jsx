import { useEffect, useState } from 'react'
import { Link } from 'react-router-dom'
import { ChevronLeft, ChevronRight } from 'lucide-react'
import SmartImage from './SmartImage.jsx'
import { MotifPanel } from './icons.jsx'
import { heroSlides } from '../data/content.js'

export default function HeroSlider() {
  const [index, setIndex] = useState(0)
  const count = heroSlides.length

  useEffect(() => {
    const t = setInterval(() => setIndex((i) => (i + 1) % count), 5000)
    return () => clearInterval(t)
  }, [count])

  const go = (n) => setIndex((n + count) % count)

  return (
    <section className="hero-slider" aria-roledescription="carousel" aria-label="Shri Kamachi highlights">
      <div className="hero-slider__track" style={{ transform: `translateX(-${index * 100}%)` }}>
        {heroSlides.map((slide, i) => (
          <div className="hero-slider__slide" key={slide.id} aria-hidden={i !== index}>
            <SmartImage
              className="hero-slider__img"
              src={slide.image}
              alt={slide.title}
              fallback={<MotifPanel motif={i === 1 ? 'wheel' : 'platter'} tone={i === 1 ? 'taxi' : 'catering'} />}
            />
            <div className="hero-slider__overlay" aria-hidden="true" />
            <div className="container hero-slider__content">
              <span className="hero-slider__kicker">{slide.kicker}</span>
              <h1 className="hero-slider__title">{slide.title}</h1>
              <p className="hero-slider__text">{slide.text}</p>
              <Link to={slide.cta.to} className={`btn ${slide.cta.tone}`}>
                <span className="btn-dot">→</span>
                {slide.cta.label}
              </Link>
            </div>
          </div>
        ))}
      </div>

      <button className="hero-slider__arrow prev" aria-label="Previous slide" onClick={() => go(index - 1)}>
        <ChevronLeft size={28} />
      </button>
      <button className="hero-slider__arrow next" aria-label="Next slide" onClick={() => go(index + 1)}>
        <ChevronRight size={28} />
      </button>

      <div className="hero-slider__dots">
        {heroSlides.map((slide, i) => (
          <button
            key={slide.id}
            className={`hero-slider__dot ${i === index ? 'active' : ''}`}
            aria-label={`Go to slide ${i + 1}`}
            onClick={() => setIndex(i)}
          />
        ))}
      </div>
    </section>
  )
}
