import { LayoutDashboard, Map, Grid3x3, Sprout, Radio, CalendarClock, Droplets, BarChart3 } from 'lucide-react'

/** Sidebar entries. Modules not yet implemented are flagged `soon`. */
export const navigation = [
  {
    title: 'Pilotage',
    items: [{ to: '/', label: 'Tableau de bord', icon: LayoutDashboard, end: true }],
  },
  {
    title: 'Exploitation',
    items: [
      { to: '/parcelles', label: 'Parcelles', icon: Map },
      { to: '/zones', label: "Zones d'irrigation", icon: Grid3x3 },
      { to: '/cultures', label: 'Cultures', icon: Sprout },
    ],
  },
  {
    title: 'Irrigation',
    items: [
      { to: '/capteurs', label: 'Capteurs', icon: Radio, soon: true },
      { to: '/programmations', label: 'Programmations', icon: CalendarClock, soon: true },
      { to: '/operations', label: 'Opérations', icon: Droplets, soon: true },
      { to: '/statistiques', label: 'Statistiques', icon: BarChart3, soon: true },
    ],
  },
]
