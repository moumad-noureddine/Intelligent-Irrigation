import { Bar, BarChart, CartesianGrid, ResponsiveContainer, Tooltip, XAxis, YAxis } from 'recharts'
import { formatVolume } from '@/utils/format.js'

const axis = { fontSize: 11, fill: '#8a958b' }

/** Daily water volume (litres) bar chart. data: [{ jour, volume }] */
export default function ConsumptionChart({ data, height = 240 }) {
  const rows = data.map((d) => ({ ...d, label: new Date(d.jour).toLocaleDateString('fr-FR', { day: '2-digit', month: '2-digit' }) }))
  return (
    <ResponsiveContainer width="100%" height={height}>
      <BarChart data={rows} margin={{ top: 8, right: 8, bottom: 0, left: -8 }}>
        <CartesianGrid vertical={false} stroke="#eceee6" />
        <XAxis dataKey="label" tick={axis} tickLine={false} axisLine={false} interval="preserveStartEnd" />
        <YAxis tick={axis} tickLine={false} axisLine={false} tickFormatter={(v) => (v >= 1000 ? `${v / 1000} m³` : v)} width={52} />
        <Tooltip cursor={{ fill: '#eef6f0' }} formatter={(v) => [formatVolume(v), 'Volume']} labelFormatter={(l) => `Jour ${l}`} contentStyle={{ borderRadius: 10, borderColor: '#e3e6db', fontSize: 12 }} />
        <Bar dataKey="volume" fill="#2b7fb8" radius={[4, 4, 0, 0]} maxBarSize={28} />
      </BarChart>
    </ResponsiveContainer>
  )
}
