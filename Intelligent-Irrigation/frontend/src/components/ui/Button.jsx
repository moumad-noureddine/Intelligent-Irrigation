import Spinner from './Spinner.jsx'

const variants = {
  primary: 'bg-leaf-500 text-white hover:bg-leaf-600 focus-visible:outline-leaf-500 shadow-sm',
  secondary: 'bg-surface text-ink ring-1 ring-inset ring-line hover:bg-canvas',
  ghost: 'text-muted hover:bg-canvas hover:text-ink',
  danger: 'bg-alert-500 text-white hover:bg-alert-700 focus-visible:outline-alert-500 shadow-sm',
}
const sizes = { sm: 'h-8 px-3 text-xs', md: 'h-10 px-4 text-sm', lg: 'h-11 px-5 text-sm' }

export default function Button({ variant = 'primary', size = 'md', loading = false, icon: Icon, className = '', children, disabled, ...props }) {
  return (
    <button
      className={`inline-flex items-center justify-center gap-2 rounded-lg font-medium transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 disabled:cursor-not-allowed disabled:opacity-60 ${variants[variant]} ${sizes[size]} ${className}`}
      disabled={disabled || loading}
      {...props}
    >
      {loading ? <Spinner className="size-4 border-current/30 border-t-current" /> : Icon && <Icon className="size-4" />}
      {children}
    </button>
  )
}
