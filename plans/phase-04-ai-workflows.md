# Phase 04 — AI Workflows Plan

Date: 2026-07-22

## Goal

Add governed AI workflows for quiz generation, document-to-quiz conversion, and respondent answer analysis while preserving administrator control.

## Scope

- OpenRouter configuration.
- AI task definitions.
- Structured JSON responses.
- Prompt templates.
- Model selection and fallback.
- Usage and cost logging.
- Admin review workflows.
- Privacy and safety controls.

## Primary Entities

- AI provider setting.
- AI task.
- AI prompt template.
- AI generation job.
- AI analysis.
- Usage log.

## Execution Steps

1. Add secure OpenRouter configuration using environment variables and admin-visible non-secret settings.
2. Define AI task types: quiz draft generation, document-to-quiz conversion, result interpretation, and answer analysis.
3. Build a service layer for OpenRouter requests with model selection, timeout, retry, and fallback behavior.
4. Require structured JSON responses for tasks that create or update quiz configuration.
5. Validate all AI-generated JSON before saving anything as a draft.
6. Add queued AI jobs for long-running generation and analysis tasks.
7. Log prompt metadata, model, token usage, estimated cost, status, and errors.
8. Add admin review screens for generated quiz drafts and generated analysis outputs.
9. Prevent AI-generated content from being published or sent without administrator-approved configuration.
10. Add privacy controls for which submission fields can be sent to AI providers.
11. Add tests with mocked provider responses for success, invalid JSON, timeout, fallback, and cost logging.

## Acceptance Criteria

- Admins can request AI-generated draft content without auto-publishing it.
- AI-generated configuration is validated before saving.
- Failed AI jobs are visible and recoverable.
- Usage and cost logs are available to privileged users.
- Provider secrets are never exposed in rendered pages, logs, or exports.

## Risks and Controls

- Risk: AI output corrupts quiz configuration.
  - Control: Use strict schemas, validation, draft-only writes, and admin review.
- Risk: respondent privacy is weakened.
  - Control: Make provider-bound fields explicit and configurable.
- Risk: costs become unpredictable.
  - Control: Add model controls, logging, and per-task limits before broad use.

## PRD Update Trigger

Update `PRD.md` with a dated note if AI providers, AI task scope, approval requirements, privacy rules, model fallback behavior, or cost controls change.
