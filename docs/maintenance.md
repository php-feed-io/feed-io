# Maintenance

Use this checklist when preparing a release:

1. Ensure the test suite and static analysis pass.
2. Write upgrade notes in `docs/upgrades/` for breaking or migration-relevant
   changes.
3. Update `CHANGELOG.md` with the version, release date, and relevant changes.
4. Commit the release preparation.
5. Create and push a version tag, for example `v7.0.1`.
6. Create the matching GitHub release from that tag and include the changelog
   summary.

For a major release, review the upgrade notes carefully for public interface
changes, deprecations, minimum-version changes, and required dependency
updates.
