# Feature Plan: Filtering

## Goal

Let users narrow a list of records to the ones they want. This is the filtering
part of the [Livewire index](/design/feature-plan-livewire-index) feature.

Search finds records containing some text. A filter shows only records with a
chosen value. Used together, a record must match both.

## Filter types

| Type              | Example                   | Exists now? | Need it? |
| ----------------- | ------------------------- | ----------- | -------- |
| One choice        | Status is draft           | Yes         | Yes      |
| Yes or no         | Active or inactive        | Yes         | ?        |
| Several choices   | Role is admin or editor   | Yes         | Yes      |
| Preset date range | Created this month        | Yes         | Yes      |
| Custom date range | Created between two dates | Partly      | ?        |
| Number range      | Price from 50 to 100      | No          | ?        |
| No value          | Records with no status    | No          | Yes      |
| Related records   | Posts that have a tag     | No          | ?        |

## Use cases

- [ ] A user can filter records and clear the filter.
- [ ] A user can filter by more than one field, such as status and owner.
- [ ] A user can filter by several values of one field, such as two roles.
- [ ] A user can filter by a date range.
- [ ] A user can find records that have no value, such as no status.
- [ ] A user can combine search and filters.
- [ ] A user can see which filters are active.

## Functional requirements

- [ ] Filters can be cleared one at a time or all together.
- [ ] Changing a filter goes back to the first page.
- [ ] A filter narrows the search results and never widens them.
- [ ] Only the chosen fields can be filtered.
- [ ] A value of `0` filters the records, even when it's sent as text.

## Known problems

- Search can widen a filter, because its conditions aren't grouped.
- The text `'0'` clears a filter instead of applying it.
- Clearing a date range leaves its column behind.

## Tasks

Work through one at a time and prove each in Wiggity.

- [ ] Fix the GoTime search bug, so search can't widen a filter.
- [ ] Fix the text `'0'` clearing a filter.
- [ ] Fix clearing a date range leaving its column behind.
- [ ] Write feature tests for the use cases and functional requirements.
- [ ] Update the Livewire index prompt as each part is proven.
- [ ] Merge the three filtering docs into one, and fix the price range example.
- [ ] Demonstrate the same filter in different ways, with different buttons and
      views.
