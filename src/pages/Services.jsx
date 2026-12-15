import { Link } from 'react-router-dom'
import PageHero from '../components/PageHero.jsx'
import FleetCard from '../components/FleetCard.jsx'
import SmartImage from '../components/SmartImage.jsx'
import { MotifPanel } from '../components/icons.jsx'
import { Check } from 'lucide-react'
import { cateringOccasions, taxiFleet, taxiRoutes } from '../data/content.js'

const cateringFeatures = [
  'Free menu tasting for orders above 200 guests',
  'Live counters: chaat, dosai, jalebi, ice cream',
  'Traditional banana-leaf service or buffet, your choice',
  'Thamboolam & return-gift packing included',
]
const taxiFeatures = [
  'Fixed fare quoted before you confirm',
  'Verified, uniformed drivers with ID badges',
  'GPS-tracked trips, shared with the office',
  'Advance booking for weddings & early flights',
]

export default function Services() {
  return (
    <>
      <PageHero eyebrow="Services" title="Everything under the Shri Kamachi name" crumb="Services" />

      <section className="section" id="catering">
        <div className="container">
          <div className="split-block">
            <div>
              <span className="tag-pill catering">Catering</span>
              <h2 className="heading-lg" style={{ marginTop: 14 }}>Event catering, planned around your guest list</h2>
              <p className="body-text" style={{ margin: '16px 0 22px' }}>
                Every order starts with a headcount and a date. From there our team plans the kitchen roster,
                the counter list and the serving format, and stays on-site until the last plate is cleared.
              </p>
              <ul className="stack-gap-sm" style={{ marginBottom: 26 }}>
                {cateringFeatures.map((f) => (
                  <li key={f} style={{ display: 'flex', gap: 10, fontSize: '0.94rem', color: 'var(--ink-800)' }}>
                    <Check size={18} color="var(--gold-600)" style={{ flexShrink: 0, marginTop: 2 }} />{f}
                  </li>
                ))}
              </ul>
              <div style={{ display: 'flex', gap: 12, flexWrap: 'wrap' }}>
                <Link to="/menu" className="btn"><span className="btn-dot">→</span>View full menu</Link>
                <Link to="/contact" className="btn outline">Get a quote</Link>
              </div>
            </div>
            <SmartImage
              className="split-block__img"
              src="https://xiadot.com/shrikamachi/images/gallery/3.jpg"
              alt="Banana-leaf wedding lunch spread, full table"
              fallback={<MotifPanel motif="platter" tone="catering" label="Wedding lunch, 800 guests" className="split-block__img" />}
            />
          </div>

          <div style={{ marginTop: 48 }}>
            <span className="eyebrow">Occasions We Cater</span>
            <div className="occasion-strip" style={{ marginTop: 16 }}>
              {cateringOccasions.map((o) => <span key={o}>{o}</span>)}
            </div>
          </div>
        </div>
      </section>

      <section className="section" id="taxi" style={{ background: 'var(--ink-950)' }}>
        <div className="container">
          <div className="split-block reverse">
            <SmartImage
              className="split-block__img"
              src="https://xiadot.com/shrikamachi/images/taxi/taxi-2.jpg"
              alt="Wedding-day tempo traveller ready for guest pickups"
              fallback={<MotifPanel motif="wheel" tone="taxi" label="Fleet dispatch, 24/7" className="split-block__img" />}
            />
            <div>
              <span className="tag-pill taxi">Call Taxi</span>
              <h2 className="heading-lg on-dark" style={{ marginTop: 14 }}>A reliable ride, any hour of the day</h2>
              <p className="body-text on-dark" style={{ margin: '16px 0 22px' }}>
                Call the dispatch line or book online — we confirm the vehicle, the driver, and the fare
                before the car leaves our yard, whether it's a 6 AM airport run or a wedding-week fleet.
              </p>
              <ul className="stack-gap-sm" style={{ marginBottom: 26 }}>
                {taxiFeatures.map((f) => (
                  <li key={f} style={{ display: 'flex', gap: 10, fontSize: '0.94rem', color: 'var(--on-dark-muted)' }}>
                    <Check size={18} color="var(--teal-500)" style={{ flexShrink: 0, marginTop: 2 }} />{f}
                  </li>
                ))}
              </ul>
              <Link to="/contact" className="btn taxi"><span className="btn-dot">→</span>Book a taxi</Link>
            </div>
          </div>
        </div>
      </section>

      <section className="section">
        <div className="container">
          <div className="section-head">
            <span className="eyebrow">Our Fleet</span>
            <h2 className="heading-lg">Pick the vehicle that fits the trip</h2>
          </div>
          <div className="fleet-grid">
            {taxiFleet.map((v) => <FleetCard vehicle={v} key={v.id} />)}
          </div>
          <p className="body-text" style={{ marginTop: 24, fontSize: '0.85rem' }}>
            Fares shown are base per-km rates for city trips; outstation and hourly rentals are quoted separately.
          </p>
        </div>
      </section>

      <section className="section" style={{ paddingTop: 0 }}>
        <div className="container">
          <span className="eyebrow">Trip Types</span>
          <div className="occasion-strip" style={{ marginTop: 16 }}>
            {taxiRoutes.map((o) => <span key={o} style={{ background: 'rgba(44,125,119,0.12)', color: 'var(--teal-700)' }}>{o}</span>)}
          </div>
        </div>
      </section>
    </>
  )
}
