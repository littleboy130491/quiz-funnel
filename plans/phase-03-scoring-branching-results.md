# Phase 03 — Scoring, Branching, and Results Plan

Date: 2026-07-22

## Goal

Implement deterministic quiz logic that controls conditional paths, score calculation, result profiles, and personalized result presentation.

## Scope

- Branching rules.
- Scoring rules.
- Score categories.
- Result profiles.
- Rule-based result calculation.
- Result pages and report sections.
- Explainable references to respondent answers.

## Primary Entities

- Branching rule.
- Scoring rule.
- Score category.
- Result profile.
- Analysis.
- Result page.

## Execution Steps

1. Define a simple condition model for branching based on previous answers and submission state.
2. Add branching-rule authoring to relevant admin screens.
3. Implement a next-step resolver that uses published version data only.
4. Add scoring categories and scoring rules for choices and supported input types.
5. Implement a scoring engine that can be rerun safely for a submission.
6. Define result profiles with thresholds, priority rules, and display content.
7. Generate deterministic result data at completion.
8. Render result pages with strengths, gaps, priorities, recommendations, and next actions where configured.
9. Store the calculated result snapshot with the submission for historical consistency.
10. Add tests for branching, skipped steps, scoring totals, tie-breaking, and profile selection.

## Acceptance Criteria

- Branching can route respondents to different next steps based on prior answers.
- Scoring rules produce repeatable category totals.
- Result profiles are selected from configured thresholds or rules.
- Result pages can explain which answer patterns influenced the result.
- Historical result snapshots remain stable after quiz edits.

## Risks and Controls

- Risk: branching logic becomes too expressive and hard to test.
  - Control: Start with a constrained condition builder and expand only through dated PRD changes.
- Risk: scoring and AI analysis are conflated.
  - Control: Keep deterministic scoring separate from AI-generated interpretation.
- Risk: skipped questions affect score incorrectly.
  - Control: Explicitly test skipped-step behavior.

## PRD Update Trigger

Update `PRD.md` with a dated note if scoring methods, branch condition types, result profile selection, or report requirements change.
