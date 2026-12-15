import { CarFront, Users } from 'lucide-react'

export default function FleetCard({ vehicle }) {
  return (
    <div className="fleet-card">
      <CarFront className="fleet-card__icon" strokeWidth={1.4} />
      <h5>{vehicle.name}</h5>
      <p>{vehicle.use}</p>
      <div className="fleet-card__meta">
        <span><Users size={14} style={{ display: 'inline', verticalAlign: -2, marginRight: 4 }} />{vehicle.seats} seats</span>
        <span>{vehicle.fare}</span>
      </div>
    </div>
  )
}
