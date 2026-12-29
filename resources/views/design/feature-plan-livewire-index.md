# Feature Plan: Livewire index

## Goal

Create an index page that lists all the records of one resource, where users can
find them and act on them.

## Use cases

### View records

- [x] A user can view all the records.
- [x] A user can see when there are no records.
- [x] A user can move between pages of results.
- [x] A user can sort records and reverse the order.
- [ ] A user can choose which columns are shown.
- [ ] A user can choose how many records are shown on a page.

### Find a record

- [x] A user can search records.
- [ ] A user can filter records and clear the filter.
- [ ] A user can filter by more than one field, such as status and owner.
- [ ] A user can filter by a date range.
- [ ] A user can find records that have no value, such as no status.
- [ ] A user can combine search and filters.

### Act on a record

- [ ] A user can add a record.
- [ ] A user can open a record to edit it.
- [ ] A user can delete a record after confirming, or cancel.
- [ ] A user can select one, several or all records on a page, and clear the selection.
- [ ] A user can delete the selected records after confirming how many.

## Functional requirements

### Display

- [x] Yes or no values show as Yes or No.
- [x] A missing value leaves the cell blank.
- [x] There is a default number of records per page.

### Search

- [x] Search matches any part of a value.
- [x] Changing the search goes back to the first page.

### Sort

- [x] Records have a default sort.
- [ ] Only the chosen columns can be sorted.
- [ ] Changing the sort goes back to the first page.

### Filter

- [ ] Filters can be cleared one at a time or all together.
- [ ] Changing a filter goes back to the first page.
- [ ] A filter narrows the search results and never widens them.

### Setup

- [x] Each job chooses its columns, searchable fields and default sort in config.

## Tasks

- [ ] Write the Livewire index prompt.
  - [x] Define columns
  - [x] Define default sort
  - [x] Define sort direction
  - [x] Define sortable columns
  - [ ] Define searchable fields
  - [ ] Define filterable fields
  - [ ] Define date range and empty value filters
  - [ ] Define add, edit and delete
  - [ ] Define selecting and bulk delete
  - [ ] Define records per page
  - [ ] Define column choice

<!-- list each use case as a check box on the prmmpt -->

<!-- this is shit but we will work on it! -->
- [ ] Check the component against the View records use cases, and fix what's missing.
- [ ] Check the component against the Find a record use cases, and fix what's missing.
- [ ] Check the component against the Act on a record use cases, and fix what's missing.
- [ ] Check the component against the functional requirements, and fix what's missing.
- [ ] Write feature tests for what's been checked.
- [ ] Check the page in a browser.
- [ ] Update the Livewire index prompt as each part is proven.

- [ ] Build the list.
- [ ] Add the ways to find records.
- [ ] Add the actions.
- [ ] Write feature tests for the use cases and functional requirements.
- [ ] Check the page in a browser.
