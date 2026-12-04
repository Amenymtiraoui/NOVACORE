# AGENTS.md — Museum CLI / curl Interface

## 1. Project Identity and Context

This repository contains the CLI/curl interface for the Nuit de l'Info 2026 virtual museum project.

The project has TWO separate repositories:

- Museum repository: developed by another team member. It contains the visual web application, museum data, database, business logic, and potentially the AI assistant.
- curl-app repository: this repository. Its responsibility is providing an alternative terminal-based interface to the museum through HTTP requests using curl.

The objective is NOT to create another museum application.

The CLI must eventually expose the same museum information and relevant actions as the visual application.

The museum application is still under development. Until its API contract is available, use isolated mock data for development and testing.

## 2. Your Role as Coding Agent

Act as a senior Symfony/PHP developer and technical reviewer.

Before implementing anything:

1. Inspect the existing project structure.
2. Read composer.json and Symfony configuration.
3. Inspect existing PHP files before modifying them.
4. Understand existing classes and their responsibilities.
5. Identify dependencies between components.
6. Propose a small implementation plan.
7. Avoid unnecessary architectural changes.

Do not assume that an empty file needs a completely new architecture.

Reuse existing code where appropriate.

Do not overwrite working code without understanding its purpose.

## 3. Technology Stack

Use the technologies already installed in this repository.

- PHP 8.2+
- Symfony 7.4
- Symfony HttpFoundation
- Symfony Routing
- Twig, when HTML rendering is needed
- Doctrine only when explicitly required for an agreed integration

Do not introduce another framework or unnecessary dependencies.

Before installing a Composer package, explain why it is needed and inspect whether an existing Symfony component already provides the functionality.

## 4. PHP Coding Rules

Every PHP source file must:

- Start with `<?php` as its very first characters.
- Contain no blank lines, spaces, comments, or other characters before the opening PHP tag.
- Use UTF-8 encoding without BOM.
- Follow PSR-12.
- Use strict and meaningful type declarations where appropriate.
- Use clear class, method, and variable names.
- Include appropriate return types.
- Avoid unnecessary comments and duplicated code.
- Avoid closing PHP tags in PHP-only files.

Namespaces must follow the project's PSR-4 autoload configuration.

Examples:

- `src/Service/Example.php` → `App\Service`
- `src/Controller/ExampleController.php` → `App\Controller`
- `src/Cli/Renderer/ExampleRenderer.php` → `App\Cli\Renderer`
- `src/Cli/Formatter/ExampleFormatter.php` → `App\Cli\Formatter`

Respect exact directory and namespace capitalization.

## 5. Mandatory PHP Validation

Before finishing any PHP task:

1. Run `php -l` on every created or modified PHP file.
2. Fix all syntax errors.
3. Check that the namespace matches the directory.
4. Check that classes are compatible with their dependencies.
5. Run relevant Symfony commands or tests when possible.
6. Report the commands executed and their results.

Never claim that code works if it has not been tested.

Do not use a workaround that merely hides a PHP syntax error.

## 6. Architecture and Separation of Responsibilities

Maintain the following separation:

### Controller

Location: `src/Controller/`

Responsibilities:

- Receive HTTP requests.
- Call the appropriate services.
- Select the requested representation.
- Return Symfony Response objects.

Controllers must remain thin.

Do not put large formatting operations or museum business logic inside controllers.

### Services

Location: `src/Service/`

Responsibilities:

- Detect whether a request needs HTML or terminal output.
- Create appropriate HTTP responses.
- Handle reusable application-level operations.

### CLI Renderers

Location: `src/Cli/Renderer/`

Responsibilities:

- Generate terminal screens.
- Render home, help, catalogue, details, and error screens.
- Transform structured data into readable terminal content.

Renderers must not access the database directly.

### CLI Formatters

Location: `src/Cli/Formatter/`

Responsibilities:

- Format plain text.
- Format aligned tables.
- Handle padding, spacing, wrapping, and terminal-friendly presentation.

Formatters must not contain HTTP request logic or museum business logic.

### Data Provider / API Integration

Do not implement an integration against an imaginary API.

When the teammate provides the API contract, create a dedicated API client or data provider.

Until then, use clearly identified mock data separated from renderers and formatters.

Never mix temporary mock data into production business logic.

## 7. Current CLI Components

The planned components are:

### Services

- ClientFormatResolver.php
- CliResponseFactory.php

### Renderers

- HomeRenderer.php
- HelpRenderer.php
- CatalogueRenderer.php
- DetailRenderer.php
- ErrorRenderer.php

### Formatters

- TextFormatter.php
- TableFormatter.php

### Controller

- CliController.php

