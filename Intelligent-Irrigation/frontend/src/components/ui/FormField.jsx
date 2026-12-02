const control =
  'block w-full rounded-lg border bg-surface px-3 py-2 text-sm text-ink placeholder:text-faint transition-colors focus:outline-none focus:ring-2 disabled:bg-canvas'
const ok = 'border-line focus:border-leaf-400 focus:ring-leaf-100'
const bad = 'border-alert-500/60 focus:border-alert-500 focus:ring-alert-50'

/** Label + control + validation message. */
export function Field({ label, htmlFor, error, hint, required, className = '', children }) {
  return (
    <div className={className}>
      {label && (
        <label htmlFor={htmlFor} className="mb-1.5 block text-sm font-medium text-ink">
          {label} {required && <span className="text-alert-500">*</span>}
        </label>
      )}
      {children}
      {error ? <p className="mt-1.5 text-xs text-alert-700">{error}</p> : hint && <p className="mt-1.5 text-xs text-muted">{hint}</p>}
    </div>
  )
}

export function Input({ error, className = '', ...props }) {
  return <input className={`${control} h-10 ${error ? bad : ok} ${className}`} aria-invalid={Boolean(error)} {...props} />
}

export function Select({ error, className = '', children, ...props }) {
  return (
    <select className={`${control} h-10 pr-8 ${error ? bad : ok} ${className}`} aria-invalid={Boolean(error)} {...props}>
      {children}
    </select>
  )
}

export function Textarea({ error, className = '', ...props }) {
  return <textarea className={`${control} min-h-[84px] ${error ? bad : ok} ${className}`} aria-invalid={Boolean(error)} {...props} />
}
