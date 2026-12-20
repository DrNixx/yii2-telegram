# AGENTS.md — yii2-telegram

## Language

- Write all code comments, documentation, and user-facing interface messages in English.

## Commits

- Follow Angular style (Conventional Commits) for commit messages: `type(scope): description`.

## Dependencies

- Do not modify `repositories` in `composer.json`.
- Install new packages only with explicit approval.

## Checks

- After each intermediate step, run the fast checks: `composer cs` (cached), `composer static`, `composer test`.
- Before finishing (final step or before merge), run the full set: `composer test`, `composer cs`, `composer static`.
