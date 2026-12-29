# Workflows and prompts

The steps for each job, with the prompts to use.

## Database design

1. Design. Copy the whole block, fill in your fields and give it to AI. It
   creates the schema and relationships document.

    ```markdown +code
    Invoke the `nk-laravel-best-practices` and `nk-documentation-best-practices`
    skills. Follow the database design rules in `nk-laravel-best-practices`,
    including its design document template and standard column reference.
    Use the fields and requirements supplied below.

    Save the schema and relationships document at
    `resources/views/design/database-schema-and-relationships.md`,
    relative to the application root.

    # Database Schema Template

    ## Table: <TableName>

    ### Columns

    - <column_name>
    - <column_name>

    ### Relationships

    - <relationship description>

    ```

2. Use the schema and relationships document to build the database changes.

    **Example prompt**

    ```markdown +code
    Read `resources/views/design/database-schema-and-relationships.md` from the
    application root. Implement the schema and relationships as written.
    Create or update only the migrations, models and factories it requires.

    Follow the application's conventions and applicable skills. For a new
    table with no existing migration, create a new migration. If an existing
    migration needs changes and the migration approach has not been agreed,
    ask whether to edit the source migration or add a forward migration.
    ```

## Livewire index (review)

1. Copy the whole block, fill it in and give it to AI.

    ```markdown +code
    Create a Livewire index for [resource].

    Invoke the `nk-livewire-best-practices` skill and follow its resource config and
    index component rules. Build only what is listed below. Leave out anything I
    haven't listed. Ask only when a missing detail blocks something I listed.

    // Delete any optional line you do not need.

    **Configuration**

    'columns' => [columns to show],
    'perPage' => 16, // optional, default 16

    **Sorting**

    'sortableColumns' => [columns users can sort by], // optional, no clickable headings
    'sortColumn' => [default sort column], // optional, no default sort
    'sortDirection' => [asc or desc], // optional, ascending

    **Searching**

    'searchableFields' => [fields users can search], // optional, no search box



    **Filtering**

    <!-- not done -->
    'filterableFields' => [fields users can filter by],
    'buttons' => [create, edit, delete], // page form or modal
    ```
