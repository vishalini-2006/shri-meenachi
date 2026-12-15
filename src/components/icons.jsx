export function Monogram({ size = 44 }) {
  return (
    <svg width={size} height={size} viewBox="0 0 64 64" fill="none" aria-hidden="true">
      <circle cx="32" cy="32" r="31" stroke="currentColor" strokeWidth="1.4" opacity="0.5" />
      <path d="M18 40c2-10 6-16 14-16s12 6 14 16" stroke="currentColor" strokeWidth="1.6" fill="none" />
      <path d="M14 40h36" stroke="currentColor" strokeWidth="1.6" />
      <circle cx="24" cy="46" r="3.2" stroke="currentColor" strokeWidth="1.6" fill="none" />
      <circle cx="40" cy="46" r="3.2" stroke="currentColor" strokeWidth="1.6" fill="none" />
      <path d="M27 24c0-3.5 2.2-6 5-6s5 2.5 5 6" stroke="currentColor" strokeWidth="1.6" fill="none" />
    </svg>
  )
}

export function PlatterIcon(props) {
  return (
    <svg viewBox="0 0 48 48" fill="none" {...props}>
      <ellipse cx="24" cy="24" rx="20" ry="20" stroke="currentColor" strokeWidth="1.6" />
      <ellipse cx="24" cy="24" rx="12" ry="12" stroke="currentColor" strokeWidth="1.2" opacity="0.6" />
      <circle cx="24" cy="24" r="3" fill="currentColor" />
    </svg>
  )
}

export function WheelIcon(props) {
  return (
    <svg viewBox="0 0 48 48" fill="none" {...props}>
      <circle cx="24" cy="24" r="18" stroke="currentColor" strokeWidth="1.6" />
      <circle cx="24" cy="24" r="4" stroke="currentColor" strokeWidth="1.6" />
      <path d="M24 6v14M24 28v14M6 24h14M28 24h14" stroke="currentColor" strokeWidth="1.4" />
    </svg>
  )
}

export function LeafDivider(props) {
  return (
    <svg viewBox="0 0 120 24" fill="none" {...props}>
      <path d="M2 12c20-14 40-14 58 0s38 14 58 0" stroke="currentColor" strokeWidth="1.2" opacity="0.5" />
      <circle cx="60" cy="12" r="3" fill="currentColor" />
    </svg>
  )
}

/* Photo-substitute: duotone gradient panel with a centered line-art motif,
   used everywhere a photograph would normally sit. */
export function MotifPanel({ motif = 'platter', tone = 'catering', label, className = '' }) {
  const Icon = motif === 'wheel' ? WheelIcon : motif === 'leaf' ? LeafDivider : PlatterIcon
  return (
    <div className={`motif-panel ${tone} ${className}`}>
      <div className="motif-panel__pattern" aria-hidden="true" />
      <Icon className="motif-panel__icon" aria-hidden="true" />
      {label && <span className="motif-panel__label">{label}</span>}
    </div>
  )
}
