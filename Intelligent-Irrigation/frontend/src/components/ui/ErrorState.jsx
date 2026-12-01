import { AlertTriangle } from 'lucide-react'
import { errorMessage } from '@/utils/format.js'

export default function ErrorState({ error, onRetry }) {
  return (
    <div className="flex flex-col items-center px-6 py-12 text-center">
      <div className="mb-3 flex size-11 items-center justify-center rounded-full bg-alert-50 text-alert-500">
        <AlertTriangle className="size-5" />
      </div>
      <p className="text-sm font-medium text-ink">Le chargement a échoué</p>
      <p className="mt-1 max-w-md text-sm text-muted">{errorMessage(error)}</p>
      {onRetry && (
        <button onClick={onRetry} className="mt-4 text-sm font-medium text-leaf-600 hover:underline">
          Réessayer
        </button>
      )}
    </div>
  )
}
