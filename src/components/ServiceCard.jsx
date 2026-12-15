import { Link } from 'react-router-dom'
import { Check, UtensilsCrossed, CarFront } from 'lucide-react'

export default function ServiceCard({ service }) {
  const Icon = service.kind === 'taxi' ? CarFront : UtensilsCrossed
  return (
    <article className={`service-card ${service.kind}`}>
      <Icon className="service-card__icon" strokeWidth={1.4} />
      <div>
        <span className="tag-pill" style={{ background: 'rgba(244,236,224,0.12)', color: 'var(--on-dark)' }}>
          {service.kind === 'taxi' ? 'Call Taxi' : 'Catering'}
        </span>
        <h3 className="heading-md on-dark" style={{ marginTop: 12 }}>{service.title}</h3>
      </div>
      <p className="body-text on-dark">{service.summary}</p>
      <ul>
        {service.points.map((p) => (
          <li key={p}><Check size={16} strokeWidth={2.4} />{p}</li>
        ))}
      </ul>
      <Link to="/services" className="btn ghost" style={{ color: 'var(--on-dark)', marginTop: 'auto' }}>
        <span className="btn-dot" style={{ color: 'var(--on-dark)' }}>→</span>
        Learn more
      </Link>
    </article>
  )
}
