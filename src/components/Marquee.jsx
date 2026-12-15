export default function Marquee({ items, tone = 'catering' }) {
  const loop = [...items, ...items]
  return (
    <div className={`marquee ${tone === 'taxi' ? 'taxi' : ''}`}>
      <div className="marquee__track">
        {loop.map((item, i) => (
          <span key={i}>{item}</span>
        ))}
      </div>
    </div>
  )
}
