# Dream — Microweber template (v3)

Thin child of the Base template. This skeleton has no `mw_default_content.zip`
and no template CSS. Frontend owns the default-content zip and the real sections.

## Install (git-clone into a Microweber site)

```bash
git clone https://github.com/microweber-templates/Dream-v3.git ExtraTemplates/Dream
php artisan microweber:install --template=Dream --default-content=0
```

- Package: `microweber-templates/dream` (type `microweber-template`), a child of **Base**.
- The index view extends `templates.base::layouts.master` and includes one Base header layout.
