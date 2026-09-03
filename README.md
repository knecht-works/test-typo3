<div align="center">

  <img src="https://knecht.works/styleguide/favicon/favicon.svg" alt="Knecht" width="112" height="112">

# test-typo3

<p>
  <img src="https://img.shields.io/badge/TYPO3-13%20LTS-FF8700?logo=typo3&logoColor=white" alt="TYPO3 13 LTS">
  <img src="https://img.shields.io/badge/PHP-8.4-777BB4?logo=php&logoColor=white" alt="PHP 8.4">
  <img src="https://img.shields.io/badge/DDEV-nginx--fpm-02A8E2?logo=docker&logoColor=white" alt="DDEV · nginx-fpm">
  <img src="https://img.shields.io/badge/Knecht-e2e%20fixture-b7f8a2?labelColor=09090b" alt="Knecht e2e fixture">
  <img src="https://img.shields.io/badge/license-MIT-blue" alt="MIT License">
</p>

</div>

A [DDEV](https://ddev.com)-based TYPO3 13 LTS project used as an end-to-end test fixture for [Knecht](https://knecht.works). It's a Composer-mode install with a tiny site package (`packages/knecht_site`) that renders a single root page via a Fluid template built with the Knecht Styleguide Kit, so Knecht can boot the environment, hit the front end and the backend, and assert against real CMS output (host, PHP and TYPO3 version, scheme, server time). Front-end assets (`packages/knecht_site/Resources/Private/Frontend/`) are bundled with [Vite](https://vitejs.dev) via [vite-asset-collector](https://github.com/s2b/vite-asset-collector): the "Vite bundle" row on the page flips from "not loaded" to "loaded" once the built script runs.

## Setup

Requires [DDEV](https://ddev.readthedocs.io/en/stable/users/install/ddev-installation/) and a Docker provider (Docker, OrbStack, or Colima).

```bash
ddev start                              # boot the containers
ddev composer install                   # install PHP dependencies and generate public/
ddev import-db --file=seed/db.sql.gz    # load the demo database (root page + admin user)
ddev npm install
ddev npm run build                      # build the site package assets into public/_assets/vite, or `ddev npm run dev`
ddev launch                             # open the site in your browser
```

`seed/db.sql.gz` is a full dump of the demo database; refresh it with `ddev export-db --file=seed/db.sql.gz` after changing content in the backend. Database credentials (`db`/`db`/`db` on host `db`) are committed in `config/system/settings.php` and mirrored by DDEV's generated `config/system/additional.php`.

## URLs

`ddev launch` opens the site in your browser.

| Role     | URL                                   |
| -------- | ------------------------------------- |
| Site     | `https://test-typo3.ddev.site`        |
| Backend  | `https://test-typo3.ddev.site/typo3`  |

Backend and Install Tool login: `admin` / `admin123`.
