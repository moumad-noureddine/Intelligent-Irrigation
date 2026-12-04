import { FlaskConical } from 'lucide-react'

/** Honest disclosure: readings come from the software simulator, not hardware. */
export default function SimulationNotice({ className = '' }) {
  return (
    <div className={`flex items-start gap-2.5 rounded-lg border border-soil-500/25 bg-soil-50 px-3.5 py-2.5 text-xs text-soil-700 ${className}`}>
      <FlaskConical className="mt-0.5 size-4 shrink-0" />
      <p>
        Aucun capteur physique n'est raccordé : les mesures marquées <strong>simulation</strong> sont générées par le simulateur
        logiciel du back-end Laravel (cycle jour/nuit, bruit aléatoire, effet des irrigations en cours).
      </p>
    </div>
  )
}
