import { Link } from 'react-router-dom'
import { MotifPanel } from './icons.jsx'
import SmartImage from './SmartImage.jsx'

export default function BlogCard({ post }) {
  const tone = post.category === 'Call Taxi' ? 'taxi' : 'catering'
  return (
    <article className="blog-card">
      <SmartImage
        className="blog-card__img"
        src={post.src}
        alt={post.title}
        fallback={<MotifPanel motif={tone === 'taxi' ? 'wheel' : 'platter'} tone={tone} />}
      />
      <div className="blog-card__meta">
        <span className={`tag-pill ${tone}`}>{post.category}</span>
        <span>{post.date}</span>
        <span>·</span>
        <span>{post.readTime}</span>
      </div>
      <h3><Link to={`/blog/${post.slug}`}>{post.title}</Link></h3>
      <p>{post.excerpt}</p>
      <Link to={`/blog/${post.slug}`} className="btn ghost">
        <span className="btn-dot">→</span>
        Read article
      </Link>
    </article>
  )
}
