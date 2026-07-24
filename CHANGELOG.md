# Changelog
All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](http://keepachangelog.com/)
and this project adheres to [Semantic Versioning](http://semver.org/).

## [Unreleased]

## [1.0.1] - 2026-07-24

### Changed
- Renamed the package from `pagerlite/laravel` to `pagerlite/pagerlite-laravel`. Update your `composer.json` require entry accordingly.

## [1.0.0] - 2026-07-23

### Added
- Incident ingestion via a `POST {path}/api/events` endpoint and the `PagerLite::notify()` facade
- Drag-and-drop, day-based on-call schedule
- Escalation chain with a configurable timeout, reorderable from the dashboard
- Acknowledge and resolve actions (with a confirmation step) and a full per-incident event timeline
- Member management: add, remove, and restore, without losing on-call history
- Member insight pages: on-call history, days on call per month, incidents paged for
- Read-only, embeddable calendar behind a secret token, safe to iframe into a wiki or status page
- Live-updating dashboard, incident list, incident detail, and embed calendar via background polling
- Email notifications through the host app's own mail configuration
- `pagerlite:install` Artisan command
- Dashboard access gate via `PagerLite::auth()`, restricted to the `local` environment by default
