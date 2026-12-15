import PageHero from '../components/PageHero.jsx'
import { brand } from '../data/content.js'

export default function Terms() {
  return (
    <>
      <PageHero eyebrow="Legal" title="Terms &amp; Conditions" crumb="Terms &amp; Conditions" />
      <section className="section">
        <div className="container">
          <div className="legal-page">
            <h2>1. Catering bookings</h2>
            <p>
              Catering orders are confirmed once the menu, guest count, date and venue are agreed and an
              advance is received. Final guest counts must be confirmed at least 48 hours before the event;
              the confirmed count is the basis for the final invoice.
            </p>

            <h2>2. Taxi bookings</h2>
            <p>
              Fares quoted at booking are fixed unless the route, stops or timings change after confirmation.
              Waiting time beyond the agreed window and additional stops may be billed separately. Please
              provide the exact pickup point and, for airport runs, your flight number so delays are tracked.
            </p>

            <h2>3. Cancellations</h2>
            <p>
              Catering cancellations made more than 72 hours before the event receive a full refund of the
              advance; cancellations inside 72 hours are subject to a handling charge. Taxi cancellations
              should be made as early as possible; no-show trips are billed in full.
            </p>

            <h2>4. On the day</h2>
            <p>
              We ask that venues provide access for our kitchen and vehicle teams as agreed at booking.
              Shri Kamachi is not liable for delays caused by factors beyond our reasonable control, and we
              will always communicate with you before making any adjustment.
            </p>

            <h2>5. Liability</h2>
            <p>
              Our liability is limited to the value of the services booked. We are not responsible for
              damage to venue property caused by third parties, or for items left behind in vehicles.
            </p>

            <h2>6. Contact</h2>
            <p>
              For any questions about these terms, contact us at {brand.email} or call {brand.phoneCatering}.
            </p>
          </div>
        </div>
      </section>
    </>
  )
}
