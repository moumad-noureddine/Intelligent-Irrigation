import { lazy, Suspense } from 'react'
import { Route, Routes } from 'react-router'
import AppLayout from '@/layouts/AppLayout.jsx'
import AuthLayout from '@/layouts/AuthLayout.jsx'
import ProtectedRoute from './ProtectedRoute.jsx'
import GuestRoute from './GuestRoute.jsx'
import RoleRoute from './RoleRoute.jsx'
import Spinner from '@/components/ui/Spinner.jsx'
import LoginPage from '@/pages/auth/LoginPage.jsx'
import RegisterPage from '@/pages/auth/RegisterPage.jsx'
import ForgotPasswordPage from '@/pages/auth/ForgotPasswordPage.jsx'
import ResetPasswordPage from '@/pages/auth/ResetPasswordPage.jsx'
import NotFoundPage from '@/pages/NotFoundPage.jsx'

// Pages are loaded on demand (code splitting) to keep the initial bundle small.
const DashboardPage = lazy(() => import('@/pages/DashboardPage.jsx'))
const ParcellesPage = lazy(() => import('@/pages/ParcellesPage.jsx'))
const ParcelleDetailPage = lazy(() => import('@/pages/ParcelleDetailPage.jsx'))
const ZonesPage = lazy(() => import('@/pages/ZonesPage.jsx'))
const ZoneDetailPage = lazy(() => import('@/pages/ZoneDetailPage.jsx'))
const CulturesPage = lazy(() => import('@/pages/CulturesPage.jsx'))
const CapteursPage = lazy(() => import('@/pages/CapteursPage.jsx'))
const CapteurDetailPage = lazy(() => import('@/pages/CapteurDetailPage.jsx'))
const ElectrovannesPage = lazy(() => import('@/pages/ElectrovannesPage.jsx'))
const ProgrammationsPage = lazy(() => import('@/pages/ProgrammationsPage.jsx'))
const OperationsPage = lazy(() => import('@/pages/OperationsPage.jsx'))
const AlertesPage = lazy(() => import('@/pages/AlertesPage.jsx'))
const StatistiquesPage = lazy(() => import('@/pages/StatistiquesPage.jsx'))
const ProfilePage = lazy(() => import('@/pages/ProfilePage.jsx'))
const RapportsPage = lazy(() => import('@/pages/RapportsPage.jsx'))
const UtilisateursPage = lazy(() => import('@/pages/admin/UtilisateursPage.jsx'))
const JournauxPage = lazy(() => import('@/pages/admin/JournauxPage.jsx'))

const page = (Component) => (
  <Suspense fallback={<div className="flex justify-center py-24"><Spinner /></div>}>
    <Component />
  </Suspense>
)

export default function AppRouter() {
  return (
    <Routes>
      <Route element={<GuestRoute />}>
        <Route element={<AuthLayout />}>
          <Route path="connexion" element={<LoginPage />} />
          <Route path="inscription" element={<RegisterPage />} />
          <Route path="mot-de-passe-oublie" element={<ForgotPasswordPage />} />
        </Route>
      </Route>
      {/* Reachable while logged in or not (link received by e-mail). */}
      <Route element={<AuthLayout />}>
        <Route path="reinitialiser-mot-de-passe" element={<ResetPasswordPage />} />
      </Route>

      <Route element={<ProtectedRoute />}>
        <Route element={<AppLayout />}>
          <Route element={<RoleRoute role="agriculteur" />}>
            <Route index element={page(DashboardPage)} />
            <Route path="parcelles" element={page(ParcellesPage)} />
            <Route path="parcelles/:id" element={page(ParcelleDetailPage)} />
            <Route path="zones" element={page(ZonesPage)} />
            <Route path="zones/:id" element={page(ZoneDetailPage)} />
            <Route path="cultures" element={page(CulturesPage)} />
            <Route path="capteurs" element={page(CapteursPage)} />
            <Route path="capteurs/:id" element={page(CapteurDetailPage)} />
            <Route path="electrovannes" element={page(ElectrovannesPage)} />
            <Route path="programmations" element={page(ProgrammationsPage)} />
            <Route path="operations" element={page(OperationsPage)} />
            <Route path="alertes" element={page(AlertesPage)} />
            <Route path="statistiques" element={page(StatistiquesPage)} />
            <Route path="rapports" element={page(RapportsPage)} />
          </Route>
          <Route path="admin" element={<RoleRoute role="administrateur" />}>
            <Route path="utilisateurs" element={page(UtilisateursPage)} />
            <Route path="journaux" element={page(JournauxPage)} />
          </Route>
          <Route path="profil" element={page(ProfilePage)} />
          <Route path="*" element={<NotFoundPage />} />
        </Route>
      </Route>
    </Routes>
  )
}
