# Phase 00 — Foundation Plan

Date: 2026-07-22

## Goal

Establish a maintainable Laravel-based foundation for the AI-powered quiz and assessment platform before building product features.

## Scope

- Laravel application structure.
- Filament administration panel foundation.
- Database, queue, cache, mail, file storage, and environment configuration.
- Authentication and authorization baseline.
- Coding, testing, formatting, and deployment conventions.

## PRD Alignment

This phase supports the PRD technology direction: Laravel, Filament, Blade, Tailwind CSS, JavaScript, Redis, object storage, transactional email, and OpenRouter-ready configuration.

## Execution Steps

1. Initialize or verify the Laravel application skeleton.
2. Configure environment variables for database, cache, queue, mail, file storage, app URL, and AI provider placeholders.
3. Install and configure Filament as a separate administration panel from the public quiz frontend.
4. Add authentication scaffolding for admin users.
5. Define baseline authorization roles that can later map to Super Administrator, Administrator, Editor, Analyst, and Viewer.
6. Configure queue workers for AI jobs, email delivery, file processing, and report generation.
7. Configure file storage abstraction for local and S3-compatible storage.
8. Add testing infrastructure for feature, unit, and browser-adjacent tests where appropriate.
9. Add static checks, formatting commands, and CI-friendly scripts.
10. Document local setup commands and required services.

## Acceptance Criteria

- A new developer or AI agent can run the app locally from documented commands.
- Admin authentication works.
- Filament loads separately from public quiz routes.
- Queue, cache, mail, and storage configuration are present even if external services are mocked locally.
- Tests and code quality commands are documented and runnable.

## Risks and Controls

- Risk: Filament and public frontend concerns become coupled.
  - Control: Keep admin resources under Filament-specific namespaces and public quiz routes/controllers separate.
- Risk: AI configuration leaks secrets.
  - Control: Store secrets only in environment variables and never expose raw provider secrets in admin UI.
- Risk: later multi-workspace support is blocked by early assumptions.
  - Control: Keep ownership fields and service boundaries extensible without implementing full multi-tenancy in MVP.

## PRD Update Trigger

Update `PRD.md` with a dated note if this phase changes the chosen framework versions, supported services, authentication model, or deployment assumptions.
