# Feature Plan: Bulk delete

## Goal

Let someone select several rows on a GoTime index and delete them in one
confirmed action.

## What it must do

- [ ] Each row on an index has a checkbox.
- [ ] A header checkbox selects every row on the current page.
- [ ] Selection is cleared after a delete, and when the page changes.
- [ ] A delete button shows once rows are selected.
- [ ] The confirmation modal shows how many items will be deleted.
- [ ] Deleting dispatches `model-deleted` and a `notify` message, like single delete.
- [ ] Single delete keeps working unchanged.

## Tasks

- [ ] Add a `WithBulkActions` trait in GoTime holding `$selected`, `$selectAll` and `deleteSelected()`.
- [ ] Add a count-aware bulk delete modal variant.
- [ ] Add a row checkbox and header checkbox to the index table markup.
- [ ] Use the trait on one index component in the naykel app.
- [ ] Write feature tests for select, select all, delete and clear.
- [ ] Document the trait.
