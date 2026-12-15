import { Quote } from 'lucide-react'
import { testimonials } from '../data/content.js'

export default function Testimonials() {
  return (
    <div className="testi-wrap">
      <span className="eyebrow on-dark">Testimonials</span>
      <h2 className="heading-lg on-dark">What families &amp; riders say</h2>
      <div className="testi-grid">
        {testimonials.map((t) => (
          <div className="testi-card" key={t.name}>
            <Quote size={22} color="var(--gold-400)" />
            <p>{t.quote}</p>
            <div>
              <strong>{t.name}</strong>
              <small>{t.context}</small>
            </div>
          </div>
        ))}
      </div>
    </div>
  )
}
