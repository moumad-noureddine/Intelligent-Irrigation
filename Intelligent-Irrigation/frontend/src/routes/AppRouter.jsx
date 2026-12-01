import { Route, Routes } from 'react-router'
import AppLayout from '@/layouts/AppLayout.jsx'
import DashboardPage from '@/pages/DashboardPage.jsx'
import ModulePlaceholderPage from '@/pages/ModulePlaceholderPage.jsx'
import NotFoundPage from '@/pages/NotFoundPage.jsx'
import ParcellesPage from '@/pages/ParcellesPage.jsx'
import ZonesPage from '@/pages/ZonesPage.jsx'
import CulturesPage from '@/pages/CulturesPage.jsx'

const upcoming = [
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
        <Route path="parcelles" element={<ParcellesPage />} />
        <Route path="zones" element={<ZonesPage />} />
        <Route path="cultures" element={<CulturesPage />} />
        {upcoming.map(([path, title]) => (
          <Route key={path} path={path} element={<ModulePlaceholderPage title={title} />} />
        ))}
        <Route path="*" element={<NotFoundPage />} />
      </Route>
    </Routes>
  )
}
