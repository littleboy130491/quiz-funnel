# Entity Model Plan

Date: 2026-07-22

## Goal

Provide an entity-by-entity checklist so AI agents can implement the platform data model consistently with the PRD and phased plans.

## Core Content Entities

### Quiz

- Represents the top-level assessment container.
- Owns draft configuration and published versions.
- Needs title, slug, description, status, branding reference, owner fields, timestamps, and publication metadata.
- Must support duplication and future workspace ownership.

### Quiz Version

- Represents an immutable published snapshot.
- Stores normalized or serialized configuration needed to render and evaluate a historical quiz.
- Must not be mutated by later draft edits.
- Submissions must reference the quiz version used at start or completion according to the finalized lifecycle rule.

### Section

- Groups ordered steps within a quiz version or draft.
- Supports title, description, order, and progress-display behavior.

### Step

- Represents one screen in the public experience.
- Can be a question, introduction, consent request, informational screen, loading screen, contact form, result preview, or completion message.
- Needs type, order, visibility rules, content fields, and progress behavior.

### Question

- Represents a step that expects an answer.
- Needs question type, label, helper text, validation rules, required flag, and answer persistence behavior.
- Must support MVP question types before later types.

### Choice

- Represents selectable options for choice-based questions.
- Needs label, value, description, media reference, order, exclusive-choice flag, randomization support, score contribution, and branching metadata.

## Runtime Entities

### Submission

- Represents a respondent's quiz attempt.
- Needs quiz version reference, public token, status, started timestamp, completed timestamp, current step reference, respondent metadata, and result snapshot references.
- Must protect respondents from accessing other submissions.

### Answer

- Represents a response to a question within a submission.
- Needs submission reference, step/question reference, normalized value, display value, validation status, and timestamps.
- Should preserve enough context for historical reporting even after quiz edits.

### Analysis

- Represents deterministic or AI-generated interpretation of a submission.
- Needs submission reference, analysis type, status, input summary, output JSON/content, model metadata when AI-generated, and approval state if respondent-facing.

## Logic Entities

### Branching Rule

- Determines the next step based on answer conditions or submission state.
- Must be constrained enough to test thoroughly.
- Should be evaluated against published version data only for public respondents.

### Scoring Rule

- Adds, removes, or assigns points to categories based on answers.
- Must be deterministic and rerunnable.
- Should store calculation snapshots for completed submissions.

### Result Profile

- Represents reusable result categories and recommendations.
- Needs name, summary, threshold/rule configuration, priority, display content, and recommended next actions.

## AI Entities

### AI Task

- Defines a supported AI workflow such as quiz drafting, document conversion, answer analysis, or result interpretation.
- Needs task type, model configuration, prompt template reference, schema expectation, and governance settings.

### AI Generation Job

- Tracks queued AI work.
- Needs status, requested-by user, input references, output references, error state, timestamps, and retry metadata.

### Usage Log

- Records AI provider usage and cost information.
- Needs provider, model, task type, token counts, estimated cost, status, and related entity references.

## Administration and Operations Entities

### User, Role, Permission

- Controls access to administration features.
- Must support the PRD roles: Super Administrator, Administrator, Editor, Analyst, Viewer.
- Sensitive actions require explicit permissions.

### Branding Configuration

- Stores quiz-level visual settings such as logo, color palette, cover image, and limited layout options.
- Must not become unrestricted custom frontend code by default.

### Notification Template

- Stores configurable respondent and internal email templates.
- Needs trigger type, subject, body, variables, enabled status, and quiz association.

### Email Delivery Log

- Tracks queued and sent emails.
- Needs recipient, template, related submission, status, provider response, and timestamps.

### Export Job

- Tracks submission or analytics exports.
- Needs requested-by user, filter criteria, file reference, status, expiration, and audit metadata.

### Audit Log

- Records security-sensitive and product-significant actions.
- Should include actor, action, entity type, entity id, before/after summary when appropriate, IP/user agent where available, and timestamp.

## Implementation Sequence

1. Build content entities first: Quiz, Quiz Version, Section, Step, Question, Choice.
2. Build runtime entities next: Submission and Answer.
3. Add deterministic logic entities: Branching Rule, Scoring Rule, Result Profile.
4. Add AI entities only after draft and runtime models are stable.
5. Add operational entities as admin workflows mature.

## PRD Update Trigger

Update `PRD.md` with a dated note if any entity meaning, relationship, lifecycle, or ownership assumption changes.
