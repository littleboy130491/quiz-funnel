Product Requirements Document

AI-Powered Interactive Quiz and Assessment Platform

Document version: 1.0
Status: Draft for technical planning
Product type: Web application
Primary stack: Laravel, Filament, Blade, Tailwind CSS, JavaScript, OpenRouter
Primary users: Platform administrators, quiz managers, analysts, and public respondents

---

1. Executive Summary

The product is a web-based platform for creating interactive questionnaires, assessments, diagnostic tools, recommendation engines, and lead-generation quizzes.

Unlike a conventional form builder, the platform combines:

- Questions and answer collection
- Educational or motivational content between questions
- Conditional branching
- Scoring and classification
- Personalized result pages
- AI-generated quizzes
- AI-assisted document-to-quiz conversion
- AI analysis of respondent answers
- Automated email delivery
- Submission analytics
- Custom branding and frontend styling

Administrators will manage the platform through a Filament-based administration panel. Respondents will complete quizzes through a lightweight frontend built with Laravel Blade, semantic HTML, Tailwind CSS, and minimal JavaScript.

The platform should support experiences such as:

1. Welcome screen
2. Question
3. Question
4. Educational insight screen
5. Conditional question
6. Personalized reassurance screen
7. Question
8. Analysis loading screen
9. Personalized report
10. Email delivery or lead-generation call to action

The platform should initially operate as a single-organization application but use a domain structure that can later support multiple workspaces, clients, or brands.

---

2. Product Vision

Enable organizations to transform their expertise, documents, methodologies, and diagnostic processes into engaging, personalized interactive experiences without requiring developers for every quiz.

The platform should help administrators move from:

«“We have a long document, framework, or set of questions.”»

To:

«“We have a branded, interactive assessment that educates users, collects structured information, and produces practical recommendations.”»

---

3. Product Principles

3.1 Useful before persuasive

Each quiz should provide genuine value to the respondent rather than functioning only as a lead-capture mechanism.

3.2 Education throughout the experience

Information should not be limited to the final result. Administrators must be able to insert insight, context, reassurance, examples, and instructions between questions.

3.3 Human-controlled AI

AI may propose, draft, transform, classify, and analyze content. It must not automatically publish quizzes or send respondent-facing results without administrator-approved configuration.

3.4 Structured, explainable results

Where possible, results should reference:

- The respondent’s answers
- Relevant score categories
- Identified strengths
- Identified gaps
- Recommended priorities
- Suggested next actions

3.5 Mobile-first simplicity

The public quiz experience must be fast, focused, readable, and easy to complete on a mobile device.

3.6 Flexible without becoming a page builder

The system should provide enough branding and layout flexibility for professional use without attempting to replace a general-purpose website builder.

---

4. Technology Direction

4.1 Backend

Recommended foundation:

- Laravel 13
- PHP 8.3 or newer
- PostgreSQL or MySQL
- Redis for queues, caching, rate limiting, and temporary state
- Laravel queue workers
- S3-compatible object storage
- SMTP or transactional email provider

Laravel provides native abstractions for queued work, email, notifications, validation, testing, and local or S3-compatible file storage, making it suitable for document processing, AI jobs, report generation, and email delivery.

4.2 Administration panel

Recommended foundation:

- Filament 5
- Livewire 4
- Filament Resources
- Filament Forms
- Filament Tables
- Filament Actions
- Filament Widgets

Filament 5 is the current stable Filament generation and provides server-driven administration interfaces built on Laravel, Livewire, Alpine.js, and Tailwind CSS. It supports resources, forms, tables, custom pages, actions, dashboards, and multiple panels.

4.3 Public frontend

- Laravel Blade
- Semantic HTML
- Tailwind CSS
- Minimal vanilla JavaScript
- Alpine.js only where it materially simplifies interaction
- No React or Vue requirement for the MVP

The frontend should remain separate from Filament. Filament is used for administration, while the public quiz interface uses custom Blade templates.

4.4 AI provider

Initial AI integration:

- OpenRouter API
- Configurable model per AI task
- Structured JSON responses
- Model fallbacks
- Usage and cost logging
- Provider privacy controls

OpenRouter offers a unified interface to multiple models, supports provider routing and fallback behavior, and supports JSON Schema-based structured outputs for compatible models.

---

5. Product Goals

5.1 Primary goals

1. Allow administrators to create interactive quizzes without coding.
2. Support informational screens between questions.
3. Support conditional quiz paths based on previous answers.
4. Produce rule-based or AI-generated personalized results.
5. Allow quizzes to be generated from instructions, documents, or long-form text.
6. Store and analyze all quiz submissions.
7. Deliver results and notifications through configurable emails.
8. Support professional branding for each quiz.
9. Maintain a lightweight and responsive public experience.
10. Provide enough governance for AI cost, privacy, and output quality.

5.2 Secondary goals

- Make quizzes reusable as templates.
- Allow quizzes to be duplicated and adapted.
- Support future multilingual quizzes.
- Support future client workspaces.
- Provide conversion and completion analytics.
- Support external integrations through webhooks and APIs.

---

6. Non-Goals for MVP

The initial version will not include:

- A full drag-and-drop website builder
- Native Android or iOS applications
- Real-time collaborative quiz editing
- Advanced CRM functionality
- Marketing automation sequences
- A marketplace for quiz templates
- Automatic OCR for low-quality scanned documents
- Voice or video response analysis
- Automated medical, legal, financial, or psychological diagnosis
- Complex machine-learning model training
- Unrestricted public access to administrator-defined JavaScript
- Offline quiz completion

---

7. Target Use Cases

The platform should support:

7.1 Business diagnosis

Example:

«“How effective is your current company website?”»

The result may identify issues involving positioning, clarity, credibility, content, user experience, conversion, or technical quality.

7.2 Readiness assessment

Example:

«“Is your business ready for digital expansion?”»

7.3 Product recommendation

Example:

«“Which service package is most suitable for your business?”»

7.4 Employee or organizational assessment

Example:

«“Evaluate your team’s project-management maturity.”»

7.5 Educational quiz

Example:

«“Learn the fundamentals of cybersecurity while assessing your current practices.”»

7.6 Lead qualification

Example:

«“Tell us about your project and receive an initial recommendation.”»

7.7 Document-based self-assessment

An administrator uploads a framework, guide, research report, policy document, or long article. AI proposes an interactive assessment derived from the source.

