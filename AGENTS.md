# AGENTS.md

## App Purpose

This repository contains the product planning and future implementation work for an AI-powered interactive quiz and assessment platform.

The application is intended to let administrators create branded, mobile-first quizzes, assessments, diagnostic tools, recommendation flows, and lead-generation experiences. It should combine structured questions, informational screens, conditional branching, scoring, personalized results, AI-assisted quiz generation, AI-assisted analysis, email delivery, analytics, and governance controls.

When working in this repository, treat `PRD.md` as the source of truth for the product vision, scope, roles, domain model, feature requirements, non-goals, and implementation direction.

## Product Direction Guardrails

- Preserve the core goal: a useful, interactive assessment platform that educates respondents and produces personalized results.
- Favor human-controlled AI workflows. AI may draft, transform, classify, and analyze content, but administrator review and configuration should remain central.
- Keep the public quiz experience lightweight, accessible, responsive, and mobile-first.
- Keep the administration experience aligned with Laravel, Filament, Blade, Tailwind CSS, JavaScript, and OpenRouter unless the PRD is intentionally changed.
- Avoid turning the product into a generic form builder, page builder, CRM, or marketing automation platform unless the PRD is explicitly updated to change scope.

## PRD Maintenance Requirement

Whenever user requirements, feature scope, product behavior, technology direction, business rules, non-goals, or product assumptions change, the AI agent must update `PRD.md` in the same change set.

PRD updates must include date information so future readers can understand when the product requirement changed. Use an explicit date in `YYYY-MM-DD` format, preferably the current date from the environment context.

For PRD changes, do at least one of the following:

1. Update the relevant section directly and include a nearby dated note when useful.
2. Add or update a changelog/revision-history entry in `PRD.md` with:
   - Date in `YYYY-MM-DD` format
   - Brief summary of the requirement change
   - Reason or user requirement that triggered the change, when known

Do not silently change product requirements without updating the PRD date information.

## Execution Plans

Use the `plans/` folder for implementation planning. Each file in that folder separates work by phase or major entity so AI agents can execute tightly scoped changes instead of mixing unrelated product areas.

When starting a task, choose the relevant plan file, follow its acceptance criteria, and update that plan if the implementation strategy changes. If a plan change also changes product requirements, update `PRD.md` with dated requirement information in the same change set.

## Change Workflow

Before editing, review the relevant parts of `PRD.md` to ensure changes remain aligned with the application goal.

Before finishing a task:

- Confirm whether the requested change affects product requirements.
- If it does, update `PRD.md` with dated requirement information.
- Keep documentation concise, clear, and implementation-oriented.
