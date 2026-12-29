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
    index component rules. Build only the display columns and features I specify
    below. Ask only when a missing detail blocks something I specified.

    ## Admin

    ### Display columns

    - [columns to display]

    ### Table features

    - [ ] Sort
        - Sortable columns: [columns users can sort by]
        - Default sort: [column]
    - [ ] Search
        - Searchable fields: [fields users can search]
    - [ ] Filter
        - Filterable columns: [columns users can filter by]

    ### Row actions

    - [ ] Edit (page form or modal)
    - [ ] Delete

    ### Index actions

    - [ ] Add (page form or modal)
    ```
