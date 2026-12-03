import { useState } from 'react'
import { AlertTriangle } from 'lucide-react'
import Modal from './Modal.jsx'
import Button from './Button.jsx'

/** Confirmation modal for destructive actions. `onConfirm` may be async. */
export default function ConfirmDialog({ open, onClose, onConfirm, title, message, confirmLabel = 'Supprimer' }) {
  const [busy, setBusy] = useState(false)

  async function confirm() {
    setBusy(true)
    try {
      await onConfirm()
      onClose()
    } finally {
      setBusy(false)
    }
  }

  return (
    <Modal
      open={open}
      onClose={onClose}
      title={title}
      size="sm"
      footer={
        <>
          <Button variant="secondary" onClick={onClose} disabled={busy}>
            Annuler
          </Button>
          <Button variant="danger" onClick={confirm} loading={busy}>
            {confirmLabel}
          </Button>
        </>
      }
    >
      <div className="flex gap-3">
        <div className="flex size-10 shrink-0 items-center justify-center rounded-full bg-alert-50 text-alert-500">
          <AlertTriangle className="size-5" />
        </div>
        <p className="text-sm text-muted">{message}</p>
      </div>
    </Modal>
  )
}
