# Phase 02 — Public Quiz Runtime Plan

Date: 2026-07-22

## Goal

Implement the lightweight respondent-facing quiz experience that renders published quiz versions, collects answers progressively, and completes submissions securely.

## Scope

- Public entry page.
- Respondent session creation and recovery.
- Step-by-step navigation.
- Answer validation and persistence.
- Progress display.
- Completion flow.
- Mobile-first Blade and Tailwind UI.

## Primary Entities

- Published quiz version.
- Public quiz session.
- Submission.
- Answer.
- Step state.

## Execution Steps

1. Define public routes for quiz entry, start, step display, answer submission, previous navigation, and completion.
2. Create secure random public tokens for respondent sessions.
3. Store answers progressively after each step.
4. Recover the current step after refresh using the session token.
5. Validate respondent input against the published question configuration.
6. Implement one-step-per-screen rendering in Blade.
7. Add mobile-first Tailwind layout for entry, question, information, progress, and completion screens.
8. Support optional previous navigation and optional prevention of backward navigation.
9. Support automatic progression after single-choice answers when configured.
10. Implement progress modes: hidden, step count, percentage, and section-based where supported by data.
11. Prevent respondents from accessing other submissions.
12. Finalize submissions only after all required completion conditions are met.
13. Add abandoned-session expiration policy.

## Acceptance Criteria

- A respondent can start and complete a published quiz on mobile and desktop layouts.
- Refreshing a page does not lose current progress.
- Answers are saved progressively.
- Invalid answers are rejected with respondent-friendly messages.
- Submission access is protected by secure tokens.
- Completion creates a finalized submission tied to the published quiz version.

## Risks and Controls

- Risk: public runtime depends on draft content.
  - Control: Render only immutable published versions for public respondents.
- Risk: answer validation drifts from admin configuration.
  - Control: Centralize validation rules by question type.
- Risk: UI becomes heavy.
  - Control: Use Blade, semantic HTML, Tailwind CSS, and minimal JavaScript unless a requirement justifies more.

## PRD Update Trigger

Update `PRD.md` with a dated note if navigation behavior, session rules, answer persistence, progress display, or completion criteria change.
