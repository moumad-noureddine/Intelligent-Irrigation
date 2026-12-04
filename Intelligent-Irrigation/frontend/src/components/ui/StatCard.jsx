const tones = {
  leaf: 'bg-leaf-50 text-leaf-600',
  water: 'bg-water-50 text-water-500',
  soil: 'bg-soil-50 text-soil-500',
  alert: 'bg-alert-50 text-alert-500',
}

export default function StatCard({ icon: Icon, label, value, unit, hint, tone = 'leaf' }) {
  return (
    <div className="rounded-xl border border-line bg-surface p-5 shadow-card">
      <div className="flex items-start justify-between gap-3">
        <p className="text-[13px] font-medium text-muted">{label}</p>
        {Icon && (
          <span className={`flex size-9 items-center justify-center rounded-lg ${tones[tone]}`}>
            <Icon className="size-[18px]" strokeWidth={1.9} />
          </span>
        )}
      </div>
      <p className="mt-2 font-mono text-[26px] font-medium leading-none tracking-tight text-ink">
        {value ?? '—'}
        {unit && value != null && <span className="ml-1 text-sm font-normal text-muted">{unit}</span>}
      </p>
      {hint && <p className="mt-2 text-xs text-muted">{hint}</p>}
    </div>
  )
}
