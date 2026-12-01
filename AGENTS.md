# Contributor instructions

- Follow the [AxolotlBucketLabs development skill](https://github.com/AxolotlBucketLabs/axolotl-bucket-labs/blob/main/SKILL.md) and its [writing style](https://github.com/AxolotlBucketLabs/axolotl-bucket-labs/blob/main/references/writing-style.md).
- Keep pack source under `resources/<plugin.yml name>/` and use ResourcePackManager for compilation and delivery. Keep custom logic only for dynamic content, per-player offers, or UUID collision checks.
- Target PHP 8.4 and PHPStan at `level: max`. Keep analysis setup only where it is required by the project.
- Preserve existing behavior, upstream notices, and asset licenses. Do not distribute assets with unclear rights.
- Keep documentation concise and use focused Conventional Commits. Push only to the authorized repository and branch.
