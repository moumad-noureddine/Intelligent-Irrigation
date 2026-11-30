import { Hammer } from 'lucide-react'
import PageHeader from '@/components/ui/PageHeader.jsx'
import { Card } from '@/components/ui/Card.jsx'
import EmptyState from '@/components/ui/EmptyState.jsx'

/** Temporary page for modules planned in later development stages. */
export default function ModulePlaceholderPage({ title }) {
  return (
    <>
      <PageHeader title={title} />
      <Card>
        <EmptyState icon={Hammer} title="Module en cours de développement" description="Ce module sera implémenté dans une prochaine étape du projet." />
      </Card>
    </>
  )
}
