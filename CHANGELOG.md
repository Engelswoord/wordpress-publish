# Release notes

## 1.3.0 (Engelswoord)

- Move to Cloudflare

## 1.1.3

- Fix bug where the status of an old run was shown as the last publish

## 1.1.2

- Fix incorrect loading of textdomain
- Update dependencies

## 1.1.1

- Add actions for additional logging and exception handling

## 1.1.0

- Fix bug where failed publishes were not shown correctly in the admin interface
- Update pnpm so prettier works the same locally and in CI

## 1.0.0

Add support for other GitHub organizations then `grrr-amsterdam`.

- Add `ENGELSWOORD_WORDPRESS_PUBLISH_OWNER` and `ENGELSWOORD_WORDPRESS_PUBLISH_REPOSITORY` constants
- Remove hard coded grrr-amsterdam GitHub owner connection
- Remove deprecated config vars starting with `GITHUB_DEPLOY_*`

## 0.3.0

- Add scheduled publish support
- Improve error handling

## 0.2.0

- Add git reference support

## 0.1.0

- Initial release
