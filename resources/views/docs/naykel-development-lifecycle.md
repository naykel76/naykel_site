# Naykel development lifecycle

How work is planned, built, tested and maintained in a Naykel application.

The lifecycle runs at more than one level. A whole project has its own cycle,
and parts of it, such as building a feature, branch off into smaller cycles of
their own. Start at whichever part the work needs.

Use it as a checklist. Each stage names the document it produces, such as a
feature plan, and links to the template for it.

Set up the application first with
[Creating a Naykel application](/docs/creating-a-naykel-application).

## Terms

- **Feature.** A part of the application, such as Users or Webinars.
- **Use case.** One thing someone does with a feature, such as an admin
  removing unverified users.
- **Task.** One small step in building a feature or a use case.

## Create the feature plan (review)

Create a feature plan from the [feature plan template](/docs/templates/feature-plan-template).

1. Write the goal.
2. Identify the use cases. (review)
3. [Design the database schema](#database-design) when the feature needs database changes.
4. Write a list of small tasks.

### Database design

Create the database schema and relationships document, then use it to guide
implementation.

1. Create the schema and relationships document.

    See the [schema design template](/docs/templates/database-schema-template) for an example field list.

    **Example prompt**

    ```markdown +code
    Invoke the `nk-laravel-best-practices` and `nk-documentation-best-practices`
    skills. Follow the database design rules in `nk-laravel-best-practices`,
    including its design document template and standard column reference.
    Use the fields and requirements supplied below.

    Table: widgets
    - title
    - published_at

    Save the schema and relationships document at
    `resources/views/design/database-schema-and-relationships.md`,
    relative to the application root. In your reply, flag any conflicts,
    missing decisions or blockers.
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

    Flag any unresolved decision that blocks implementation before making
    the affected change.
    ```

## Build the feature (review)

Work through the tasks one at a time, ticking each off.

### Create an index (review)

Fill in the [Livewire index template](/docs/templates/livewire-index-template)
for the index you want to build.

## Review the feature (review)

Check the work and update any documentation it touched.

## Developing a use case (review)

A use case follows the same steps as a feature, using the same [feature plan template](/docs/templates/feature-plan-template).