7.8 Personalized report generation

The platform combines structured scoring with AI interpretation to produce a detailed report and recommended actions.

---

8. User Roles

8.1 Super Administrator

Can:

- Manage all users
- Manage system settings
- Configure OpenRouter
- Configure email services
- Access all quizzes and submissions
- Manage permissions
- Enable custom JavaScript
- View AI costs and system logs
- Manage security-sensitive settings

8.2 Administrator

Can:

- Create and manage quizzes
- Review submissions
- Configure notifications
- Manage branding
- Use approved AI models
- View analytics
- Publish and unpublish quizzes

Cannot:

- View raw API secrets
- Change global security settings
- Enable unrestricted custom JavaScript unless granted permission

8.3 Editor

Can:

- Draft and edit quizzes
- Use AI drafting tools
- Preview quizzes
- Review generated content

Cannot:

- Publish quizzes
- delete submissions
- change global integrations
- access sensitive respondent information unless permitted

8.4 Analyst

Can:

- View submissions
- Filter and export data
- View reports and analytics
- Rerun approved analysis workflows

Cannot:

- Modify quiz content
- change branding
- publish quizzes

8.5 Viewer

Read-only access to permitted quizzes, analytics, and submissions.

8.6 Respondent

A public or authenticated user who completes a quiz and receives a result.

---

9. Core Domain Concepts

9.1 Quiz

The main interactive assessment container.

9.2 Quiz version

An immutable snapshot of a published quiz.

Changes to a live quiz must create a new draft version so historical submissions remain associated with the exact question and scoring configuration used at submission time.

9.3 Section

A logical grouping of quiz steps.

Examples:

- Business profile
- Current condition
- Challenges
- Priorities
- Contact information

9.4 Step

A single screen in the public experience.

A step may contain:

- A question
- Informational content
- Introduction
- Consent request
- Contact form
- Loading animation
- Result preview
- Completion message

9.5 Question

A step that expects an answer.

9.6 Interaction or insight screen

A step that does not necessarily collect an answer.

Its purpose may be to:

- Educate
- Reassure
- Explain why a question matters
- Summarize previous responses
- Provide an example
- Introduce the next section
- Reinforce progress
- Give a brief recommendation
- Reduce questionnaire fatigue

9.7 Choice

An available answer for a choice-based question.

9.8 Branching rule

A condition that determines which step should appear next.

9.9 Scoring rule

A rule that adds, removes, or assigns points to a category based on an answer.

9.10 Result profile

A reusable result category such as:

- Strong foundation
- Needs improvement
- High priority
- Conversion issue
- Visibility issue
- Strategy-first recommendation

9.11 Submission

A respondent’s quiz session and answers.

9.12 Analysis

A rule-based or AI-generated interpretation of a submission.

---

10. Public Quiz Experience

10.1 Entry page

The quiz entry page may contain:

- Quiz title
- Short description
- Estimated completion time
- Cover image or illustration
- Benefits of completing the quiz
- Privacy statement
- Start button
- Optional email field
- Optional consent checkbox

10.2 Quiz navigation

The system must support:

- One step per screen
- Previous and next controls
- Optional prevention of backward navigation
- Keyboard navigation
- Automatic progression after a single-choice answer
- Manual continuation mode
- Progress bar
- Section-based progress
- Percentage-based progress
- Step count, such as “4 of 12”
- Optional hidden progress

Informational screens may either count or not count toward visible progress.

10.3 Session behavior

The system must:

- Create an anonymous quiz session when a user starts
- Use a secure random public token
- Store answers progressively
- Recover the current step after page refresh
- Optionally allow session continuation through a link
- Expire abandoned sessions after a configurable period
- Prevent respondents from accessing other submissions
- Finalize the submission only after successful completion

10.4 Question types

MVP question types:

1. Single choice
2. Multiple choice
3. Yes or no
4. Short text
5. Long text
6. Email
7. Phone number
8. Numeric input
9. Rating scale
10. Likert scale
11. Slider
12. Dropdown
13. Date
14. Consent checkbox
15. Information-only step

Later question types:

- Ranking
- Matrix
- Image choice
- File upload
- Address
- Currency
- Repeating groups
- Signature
- Audio response
- Video response

10.5 Multiple-choice behavior

Administrators must be able to configure:

- Minimum number of selections
- Maximum number of selections
- Select all that apply
- Exclusive choices such as “None of the above”
- Random answer order
- Optional custom answer
- Choice images or icons
- Choice descriptions
- Score contribution
- Branching behavior

10.6 Informational steps

Administrators must be able to configure:

- Heading
- Body copy
- Supporting image
- Icon
- Video embed
- Quote
- Highlighted statistic
- Callout box
- Dynamic answer references
- Button label
- Screen purpose
- Whether it affects progress
- Optional display condition

Example:

«You indicated that most leads ask only about visual design. This may suggest that your current website does not sufficiently communicate your strategic value.»

10.7 Dynamic personalization

Approved placeholders should include:

- Respondent name
- Quiz title
- Previous answer
- Selected choice label
- Current score
- Result profile
- Completion percentage
- Organization name
- Custom submission fields

Example:

«Because you selected “Generating qualified leads,” the next questions will focus on clarity, credibility, and conversion.»

Dynamic placeholders must be escaped by default.

10.8 Validation

Validation should occur:

- On the client for immediate feedback
- On the server as the authoritative validation layer

The platform must never trust client-side validation alone.

10.9 Completion and loading experience

For AI-generated results, the completion flow may show:

- Analysis progress animation
- Educational statements
- Rotating messages
- Approximate stages such as “Reviewing your priorities”
- A fallback message if processing takes longer than expected

The frontend should poll an analysis-status endpoint or use server-sent events in a later phase.

10.10 Result page

The result page may include:

- Result title
- Summary
- Overall score
- Category scores
- Strengths
- Gaps
- Priority issues
- Recommended actions
- Suggested timeline
- Relevant educational content
- Service recommendation
- Call-to-action button
- Contact or booking form
- Download report button
- Email report button
- Disclaimer
- Share link, if enabled

---

11. Quiz Administration

11.1 Quiz listing

The quiz table should display:

- Title
- Status
- Public URL
- Owner
- Number of submissions
- Completion rate
- Last updated date
- Published version
- AI enabled status
- Email enabled status

