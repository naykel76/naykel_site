# Workflows and prompts

The steps for each job, with the prompts to use.

## Database design

1. Design. Copy the whole
   [database schema template](/design/templates/database-schema-template), fill in
   your fields and give it to AI. It creates the schema and relationships
   document.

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

    Flag any unresolved decision that blocks implementation before making
    the affected change.
    ```

## Livewire index (review)

1. Copy the whole
   [Livewire index template](/design/templates/livewire-index-template), fill it in
   and give it to AI.
