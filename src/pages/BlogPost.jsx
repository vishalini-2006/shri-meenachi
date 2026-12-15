import { useParams, Link, Navigate } from 'react-router-dom'
import PageHero from '../components/PageHero.jsx'
import BlogCard from '../components/BlogCard.jsx'
import SmartImage from '../components/SmartImage.jsx'
import { MotifPanel } from '../components/icons.jsx'
import { blogPosts } from '../data/content.js'

export default function BlogPost() {
  const { slug } = useParams()
  const post = blogPosts.find((p) => p.slug === slug)
  if (!post) return <Navigate to="/blog" replace />

  const tone = post.category === 'Call Taxi' ? 'taxi' : 'catering'
  const more = blogPosts.filter((p) => p.slug !== slug).slice(0, 3)

  return (
    <>
      <PageHero eyebrow={post.category} title={post.title} crumb={post.title} />
      <section className="section">
        <div className="container">
          <div className="blog-post-body">
            <SmartImage
              className="blog-post__img"
              src={post.src}
              alt={post.title}
              fallback={<MotifPanel motif={tone === 'taxi' ? 'wheel' : 'platter'} tone={tone} className="split-block__img" />}
            />
            <p style={{ color: 'var(--muted-text)', fontSize: '0.85rem', marginBottom: 28 }}>
              {post.date} · {post.readTime}
            </p>
            {post.body.map((para, i) => <p key={i}>{para}</p>)}
            <Link to="/blog" className="btn ghost"><span className="btn-dot">→</span>Back to all articles</Link>
          </div>
        </div>
      </section>

      <section className="section" style={{ paddingTop: 0 }}>
        <div className="container">
          <div className="section-head">
            <span className="eyebrow">Keep Reading</span>
            <h2 className="heading-lg">More from the journal</h2>
          </div>
          <div className="blog-grid">
            {more.map((p) => <BlogCard post={p} key={p.slug} />)}
          </div>
        </div>
      </section>
    </>
  )
}
