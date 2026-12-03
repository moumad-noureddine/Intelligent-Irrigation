import { useEffect, useState } from 'react'
import { Search } from 'lucide-react'
import useDebounce from '@/hooks/useDebounce.js'

/** Search box (debounced) + optional filter controls. */
export function Toolbar({ children }) {
  return <div className="flex flex-col gap-3 border-b border-line px-5 py-3.5 sm:flex-row sm:items-center">{children}</div>
}

export function SearchInput({ value, onChange, placeholder = 'Rechercher…' }) {
  const [text, setText] = useState(value ?? '')
  const debounced = useDebounce(text)

  useEffect(() => {
    if (debounced !== (value ?? '')) onChange(debounced)
    // eslint-disable-next-line react-hooks/exhaustive-deps
  }, [debounced])

  return (
    <div className="relative flex-1 sm:max-w-xs">
      <Search className="pointer-events-none absolute left-3 top-1/2 size-4 -translate-y-1/2 text-faint" />
      <input
        type="search"
        value={text}
        onChange={(e) => setText(e.target.value)}
        placeholder={placeholder}
        className="h-9 w-full rounded-lg border border-line bg-surface pl-9 pr-3 text-sm placeholder:text-faint focus:border-leaf-400 focus:outline-none focus:ring-2 focus:ring-leaf-100"
      />
    </div>
  )
}

export function FilterSelect({ value, onChange, children, label }) {
  return (
    <select
      aria-label={label}
      value={value ?? ''}
      onChange={(e) => onChange(e.target.value)}
      className="h-9 rounded-lg border border-line bg-surface px-3 pr-8 text-sm text-ink focus:border-leaf-400 focus:outline-none focus:ring-2 focus:ring-leaf-100"
    >
      {children}
    </select>
  )
}
