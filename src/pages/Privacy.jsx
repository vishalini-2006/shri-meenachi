import PageHero from '../components/PageHero.jsx'
import { brand } from '../data/content.js'

export default function Privacy() {
  return (
    <>
      <PageHero eyebrow="Legal" title="Privacy Policy" crumb="Privacy Policy" />
      <section className="section">
        <div className="container">
          <div className="legal-page">
            <h2>1. What we collect</h2>
            <p>
              We collect only the information you choose to share with us when you call, write or use the
              contact form — such as your name, phone number, email address, event details, pickup location
              and trip requirements.
            </p>

            <h2>2. How we use your information</h2>
            <p>
              Your details are used solely to prepare catering quotes, plan events, arrange taxi pickups and
              respond to your enquiries. We do not sell, rent or trade your personal information with any
              third party.
            </p>

            <h2>3. Booking records</h2>
            <p>
              For catering and taxi bookings we keep basic records (guest counts, menus, routes and dates) to
              fulfil your order and to honour our promise of reliable service. Records are retained only as
              long as needed and are accessible only to our office staff.
            </p>

            <h2>4. Sharing of information</h2>
            <p>
              Information is shared only where required to provide the service you booked — for example, a
              pickup address is shared with the assigned driver, and never beyond what is needed for your trip.
              We also share information when required by law.
            </p>

            <h2>5. Your choices</h2>
            <p>
              You may ask us at any time to correct or delete the personal information we hold about you by
              contacting us at {brand.email} or calling {brand.phoneCatering}. We will respond within a
              reasonable time.
            </p>

            <h2>6. Contact</h2>
            <p>
              Questions about this policy? Reach us at {brand.email} or write to {brand.address}.
            </p>
          </div>
        </div>
      </section>
    </>
  )
}
