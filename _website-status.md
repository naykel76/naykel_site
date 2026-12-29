# Website Status (review)

Tracks integration and checks for the features selected in the
[project plan](resources/views/design/02-naykel-project-plan.md). Package reviews remain in their own status files.

## Status Key (review)

| Label  | Meaning                                     |
| ------ | ------------------------------------------- |
| ✅      | Confirmed complete for this column          |
| review | Present or attempted, awaiting confirmation |
| blank  | Not yet recorded as complete                |

**Added to site** means integrated into the application. **Checked on site** means
the agreed behaviour has been verified there. A feature can work on this site
while its broader package review remains outstanding.

## Navbar

| Feature                               | Added to site | Checked on site |
| ------------------------------------- | ------------- | --------------- |
| Branding / logo                       | ✅            | ✅              |
| Main navigation links                 | ✅            | ✅              |
| Dropdown menus                        | ✅            | ✅              |
| Login button                          |               |                 |
| Registration link                     |               |                 |
| Account menu                          |               |                 |
| Burger menu button                    | ✅            | ✅              |
| Drawer navigation                     | ✅            | ✅              |
| Responsive layout and menu visibility | ✅            | ✅              |

Blank entries do not establish that the component is missing from JTB or Gotime.

The navbar/drawer increment is complete for its agreed use. The local override
intentionally has no Sign In and keeps the burger visible at every screen size
for development. These choices are not Gotime defaults. Account controls remain
parked; Nathan is handling active styling. Package-wide coverage is tracked
separately in the package status files.
