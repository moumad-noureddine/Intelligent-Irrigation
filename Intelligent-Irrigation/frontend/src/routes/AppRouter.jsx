import { Route, Routes } from 'react-router'
import AppLayout from '@/layouts/AppLayout.jsx'
import AuthLayout from '@/layouts/AuthLayout.jsx'
import ProtectedRoute from './ProtectedRoute.jsx'
import GuestRoute from './GuestRoute.jsx'
import LoginPage from '@/pages/auth/LoginPage.jsx'
import RegisterPage from '@/pages/auth/RegisterPage.jsx'
import DashboardPage from '@/pages/DashboardPage.jsx'
import ModulePlaceholderPage from '@/pages/ModulePlaceholderPage.jsx'
import NotFoundPage from '@/pages/NotFoundPage.jsx'
import ParcellesPage from '@/pages/ParcellesPage.jsx'
import ParcelleDetailPage from '@/pages/ParcelleDetailPage.jsx'
import ZonesPage from '@/pages/ZonesPage.jsx'
import CulturesPage from '@/pages/CulturesPage.jsx'
import ZoneDetailPage from '@/pages/ZoneDetailPage.jsx'
import CapteursPage from '@/pages/CapteursPage.jsx'
import CapteurDetailPage from '@/pages/CapteurDetailPage.jsx'
import ElectrovannesPage from '@/pages/ElectrovannesPage.jsx'
import ProgrammationsPage from '@/pages/ProgrammationsPage.jsx'
import OperationsPage from '@/pages/OperationsPage.jsx'
import AlertesPage from '@/pages/AlertesPage.jsx'

const upcoming = [['statistiques', 'Statistiques']]

export default function AppRouter() {
  return (
    <Routes>
      <Route element={<GuestRoute />}>
        <Route element={<AuthLayout />}>
          <Route path="connexion" element={<LoginPage />} />
          <Route path="inscription" element={<RegisterPage />} />
        </Route>
      </Route>
      <Route element={<ProtectedRoute />}>
      <Route element={<AppLayout />}>
        <Route index element={<DashboardPage />} />
        <Route path="parcelles" element={<ParcellesPage />} />
        <Route path="parcelles/:id" element={<ParcelleDetailPage />} />
        <Route path="zones" element={<ZonesPage />} />
        <Route path="zones/:id" element={<ZoneDetailPage />} />
        <Route path="cultures" element={<CulturesPage />} />
        <Route path="capteurs" element={<CapteursPage />} />
        <Route path="capteurs/:id" element={<CapteurDetailPage />} />
        <Route path="electrovannes" element={<ElectrovannesPage />} />
        <Route path="programmations" element={<ProgrammationsPage />} />
        <Route path="operations" element={<OperationsPage />} />
        <Route path="alertes" element={<AlertesPage />} />
        {upcoming.map(([path, title]) => (
          <Route key={path} path={path} element={<ModulePlaceholderPage title={title} />} />
        ))}
        <Route path="*" element={<NotFoundPage />} />
      </Route>
      </Route>
    </Routes>
  )
}
