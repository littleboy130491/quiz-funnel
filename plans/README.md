# Execution Plans

Date: 2026-07-22

This folder breaks the quiz-funnel product work into focused execution plans for AI agents. Each plan is scoped by phase or major entity so agents can work tightly, make small pull requests, and keep `PRD.md` updated whenever product requirements change.

## How AI Agents Should Use These Plans

1. Read `AGENTS.md` and the relevant sections of `PRD.md` before changing files.
2. Select exactly one plan file for the current task unless the user explicitly asks for a cross-cutting change.
3. Convert the selected plan into small implementation tickets before coding.
4. Keep changes aligned with the app purpose: an AI-powered interactive quiz and assessment platform.
5. If a requirement changes, update `PRD.md` in the same pull request with a dated `YYYY-MM-DD` note.
6. Run the smallest meaningful verification for the changed area before committing.

## Plan Index

- `phase-00-foundation.md` — repository, architecture, environments, Laravel/Filament foundation, quality gates.
- `phase-01-core-quiz-builder.md` — quiz, versioning, sections, steps, questions, choices, publishing.
- `phase-02-public-quiz-runtime.md` — respondent sessions, navigation, answer collection, progress, completion.
- `phase-03-scoring-branching-results.md` — branching, scoring, result profiles, personalized reports.
- `phase-04-ai-workflows.md` — OpenRouter integration, quiz generation, document conversion, analysis, governance.
- `phase-05-admin-analytics-operations.md` — roles, permissions, submissions, analytics, email, exports, operations.
- `entity-model-plan.md` — entity-by-entity implementation checklist and relationships.
