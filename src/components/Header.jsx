import { useState } from 'react'
import { NavLink } from 'react-router-dom'
import { Menu, X } from 'lucide-react'
import logo from '../public/images/logo.png'
import { brand } from '../data/content.js'

const links = [
  { to: '/', label: 'Home' },
  { to: '/about', label: 'About' },
  { to: '/services', label: 'Services' },
  { to: '/menu', label: 'Menu' },
  { to: '/gallery', label: 'Gallery' },
  { to: '/blog', label: 'Blog' },
  { to: '/contact', label: 'Contact' },
]

export default function Header() {
  const [open, setOpen] = useState(false)

  return (
    <header className="site-header">
      <div className="container site-header__bar">
        <NavLink to="/" className="brand" onClick={() => setOpen(false)}>
          <img className="brand__logo" src={logo} alt="Shri Kamachi logo" />
          <span>
            <span className="brand__name">Shri Kamachi</span>
            <span className="brand__sub">Catering &amp; Call Taxi</span>
          </span>
        </NavLink>

        <nav className="main-nav" aria-label="Primary">
          {links.map((l) => (
            <NavLink key={l.to} to={l.to} end={l.to === '/'} className={({ isActive }) => (isActive ? 'active' : '')}>
              {l.label}
            </NavLink>
          ))}
        </nav>

        <div className="header-actions">
          <NavLink className="btn taxi" to="/contact">
            <span className="btn-dot">→</span>
            Pay Here
          </NavLink>
          <button className="nav-toggle" aria-label={open ? 'Close menu' : 'Open menu'} aria-expanded={open} onClick={() => setOpen((v) => !v)}>
            {open ? <X size={26} /> : <Menu size={26} />}
          </button>
        </div>
      </div>

      {open && (
        <div className="mobile-nav">
          {links.map((l) => (
            <NavLink key={l.to} to={l.to} end={l.to === '/'} onClick={() => setOpen(false)}>
              {l.label}
            </NavLink>
          ))}
          <div className="header-actions">
            <NavLink className="btn taxi" to="/contact" onClick={() => setOpen(false)}>
              <span className="btn-dot">→</span>
              Pay Here
            </NavLink>
          </div>
        </div>
      )}
    </header>
  )
}