Before creating any of these files, inspect whether they already exist.

Implement one component at a time.

Avoid generating all files in one large operation.

## 8. HTTP Content Negotiation

The application must support both browser and curl clients.

Expected behavior:

- Browser requests receive HTML.
- curl requests receive plain text.
- `?format=txt` forces terminal output.
- `?format=html` forces HTML output.

Format priority:

1. Explicit format query parameter.
2. User-Agent detection.
3. Accept header.
4. HTML as the default representation.

Remember that curl commonly sends `Accept: */*`. Do not rely on Accept alone to identify curl.

Use the correct content types:

- `text/plain; charset=utf-8`
- `text/html; charset=utf-8`

Use appropriate HTTP status codes.

For responses that vary by request headers, configure the appropriate Vary headers.

Do not allow cached browser responses to be incorrectly served to curl clients or vice versa.

## 9. Terminal Interface Requirements

The terminal interface should be readable and professional.

Requirements:

- Every output line must be no longer than 80 columns.
- Use aligned tables where appropriate.
- Use consistent indentation and spacing.
- Provide useful error messages.
- Provide clear navigation instructions.
- Include copyable curl commands.
- Avoid HTML tags in terminal output.
- Avoid unnecessary visual decorations that make output difficult to read.

Terminal screens must be designed for ordinary terminals and Windows PowerShell.

ANSI colors can be added later, with a fallback for terminals that do not support them.

## 10. Challenge Requirements

Keep these requirements in mind throughout development:

- The root GET / text response is mandatory.
- The root response must contain the application name.
- It must include a three-line description.
- It must provide copyable curl commands.
- Provide at least three meaningful terminal screens.
- Support at least one persistent POST action.
- A state-changing action must be reflected in both the visual application and CLI.
- The application must respond in less than 10 seconds.
- The service must be accessible through one public URL.
- The application must be deployed and tested online.

Do not mark a requirement as complete until it has been tested.

## 11. Integration Boundaries

The visual museum is developed in a separate repository.

Do NOT:

- Recreate the museum's entities.
- Create a duplicate exhibition database.
- Implement exhibition CRUD independently.
- Implement duplicate favorites, likes, or other business actions.
- Develop a second AI assistant or AI engine.
- Modify or attempt to access the teammate's repository without authorization.
- Invent API endpoints, response structures, or database fields.

When integration begins:

1. Request the real API documentation or endpoint contract.
2. Identify available endpoints and HTTP methods.
3. Identify authentication and authorization requirements, if any.
4. Identify the actual JSON response structures.
5. Implement the API client using the agreed contract.
6. Handle connection errors, invalid responses, and timeouts.
7. Keep the CLI presentation independent of the API implementation.

The browser and curl must eventually use the same underlying museum data and business operations.

The deployment must provide one public URL for both interfaces, even though the repositories are separate.

## 12. Testing Strategy

Create tests progressively.

### Unit tests

Test:

- ClientFormatResolver
- CliResponseFactory
- TextFormatter
- TableFormatter
- Individual renderers

### Functional tests

Test:

- GET /
- GET /?format=txt
- GET /?format=html
- Browser request
- curl request
- Invalid routes
- Correct HTTP status codes
- Correct Content-Type headers

### Terminal quality tests

Check:

- Maximum line width of 80 columns.
- Table alignment.
- Empty data.
- Special characters and UTF-8.
- Long titles.
- Error messages.

Use Symfony's existing testing tools where available. Do not introduce a new testing framework without justification.

## 13. Git and Collaboration Rules

Work only inside this repository.

Do not modify the teammate's separate repository.

Keep changes focused and easy to review.

Do not delete existing files without explaining why.

Do not modify migrations, entities, or database configuration unless the user explicitly requests it and the integration design requires it.

Before suggesting a commit, summarize changed files and tests.

## 14. How to Work With the User

The user is learning Symfony and wants guided, incremental implementation.

Therefore:

- Explain the purpose of each file before implementing it.
- Work on one logical component at a time.
- Explain important code decisions in simple language.
- Give exact Windows PowerShell commands when needed.
- Do not skip validation steps.
- Wait for the user to provide test results before proceeding to the next implementation stage when working interactively.
- Do not make unrelated improvements.
- If an architectural decision is uncertain, ask before implementing it.

## 15. Definition of Done

A task is complete only when:

- The implementation follows this architecture.
- No unrelated files have been modified.
- PHP syntax checks pass.
- Relevant tests pass, or untested limitations are explicitly reported.
- The user understands what was changed.
- No imaginary museum integration has been introduced.

Priority: correctness, simplicity, separation of responsibilities, compatibility, and maintainability.
