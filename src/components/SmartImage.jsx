import { useState } from 'react'

const resolve = (src) => (src && src.startsWith('/') ? `${import.meta.env.BASE_URL}${src.slice(1)}` : src)

export default function SmartImage({ src, alt, fallback, className }) {
  const [failed, setFailed] = useState(false)

  if (failed) return fallback

  return <img className={className} src={resolve(src)} alt={alt} loading="lazy" onError={() => setFailed(true)} />
}
