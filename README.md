# Site7 Library

Ready-made sections, cards and Entry templates for Site7 sites, built only with page-builder elements.
The plan is in Site7 Engine `docs/28_LIBRARY_ELEMENTS_ADMIN_PLAN.md`.

## Folders

- `sections/<handle>/`: a section. It installs as a Saved Section.
- `cards/<handle>/`: a Custom Card. It installs as a Custom Card entry.
- `templates/<handle>/`: an Entry template (the layout of one kind of entry: blog post, product...). It installs as an Entry template, switched off until someone checks it and switches it on.
- `features/<handle>/`: a site feature (Blog, Shop, People...): the sections it adds, their list page, menu link and Entry templates. A site installs or removes it from Site7 Studio > Library > Features (Site7 Studio docs/65).

Each package folder holds:

- `manifest.json`: handle, type, version, title, the elements it uses, the packages it needs, its pictures, and the files left out.
- `content.json`: the entry tree, with values that work on any site.
- `images/`: the pictures, WebP, at most 1600 px wide.

Videos over 2 MB are not shipped. They are listed in `leftOut`, and the editor adds their own.

## Making and installing packages (Site7 Studio)

```
php craft site7-studio/sections/export <entryId> <handle> --out=<library>/sections
php craft site7-studio/sections/export <entryTemplateId> <handle> --out=<library>/templates
php craft site7-studio/sections/export-page <pageId> --out=<library>/sections
php craft site7-studio/sections/install <library>/sections/<handle>
```

Only add pictures that may be handed on: our own, or ones under a free licence.
