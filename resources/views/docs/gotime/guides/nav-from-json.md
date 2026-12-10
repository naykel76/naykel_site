# Nav from JSON Guide (review)

<p class="lead">Connect navigation JSON to generated routes and a rendered
menu.</p>

## 1. Create Nav JSON (review)

- Place file in `resources/navs/`.
- Define menu groups with `links` arrays.

## 2. Register Routes (review)

Use `RouteBuilder` in your routes file.

```php +code
(new \Naykel\Gotime\RouteBuilder('nav-main'))->create();
```

## 3. Render Menu (review)

```html +code-blade
<x-gt-nav filename="nav-main" menuname="main" />
```

## 4. Add Nested/Imported Menus (review)

Use `children` and import keys (`import`, `include`, `exclude`, `include_any`, `other`).
