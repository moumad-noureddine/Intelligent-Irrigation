const tones = {
  green: 'bg-leaf-50 text-leaf-700 ring-leaf-500/20',
  blue: 'bg-water-50 text-water-700 ring-water-500/20',
  amber: 'bg-soil-50 text-soil-700 ring-soil-500/25',
  red: 'bg-alert-50 text-alert-700 ring-alert-500/20',
  gray: 'bg-canvas text-muted ring-line',
}

export default function Badge({ tone = 'gray', children, dot = false }) {
  return (
    <span className={`inline-flex items-center gap-1.5 whitespace-nowrap rounded-full px-2 py-0.5 text-xs font-medium ring-1 ring-inset ${tones[tone]}`}>
      {dot && <span className="size-1.5 rounded-full bg-current" />}
      {children}
    </span>
  )
}
