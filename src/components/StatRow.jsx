import { stats } from '../data/content.js'

export default function StatRow({ dark = false }) {
  return (
    <div className={`stat-row ${dark ? 'on-dark' : ''}`}>
      {stats.map((s) => (
        <div className="stat-block" key={s.label}>
          <strong>{s.value}</strong>
          <span>{s.label}</span>
        </div>
      ))}
    </div>
  )
}
