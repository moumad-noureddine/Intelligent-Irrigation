import { Route, Routes } from 'react-router'
import AppLayout from '@/layouts/AppLayout.jsx'
import DashboardPage from '@/pages/DashboardPage.jsx'
import ModulePlaceholderPage from '@/pages/ModulePlaceholderPage.jsx'
import NotFoundPage from '@/pages/NotFoundPage.jsx'

const upcoming = [
  ['parcelles', 'Parcelles'],
  ['zones', "Zones d'irrigation"],
  ['cultures', 'Cultures'],
  ['capteurs', 'Capteurs'],
  ['programmations', 'Programmations'],
  ['operations', 'Opérations'],
  ['statistiques', 'Statistiques'],
]

export default function AppRouter() {
  return (
    <Routes>
      <Route element={<AppLayout />}>
        <Route index element={<DashboardPage />} />
        {upcoming.map(([path, title]) => (
          <Route key={path} path={path} element={<ModulePlaceholderPage title={title} />} />
        ))}
        <Route path="*" element={<NotFoundPage />} />
      </Route>
    </Routes>
  )
}
