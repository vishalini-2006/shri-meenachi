import { MotifPanel } from './icons.jsx'
import SmartImage from './SmartImage.jsx'

export default function MenuCategorySection({ category }) {
  return (
    <div className="menu-category" id={category.id}>
      <div className="menu-category__intro">
        <SmartImage
          className="menu-category__img"
          src={category.src}
          alt={category.title}
          fallback={<MotifPanel motif="platter" tone="gold" />}
        />
        <h3 className="heading-md">{category.title}</h3>
        <p className="body-text">{category.blurb}</p>
      </div>
      <div className="menu-items">
        {category.items.map((item) => (
          <div className="menu-item" key={item.name}>
            <h5>{item.name}</h5>
            <p>{item.note}</p>
          </div>
        ))}
      </div>
    </div>
  )
}
