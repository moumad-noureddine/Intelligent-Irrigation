export default function Brand({ compact = false }) {
  return (
    <div className="flex items-center gap-2.5">
      <svg viewBox="0 0 32 32" className="size-8 shrink-0" aria-hidden="true">
        <rect width="32" height="32" rx="8" fill="#2f7d4a" />
        <path d="M16 6c4 5 7 8.6 7 12.4A7 7 0 0 1 9 18.4C9 14.6 12 11 16 6Z" fill="#c9ecd4" />
        <path d="M16 26V15m0 4 3.5-3.5M16 21l-3-3" stroke="#2f7d4a" strokeWidth="1.8" strokeLinecap="round" fill="none" />
      </svg>
      {!compact && (
        <div className="leading-tight">
          <p className="text-[15px] font-semibold tracking-tight text-white">Intelligent</p>
          <p className="text-[11px] font-medium uppercase tracking-[0.18em] text-leaf-200">Irrigation</p>
        </div>
      )}
    </div>
  )
}
