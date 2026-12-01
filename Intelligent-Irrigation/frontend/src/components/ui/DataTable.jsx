import Spinner from './Spinner.jsx'
import ErrorState from './ErrorState.jsx'
import EmptyState from './EmptyState.jsx'

/**
 * Generic table. `columns`: [{ key, header, render?, className? }].
 * Handles loading, error and empty states.
 */
export default function DataTable({ columns, rows, loading, error, onRetry, empty, rowKey = 'id', onRowClick }) {
  if (error) return <ErrorState error={error} onRetry={onRetry} />
  if (loading && !rows?.length) {
    return (
      <div className="flex items-center justify-center gap-3 py-16 text-sm text-muted">
        <Spinner /> Chargement…
      </div>
    )
  }
  if (!rows?.length) return <EmptyState {...empty} />

  return (
    <div className={`overflow-x-auto ${loading ? 'opacity-60' : ''}`}>
      <table className="min-w-full text-sm">
        <thead>
          <tr className="border-b border-line bg-canvas/60 text-left">
            {columns.map((c) => (
              <th key={c.key} className={`whitespace-nowrap px-5 py-3 text-xs font-semibold uppercase tracking-wide text-muted ${c.className ?? ''}`}>
                {c.header}
              </th>
            ))}
          </tr>
        </thead>
        <tbody className="divide-y divide-line">
          {rows.map((row) => (
            <tr
              key={row[rowKey]}
              onClick={onRowClick ? () => onRowClick(row) : undefined}
              className={`transition-colors hover:bg-leaf-50/40 ${onRowClick ? 'cursor-pointer' : ''}`}
            >
              {columns.map((c) => (
                <td key={c.key} className={`px-5 py-3.5 align-middle text-ink ${c.className ?? ''}`}>
                  {c.render ? c.render(row) : (row[c.key] ?? '—')}
                </td>
              ))}
            </tr>
          ))}
        </tbody>
      </table>
    </div>
  )
}
