# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Project Overview

This is a WordPress Full Site Editing (FSE) Block Theme development project. The goal is to build a performance-first, 100% block-based theme using WordPress FSE capabilities, integrated with Tailwind CSS, and optionally enhanced with Advanced Custom Fields (ACF) or Smart Custom Fields (SCF) for advanced block configurations.

**Key Characteristics:**
- Block Theme (no classic PHP templates)
- Tailwind CSS as the design system
- ACF/SCF integration for advanced block configuration (optional layer)
- Performance-first architecture (target: PageSpeed >= 90)
- All layout lives in HTML templates with blocks

## Critical Documentation

The following files define the **source of truth** for this project. Any implementation must strictly follow these specifications:

1. [docs/specifications.md](docs/specifications.md) - Functional requirements
2. [docs/architecture.md](docs/architecture.md) - Technical architecture
3. [docs/constraints.md](docs/constraints.md) - Hard limits and boundaries
4. [docs/blocks/header/header.md](docs/blocks/header/header.md) - Header block specifications

**Important:** The `/docs` directory is **read-only** for implementation. Never modify these files during development.

## Agent-Based Workflow

This project uses a structured agent-based workflow system controlled by specialized agents:

### Available Agents

1. **Planner** ([.claude/agents/planner.md](.claude/agents/planner.md))
   - Orchestrates the pipeline and maintains project state
   - Manages `pipeline-state.json`
   - Controls workflow progression
   - Does NOT write code or execute commands

2. **Architect** ([.claude/agents/architect.md](.claude/agents/architect.md))
   - Translates functional specs into technical architecture
   - Outputs to `docs/architecture.md`
   - Does NOT implement code
   - Does NOT decide product features

3. **Implementer** ([.claude/agents/implementer.md](.claude/agents/implementer.md))
   - Executes technical implementation based on specs and architecture
   - Must verify `pipeline-state.json` before executing
   - Updates `implementation-log.md` after each action
   - Does NOT modify `/docs` directory
   - Does NOT decide architecture

### Workflow Control Files

- **pipeline-state.json** - Current state of the project pipeline (controls what can be executed)
- **implementation-log.md** - Append-only log of technical actions executed
- **docs/pipeline-process.md** - Documentation of pipeline progress

### Workflow Rules

1. **Planner** controls the pipeline state
2. **Architect** defines how things should be built
3. **Implementer** builds according to specs, only when pipeline allows
4. All agents respect the separation of concerns
5. No agent skips the pipeline or modifies docs without authorization

### Implementation Workflow Pattern

When implementing features as the **Implementer** agent:

**Before executing:**
1. Read `pipeline-state.json`
2. Verify `rules.allow_implementation == true`
3. Verify the requested step is `pending`
4. If any check fails: STOP, log to `implementation-log.md`, and request clarification

**During execution:**
- Create/modify code files only
- Execute commands only when necessary
- NEVER modify `/docs` files
- NEVER change pipeline order
- NEVER execute steps not requested

**After execution:**
1. Update `pipeline-state.json` (change executed step from `pending` to `done`)
2. Write entry to `implementation-log.md` (append-only, real actions only)
3. STOP and wait for next instruction

**On ambiguity:**
- Stop execution immediately
- Log the issue in `implementation-log.md`
- Request explicit clarification
- Do NOT guess or improvise

## Architecture Principles

### Block Theme Foundation
- Everything is a Gutenberg block
- No classic PHP templates (no `header.php`, `footer.php`, etc.)
- Layout defined via HTML templates in `/templates` and `/parts`
- Site Editor is the primary customization interface
- `theme.json` defines global design tokens

### Tailwind Integration
- Tailwind CSS is the **only** source of utility styles
- `theme.json` defines semantic tokens that Tailwind consumes
- Never duplicate values between `theme.json` and Tailwind config
- Build must be optimized with proper purge configuration
- No Tailwind CDN - local build only

### ACF/SCF Layer
- Optional enhancement layer for advanced block configuration
- Blocks **must work** without ACF/SCF active
- Fields are **block-contextual**, not theme-global
- Provides advanced configuration UI for non-technical users
- Never duplicate basic block attributes with custom fields

## Theme Structure

```
/wp-content/themes/{theme-slug}/
├── style.css              # Theme header only, minimal CSS
├── functions.php          # Theme setup and registration
├── theme.json             # Design tokens and editor config
├── screenshot.png
│
├── /templates             # HTML-based templates
│   ├── index.html
│   ├── home.html
│   ├── single.html
│   ├── page.html
│   ├── archive.html
│   ├── search.html
│   └── 404.html
│
├── /parts                 # Reusable template parts
│   ├── header.html
│   ├── footer.html
│   ├── sidebar.html
│   └── hero.html
│
├── /blocks                # Custom blocks
│   ├── hero/
│   │   ├── block.json     # Block definition and attributes
│   │   ├── render.php     # Server-side render
│   │   └── index.js       # Editor behavior
│   ├── cta/
│   ├── testimonials/
│   └── container/
│
├── /patterns              # Block patterns
│   ├── hero-default.php
│   └── landing-section.php
│
├── /assets
│   ├── /css
│   ├── /js
│   └── /images
│
└── /build                 # Compiled assets
```

## Development Workflow

### Working with WordPress

This is a standard WordPress installation. The WordPress core files are at the root level:
- `wp-config.php` - WordPress configuration (contains database credentials)
- `wp-content/` - Themes, plugins, uploads
- `wp-admin/` - WordPress admin
- `wp-includes/` - WordPress core

### Theme Development Location

Custom theme development happens in:
```
wp-content/themes/{your-theme-slug}/
```

### Block Development Pattern

Each custom block follows this pattern:

1. **block.json** - Block registration and attributes
   - Defines block name, attributes, supports
   - Uses WordPress Block API v2

