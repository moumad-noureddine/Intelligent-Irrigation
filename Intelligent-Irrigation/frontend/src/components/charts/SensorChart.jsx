import { Area, AreaChart, CartesianGrid, ReferenceLine, ResponsiveContainer, Tooltip, XAxis, YAxis } from 'recharts'

const axis = { fontSize: 11, fill: '#8a958b' }

/** Time series of sensor readings with optional threshold lines. */
export default function SensorChart({ data, unite, stroke = '#2b7fb8', seuil, height = 280 }) {
  const rows = data.map((m) => ({ t: new Date(m.horodatage).getTime(), valeur: m.valeur }))
  const span = rows.length ? rows.at(-1).t - rows[0].t : 0
  const fmt = (t) =>
    new Date(t).toLocaleString('fr-FR', span > 2 * 864e5 ? { day: '2-digit', month: '2-digit' } : { hour: '2-digit', minute: '2-digit' })

  return (
    <ResponsiveContainer width="100%" height={height}>
      <AreaChart data={rows} margin={{ top: 10, right: 12, bottom: 0, left: -10 }}>
        <defs>
          <linearGradient id="sensorFill" x1="0" y1="0" x2="0" y2="1">
            <stop offset="0%" stopColor={stroke} stopOpacity={0.22} />
            <stop offset="100%" stopColor={stroke} stopOpacity={0} />
          </linearGradient>
        </defs>
        <CartesianGrid vertical={false} stroke="#eceee6" />
        <XAxis dataKey="t" type="number" scale="time" domain={['dataMin', 'dataMax']} tickFormatter={fmt} tick={axis} tickLine={false} axisLine={false} minTickGap={40} />
        <YAxis tick={axis} tickLine={false} axisLine={false} width={48} unit={unite === '%' ? '%' : ''} domain={['auto', 'auto']} />
        <Tooltip labelFormatter={(t) => new Date(t).toLocaleString('fr-FR')} formatter={(v) => [`${v} ${unite}`, 'Valeur']} contentStyle={{ borderRadius: 10, borderColor: '#e3e6db', fontSize: 12 }} />
        {seuil && <ReferenceLine y={seuil.valeur_min} stroke="#c2412d" strokeDasharray="4 4" label={{ value: `min ${seuil.valeur_min}`, fill: '#c2412d', fontSize: 10, position: 'insideBottomRight' }} />}
        {seuil && <ReferenceLine y={seuil.valeur_max} stroke="#c2841a" strokeDasharray="4 4" label={{ value: `max ${seuil.valeur_max}`, fill: '#c2841a', fontSize: 10, position: 'insideTopRight' }} />}
        <Area type="monotone" dataKey="valeur" stroke={stroke} strokeWidth={2} fill="url(#sensorFill)" dot={false} isAnimationActive={false} />
      </AreaChart>
    </ResponsiveContainer>
  )
}