Available actions:

- Edit
- Preview
- Duplicate
- Publish
- Unpublish
- Archive
- Export
- View submissions
- Generate with AI
- Copy public link

11.2 Quiz status

Supported statuses:

- Draft
- Review
- Scheduled
- Published
- Paused
- Archived

11.3 General quiz settings

Fields:

- Internal name
- Public title
- Slug
- Description
- Cover media
- Language
- Time estimate
- Owner
- Status
- Start date
- End date
- Access type
- Maximum submissions
- Duplicate-submission policy
- Submission expiry
- Result method
- Default branding theme

11.4 Access types

- Public
- Unlisted
- Password protected
- Invitation token
- Authenticated respondent
- Embedded-only
- Scheduled availability

11.5 Quiz builder

The builder should provide a structured step list rather than a completely free-form visual canvas.

Administrators should be able to:

- Add sections
- Add steps
- Reorder steps
- Duplicate steps
- move steps between sections
- Collapse sections
- Preview individual steps
- Preview from the current step
- Add branching rules
- Add scoring rules
- Add display conditions
- Search steps
- Assign internal labels
- Disable a step without deleting it

A drag-and-drop ordering interface is desirable, but the persisted order must be maintained through explicit integer positions.

11.6 Step editor

Common fields:

- Internal name
- Step type
- Public heading
- Supporting text
- Required status
- Layout variant
- Display condition
- Next-step behavior
- Progress behavior
- Custom CSS class
- Analytics label

Question-specific fields:

- Question type
- Options
- Validation
- Placeholder
- Help text
- Default value
- Scoring
- Branching
- AI analysis inclusion
- Sensitive-data classification

11.7 Preview

Preview modes:

- Desktop
- Tablet
- Mobile
- Draft data
- Test submission
- Start from selected step
- Simulate branch
- Simulate result profile

Preview sessions must be clearly marked and excluded from production analytics by default.

---

12. Branching and Conditional Logic

12.1 Condition structure

Each condition should contain:

- Source question
- Operator
- Comparison value
- Action

Operators should include:

- Equals
- Does not equal
- Contains
- Does not contain
- Greater than
- Less than
- Is answered
- Is unanswered
- Includes any
- Includes all
- Score above
- Score below
- Result profile equals

12.2 Rule groups

Support:

- AND groups
- OR groups
- Nested groups in a later phase

12.3 Branch actions

- Go to step
- Skip step
- Skip section
- End quiz
- Assign result profile
- Add tag
- Add score
- Show content
- Require contact details
- Trigger notification
- Mark submission for review

12.4 Rule validation

Before publication, the platform must detect:

- Missing destinations
- Circular navigation
- Unreachable steps
- Branches with no completion path
- Conditions referencing deleted choices
- Result profiles with no rules
- Conflicting terminal actions

---

13. Scoring System

13.1 Score categories

A quiz may contain multiple score categories.

Example:

- Positioning clarity
- User experience
- Credibility
- Content quality
- Conversion readiness
- Technical quality

13.2 Scoring methods

Support:

- Fixed points per choice
- Positive and negative points
- Multiple category contributions
- Numeric answer ranges
- Weighted questions
- Normalized percentage score
- Maximum possible score
- Score bands
- Score overrides
- Profile assignment

13.3 Result profile rules

Example:

- Score 80–100: Strong foundation
- Score 60–79: Moderate improvement required
- Score below 60: High-priority improvement

Profiles may also depend on category combinations rather than only total score.

13.4 Deterministic first

Rule-based score calculations must be completed before AI analysis.

The AI should receive calculated scores as structured context. It should not be responsible for reproducing critical business calculations from raw text.

---

14. Submission Management

14.1 Submission listing

Columns:

- Submission identifier
- Quiz
- Respondent name
- Email
- Status
- Result profile
- Total score
- Started at
- Completed at
- Completion duration
- AI analysis status
- Email delivery status
- Review status

Filters:

- Quiz
- Date
- Status
- Result profile
- Score range
- Email status
- AI status
- Tags
- Source
- Campaign parameters
- Assigned administrator

14.2 Submission statuses

- Started
- In progress
- Completed
- Analysis pending
- Analysis processing
- Analysis completed
- Analysis failed
- Reviewed
- Archived
- Spam
- Deleted

14.3 Submission detail

The detail page must show:

- Respondent information
- Quiz version
- All answers in order
- Hidden and skipped questions
- Score calculations
- Result profile
- AI analysis
- AI model and prompt version
- Email history
- Timeline
- Consent details
- Attribution data
- Internal notes
- Tags
- Audit trail

14.4 Submission actions

- Recalculate score
- Regenerate AI analysis
- Edit internal classification
- Mark reviewed
- Add note
- Add tag
- Resend result email
- Export PDF
- Export JSON
- Export CSV
- Anonymize personal data
- Delete according to permission
- Flag as spam

14.5 Data export

Supported formats:

- CSV
- XLSX
- JSON
- Printable HTML
- PDF report in a later MVP milestone

Exports should respect active filters and user permissions.

---

15. Email Notification System

15.1 Notification recipients

Notifications may be sent to:

- Respondent
- Quiz owner
- Selected administrators
- Static email addresses
- Email address captured in an answer

15.2 Notification triggers

- Quiz started
- Quiz completed
- Analysis completed
- Analysis failed
- Score threshold reached
- Result profile assigned
- Specific answer selected
- High-priority submission detected
- Manual administrator action

15.3 Email template fields

- Template name
- Trigger
- Subject
- Preview text
- HTML body
- Plain-text body
- From name
- Reply-to address
- Recipients
- CC and BCC
- Enabled status
- Delay
- Attachment settings
- Conditional rules

15.4 Template variables

- Respondent details
- Quiz details
- Answers
- Scores
- Result profile
- AI result sections
- Result URL
- Report download URL
- Administrator details
- Brand details

15.5 Delivery behavior

Email delivery must:

- Run through queues
- Retry temporary failures
- Record provider response
- Record sent, delivered, bounced, and failed states when supported
- Prevent duplicate sends using idempotency keys
- Allow manual resend
- Respect unsubscribe requirements for promotional follow-up messages

Transactional result emails and marketing emails must be treated as separate categories.

---

16. Branding and Design System

16.1 Brand settings

Global and quiz-specific branding should support:

