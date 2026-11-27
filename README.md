# Compose Panel demo site

A minimal PHP application used to validate the managed-site pilot of
[Compose Panel](https://github.com/lekoala/compose-panel) on a disposable host.

It has no dependency, no build step and no database. `public/index.php` prints
the release label (`VERSION`), the SHA the panel actually serves (written into
every release as `.compose-panel/revision.php`), the PHP runtime identity and
the bound gateway port, which is what the deploy probe and the rollback check
need to confirm.

Two commits are expected: `v1` is the baseline, `v2` proves a second deploy and
the rollback target.

## Layout

```text
VERSION              release label shown on the page
public/index.php     the only served script (web root is public/)
```

No `composer.json`: one site is created without Composer preparation, so the
release stays a plain Git checkout.
