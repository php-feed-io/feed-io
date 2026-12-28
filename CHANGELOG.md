# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

### Changed
- RSS Author generation now follows the RSS 2.0 email-first format, while preserving name-only fallback behavior.(#180)
- Add optional custom request headers to `FeedIo::read()`, `Reader::read()`, and `ClientInterface::getResponse()`. Custom client implementations must accept the new third argument.

### Fixed

## Released
## [v7.0.0] - 2026-12-23
### Fixed
- fix: keep links with a non-HTTP scheme such as `magnet:` or `mailto:` as they are instead of prefixing them with the feed host (nextcloud/news#3840)

## [v7.0.0-beta.2] - 2026-12-01
### Fixed
- Respect the configured minimum delay when computing the next feed update (#151)

## [v7.0.0-beta.1] - 2026-10-31
### Changed
- Add isPermaLink=false support to setPublicId() - (#103)
- Add getAuthors(), setAuthors(), and addAuthor() as the recommended API for managing node authors. (#141)

### Deprecated
- Deprecate getAuthor() and setAuthor() in favor of getAuthors(), setAuthors(), and addAuthor(); planned removal in the next major release. (#163)

### Fixed
- fix: accept JSON Feed items without `date_published`, falling back to `date_modified` (#159)
- fix: rewrite relative links in `content:encoded` and other optional elements, not only in `content`/`description` properties (#122)

## [v6.5.0] - 2026-10-25
### Changed
- Add isPermaLink=false support to setPublicId() (#103)
- Return better error messages when remote responds with error code (#146)

### Fixed
- fix: rewrite relative links in `content:encoded` and other optional elements, not only in `content`/`description` properties (#122)

## [v6.4.1] - 2026-07-19
### Fixed
- fix: ensure magnet links remain unchanged when setting host in content (#102)
- fix: resolve `../` and `./` relative links in feed item HTML content (#95)

## [v6.4.0] - 2026-06-25
### Changed
- Add support for multiple feed-level links and Atom feed link emission, including rel="self" and rel="alternate" handling. (#69)

### Fixed
- Fix host extraction for relative-path URLs by guarding missing URL schemes in node handling. (#74)

## [v6.3.1] - 2026-04-26
Only dependency updates.

## [v6.3.0] - 2026-04-26
### Changed
- Add removeMedia() method to ItemInterface (#35)

### Fixed
- fix: handle invalid JSON in loadJsonAsArray to prevent TypeError (#33)

## [v6.2.0] - 2025-11-13
### Changed
- HTTP redirect handling (301, 302, 303, 307, 308) with loop protection and relative URL support (#29)
- Remove deprecated Factory usage from documentation and examples (#30)
- Make nextupdatetime more reliable (#14)

## [v6.1.2] - 2025-09-29
## Fixed
- Trim whitespace from URLs in Link properties and add tests for whitespace handling and relative URLs (#26)
- bin/feedio was not working anymore (#25)

## [v6.1.1] - 2025-08-16
### Changed
- Code quality improvements (#21)

## [v6.1.0] - 2025-08-13
### Changed
- Add logic to set the node's link from the <guid> element when isPermaLink="true" and no link is present. (#12)
- Do no longer default to 1800-01-01 as date for fetching feeds (#15)
- Don't set if-modified-since header when discover feeds (#19)

### Fixed
- Analysis of relative links for the Atom feed (#10)
- Implicit null deprecations fixed (#17)