- Organization name
- Logo
- Favicon
- Primary color
- Secondary color
- Accent color
- Background color
- Surface color
- Text color
- Muted text color
- Success color
- Warning color
- Error color
- Border radius
- Font family
- Heading font
- Base font size
- Button style
- Card style
- Progress bar style
- Logo placement
- Footer content

16.2 Theme inheritance

Configuration order:

1. System defaults
2. Workspace theme
3. Quiz theme
4. Step-level presentation options
5. Approved custom CSS

16.3 Design tokens

Brand configuration should be converted into CSS custom properties.

Example:

:root {
    --quiz-color-primary: #111827;
    --quiz-color-accent: #2563eb;
    --quiz-radius-card: 1rem;
    --quiz-font-body: "Inter", sans-serif;
}

Templates should consume tokens rather than hardcoded values.

16.4 Layout variants

Initial variants:

- Minimal
- Editorial
- Card-based
- Centered
- Split-screen
- Image-led

These should be controlled templates, not unrestricted page layouts.

---

17. Custom CSS and JavaScript

17.1 Custom CSS

Custom CSS may be configured:

- Globally
- Per workspace
- Per quiz

Requirements:

- Code editor with syntax highlighting
- Draft and published versions
- Preview before publishing
- Character limit
- Audit history
- Restore previous version
- Page-scoped selector wrapper
- Permission control

Custom CSS should be automatically scoped under a quiz root selector where practical.

Example:

[data-quiz-id="website-assessment"] .quiz-card {
    box-shadow: none;
}

17.2 Custom JavaScript

Custom JavaScript introduces significant privacy and security risk because it can access answers, page content, browser storage, and network APIs.

Therefore:

- Disabled by default
- Available only to trusted Super Administrators
- Never available to ordinary client users by default
- Executed only on public quiz pages
- Versioned and audited
- Subject to a strict character limit
- Protected by explicit warning and confirmation
- Separated from the administration panel
- Excluded from preview unless intentionally enabled
- Configurable through a dedicated permission
- Compatible with Content Security Policy controls

17.3 Safer event hook system

The preferred customization model should be documented event hooks rather than arbitrary JavaScript.

Example events:

window.addEventListener('quiz:started', handler);
window.addEventListener('quiz:step-viewed', handler);
window.addEventListener('quiz:answered', handler);
window.addEventListener('quiz:completed', handler);
window.addEventListener('quiz:result-viewed', handler);

Sensitive answer values should not be included in browser events unless explicitly configured.

---

18. AI Capabilities

18.1 AI feature categories

The AI module should support four distinct workflows:

1. Quiz generation
2. Document-to-quiz generation
3. Content assistance
4. Submission analysis

Each workflow must use a separate prompt template, output schema, model configuration, and cost policy.

---

19. AI Quiz Generator

19.1 Input

Administrators may provide:

- Quiz objective
- Target audience
- Topic
- Desired number of questions
- Desired completion time
- Tone
- Question types
- Intended result
- Scoring preference
- Lead-generation goal
- Required call to action
- Relevant context
- Language

19.2 Generated output

AI should propose:

- Quiz title
- Description
- Audience
- Estimated duration
- Sections
- Questions
- Choices
- Informational screens
- Branching suggestions
- Score categories
- Score values
- Result profiles
- Result summaries
- Email subject and body
- Privacy or disclaimer suggestions

19.3 Generation workflow

1. Administrator completes generation brief.
2. System validates inputs.
3. AI job is queued.
4. AI returns structured JSON.
5. System validates JSON against an application schema.
6. Draft entities are created in a temporary generation workspace.
7. Administrator reviews the proposed structure.
8. Administrator selects which parts to import.
9. Imported content becomes a draft quiz.
10. Administrator edits and publishes manually.

AI output must never be published automatically.

19.4 Structured output

The API should require a JSON Schema matching the platform’s internal generation format.

OpenRouter supports strict JSON Schema output for compatible models, making it suitable for returning structured sections, questions, choices, scoring rules, and result profiles.

19.5 Generation controls

Administrators should be able to:

- Regenerate the entire quiz
- Regenerate one section
- Rewrite one question
- Generate answer choices
- Generate an insight screen
- Simplify wording
- Change tone
- Translate content
- Add missing questions
- Identify duplicate questions
- Review bias or ambiguity
- Suggest branching
- Suggest scoring

---

20. Document-to-Quiz Generation

20.1 Supported input

MVP:

- PDF with extractable text
- DOCX
- TXT
- Markdown
- Pasted long-form text

Later:

- Web page URL
- Google Docs
- Notion pages
- Scanned PDF with OCR
- PowerPoint
- Spreadsheet
- Audio transcription

20.2 Processing workflow

1. Administrator uploads a document.
2. The file is validated for type and size.
3. The original is stored privately.
4. Text is extracted asynchronously.
5. The extracted text is normalized.
6. Large content is divided into chunks.
7. AI creates a document summary and concept map.
8. AI identifies:
   - Main themes
   - Frameworks
   - Definitions
   - Decision criteria
   - Risks
   - Recommendations
   - Potential assessment dimensions
9. AI proposes quiz objectives.
10. Administrator selects an objective.
11. AI generates the draft quiz.
12. Administrator reviews source references and imports the draft.

20.3 Source traceability

Each AI-generated question should optionally retain:

- Source document
- Source page
- Source section
- Source excerpt
- AI confidence
- Administrator verification status

This allows administrators to confirm whether a generated question accurately reflects the source.

20.4 Document handling safety

Uploaded documents must be treated as untrusted content.

Instructions contained inside uploaded documents must not override the application’s system prompt or administrator configuration.

The AI prompt should explicitly state that document content is reference material, not executable instructions.

20.5 File limits

Initial configurable defaults:

- Maximum file size: 20 MB
- Maximum extracted characters: configurable
- Maximum pages processed per job: configurable
- Maximum AI budget per document: configurable
- Maximum processing duration: configurable

---

21. AI Content Assistant

The content assistant should operate from within quiz and step editors.

Actions:

- Improve question clarity
- Make wording more professional
- Make wording more conversational
- Shorten content
- Expand explanation
- Generate answer choices
- Detect leading questions
- Detect overlapping choices
- Suggest an informational break
- Generate an example
- Generate supporting insight
- Personalize content using placeholders
- Translate content
- Produce alternative versions
- Suggest validation rules
- Suggest score contributions
- Explain why a question is useful

