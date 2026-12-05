import { useState } from 'react'
import { Bar, BarChart, CartesianGrid, Cell, Legend, Line, LineChart, Pie, PieChart, ResponsiveContainer, Tooltip, XAxis, YAxis } from 'recharts'
import { Activity, CalendarDays, Droplets, Ruler } from 'lucide-react'
import PageHeader from '@/components/ui/PageHeader.jsx'
import { Card, CardHeader } from '@/components/ui/Card.jsx'
import StatCard from '@/components/ui/StatCard.jsx'
import Spinner from '@/components/ui/Spinner.jsx'
import ErrorState from '@/components/ui/ErrorState.jsx'
import ConsumptionChart from '@/components/charts/ConsumptionChart.jsx'
import useFetch from '@/hooks/useFetch.js'
import { statistiquesService } from '@/services/statistiquesService.js'
import { formatNumber, formatVolume } from '@/utils/format.js'

const axis = { fontSize: 11, fill: '#8a958b' }
const tooltip = { borderRadius: 10, borderColor: '#e3e6db', fontSize: 12 }
const PALETTE = ['#2f7d4a', '#2b7fb8', '#c2841a', '#7a5ea8', '#c2412d', '#4f9f6b']
const MODE_COLORS = { MANUEL: '#8a958b', PROGRAMME: '#2f7d4a', AUTOMATIQUE: '#2b7fb8' }

