# Contributing to TCG Game

Thank you for your interest in contributing to TCG Game! This document provides guidelines and instructions for contributing.

---

## Table of Contents

1. [Code of Conduct](#code-of-conduct)
2. [Getting Started](#getting-started)
3. [Development Process](#development-process)
4. [Pull Request Process](#pull-request-process)
5. [Coding Standards](#coding-standards)
6. [Commit Messages](#commit-messages)
7. [Issue Guidelines](#issue-guidelines)

---

## Code of Conduct

By participating in this project, you agree to:

- Be respectful and inclusive
- Welcome newcomers and help them learn
- Focus on constructive feedback
- Accept responsibility and apologize for mistakes

---

## Getting Started

### 1. Fork the Repository

Click the "Fork" button on GitHub to create your own copy.

### 2. Clone Your Fork

```bash
git clone https://github.com/YOUR_USERNAME/tcg-game.git
cd tcg-game
```

### 3. Add Upstream Remote

```bash
git remote add upstream https://github.com/ORIGINAL_OWNER/tcg-game.git
```

### 4. Set Up Development Environment

```bash
make setup
```

### 5. Create a Branch

```bash
git checkout -b feature/your-feature-name
# or
git checkout -b fix/your-bug-fix
```

---

## Development Process

### 1. Stay Updated

```bash
git fetch upstream
git checkout main
git merge upstream/main
```

### 2. Make Changes

- Write clean, documented code
- Follow coding standards
- Add tests for new features
- Update documentation if needed

### 3. Test Your Changes

```bash
# Backend tests
make test

# Manual testing
# - Test in browser
# - Check API responses
# - Verify game logic
```

### 4. Commit Changes

```bash
git add .
git commit -m "feat: add new feature description"
```

---

## Pull Request Process

### Before Submitting

- [ ] Code follows project style guidelines
- [ ] Tests pass locally
- [ ] Documentation is updated
- [ ] Commits are clean and well-described
- [ ] Branch is up-to-date with main

### Submitting

1. Push your branch:
   ```bash
   git push origin feature/your-feature-name
   ```

2. Open a Pull Request on GitHub

3. Fill out the PR template:
   - Description of changes
   - Related issue (if any)
   - Screenshots (for UI changes)
   - Testing performed

### Review Process

1. Maintainers will review your PR
2. Address any feedback
3. Once approved, PR will be merged

---

## Coding Standards

### PHP (Backend)

- Follow PSR-12 coding standard
- Use type hints for parameters and returns
- Add PHPDoc blocks for public methods
- Use meaningful variable names

```php
/**
 * Apply a game action to the match.
 *
 * @param GameMatch $match The match to update
 * @param MatchPlayer $player The acting player
 * @param GameActionDTO $action The action to apply
 * @return array Result of the action
 * @throws Exception If action is invalid
 */
public function applyAction(
    GameMatch $match,
    MatchPlayer $player,
    GameActionDTO $action
): array {
    // Implementation
}
```

### TypeScript (Frontend)

- Use TypeScript strict mode
- Define interfaces for all data structures
- Use functional components with hooks
- Add JSDoc comments for complex functions

```typescript
/**
 * GameCard component displays a card in the game UI.
 * @param card - The card data to display
 * @param size - Card size variant
 * @param onClick - Handler for card clicks
 */
function GameCard({ card, size = 'medium', onClick }: GameCardProps) {
  // Implementation
}
```

### CSS

- Use CSS custom properties for theming
- Follow BEM-like naming: `.component-name`, `.component-name-element`
- Keep specificity low
- Mobile-first approach

```css
.game-card {
  /* Component styles */
}

.game-card-header {
  /* Element styles */
}

.game-card.card-selected {
  /* Modifier styles */
}
```

---

## Commit Messages

Follow [Conventional Commits](https://www.conventionalcommits.org/):

### Format

```
type(scope): description

[optional body]

[optional footer]
```

### Types

| Type | Description |
|------|-------------|
| `feat` | New feature |
| `fix` | Bug fix |
| `docs` | Documentation only |
| `style` | Code style (formatting, etc.) |
| `refactor` | Code refactoring |
| `test` | Adding tests |
| `chore` | Maintenance tasks |

### Examples

```
feat(game): add creature blocking mechanic

fix(api): correct Gold cost validation

docs(readme): update installation instructions

refactor(engine): extract combat resolution logic

test(match): add tests for surrender action
```

---

## Issue Guidelines

### Bug Reports

Include:
- Clear title
- Steps to reproduce
- Expected vs actual behavior
- Environment details
- Screenshots if applicable

### Feature Requests

Include:
- Clear description of the feature
- Use case / problem it solves
- Proposed implementation (optional)
- Mockups if applicable

### Questions

- Check documentation first
- Search existing issues
- Be specific about what you need help with

---

## Project Structure Reference

```
tcg-game/
├── backend/          # Laravel API
├── frontend/         # React SPA
├── docker/          # Docker configuration
├── docs/            # Documentation
├── data/            # Game data (JSON)
├── scripts/         # Utility scripts
└── api-examples/    # API usage examples
```

---

## Need Help?

- Read the [documentation](docs/)
- Check existing [issues](https://github.com/OWNER/tcg-game/issues)
- Ask in discussions

---

Thank you for contributing! 🎮

