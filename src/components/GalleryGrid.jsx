import { useState } from 'react'
import { MotifPanel } from './icons.jsx'
import SmartImage from './SmartImage.jsx'
import { galleryImages } from '../data/content.js'

const filters = [
  { id: 'all', label: 'All' },
  { id: 'catering', label: 'Catering' },
  { id: 'taxi', label: 'Call Taxi' },
]

function GalleryFigure({ img }) {
  return (
    <figure className="gallery-item">
      <SmartImage
        className="gallery-item__img"
        src={img.src}
        alt={img.title}
        fallback={<MotifPanel motif={img.tag === 'taxi' ? 'wheel' : 'platter'} tone={img.tag} label={img.title} />}
      />
    </figure>
  )
}

export default function GalleryGrid() {
  const [active, setActive] = useState('all')
  const shown = active === 'all' ? galleryImages : galleryImages.filter((g) => g.tag === active)

  return (
    <div>
      <div className="gallery-filters">
        {filters.map((f) => (
          <button
            key={f.id}
            className={`menu-tab ${active === f.id ? 'active' : ''}`}
            onClick={() => setActive(f.id)}
          >
            {f.label}
          </button>
        ))}
      </div>
      <div className="gallery-grid">
        {shown.map((img) => <GalleryFigure img={img} key={img.id} />)}
      </div>
    </div>
  )
}