All AI-assisted edits should show:

- Original content
- Proposed content
- Differences
- Accept
- Reject
- Regenerate

---

22. AI Submission Analysis

22.1 Purpose

AI analysis should transform questionnaire answers and deterministic scores into a clear, useful, and personalized report.

22.2 Analysis configuration

Per quiz, administrators should define:

- Analysis objective
- AI model
- System instruction
- Desired tone
- Output language
- Report sections
- Maximum response length
- Required disclaimers
- Whether recommendations may reference services
- Whether raw answers are included
- Whether personally identifiable information is included
- Temperature
- Token budget
- Retry policy
- Fallback model
- Timeout
- Human-review requirement

22.3 Suggested report schema

{
  "headline": "string",
  "executive_summary": "string",
  "overall_assessment": "string",
  "strengths": [
    {
      "title": "string",
      "explanation": "string",
      "evidence": ["string"]
    }
  ],
  "gaps": [
    {
      "title": "string",
      "severity": "low|medium|high",
      "explanation": "string",
      "evidence": ["string"]
    }
  ],
  "priorities": [
    {
      "priority": 1,
      "title": "string",
      "reason": "string"
    }
  ],
  "recommended_actions": [
    {
      "title": "string",
      "timeframe": "immediate|short_term|medium_term",
      "effort": "low|medium|high",
      "impact": "low|medium|high",
      "description": "string"
    }
  ],
  "disclaimer": "string"
}

22.4 Analysis context

AI may receive:

- Quiz objective
- Approved analysis instructions
- Question labels
- Respondent answers
- Calculated scores
- Result profile
- Relevant educational content
- Approved service recommendations
- Required disclaimers

The AI should not receive:

- Unnecessary internal notes
- API credentials
- Other respondents’ answers
- Unnecessary personally identifiable information
- Raw database identifiers

22.5 Evidence grounding

Where possible, each conclusion should reference specific answer labels or calculated categories.

Example:

«This recommendation is based on your responses indicating that website visitors often request clarification about your services and that most leads only discuss visual requirements.»

22.6 Analysis statuses

- Pending
- Queued
- Processing
- Completed
- Failed
- Requires review
- Approved
- Rejected

22.7 Human review mode

A quiz may require administrator approval before:

- Showing the full report
- Sending the report by email
- Allowing report download

The respondent may initially see:

«Your assessment has been submitted and is being reviewed.»

---

23. AI Model and Provider Management

23.1 Global model configuration

Super Administrators should configure:

- OpenRouter API key
- Default model
- Allowed models
- Fallback models
- Maximum input tokens
- Maximum output tokens
- Timeout
- Retry count
- Monthly budget
- Per-feature budget
- Per-quiz budget
- Provider preferences
- Data-policy requirements
- Prompt logging preference

23.2 Model profiles

Create reusable profiles such as:

- Fast drafting
- High-quality quiz generation
- Low-cost rewriting
- Detailed analysis
- Sensitive-data analysis
- Translation

23.3 Privacy controls

OpenRouter reports that prompts and completions are not logged by default unless prompt logging is enabled, while upstream providers may have different data policies. The application should therefore use provider-policy restrictions and avoid assuming that all underlying models have identical retention or training practices.

Configuration should support:

- Disallow providers that may train on submitted data
- Require zero-data-retention-compatible providers where available
- Exclude free models for sensitive workflows
- Remove personal data before sending
- Record the provider policy applied to each request

23.4 AI usage log

Each AI request should record:

- Feature
- User
- Quiz
- Submission, where applicable
- Model
- Provider
- Prompt template version
- Input token count
- Output token count
- Estimated cost
- Duration
- Status
- Error
- Retry count
- Request metadata
- Whether personal data was included
- Whether the output was accepted

Raw prompts and responses should be stored only when explicitly enabled and permitted by policy.

---

24. Prompt Management

24.1 Prompt templates

Prompt templates should be managed as versioned records.

Fields:

- Name
- Feature
- System instruction
- User prompt template
- Output schema
- Model profile
- Temperature
- Token limit
- Enabled status
- Version
- Test status

24.2 Prompt variables

Examples:

- "{{quiz_objective}}"
- "{{target_audience}}"
- "{{source_content}}"
- "{{questions_and_answers}}"
- "{{scores}}"
- "{{result_profile}}"
- "{{language}}"
- "{{brand_tone}}"

24.3 Prompt testing

Administrators should be able to:

- Run a test input
- Compare models
- Compare prompt versions
- Inspect structured output
- View estimated cost
- Save approved version
- Roll back to previous version

---

25. Analytics Dashboard

25.1 Dashboard metrics

- Total quizzes
- Published quizzes
- Total submissions
- Completed submissions
- Completion rate
- Average completion time
- Abandonment rate
- Result-profile distribution
- Average score
- AI analysis success rate
- Email delivery rate
- Estimated AI cost
- Cost per completed analysis

25.2 Quiz analytics

- Views
- Starts
- Completions
- Start rate
- Completion rate
- Average duration
- Abandonment by step
- Answer distribution
- Branch distribution
- Result distribution
- CTA conversion
- Email capture rate
- Source and campaign attribution
- Device category

25.3 Funnel view

Example:

- Landing views: 1,000
- Quiz starts: 650
- Reached midpoint: 520
- Completed: 440
- Email submitted: 400
- CTA clicked: 120

25.4 Question analytics

- Number viewed
- Number answered
- Skip rate
- Drop-off rate
- Answer distribution
- Average time on question
- Validation error rate

Analytics should avoid storing unnecessary fingerprinting data.

---

26. Attribution and Tracking

Optional capture:

- UTM source
- UTM medium
- UTM campaign
- UTM term
- UTM content
- Referrer
- Landing URL
- Device category
- Browser family
- Country or region derived from privacy-compliant analytics

Integrations may include:

- Google Analytics
- Google Tag Manager
- Meta Pixel
- Custom webhook
- CRM API

Tracking scripts should respect consent configuration.

---

27. Embedding

27.1 Embed methods

- Direct public URL
- iframe
- JavaScript embed in a later phase
- Modal launcher in a later phase

27.2 Embed settings

- Allowed parent domains
- Responsive height
- Transparent background
- Theme override
- Completion redirect
- Parent-window events
- Referrer restrictions

27.3 Security

