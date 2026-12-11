# Contributing

Thanks for contributing to MyFlash Label Kit.

## Development setup

```bash
composer install
vendor/bin/phpunit
vendor/bin/pint
```

## Pull requests

- Add or update tests for every behavior change.
- Keep the package framework-agnostic.
- Keep layout math deterministic and in millimetres.
- Run `vendor/bin/pint --test` and `vendor/bin/phpunit` before opening a pull request.
- Update `CHANGELOG.md` for user-visible changes.
