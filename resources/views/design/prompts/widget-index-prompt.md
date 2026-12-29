# Widget index prompt

<p class="lead">A filled-in Livewire index prompt for widgets, to copy when testing and to compare against what gets built.</p>

Based on the blank template in
[Workflows and prompts](/design/04-workflows-and-prompts). Run the migration and
create some widgets before viewing the page.

```markdown +code
Use the `nk-livewire-best-practices` skill to create a Livewire index for
widgets.

**Configuration**

'columns' => ['code', 'name', 'department', 'status', 'is_active', 'price', 'published_at'],
'perPage' => 16,

**Sorting**

'sortableColumns' => ['code', 'name', 'price', 'published_at'],
'sortColumn' => 'name',
'sortDirection' => 'asc',

**Searching**

'searchableFields' => ['code', 'name'],
```
