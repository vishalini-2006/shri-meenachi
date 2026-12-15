import { Link } from 'react-router-dom'

export default function NotFound() {
  return (
    <section className="section not-found">
      <div className="container">
        <span className="eyebrow" style={{ justifyContent: 'center' }}>404</span>
        <h1 className="heading-lg">This page isn't on our menu</h1>
        <p className="body-text" style={{ margin: '14px auto 26px' }}>
          The page you're looking for may have moved. Try the homepage instead.
        </p>
        <Link to="/" className="btn"><span className="btn-dot">→</span>Back to home</Link>
      </div>
    </section>
  )
}
