# Nav from JSON Guide

<p class="lead">Create navigation from JSON, register its routes and render the
menu. Add nested or imported menus as needed.</p>

## 1. Create the Navigation File

Create a file in `resources/navs/`, for example `nav-main.json`. Define a named
menu with a `links` array:

```json +code
{
    "main": {
        "links": [
            { "name": "Home", "route_name": "home", "exclude_route": true },
            { "name": "About", "route_name": "about" }
        ]
    }
}
```

This example assumes `home` already exists, so `exclude_route` prevents duplicate
registration.

See [Nav JSON Configuration](/docs/gotime/core-concepts/nav-json-configuration)
for the file structure and available properties.

## 2. Register the Routes

Register the navigation file in `routes/web.php`:

```php +code
use Naykel\Gotime\RouteBuilder;

(new RouteBuilder('nav-main'))->create();
```

If this navigation file is already registered, don't add the call again. See
[RouteBuilder](/docs/gotime/core-concepts/route-builder) for route generation,
view selection and excluding routes already defined elsewhere.

## 3. Render the Menu

Add this to the Blade view where you want the menu to appear:

```html +code-blade
<x-gt-nav filename="nav-main" menuname="main" />
```

This renders the `main` menu from `nav-main.json`. See the
[Nav component](/docs/gotime/components/nav) for layouts and display options.

## 4. Add Nested or Imported Menus

### Nested Menus

Add an entry with `children` to your menu's `links` array:

```json +code
{
    "name": "Products",
    "exclude_route": true,
    "children": [
        { "name": "Laptops", "route_name": "products.laptops" },
        { "name": "Phones", "route_name": "products.phones" }
    ]
}
```

Products opens the child menu without creating a parent route. See
[Nested Items](/docs/gotime/core-concepts/nav-json-configuration#nested-items)
for nesting rules.

### Imported Menus

To reuse a menu from another JSON file, add an import entry to `links`:

```json +code
{
    "name": "Other",
    "import": "nav-other.main"
}
```

This displays the `main` menu from `nav-other.json` as children of Other.

Imports are resolved by Nav. RouteBuilder skips import entries, so register the
source file separately if its routes need generating:

```php +code
(new RouteBuilder('nav-other'))->create();
```

See
[Importing Menus](/docs/gotime/core-concepts/nav-json-configuration#importing-menus)
for filtering and other import options.
