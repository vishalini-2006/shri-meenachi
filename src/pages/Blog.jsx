import { useState } from 'react'
import PageHero from '../components/PageHero.jsx'
import BlogCard from '../components/BlogCard.jsx'
import { blogPosts } from '../data/content.js'

const cats = ['All', 'Catering', 'Call Taxi']

export default function Blog() {
  const [active, setActive] = useState('All')
  const shown = active === 'All' ? blogPosts : blogPosts.filter((p) => p.category === active)

  return (
    <>
      <PageHero eyebrow="Blog" title="Notes from the office" crumb="Blog" />
      <section className="section">
        <div className="container">
          <div className="menu-tabs">
            {cats.map((c) => (
              <button key={c} className={`menu-tab ${active === c ? 'active' : ''}`} onClick={() => setActive(c)}>{c}</button>
            ))}
          </div>
          <div className="blog-grid">
            {shown.map((p) => <BlogCard post={p} key={p.slug} />)}
          </div>
        </div>
      </section>
    </>
  )
}