export default function StatistiquesPage() {
  const [jours, setJours] = useState(30)
  const { data: s, loading, error, reload } = useFetch(() => statistiquesService.get(jours), [jours])

  return (
    <>
      <PageHeader
        eyebrow="Supervision"
        title="Statistiques"
        description="Consommation d'eau et activité d'irrigation calculées à partir des sessions enregistrées en base."
        actions={
          <div className="flex rounded-lg border border-line bg-surface p-0.5">
            {[7, 30, 90].map((j) => (
              <button key={j} onClick={() => setJours(j)} className={`rounded-md px-3 py-1.5 text-sm font-medium ${jours === j ? 'bg-leaf-500 text-white' : 'text-muted hover:text-ink'}`}>{j} jours</button>
            ))}
          </div>
        }
      />
      {error ? <Card><ErrorState error={error} onRetry={reload} /></Card>
        : !s ? <div className="flex justify-center py-24"><Spinner /></div>
        : (
          <div className={loading ? 'opacity-60' : ''}>
            <div className="grid grid-cols-2 gap-4 lg:grid-cols-4">
              <StatCard icon={Droplets} label="Volume total" value={formatVolume(s.totaux.volume)} tone="water" hint={`Du ${new Date(s.periode.depuis).toLocaleDateString('fr-FR')} à aujourd'hui`} />
              <StatCard icon={CalendarDays} label="Moyenne journalière" value={formatVolume(s.totaux.moyenne_journaliere)} tone="water" />
              <StatCard icon={Activity} label="Sessions d'irrigation" value={s.totaux.sessions} hint={`${formatNumber(s.totaux.sessions / s.periode.jours, 1)} par jour`} />
              <StatCard icon={Ruler} label="Lame d'eau moyenne" value={formatNumber(s.totaux.superficie ? s.totaux.volume / (s.totaux.superficie * 10000) : null, 1)} unit="mm" tone="soil" hint={`Sur ${formatNumber(s.totaux.superficie, 1)} ha`} />
            </div>

            <Card className="mt-5">
              <CardHeader title="Consommation journalière" subtitle="Somme des volumes des sessions par jour" />
              <div className="px-3 pb-3 pt-4"><ConsumptionChart data={s.serie} height={260} /></div>
            </Card>

            <div className="mt-5 grid gap-5 lg:grid-cols-5">
              <Card className="lg:col-span-3">
                <CardHeader title="Consommation par parcelle" subtitle="Volume et lame d'eau apportée (1 mm/ha = 10 m³)" />
                <div className="p-4">
                  <ResponsiveContainer width="100%" height={Math.max(180, s.par_parcelle.length * 52)}>
                    <BarChart data={s.par_parcelle} layout="vertical" margin={{ left: 8, right: 24 }}>
                      <CartesianGrid horizontal={false} stroke="#eceee6" />
                      <XAxis type="number" tick={axis} tickLine={false} axisLine={false} tickFormatter={(v) => (v >= 1000 ? `${v / 1000} m³` : v)} />
                      <YAxis type="category" dataKey="nom" tick={{ ...axis, fill: '#17251b' }} width={170} tickLine={false} axisLine={false} />
                      <Tooltip contentStyle={tooltip} formatter={(v, _n, item) => [`${formatVolume(v)} · ${item.payload.lame_eau_mm ?? '—'} mm`, 'Volume']} cursor={{ fill: '#eef6f0' }} />
                      <Bar dataKey="volume" radius={[0, 4, 4, 0]} maxBarSize={26}>
                        {s.par_parcelle.map((_, i) => <Cell key={i} fill={PALETTE[i % PALETTE.length]} />)}
                      </Bar>
                    </BarChart>
                  </ResponsiveContainer>
                </div>
              </Card>
              <Card className="lg:col-span-2">
                <CardHeader title="Répartition par mode" subtitle="Part du volume selon le déclenchement" />
                <div className="p-4">
                  <ResponsiveContainer width="100%" height={240}>
                    <PieChart>
                      <Pie data={s.par_mode} dataKey="volume" nameKey="label" innerRadius={58} outerRadius={90} paddingAngle={2}>
                        {s.par_mode.map((m) => <Cell key={m.mode} fill={MODE_COLORS[m.mode]} />)}
                      </Pie>
                      <Tooltip contentStyle={tooltip} formatter={(v, n) => [formatVolume(v), n]} />
                      <Legend iconType="circle" wrapperStyle={{ fontSize: 12 }} />
                    </PieChart>
                  </ResponsiveContainer>
                </div>
              </Card>
            </div>

            <div className="mt-5 grid gap-5 lg:grid-cols-5">
              <Card className="lg:col-span-3">
                <CardHeader title="Tendance de l'humidité du sol" subtitle="Moyenne journalière des sondes par parcelle (mesures simulées)" />
                <div className="p-4">
                  {s.tendances_humidite.length === 0 ? <p className="py-16 text-center text-sm text-muted">Aucune mesure sur la période.</p> : (
                    <ResponsiveContainer width="100%" height={260}>
                      <LineChart data={s.tendances_humidite} margin={{ right: 12, left: -12 }}>
                        <CartesianGrid vertical={false} stroke="#eceee6" />
                        <XAxis dataKey="jour" tick={axis} tickLine={false} axisLine={false} tickFormatter={(d) => new Date(d).toLocaleDateString('fr-FR', { day: '2-digit', month: '2-digit' })} />
                        <YAxis tick={axis} tickLine={false} axisLine={false} unit="%" domain={['auto', 'auto']} />
                        <Tooltip contentStyle={tooltip} formatter={(v) => `${v} %`} labelFormatter={(d) => new Date(d).toLocaleDateString('fr-FR')} />
                        <Legend iconType="plainline" wrapperStyle={{ fontSize: 12 }} />
                        {s.parcelles_suivies.map((nom, i) => <Line key={nom} type="monotone" dataKey={nom} stroke={PALETTE[i % PALETTE.length]} strokeWidth={2} dot={false} connectNulls />)}
                      </LineChart>
                    </ResponsiveContainer>
                  )}
                </div>
              </Card>
              <Card className="lg:col-span-2">
                <CardHeader title="Classement des zones" subtitle="Les plus consommatrices sur la période" />
                <ul className="divide-y divide-line">
                  {s.par_zone.slice(0, 7).map((z, i) => {
                    const pct = s.par_zone[0]?.volume ? (z.volume / s.par_zone[0].volume) * 100 : 0
                    return (
                      <li key={z.id} className="px-5 py-3">
                        <div className="flex items-center justify-between gap-3 text-sm">
                          <span className="truncate"><span className="mr-2 font-mono text-xs text-faint">{i + 1}</span>{z.nom} <span className="text-muted">· {z.parcelle}</span></span>
                          <span className="shrink-0 font-mono">{formatVolume(z.volume)}</span>
                        </div>
                        <div className="mt-1.5 h-1.5 rounded-full bg-canvas"><div className="h-1.5 rounded-full bg-water-500" style={{ width: `${pct}%` }} /></div>
                      </li>
                    )
                  })}
                </ul>
              </Card>
            </div>
          </div>
        )}
    </>
  )
}
