# Project Context

## Decided

- [02-naykel-project-plan.md](resources/views/design/02-naykel-project-plan.md) will eventually become the project plan
  template. For now it is deliberately filled with Naykel's own information.
  Don't generalise it until Nathan asks.

    **This will be updated later.** The goal is a reusable template for planning
    any project, and we are working it out by filling it in for Naykel first.
    The Naykel details are wrong for a template and will be taken out then.

- **The lifecycle is cycles within cycles.** It isn't one loop. Parts of the
  [development lifecycle](resources/views/design/01-naykel-development-lifecycle.md)
  branch off into smaller cycles of their own, and each one comes back to the
  main lifecycle. Those smaller cycles need to be defined before we rely on them
  to do the work.

- **The development lifecycle is Naykel's business process.** Naykel is my
  business, not just this website, so the lifecycle applies to every project I
  work on, such as Facts of Life.

- **The design documents still have working notes in them.** I'm using the
  documents in `resources/views/design` to build my existing work, so notes and
  example values stay for now. **They will all be cleaned out later.**

- **All prompts live in Workflows and prompts.** A prompt that has a form sits
  in one block with it, so I can copy the whole thing in one go.

- **Where Gotime feature work happens.** Decided so I stop flip-flopping.
    - **Naykel** (this app) holds the plans and documentation, because it's where
      my design system lives. It can also hold demos, so the docs can show a
      working example. Demo material stays separate from the real site, with its
      own table, seeded data and route.
    - **Gotime** holds the code, because that's where the feature belongs.
    - **Wiggity** proves the feature works in a fresh application, not just in
      this one.

- **Blank templates live in Naykel, real filled-in documents live in Wiggity.**
  Naykel holds the templates and docs. Wiggity holds the actual documents and
  data, as any real project would.

- **Filled-in prompts are saved in Wiggity, to serve as examples.** Only once a
  prompt is confirmed to work, move it into a prompts folder beside the design
  documents it produces.

## Parked

- **GoTime search bug, for when we do filtering.** Explain it in plain words when
  I ask. Search looks in several fields, joined by "or". Those aren't grouped, so
  once a filter is added, a record can match the search and show even though the
  filter should hide it. The fix is grouping the search conditions in GoTime's
  `Searchable` trait. Not fixed yet.
