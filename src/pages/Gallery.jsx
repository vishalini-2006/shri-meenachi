import PageHero from '../components/PageHero.jsx'
import GalleryGrid from '../components/GalleryGrid.jsx'

export default function Gallery() {
  return (
    <>
      <PageHero eyebrow="Gallery" title="Recent catering &amp; taxi work" crumb="Gallery" />
      <section className="section">
        <div className="container">
          <GalleryGrid />
        </div>
      </section>
    </>
  )
}
