import { Outlet } from 'react-router'
import Brand from '@/components/layout/Brand.jsx'
import orchard from '@/assets/auth-orchard.jpg'

export default function AuthLayout() {
  return (
    <div className="grid min-h-screen lg:grid-cols-[1fr_minmax(0,560px)] xl:grid-cols-[1fr_620px]">
      <aside className="relative hidden overflow-hidden bg-leaf-900 lg:block">
        <img src={orchard} alt="Verger d'agrumes irrigué au goutte-à-goutte dans le Souss" className="absolute inset-0 size-full object-cover opacity-80" />
        <div className="absolute inset-0 bg-gradient-to-t from-leaf-900 via-leaf-900/30 to-leaf-900/10" />
        <div className="relative flex h-full flex-col justify-between p-10">
          <Brand />
          <div className="max-w-md text-white">
            <p className="text-3xl font-semibold leading-tight tracking-tight">Chaque goutte au bon endroit, au bon moment.</p>
            <p className="mt-3 text-sm text-leaf-100/80">
              Parcelles, capteurs, programmation et consommation d'eau réunis dans un seul espace de travail.
            </p>
          </div>
        </div>
      </aside>
      <main className="flex items-center justify-center px-5 py-10 sm:px-10">
        <div className="w-full max-w-[400px]">
          <div className="mb-8 lg:hidden">
            <div className="inline-flex rounded-xl bg-leaf-900 p-2.5">
              <Brand />
            </div>
          </div>
          <Outlet />
        </div>
      </main>
    </div>
  )
}