2. **render.php** - Server-side render
   - Handles dynamic content
   - Applies Tailwind classes
   - Checks for ACF/SCF fields with fallbacks

3. **index.js** - Editor-side behavior
   - Only when editor-specific JS is needed
   - Keep minimal

### Tailwind Workflow

1. Tailwind config should reference `theme.json` tokens
2. Content paths must include:
   - `./templates/**/*.html`
   - `./parts/**/*.html`
   - `./blocks/**/*.php`
   - `./patterns/**/*.php`
3. Build command should purge unused CSS
4. Output to `/build` or `/assets/css`

### ACF/SCF Integration Pattern

When adding advanced configuration to a block:

1. Block must work **without** ACF/SCF
2. Check if fields exist before using them:
   ```php
   $advanced_title = function_exists('get_field') ? get_field('advanced_title') : '';
   $title = $advanced_title ?: $attributes['title'];
   ```
3. Fields are attached to the block, not globally
4. Use field groups that map to specific block types

## Key Constraints

### What You MUST NOT Do

1. **Never modify `/docs` files** - These are the source of truth (read-only for implementers)
2. **Never introduce new frameworks** - Stack is locked (WordPress FSE + Tailwind + optional ACF/SCF)
3. **Never use classic PHP templates** - This is a Block Theme
4. **Never use page builders** - No Elementor, no external builders
5. **Never add global JS unnecessarily** - JS only when required by blocks
6. **Never hardcode styles** - Use Tailwind utilities and `theme.json` tokens
7. **Never make blocks dependent on ACF/SCF** - Must have fallbacks
8. **Never add features not in specifications** - Don't over-engineer
9. **Never skip the pipeline** - If using agents, respect `pipeline-state.json`
10. **Never improvise on ambiguity** - Stop and ask instead of guessing

### What You SHOULD Do

1. **Read the specs first** - Always check `/docs` before implementing
2. **Respect agent roles** - Planner orchestrates, Architect designs, Implementer builds
3. **Check pipeline state** - Verify authorization before implementing (when using agent workflow)
4. **Ask when ambiguous** - Stop and clarify instead of guessing
5. **Keep it simple** - Minimum viable solution
6. **Use Tailwind** - For all styling needs
7. **Test in Site Editor** - Ensure editor matches frontend
8. **Maintain performance** - Keep CSS/JS minimal
9. **Use semantic HTML** - Accessibility matters
10. **Follow block patterns** - Each block follows same structure
11. **Update logs** - Append to `implementation-log.md` after completing tasks (when using agent workflow)

## Styling Guidelines

### Using theme.json

The `theme.json` file defines:
- Color palette (semantic tokens like `base`, `contrast`, `accent-1`)
- Typography settings (font families, sizes, line heights)
- Spacing scale
- Layout constraints (`contentSize`, `wideSize`)

### Using Tailwind

Apply Tailwind classes in:
- Template files (`templates/*.html`)
- Template parts (`parts/*.html`)
- Block render files (`blocks/*/render.php`)

Example:
```html
<div class="container mx-auto px-4 py-8">
  <h1 class="text-4xl font-bold text-gray-900">Title</h1>
</div>
```

### Style Precedence

1. `theme.json` tokens (semantic layer)
2. Tailwind utilities (implementation layer)
3. Custom CSS only for exceptional cases

## Performance Requirements

- Target: **PageSpeed >= 90**
- Minimal CSS bundle (Tailwind purge configured)
- No unnecessary JavaScript
- Lazy loading for images
- No external dependencies unless justified
- No unused assets in production build

## Testing Checklist

When implementing or modifying blocks:

1. **Editor/Frontend Parity** - Block looks the same in Site Editor and frontend
2. **ACF/SCF Optional** - Block works when ACF/SCF is disabled
3. **Responsive** - Works on mobile, tablet, desktop
4. **Accessible** - Keyboard navigable, semantic HTML, ARIA when needed
5. **Performance** - No unnecessary scripts/styles loaded
6. **Tailwind Classes** - Using utilities, not custom CSS
7. **theme.json Tokens** - Using defined colors/spacing/typography

## Common Patterns

### Hero Block Example

See [docs/blocks/header/header.md](docs/blocks/header/header.md) for detailed Header specifications.

A typical block structure:
- Simple mode: Uses basic block attributes (title, text, button, image)
- Advanced mode: Uses ACF/SCF fields for complex layout, multiple buttons, background images
- Always has fallback: Works without ACF/SCF

### Template Parts (Header/Footer)

Template parts are reusable HTML files:
- Use core blocks (Navigation, Site Logo, etc.)
- Apply Tailwind for layout
- Can have variants (e.g., header-simple, header-centered)
- Editable via Site Editor

## Extension Points

The architecture supports adding:
- New custom blocks (follow `/blocks` pattern)
- New block variations
- New block patterns
- New template parts
- New page templates

Without requiring major refactoring.

## When to Ask Questions

Stop and ask when you encounter:
- Missing specifications for a feature
- Conflicting information between docs
- Decisions not covered in `/docs`
- Ambiguity about block behavior
- Uncertainty about ACF/SCF integration approach
- Pipeline state blocking your work
- Contradictions between `pipeline-state.json` and current instructions

**Critical:** The project follows the principle "Stop and ask" rather than "Guess and implement." Ambiguity is a blocker, not a suggestion to improvise.

## References

- [WordPress Block Theme Documentation](https://developer.wordpress.org/themes/block-themes/)
- [theme.json Reference](https://developer.wordpress.org/themes/customize-appearance/theme-json/)
- [Block API Reference](https://developer.wordpress.org/block-editor/reference-guides/block-api/)
- [Tailwind CSS Documentation](https://tailwindcss.com/docs)
