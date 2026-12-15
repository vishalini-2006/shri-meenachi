import PageHero from '../components/PageHero.jsx'
import ContactForm from '../components/ContactForm.jsx'
import { Phone, Mail, MapPin, Clock } from 'lucide-react'
import { brand } from '../data/content.js'

export default function Contact() {
  return (
    <>
      <PageHero eyebrow="Contact" title="Talk to the catering desk or the taxi line" crumb="Contact" />
      <section className="section">
        <div className="container">
          <div className="contact-grid">
            <div>
              <div className="contact-info-card">
                <span className="eyebrow on-dark">Reach Us Directly</span>
                <h3 className="heading-md on-dark" style={{ marginTop: 10 }}>Two desks, one office</h3>

                <div className="track">
                  <h5>Catering enquiries</h5>
                  <a href={`tel:${brand.phoneCatering.replace(/\s/g, '')}`}><Phone size={14} style={{ display: 'inline', verticalAlign: -2 }} /> {brand.phoneCatering}</a>
                  <p>8:00 AM – 9:00 PM, every day</p>
                </div>
                <div className="track">
                  <h5>Call taxi dispatch</h5>
                  <a href={`tel:${brand.phoneTaxi.replace(/\s/g, '')}`}><Phone size={14} style={{ display: 'inline', verticalAlign: -2 }} /> {brand.phoneTaxi}</a>
                  <p>Open 24 hours, every day</p>
                </div>
                <div className="track">
                  <h5>Email</h5>
                  <a href={`mailto:${brand.email}`}><Mail size={14} style={{ display: 'inline', verticalAlign: -2 }} /> {brand.email}</a>
                </div>
                <div className="track">
                  <h5>Office address</h5>
                  <p style={{ color: 'var(--on-dark)', display: 'flex', gap: 8 }}>
                    <MapPin size={16} style={{ flexShrink: 0, marginTop: 2 }} />{brand.address}
                  </p>
                </div>
              </div>
            </div>

            <div>
              <span className="eyebrow">Send an Enquiry</span>
              <h2 className="heading-lg" style={{ margin: '10px 0 22px' }}>Tell us what you need</h2>
              <ContactForm />
            </div>
          </div>
        </div>
      </section>
    </>
  )
}
