import { AlertCircle, CheckCircle2, Info } from 'lucide-react'

const tones = {
  error: ['bg-alert-50 text-alert-700 border-alert-500/20', AlertCircle],
  success: ['bg-leaf-50 text-leaf-700 border-leaf-500/20', CheckCircle2],
  info: ['bg-water-50 text-water-700 border-water-500/20', Info],
}

export default function Alert({ tone = 'info', children, className = '' }) {
  const [cls, Icon] = tones[tone]
  return (
    <div className={`flex gap-2.5 rounded-lg border px-3.5 py-3 text-sm ${cls} ${className}`} role={tone === 'error' ? 'alert' : 'status'}>
      <Icon className="mt-0.5 size-4 shrink-0" />
      <div>{children}</div>
    </div>
  )
}
