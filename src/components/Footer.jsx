import { Link } from 'react-router-dom'
import { MapPin, Phone, Mail, Facebook, Instagram, Youtube, ArrowUp } from 'lucide-react'
import logo from '../public/images/logo.png'
import { brand, cateringOccasions, taxiRoutes } from '../data/content.js'

export default function Footer() {
  return (
    <footer className="site-footer">
      <div className="container">
        <div className="footer-grid">
          <div className="footer-brand">
            <div className="brand" style={{ color: 'var(--gold-400)' }}>
              <img className="brand__logo" src={logo} alt="Shri Kamachi logo" />
              <span className="brand__name">Shri Kamachi</span>
            </div>
            <p>
              One family name, two services Madurai has trusted since {brand.since} — event catering by day,
              a call taxi line around the clock.
            </p>
            <div className="footer-social">
              <a href="#" aria-label="Facebook"><Facebook size={17} /></a>
              <a href="#" aria-label="Instagram"><Instagram size={17} /></a>
              <a href="#" aria-label="YouTube"><Youtube size={17} /></a>
            </div>
          </div>

          <div className="footer-col">
            <h4>Catering</h4>
            <ul>
              {cateringOccasions.slice(0, 6).map((o) => (
                <li key={o}><Link to="/services">{o}</Link></li>
              ))}
            </ul>
          </div>

          <div className="footer-col">
            <h4>Call Taxi</h4>
            <ul>
              {taxiRoutes.slice(0, 6).map((o) => (
                <li key={o}><Link to="/services">{o}</Link></li>
              ))}
            </ul>
          </div>

          <div className="footer-col">
            <h4>Reach Us</h4>
            <ul className="footer-contact">
              <li><MapPin size={16} /><span>{brand.address}</span></li>
              <li><Phone size={16} /><span>Catering: {brand.phoneCatering}<br />Taxi: {brand.phoneTaxi}</span></li>
              <li><Mail size={16} /><span>{brand.email}</span></li>
            </ul>
          </div>
        </div>

        <div className="footer-bottom">
          <span>© {new Date().getFullYear()} Shri Kamachi. All rights reserved.</span>
          <div className="footer-bottom__links">
            <Link to="/privacy">Privacy Policy</Link>
            <Link to="/terms">Terms &amp; Conditions</Link>
            <a href="#top" onClick={(e) => { e.preventDefault(); window.scrollTo({ top: 0, behavior: 'smooth' }) }}>
              Back to top <ArrowUp size={13} style={{ display: 'inline', verticalAlign: 'middle' }} />
            </a>
          </div>
        </div>
      </div>
    </footer>
  )
}
