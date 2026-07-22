# Phase 05 — Admin, Analytics, and Operations Plan

Date: 2026-07-22

## Goal

Build the operational features administrators need to manage users, submissions, analytics, notifications, exports, branding, and system health.

## Scope

- Role-based admin access.
- Submission review.
- Analytics dashboards.
- Email notifications and result delivery.
- Branding controls.
- Export workflows.
- Audit and operations visibility.

## Primary Entities

- User.
- Role.
- Permission.
- Submission.
- Notification template.
- Email delivery log.
- Branding configuration.
- Export job.
- Audit log.

## Execution Steps

1. Implement roles and permissions for Super Administrator, Administrator, Editor, Analyst, and Viewer.
2. Restrict sensitive actions such as publishing, deleting submissions, changing integrations, and viewing secrets.
3. Build submission listing, filtering, detail views, and export actions.
4. Add analytics widgets for starts, completions, completion rate, drop-off, result distribution, and AI usage where applicable.
5. Add configurable email templates for respondent results and internal notifications.
6. Queue email delivery and store delivery status.
7. Add quiz-level branding controls for logo, colors, imagery, and basic layout settings.
8. Add audit logs for publishing, settings changes, AI job execution, exports, and destructive actions.
9. Add operational dashboards for failed jobs, email failures, AI errors, and storage issues.
10. Add tests for permission boundaries and sensitive workflows.

## Acceptance Criteria

- Users only see and perform actions allowed by their role.
- Admins can inspect and export submissions.
- Analytics provide useful completion and result insights.
- Email delivery is configurable, queued, and logged.
- Branding changes affect public quiz presentation without requiring custom code.
- Sensitive operations are auditable.

## Risks and Controls

- Risk: broad permissions expose respondent data.
  - Control: Use least-privilege defaults and explicit permission checks.
- Risk: analytics queries become slow.
  - Control: Start with indexed aggregate-friendly fields and add summaries if needed.
- Risk: branding becomes a page builder.
  - Control: Limit branding controls to professional presentation needs defined in the PRD.

## PRD Update Trigger

Update `PRD.md` with a dated note if roles, permissions, analytics metrics, notification behavior, branding scope, or export rules change.
