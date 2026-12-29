# Web Programming Lab portal

Quarto website for course 4137 (Semester 4). Published with GitHub Pages.

## Preview

```bash
conda activate quarto
quarto preview                        # what students see
quarto preview --profile instructor   # also shows unreleased pages
```

## Release a page

1. Delete the line `draft: true` at the top of the `.qmd` file.
2. Commit and push to `main`. The workflow tests the programs, renders the site and publishes it.

To withdraw a page, put the line back. Release an experiment together with its module.
**Drafts are hidden on the website, not in the repository.** If the repository is public, anyone can read them there.

Unreleased now:

- Module 6, Experiments 17 and 18: finished. Release them when the class gets there.
- Module 7, Experiments 19 and 20: outlines. Each lists what is still missing.

## How publishing works

The site is <https://tech4alltraining.github.io/wp_lab/>. Each push to `main` runs `.github/workflows/publish.yml`, which puts the finished site on the `gh-pages` branch. Never edit that branch by hand.

To publish from your own computer instead:

```bash
quarto publish gh-pages
```

In the repository, **Settings, Pages** must be set to **Deploy from a branch**, `gh-pages`, `/ (root)`.

## Where things are

| Folder | Holds |
|---|---|
| `modules/` | Concept primers with short demos |
| `experiments/` | Experiment pages |
| `templates/` | Blank record, plus `_experiment-template.qmd` to copy for a new experiment |
| `reference/` | Cheat sheet, safe patterns, CO mapping, project briefs |
| `code/` | Every PHP program, in a folder numbered like its experiment. Pages include these files, so edit the program here, not in the page |
| `assets/` | Styles, and the script for the fill-in record card |

Files starting with `_` are never published as pages.

## Test the programs

```bash
php code/test.php
```

It runs each program on PHP's built-in server and checks the answers given in the test tables. Needs PHP 8.0 or newer with the curl, mbstring and mysqli extensions. When you add a program, add a line for it.

The MySQL programs are skipped unless you give the script a server. The workflow always tests them. To do the same with Docker:

```bash
docker run -d --rm --name wplab-test-db -e MARIADB_ROOT_PASSWORD=test-only -p 127.0.0.1:3307:3306 mariadb:lts
```

Wait a few seconds for it to start, then:

```bash
WPLAB_DB_HOST=127.0.0.1 WPLAB_DB_PORT=3307 WPLAB_DB_USER=root WPLAB_DB_PASSWORD=test-only php code/test.php
```

```bash
docker stop wplab-test-db
```

## The record card

The values come from the `lab:` block at the top of each experiment. What students type stays in their own browser (`localStorage`) and is never sent anywhere.
