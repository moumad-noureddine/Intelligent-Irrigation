import { useState } from 'react'

/** State for "create / edit" and "delete" modals of a CRUD page. */
export default function useCrudModals() {
  const [editing, setEditing] = useState(null) // null = closed, {} = create, item = edit
  const [deleting, setDeleting] = useState(null)
  return {
    editing,
    deleting,
    openCreate: () => setEditing({}),
    openEdit: (item) => setEditing(item),
    closeEdit: () => setEditing(null),
    openDelete: (item) => setDeleting(item),
    closeDelete: () => setDeleting(null),
  }
}
