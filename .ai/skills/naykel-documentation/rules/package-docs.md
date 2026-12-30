# Package Docs

## Doc Placement

- Put guides and how-tos in `guides/`, as flat files named by topic.
  - `{topic}-getting-started.md` is the guide. It covers setup with a simple example and links
      to the how-tos.
  - `{topic}-how-tos.md` holds the tasks, one section per task. Split a task
      into its own page only when the how-tos page becomes unwieldy.
- Trait docs in `traits/` are the API reference for that trait.
- Do not put technical reference material in `guides/` just because the subject
  happens to be a Livewire component or framework class.

## Guides

1. `## Basic Usage`, the setup and a simple working example.
2. `## See Also` at the bottom, linking the how-tos, and the trait doc if one
   exists.

## How-Tos

- One `##` section per task.
- Each section stands on its own.
- Put each piece of a view in its own code block.

## Top-Level Package Docs

Use for top-level package or framework documentation such as Gotime and Authit.

```markdown
1. ## Installation
2. ## How It Works    ← mental model, keep short
3. ## Basic Usage     ← minimum working example
4. ## Configuration   ← options, config files
5. Additional sections as needed
```

Rules:

- Show a working example as early as possible.
- Link to component docs rather than repeating their content.
