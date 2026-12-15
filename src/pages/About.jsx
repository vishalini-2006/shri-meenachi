import PageHero from '../components/PageHero.jsx'
import StatRow from '../components/StatRow.jsx'
import SmartImage from '../components/SmartImage.jsx'
import { MotifPanel } from '../components/icons.jsx'
import { ChefHat, Car, ShieldCheck, Clock } from 'lucide-react'
import { brand } from '../data/content.js'

const values = [
  { icon: ChefHat, title: 'One kitchen team', text: 'The same cooks and event captains handle every order, from a 50-plate naming ceremony to an 1,800-guest wedding.' },
  { icon: Car, title: 'Verified drivers only', text: 'Every driver is background-checked, uniformed, and trained on our fixed-fare policy before their first trip.' },
  { icon: ShieldCheck, title: 'One point of contact', text: 'Book both services for the same event and one coordinator manages your kitchen and pickup timeline together.' },
  { icon: Clock, title: 'On-time, on record', text: 'We track service times against the booking sheet — it is how we have kept repeat clients for over two decades.' },
]

export default function About() {
  return (
    <>
      <PageHero eyebrow="About Us" title="Two services, run the same disciplined way" crumb="About" />

      <section className="section">
        <div className="container">
          <div className="split-block">
            <SmartImage
              className="split-block__img"
              src="https://xiadot.com/shrikamachi/images/menu/lunch.jpg"
              alt="Kalyana sappadu, the wedding lunch Shri Kamachi is known for"
              fallback={<MotifPanel motif="platter" tone="catering" label={`Since ${brand.since}`} className="split-block__img" />}
            />
            <div>
              <span className="eyebrow">How We Started</span>
              <h2 className="heading-lg">A catering kitchen that grew a fleet</h2>
              <p className="body-text" style={{ margin: '16px 0' }}>
                Shri Kamachi began in {brand.since} as a small wedding-catering outfit run out of one kitchen in
                Madurai. Guest counts grew, then hall bookings grew, and eventually families started asking the
                office to also arrange cars — for out-of-town relatives, for the bridal party, for a late airport
                run after the reception.
              </p>
              <p className="body-text">
                By 2010, that informal favour had become a proper call taxi line with its own dispatch desk,
                still run from the same office, still held to the same standard the catering side was built on:
                confirm the order, show up on time, and never make the client chase you for an update.
              </p>
            </div>
          </div>
        </div>
      </section>

      <section className="section" style={{ background: 'var(--ink-950)' }}>
        <div className="container">
          <StatRow dark />
        </div>
      </section>

      <section className="section">
        <div className="container">
          <div className="section-head center">
            <span className="eyebrow">What Guides Us</span>
            <h2 className="heading-lg">Four things we don't compromise on</h2>
          </div>
          <div className="feature-list">
            {values.map((v, i) => (
              <div className="feature-item" key={v.title}>
                <span className="num">0{i + 1}</span>
                <div>
                  <h5>{v.title}</h5>
                  <p>{v.text}</p>
                </div>
              </div>
            ))}
          </div>
        </div>
      </section>

      <section className="section" style={{ paddingTop: 0 }}>
        <div className="container">
          <div className="split-block reverse">
            <SmartImage
              className="split-block__img"
             src="https://xiadot.com/shrikamachi/images/taxi/taxi-2.jpg"
              alt="Shri Kamachi sedan fleet at the airport bay"
              fallback={<MotifPanel motif="wheel" tone="taxi" label="Dispatch desk, 24/7" className="split-block__img" />}
            />
            <div>
              <span className="eyebrow">The Taxi Side</span>
              <h2 className="heading-lg">Built by people who already understood "on time"</h2>
              <p className="body-text" style={{ margin: '16px 0' }}>
                Running a catering desk means every order has a hard deadline — the muhurtham doesn't move
                for a late delivery. We carried that discipline straight into the taxi line: fixed fares
                quoted up front, drivers dispatched with a buffer, and a night desk that never goes dark.
              </p>
            </div>
          </div>
        </div>
      </section>
    </>
  )
}
