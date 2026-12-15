import { Link } from 'react-router-dom'

export default function PageHero({ eyebrow, title, crumb }) {
  return (
    <section className="page-hero">
      <div className="container">
        <span className="eyebrow on-dark">{eyebrow}</span>
        <h1 className="heading-xl on-dark">{title}</h1>
        <div className="page-hero__crumb">
          <Link to="/">Home</Link>
          <span>/</span>
          <span>{crumb}</span>
        </div>
      </div>
    </section>
  )
}
