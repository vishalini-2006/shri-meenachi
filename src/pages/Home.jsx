import { Link } from 'react-router-dom'
import HeroSlider from '../components/HeroSlider.jsx'
import Marquee from '../components/Marquee.jsx'
import StatRow from '../components/StatRow.jsx'
import ServiceCard from '../components/ServiceCard.jsx'
import Testimonials from '../components/Testimonials.jsx'
import BlogCard from '../components/BlogCard.jsx'
import { MotifPanel } from '../components/icons.jsx'
import { services, cateringOccasions, taxiRoutes, blogPosts, brand } from '../data/content.js'

export default function Home() {
  return (
    <>
      <HeroSlider />
      <Marquee items={cateringOccasions} tone="catering" />

      <section className="section">
        <div className="container">
          <StatRow />
        </div>
      </section>

      <section className="section" style={{ paddingTop: 0 }}>
        <div className="container">
          <div className="section-head center">
            <span className="eyebrow">What We Do</span>
            <h2 className="heading-lg">One name, two things done properly</h2>
            <p className="body-text" style={{ margin: '14px auto 0' }}>
              Most caterers don't run a fleet, and most taxi lines don't cook for a wedding hall.
              We built both because our own clients kept asking for the other.
            </p>
          </div>
          <div className="service-grid">
            {services.map((s) => <ServiceCard service={s} key={s.id} />)}
          </div>
        </div>
      </section>

      <section className="section" style={{ background: 'var(--stone-100)' }}>
        <div className="container">
          <div className="split-block">
            <div>
              <span className="eyebrow">Our Story</span>
              <h2 className="heading-lg">Started with one kitchen. Grew because guests needed a ride home.</h2>
              <p className="body-text" style={{ margin: '18px 0 24px' }}>
                Shri Kamachi opened as a two-cook catering outfit in {brand.since}, working out of a single
                Madurai kitchen. Families kept asking the same question at the end of every wedding — could
                we also arrange cars for the guests? By 2010 that had become a proper call taxi line, run by
                the same office, held to the same promise: show up on time, every time.
              </p>
              <Link to="/about" className="btn">
                <span className="btn-dot">→</span>
                Read our full story
              </Link>
            </div>
            <MotifPanel motif="leaf" tone="catering" label="26 years in Madurai" />
          </div>
        </div>
      </section>

      <section className="section">
        <div className="container">
          <Testimonials />
        </div>
      </section>

      <Marquee items={taxiRoutes} tone="taxi" />

      <section className="section">
        <div className="container">
          <div className="section-head">
            <span className="eyebrow">From the Journal</span>
            <h2 className="heading-lg">Notes on catering &amp; call taxi</h2>
          </div>
          <div className="blog-grid">
            {blogPosts.slice(0, 3).map((p) => <BlogCard post={p} key={p.slug} />)}
          </div>
        </div>
      </section>

      <section className="section" style={{ paddingTop: 0 }}>
        <div className="container">
          <div className="cta-band">
            <div>
              <span className="eyebrow on-dark">Ready when you are</span>
              <h2 className="heading-lg on-dark" style={{ marginTop: 8 }}>Book the kitchen, the car, or both.</h2>
            </div>
            <div className="cta-band__actions">
              <Link to="/contact" className="btn">
                <span className="btn-dot">→</span>
                Enquire about catering
              </Link>
              <Link to="/contact" className="btn taxi">
                <span className="btn-dot">→</span>
                Book a taxi
              </Link>
            </div>
          </div>
        </div>
      </section>
    </>
  )
}