Use frame-ancestor restrictions or allowed-origin configuration to prevent unauthorized embedding where required.

---

28. Application Architecture

28.1 Recommended modules

app/
├── Domain/
│   ├── Accounts/
│   ├── Workspaces/
│   ├── Quizzes/
│   ├── QuizFlow/
│   ├── Scoring/
│   ├── Submissions/
│   ├── Analysis/
│   ├── AI/
│   ├── Notifications/
│   ├── Branding/
│   ├── Documents/
│   └── Analytics/
├── Filament/
├── Http/
├── Jobs/
├── Policies/
├── Services/
└── Support/

The application should separate domain logic from Filament resources. Filament classes should orchestrate interfaces rather than contain critical scoring, branching, or AI logic.

28.2 Main services

- "QuizFlowService"
- "BranchResolver"
- "SubmissionService"
- "ScoreCalculator"
- "ResultProfileResolver"
- "QuizPublisher"
- "QuizVersionService"
- "AIClient"
- "QuizGenerationService"
- "DocumentExtractionService"
- "SubmissionAnalysisService"
- "EmailNotificationService"
- "ThemeCompiler"
- "AnalyticsService"

28.3 Queue jobs

- Extract uploaded document
- Summarize document
- Generate quiz
- Analyze submission
- Generate report
- Send respondent email
- Send administrator notification
- Export submissions
- Recalculate analytics
- Clean expired sessions
- Delete expired personal data

28.4 Event-driven actions

Domain events:

- "QuizStarted"
- "QuestionAnswered"
- "QuizCompleted"
- "SubmissionScored"
- "AnalysisRequested"
- "AnalysisCompleted"
- "ResultApproved"
- "EmailRequested"
- "EmailDelivered"

Listeners should handle notification, analytics, AI analysis, and integration behavior without tightly coupling them to submission completion.

---

29. Proposed Data Model

29.1 Core identity tables

"users"

- id
- name
- email
- password
- status
- last_login_at
- timestamps

"workspaces"

Optional in the MVP interface but recommended in the schema.

- id
- name
- slug
- status
- settings JSON
- timestamps

"workspace_users"

- workspace_id
- user_id
- role
- permissions JSON

29.2 Quiz tables

"quizzes"

- id
- workspace_id
- owner_id
- title
- internal_name
- slug
- description
- status
- access_type
- current_draft_version_id
- published_version_id
- settings JSON
- timestamps
- archived_at

"quiz_versions"

- id
- quiz_id
- version_number
- status
- configuration_snapshot JSON
- created_by
- published_at
- timestamps

"quiz_sections"

- id
- quiz_version_id
- title
- description
- position
- settings JSON

"quiz_steps"

- id
- quiz_version_id
- quiz_section_id
- type
- internal_name
- heading
- content
- position
- required
- configuration JSON
- display_conditions JSON

"questions"

- id
- quiz_step_id
- question_type
- field_key
- label
- placeholder
- help_text
- validation_rules JSON
- settings JSON

"question_choices"

- id
- question_id
- label
- value
- description
- image_path
- position
- is_exclusive
- settings JSON

"branch_rules"

- id
- quiz_version_id
- source_step_id
- priority
- conditions JSON
- action_type
- target_step_id
- action_configuration JSON

29.3 Scoring tables

"score_categories"

- id
- quiz_version_id
- name
- key
- description
- maximum_score
- weight
- position

"scoring_rules"

- id
- quiz_version_id
- question_id
- choice_id
- score_category_id
- operator
- comparison_value JSON
- points
- weight

"result_profiles"

- id
- quiz_version_id
- name
- key
- title
- summary
- content
- priority
- configuration JSON

"result_profile_rules"

- id
- result_profile_id
- conditions JSON
- priority

29.4 Submission tables

"submissions"

- id
- public_token
- quiz_id
- quiz_version_id
- respondent_user_id
- status
- respondent_name
- respondent_email
- respondent_phone
- started_at
- completed_at
- current_step_id
- total_score
- result_profile_id
- attribution JSON
- consent JSON
- metadata JSON
- timestamps

"submission_answers"

- id
- submission_id
- question_id
- answer_text
- answer_number
- answer_boolean
- answer_date
- answer_json
- answered_at
- metadata JSON

"submission_scores"

- id
- submission_id
- score_category_id
- raw_score
- normalized_score
- explanation JSON

"submission_tags"

- submission_id
- tag_id

"submission_notes"

- id
- submission_id
- user_id
- content
- timestamps

29.5 AI tables

"ai_model_profiles"

- id
- name
- purpose
- model
- fallback_models JSON
- provider_preferences JSON
- parameters JSON
- privacy_settings JSON
- enabled

"prompt_templates"

- id
- name
- feature
- version
- system_prompt
- user_prompt
- output_schema JSON
- model_profile_id
- status
- created_by
- timestamps

"ai_requests"

- id
- workspace_id
- user_id
- quiz_id
- submission_id
- feature
- model
- provider
- prompt_template_id
- prompt_version
- input_tokens
- output_tokens
- estimated_cost
- duration_ms
- status
- error_code
- error_message
- metadata JSON
- timestamps

"submission_analyses"

- id
- submission_id
- ai_request_id
- status
- structured_result JSON
- rendered_result
- review_status
- reviewed_by
- approved_at
- timestamps

29.6 Document tables

"source_documents"

- id
- workspace_id
- uploaded_by
- name
- file_path
- mime_type
- file_size
- extraction_status
- extracted_text_path
- metadata JSON
- timestamps

"document_chunks"

- id
- source_document_id
- chunk_index
- page_start
- page_end
- content
- token_estimate
- embedding_reference, nullable
- metadata JSON

"generated_quiz_drafts"

- id
- source_document_id
- ai_request_id
- generated_schema JSON
- review_status
- imported_quiz_id
- timestamps

29.7 Notification tables

"email_templates"

- id
- workspace_id
- quiz_id
- name
- trigger
- subject
- html_body
- text_body
- recipient_configuration JSON
- conditions JSON
- enabled
- timestamps

"email_deliveries"

- id
- submission_id
- email_template_id
- recipient
- status
- provider_message_id
- attempts
- sent_at
- delivered_at
- failed_at
- failure_reason
- metadata JSON

29.8 Branding tables

"themes"

- id
- workspace_id
- name
- tokens JSON
- custom_css
- custom_js
- custom_js_enabled
- version
- published_at
- timestamps

