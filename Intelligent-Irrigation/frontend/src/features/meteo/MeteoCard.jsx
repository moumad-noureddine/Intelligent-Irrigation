import { CloudRain, RefreshCw, Sun, CloudSun } from 'lucide-react'
import { Card, CardHeader } from '@/components/ui/Card.jsx'
import Spinner from '@/components/ui/Spinner.jsx'
import useFetch from '@/hooks/useFetch.js'
import { meteoService } from '@/services/statistiquesService.js'
import { errorMessage, formatNumber } from '@/utils/format.js'
import { useState } from 'react'

/** Use case « Évaluer la météo »: 72 h forecast of a plot. */
export default function MeteoCard({ parcelleId }) {
  const [force, setForce] = useState(0)
  const { data, loading, error } = useFetch(() => meteoService.get(parcelleId, force > 0), [parcelleId, force])

  // keep one forecast every 6 hours for readability
  const points = (data?.data ?? []).filter((_, i) => i % 2 === 0).slice(0, 12)
  const r = data?.resume

  return (
    <Card>
      <CardHeader
        title="Prévisions météo (72 h)"
        subtitle={r?.source === 'simulation' ? 'Fournisseur simulé (hors ligne) — valeurs non réelles' : r?.source === 'open-meteo' ? 'Source : Open-Meteo' : undefined}
        action={<button onClick={() => setForce((f) => f + 1)} className="rounded-md p-1.5 text-faint hover:bg-canvas hover:text-ink" aria-label="Actualiser"><RefreshCw className={`size-4 ${loading ? 'animate-spin' : ''}`} /></button>}
      />
      {error ? <p className="px-5 py-8 text-center text-sm text-alert-700">{errorMessage(error)}</p>
        : !data ? <div className="flex justify-center py-10"><Spinner /></div>
        : !points.length ? <p className="px-5 py-8 text-center text-sm text-muted">{data.message}</p>
        : (
          <>
            <div className={`mx-5 mt-4 rounded-lg px-4 py-3 text-sm ${r.irrigation_reportee ? 'bg-water-50 text-water-700' : 'bg-leaf-50 text-leaf-700'}`}>
              {r.irrigation_reportee
                ? `Pluie probable (${formatNumber(r.probabilite_pluie_24h, 0)} %) : l'irrigation automatique est reportée.`
                : `Pas de pluie significative attendue sur 24 h (${formatNumber(r.probabilite_pluie_24h, 0)} %). Cumul prévu : ${formatNumber(r.precipitation_24h_mm, 1)} mm.`}
            </div>
            <div className="flex gap-2 overflow-x-auto px-5 py-4">
              {points.map((p) => {
                const Icon = p.probabilite_pluie >= 50 ? CloudRain : p.probabilite_pluie >= 20 ? CloudSun : Sun
                const d = new Date(p.date)
                return (
                  <div key={p.date} className="flex w-[72px] shrink-0 flex-col items-center rounded-lg border border-line py-2.5 text-center">
                    <span className="text-[11px] font-medium capitalize text-muted">{d.toLocaleDateString('fr-FR', { weekday: 'short' })}</span>
                    <span className="font-mono text-[11px] text-faint">{d.getHours()}h</span>
                    <Icon className={`my-1.5 size-5 ${p.probabilite_pluie >= 50 ? 'text-water-500' : 'text-soil-500'}`} />
                    <span className="font-mono text-sm">{Math.round(p.temperature)}°</span>
                    <span className="text-[11px] text-water-700">{Math.round(p.probabilite_pluie)} %</span>
                  </div>
                )
              })}
            </div>
          </>
        )}
    </Card>
  )
}
