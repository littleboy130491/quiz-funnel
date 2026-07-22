# Phase 01 — Core Quiz Builder Plan

Date: 2026-07-22

## Goal

Build the administrator-facing quiz authoring model: quizzes, versions, sections, steps, questions, choices, draft workflows, previews, and publishing.

## Scope

- Quiz CRUD.
- Immutable published quiz versions.
- Draft editing flow.
- Sections and ordered steps.
- Question and information-only step configuration.
- Choice configuration.
- Preview experience.
- Publish and unpublish actions.

## Primary Entities

- Quiz.
- Quiz version.
- Section.
- Step.
- Question.
- Choice.

## Execution Steps

1. Design migrations for quizzes, quiz versions, sections, steps, questions, and choices.
2. Add model relationships and factories.
3. Implement draft-vs-published lifecycle rules.
4. Ensure published quiz versions are immutable snapshots.
5. Build Filament resources for quizzes and nested editing workflows.
6. Support ordering for sections, steps, and choices.
7. Implement the MVP question types listed in the PRD.
8. Support information-only steps with heading, body copy, media reference, and progress behavior.
9. Add validation rules for each question type.
10. Add preview routes that render draft content without creating public submissions.
11. Add publish action that snapshots the draft into a new immutable quiz version.
12. Add unpublish action that disables public access without deleting historical versions.
13. Add duplication flow for quizzes once the base authoring flow is stable.

## Acceptance Criteria

- Admins can create a quiz with sections, questions, information screens, and choices.
- Admins can reorder quiz content.
- Draft edits do not mutate a previously published version.
- A published version can be rendered by the public runtime.
- Historical submissions can later reference the exact version used at submission time.

## Risks and Controls

- Risk: nested Filament forms become too complex.
  - Control: Prefer focused relation managers or custom pages over one oversized form.
- Risk: versioning is added too late.
  - Control: Build version snapshots before collecting real submissions.
- Risk: unsupported question behavior enters MVP.
  - Control: Keep later question types disabled until explicitly added to the PRD and implementation plan.

## PRD Update Trigger

Update `PRD.md` with a dated note if question types, quiz lifecycle rules, versioning behavior, publishing rules, or authoring permissions change.