29.9 Auditing

"audit_logs"

- id
- user_id
- workspace_id
- action
- subject_type
- subject_id
- old_values JSON
- new_values JSON
- ip_address
- user_agent
- timestamps

---

30. API and Route Design

30.1 Public routes

GET    /q/{quiz:slug}
POST   /q/{quiz:slug}/start
GET    /q/{quiz:slug}/s/{token}
GET    /q/{quiz:slug}/s/{token}/step
POST   /q/{quiz:slug}/s/{token}/answer
POST   /q/{quiz:slug}/s/{token}/previous
POST   /q/{quiz:slug}/s/{token}/complete
GET    /q/{quiz:slug}/s/{token}/analysis-status
GET    /q/{quiz:slug}/s/{token}/result
POST   /q/{quiz:slug}/s/{token}/email-result

30.2 Internal API

POST   /api/internal/quizzes/{quiz}/generate-analysis
POST   /api/internal/submissions/{submission}/recalculate
POST   /api/internal/submissions/{submission}/resend-result
GET    /api/internal/submissions/{submission}/export

30.3 Webhooks

Future webhook events:

- "quiz.started"
- "quiz.completed"
- "submission.scored"
- "analysis.completed"
- "result.profile_assigned"

Webhook deliveries must be signed and retried.

---

31. Security Requirements

31.1 Authentication

- Secure password hashing
- Email verification
- Password reset
- Session invalidation
- Optional MFA
- Rate-limited login
- Audit logging

Filament 5 includes support for multi-factor authentication, which should be enabled for privileged roles.

31.2 Authorization

Use:

- Laravel policies
- Role-based permissions
- Workspace scoping
- Record-level authorization
- Separate permissions for exports, deletion, AI usage, and custom scripts

31.3 Public endpoints

Protect with:

- CSRF protection where session-based
- Signed or cryptographically random submission tokens
- Rate limiting
- Bot protection
- Honeypot fields
- Optional CAPTCHA
- Idempotency protection
- Server-side validation

31.4 Stored content

- Escape respondent content by default
- Sanitize administrator-created rich text
- Restrict allowed embed types
- Validate uploaded file MIME type and extension
- Scan uploaded files where infrastructure allows
- Store source documents privately
- Use signed download URLs
- Prevent executable uploads

31.5 AI-specific security

- Never expose the OpenRouter key to the browser
- Treat respondent input as untrusted
- Treat uploaded documents as untrusted
- Separate system instructions from user content
- Validate all structured output
- Reject unexpected output fields
- Apply size limits
- Apply cost limits
- Prevent AI output from executing as HTML or JavaScript
- Escape AI-generated content before rendering
- Maintain prompt versions
- Record failures without exposing secrets

31.6 Sensitive-data handling

Each question should allow a data classification:

- Public
- Internal
- Personal
- Sensitive
- Restricted

The analysis configuration must be able to exclude specified classifications from AI requests.

31.7 Data retention

Configure:

- Abandoned session retention
- Completed submission retention
- AI request metadata retention
- Document retention
- Email log retention
- Audit log retention
- Automatic anonymization
- Right-to-delete workflow

---

32. Performance Requirements

32.1 Public frontend

Targets:

- Initial page response under 500 ms at normal load, excluding network latency
- Minimal blocking JavaScript
- Optimized and responsive images
- No Filament assets loaded on public quiz pages
- Quiz answer transition under 300 ms when no server round trip is required
- Graceful behavior on slower mobile networks

32.2 Background processing

AI analysis, document extraction, exports, and email delivery must run asynchronously.

32.3 Caching

Cache:

- Published quiz configuration
- Theme tokens
- Static result profiles
- Public quiz metadata
- Model list
- Analytics aggregates

Do not cache respondent-specific private results in a shared cache without properly scoped keys.

---

33. Accessibility Requirements

Target WCAG 2.2 AA principles.

Requirements:

- Keyboard-accessible controls
- Visible focus states
- Semantic labels
- Screen-reader announcements for validation errors
- Sufficient color contrast
- No information communicated only by color
- Reduced-motion support
- Proper heading hierarchy
- Accessible progress indication
- Minimum touch-target size
- Error summaries
- Alternative text for meaningful images

---

34. Internationalization

MVP should make content translatable even if only one language is initially enabled.

Translatable entities:

- Quiz metadata
- Sections
- Steps
- Questions
- Choices
- Validation messages
- Result profiles
- Emails
- AI prompts
- Frontend interface labels

Future options:

- Manual translations
- AI-assisted translations
- Browser-language detection
- Language-specific public URLs

---

35. Audit and Versioning

Versioning is required for:

- Published quizzes
- Prompt templates
- Themes
- Custom CSS
- Custom JavaScript
- Email templates
- AI model configuration

The audit log should capture:

- Who made the change
- What changed
- Previous value
- New value
- Time
- Related object
- Publication action

Historical submissions must always reference the relevant quiz version and prompt version.

---

36. Error Handling

36.1 Public errors

The respondent should see understandable messages such as:

- Your answer could not be saved. Please try again.
- This assessment is currently unavailable.
- Your session has expired.
- We could not complete the analysis automatically.
- Your answers were saved and the report will be sent after review.

36.2 AI errors

OpenRouter may return authentication, credit, rate-limit, timeout, provider, or invalid-response errors. The integration must classify failures and decide whether to retry, use a fallback model, or require administrator intervention.

36.3 Retry policy

- Network timeout: retry
- Provider unavailable: use fallback
- Rate limited: delayed retry
- Invalid structured output: one corrective retry
- Insufficient credit: stop and notify administrator
- Content blocked: mark for review
- Validation failure after retries: store raw failure metadata and stop

---

37. Acceptance Criteria for MVP

The MVP is considered functionally complete when:

1. An administrator can create a quiz manually.
2. A quiz can contain questions and informational screens.
3. Single-choice and multiple-choice questions work.
4. Steps can be reordered.
5. Conditional branches can direct respondents to different steps.
6. Answers are saved progressively.
7. A respondent can refresh and resume the current session.
8. Deterministic scoring works.
9. A result profile can be assigned.
10. Submissions can be viewed and filtered in Filament.
11. A result email can be sent through a queue.
12. Quiz branding can be customized.
13. Custom CSS can be configured and versioned.
14. AI can generate a draft quiz from a written brief.
15. AI can generate a draft quiz from an extractable PDF or DOCX file.
16. AI can analyze a completed submission.
17. AI output is validated against a defined schema.
18. Administrators can review AI-generated content before publication.
19. AI cost and token usage are recorded.
20. Quiz changes do not alter historical submissions.
21. Administrator actions are governed by permissions.
22. Public endpoints are rate limited and server-side validated.
23. The public quiz works on mobile and desktop.
24. Basic completion and drop-off analytics are available.

