
# Database Schema Template

## Table: Products

### Columns

- code
- name
- content
- price
- stock

### Relationships

- Belongs to a category
- Has many order details

```markdown +code
Invoke the `nk-laravel-best-practices` and `nk-documentation-best-practices`
skills. Follow the database design rules in `nk-laravel-best-practices`,
including its design document template and standard column reference.
Use the fields and requirements supplied below.

Save the schema and relationships document at
`resources/views/design/database-schema-and-relationships.md`,
relative to the application root. In your reply, flag any conflicts,
missing decisions or blockers.

# Database Schema Template

## Table: <TableName>

### Columns

- <column_name>
- <column_name>

### Relationships

- <relationship description>

```
