import { useState } from 'react'
import PageHero from '../components/PageHero.jsx'
import MenuCategorySection from '../components/MenuCategorySection.jsx'
import { menuCategories } from '../data/content.js'

export default function Menu() {
  const [active, setActive] = useState('all')
  const shown = active === 'all' ? menuCategories : menuCategories.filter((c) => c.id === active)

  return (
    <>
      <PageHero eyebrow="Menu" title="What goes out of our kitchen" crumb="Menu" />
      <section className="section">
        <div className="container">
          <div className="menu-tabs">
            <button className={`menu-tab ${active === 'all' ? 'active' : ''}`} onClick={() => setActive('all')}>All Sections</button>
            {menuCategories.map((c) => (
              <button key={c.id} className={`menu-tab ${active === c.id ? 'active' : ''}`} onClick={() => setActive(c.id)}>
                {c.title}
              </button>
            ))}
          </div>

          {shown.map((c) => <MenuCategorySection category={c} key={c.id} />)}

          <p className="body-text" style={{ marginTop: 12 }}>
            Full menus run longer than shown here and are customised by region, budget and dietary needs —
            share your guest count on the contact page for a detailed quote.
          </p>
        </div>
      </section>
    </>
  )
}
