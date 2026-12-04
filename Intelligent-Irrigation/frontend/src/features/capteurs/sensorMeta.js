import { Droplet, Thermometer, CloudDrizzle, Gauge, CloudRain } from 'lucide-react'

/** Icon and accent per sensor type. */
export const sensorMeta = {
  HUMIDITE_SOL: { icon: Droplet, tone: 'text-water-500 bg-water-50', stroke: '#2b7fb8' },
  TEMPERATURE: { icon: Thermometer, tone: 'text-soil-500 bg-soil-50', stroke: '#c2841a' },
  HUMIDITE_AIR: { icon: CloudDrizzle, tone: 'text-leaf-600 bg-leaf-50', stroke: '#2f7d4a' },
  DEBIT: { icon: Gauge, tone: 'text-water-700 bg-water-50', stroke: '#1d5d89' },
  PLUVIOMETRE: { icon: CloudRain, tone: 'text-muted bg-canvas', stroke: '#5d6a5f' },
}
