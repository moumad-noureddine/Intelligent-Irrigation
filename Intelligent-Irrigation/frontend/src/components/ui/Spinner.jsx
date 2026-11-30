export default function Spinner({ className = 'size-5' }) {
  return (
    <span
      className={`inline-block animate-spin rounded-full border-2 border-leaf-200 border-t-leaf-500 ${className}`}
      role="status"
      aria-label="Chargement"
    />
  )
}