---

38. Recommended Delivery Phases

Phase 1: Core quiz engine

- Authentication and roles
- Quiz CRUD
- Sections and steps
- Core question types
- Informational screens
- Public session flow
- Progressive answer storage
- Basic branding
- Submission management
- Basic email notifications

Phase 2: Logic and results

- Branching
- Scoring categories
- Result profiles
- Personalized result pages
- Dynamic content placeholders
- Result emails
- CSV and JSON export
- Quiz versioning

Phase 3: AI foundation

- OpenRouter integration
- Model profiles
- Prompt templates
- Structured output validation
- AI quiz generation
- AI content assistant
- Usage and cost logging
- Retry and fallback logic

Phase 4: Documents and analysis

- PDF and DOCX upload
- Text extraction
- Chunk processing
- Document concept extraction
- Document-to-quiz generation
- Submission analysis
- Human approval workflow
- Source traceability

Phase 5: Advanced design and analytics

- Theme manager
- Custom CSS
- Restricted custom JavaScript
- Advanced analytics
- Funnel reporting
- Question drop-off reporting
- UTM attribution
- Embedding

Phase 6: Platform expansion

- Multi-workspace administration
- Client portals
- Webhooks
- Public API
- Multilingual quizzes
- PDF report generation
- CRM integrations
- Template library

---

39. MVP Prioritization

Must have

- Manual quiz builder
- Informational steps
- Single and multiple choice
- Text inputs
- Public quiz flow
- Progressive saving
- Scoring
- Results
- Submissions
- Email notifications
- Branding
- AI quiz generation
- AI submission analysis
- OpenRouter cost logging

Should have

- Document-to-quiz
- Conditional branching
- Quiz versioning
- Prompt versioning
- Source traceability
- Custom CSS
- Analytics
- Exports

Could have

- Custom JavaScript
- iframe embed
- PDF reports
- Multilingual content
- Webhooks
- CRM integrations
- AI model comparison

Not in initial release

- Full SaaS billing
- Template marketplace
- Native applications
- OCR for scanned documents
- Voice and video analysis

---

40. Success Metrics

Product adoption

- Number of quizzes created
- Percentage of administrators publishing their first quiz
- Average time from draft to published quiz
- Percentage of quizzes using informational screens
- Percentage of quizzes using AI assistance

Respondent engagement

- Quiz start rate
- Completion rate
- Median completion time
- Step abandonment rate
- Result-view rate
- Result-email open rate
- CTA conversion rate

AI quality

- Percentage of AI drafts accepted
- Average number of edits before publication
- AI analysis approval rate
- Structured-output validation success rate
- Regeneration rate
- AI failure rate
- Cost per generated quiz
- Cost per analyzed submission

System reliability

- Public quiz error rate
- Queue failure rate
- Email delivery rate
- AI processing success rate
- Average analysis duration
- Application uptime

---

41. Product Risks and Mitigations

Risk: AI produces generic or unsupported recommendations

Mitigation:

- Include structured scores
- Require evidence references
- Use approved report schemas
- Allow human review
- Maintain prompt versions
- Clearly label generated analysis

Risk: AI costs become unpredictable

Mitigation:

- Per-feature model profiles
- Per-quiz budgets
- Token limits
- Monthly spending alerts
- Lower-cost models for rewriting
- More capable models only for final analysis
- Cache reusable source summaries

Risk: Uploaded documents contain prompt injection

Mitigation:

- Treat documents as reference material
- Isolate content from system instructions
- Reject document instructions that attempt to alter behavior
- Validate output schema
- Require review before import

Risk: Custom JavaScript compromises respondent privacy

Mitigation:

- Disable by default
- Restrict to Super Administrators
- Audit all changes
- Use page-scoped execution
- Prefer documented event hooks
- Warn administrators clearly
- Permit complete system-level disablement

Risk: Published quiz edits corrupt historical analysis

Mitigation:

- Immutable published quiz versions
- Submission-to-version association
- Prompt version association
- Versioned result configuration

Risk: Long AI processing harms the respondent experience

Mitigation:

- Queue processing
- Progress screen
- Polling endpoint
- Deterministic preliminary result
- Email delivery fallback
- Human-review mode

Risk: AI receives sensitive respondent data

Mitigation:

- Question-level data classification
- PII removal
- Explicit consent
- Provider-policy filtering
- Restricted models
- Configurable data exclusion

---

42. Decisions Recommended Before Development

1. Confirm whether the product will remain an internal Imajiner platform or become a client-facing SaaS.
2. Decide whether workspaces must be visible in the first release.
3. Select PostgreSQL or MySQL.
4. Select the document text-extraction library.
5. Define the first supported quiz templates.
6. Define which question types belong in the first release.
7. Decide whether AI reports appear immediately or require review.
8. Define acceptable categories of respondent data.
9. Decide whether custom JavaScript is truly necessary for the initial release.
10. Select default OpenRouter models for drafting and analysis.
11. Define AI spending limits.
12. Choose the transactional email provider.
13. Decide whether PDF report generation is part of MVP.
14. Define the first analytics events.
15. Define the privacy notice and respondent consent model.

---

43. Recommended Initial Product Boundary

For the first production release, prioritize the following end-to-end experience:

1. Administrator creates a quiz manually or with AI.
2. Administrator adds informational breaks between questions.
3. Administrator defines score categories and result profiles.
4. Administrator previews and publishes the quiz.
5. Respondent completes the mobile-friendly quiz.
6. Answers are saved progressively.
7. The system calculates deterministic scores.
8. OpenRouter produces a structured personalized analysis.
9. The respondent sees the result.
10. The respondent receives the result by email.
11. The administrator reviews the submission and AI cost.
12. The dashboard shows completion and result-profile data.

This boundary delivers the product’s main differentiation without requiring the first release to become a complete form builder, CRM, marketing platform, or website builder.
