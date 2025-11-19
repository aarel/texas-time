# Repository Guidelines

## Project Structure & Module Organization
Keep all implementation code in `src/`, separated by feature folders (e.g., `src/timezones/`, `src/api/`). Shared UI or utility code goes under `src/components/` and `src/lib/`. Test doubles and fixtures live next to the files they support, while broader integration suites belong in `tests/`. Static assets (icons, fonts, mock JSON) stay inside `public/`. Place reusable task automation inside `scripts/` so CI can invoke the same entry points contributors use locally.

## Build, Test, and Development Commands
Install dependencies with `npm install`. Run `npm run dev` for the hot-reload developer server, `npm run build` for an optimized production bundle, and `npm run preview` to validate the build output locally. Execute `npm run lint` before every commit to catch style and safety issues early, and `npm run format` to apply the repository-wide Prettier profile.

## Coding Style & Naming Conventions
Use TypeScript with strict mode enabled. Favor functional components and hooks for UI work, and colocate CSS modules (`Component.module.css`) with their components. Stick to PascalCase for React components, camelCase for variables/functions, and kebab-case for file names that export a single default. Keep imports ordered as: node core, third-party, absolute `src/`, then relative paths. ESLint (with the React and TypeScript presets) and Prettier are the sources of truth—do not hand-edit compiled output.

## Testing Guidelines
Vitest backs the unit suite; place files as `*.spec.ts` or `*.spec.tsx`. Integration tests belong in `tests/` and should exercise user flows via Playwright (`npm run test:e2e`). Maintain ≥90% line coverage on critical time-calculation modules; update `tests/coverage.md` with rationales when coverage dips. Snapshot tests must include `expect.assertions` to guarantee meaningful expectations.

## Commit & Pull Request Guidelines
Follow Conventional Commits (`feat: add city selector`, `fix: correct DST offset`). Each PR should include: a one-paragraph summary, bullet list of changes, linked issue(s), screenshots or GIFs for UI updates, and verification steps (`npm run test && npm run lint`). Keep PRs under ~400 lines of diffs to ease review; if larger, explain why and call out focus areas for reviewers.
