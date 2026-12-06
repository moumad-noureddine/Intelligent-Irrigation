import { LayoutDashboard, Map, Grid3x3, Sprout, Radio, CalendarClock, Droplets, BarChart3, ToggleRight, Bell, FileText, Users, ScrollText } from 'lucide-react'

const agriculteur = [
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
      { to: '/capteurs', label: 'Capteurs', icon: Radio },
      { to: '/electrovannes', label: 'Électrovannes', icon: ToggleRight },
      { to: '/programmations', label: 'Programmations', icon: CalendarClock },
      { to: '/operations', label: 'Opérations', icon: Droplets },
    ],
  },
  {
    title: 'Supervision',
    items: [
      { to: '/alertes', label: 'Alertes', icon: Bell },
      { to: '/statistiques', label: 'Statistiques', icon: BarChart3 },
      { to: '/rapports', label: 'Rapports', icon: FileText },
    ],
  },
]

const administrateur = [
  {
    title: 'Administration',
    items: [
      { to: '/admin/utilisateurs', label: 'Utilisateurs', icon: Users },
      { to: '/admin/journaux', label: "Journal d'activité", icon: ScrollText },
    ],
  },
]

/** Sidebar entries depending on the role (UML actors Agriculteur / Administrateur). */
export const navigationFor = (role) => (role === 'administrateur' ? administrateur : agriculteur)
