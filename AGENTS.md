# Larabot AI Agents Guide

**Larabot** is a Laravel wrapper for the TGram Telegram Bot API SDK (mk4u/tgram). This guide explains how to use AI agent skills with Larabot and where to find documentation.

## What is Larabot?

Larabot is a Laravel service provider that simplifies Telegram bot development by providing:
- A singleton Bot instance configured from `.env`
- 12 Artisan commands (`php artisan tgram:*`) for scaffolding and management
- Configuration publishing (`config/bot.php` from `config/bot.php`)
- Integration with `mk4u/tgram` (requires `^1.1` or higher)

## AI Skills for Code Agents

Larabot does **not** provide a `php artisan tgram:skills` command. On first setup, `php artisan tgram` installs the TGram AI skills automatically; you can refresh them anytime with the TGram binary from the project root:

### Generating AI Skills

Run from the **Laravel project root** (where `composer.json` is):

```bash
php vendor/bin/tgram skills
```

This generates the following files:

| File | Description |
|------|-------------|
| `.claude/skills/tgram/SKILL.md` | SDK patterns: entities, commands, callbacks, keyboards, conversations, middleware |
| `.claude/skills/tgram-cli/SKILL.md` | CLI workflow: `install`, `register`, `hook:*`, `poll` |
| `.codex/skills/` | Same content for Codex and similar agents |

### Updating AGENTS.md

The `tgram skills` command also injects a `## TGram AI skills` section into `AGENTS.md` (between `<!-- tgram:skills:start/end -->` markers, or appends it if they do not exist).

### In a Laravel project using Larabot:

1. Ensure `mk4u/tgram: ^1.1` is in your `composer.json`
2. Run `php artisan tgram` (first setup installs the skills automatically), or refresh them anytime with `php vendor/bin/tgram skills` from the **project root**
3. The skills files will appear in `.claude/skills/` and `.codex/skills/`
4. Read `AGENTS.md` at the project root for repository-specific rules

## Larabot Commands

Larabot provides these Artisan commands (when used in a Laravel application):

| Command | Description |
|---------|-------------|
| `php artisan tgram:install` | Interactive setup: token, secret, admins, debug |
| `php artisan tgram:register` | Rebuild `storage/commands.json` and `callbacks.json` |
| `php artisan tgram:hook:set [url]` | Set webhook with secret token |
| `php artisan tgram:hook:delete` | Remove webhook |
| `php artisan tgram:hook:info` | Show webhook status |
| `php artisan tgram:hook:about` | Show bot info (`getMe`) |
| `php artisan tgram:command` | Scaffold a command class in `src/Commands/` |
| `php artisan tgram:callback` | Scaffold a callback class in `src/Callbacks/` |
| `php artisan tgram:conversation` | Scaffold a conversation class in `src/Conversations/` |
| `php artisan tgram:handler` | Scaffold a handler class in `src/Handlers/` |
| `php artisan tgram:middleware` | Scaffold a middleware class in `src/Middlewares/` |
| `php artisan tgram:poll [seconds]` | Long polling in developer mode |

## Folder Structure

```
/laravel-app/          # Laravel application root
├── artisan            # Laravel artisan file
├── vendor/            # Dependencies (including tgram and larabot)
├── composer.json      # Requires mk4u/tgram ^1.1
├── config/bot.php     # Bot config (token, secret, admins, debug, abs_path)
├── src/               # Larabot source (Service Provider, Commands)
│   ├── BotServiceProvider.php
│   ├── Commands/      # 12 Artisan command classes
│   ├── Handlers/      # Handler classes
│   ├── Commands/      # Command classes
│   ├── Conversations/ # Conversation classes
│   ├── Middlewares/   # Middleware classes
│   └── ...
├── bot/               # Generated runtime classes (gitignored)
├── storage/           # Generated files (gitignored)
│   ├── commands.json  # Map of command classes
│   └── callbacks.json # Map of callback classes
├── .env               # BOT_TOKEN, BOT_SECRET, BOT_MANAGERS, BOT_DEBUG
├── AGENTS.md          # AI agent rules (update via tgram skills)
├── README.md          # Package overview
└── ...
```

## How to Generate Skills IA Files

**Step 1:** On first setup with `php artisan tgram` they are installed automatically. To refresh them, run from the **Laravel project root**:

```bash
php vendor/bin/tgram skills
```

This creates:
- `.claude/skills/tgram/SKILL.md`
- `.claude/skills/tgram-cli/SKILL.md`
- `.codex/skills/` (same content)
- Adds/updates the `## TGram AI skills` section in `AGENTS.md`

**Step 2:** In your Laravel project:

1. Read the generated `.claude/skills/tgram/SKILL.md` to understand SDK patterns
2. Use the patterns when writing or reviewing bot code
3. The skills help agents (Claude, Codex) understand how to work with TGram

## Gotchas

- `storage/commands.json` keys include `/` (e.g., `/start`); middleware command keys do **not**
- Secrets live in `.env`; real environment variables override `.env`
- `Config` is a singleton initialized once with `token` + `abs_path`
- Always run `php artisan tgram:register` after creating or renaming commands/callbacks
- For skills IA: `php artisan tgram` installs them on first setup; refresh with `php vendor/bin/tgram skills` (there is no `artisan tgram:skill` command)
- Any update type that is not a command or callback will be processed by the Handler system

## Further Reading

- **TGram Repository**: https://github.com/al3x5dev/tgram
- **TGram AI Skills**: `.claude/skills/tgram/SKILL.md`
- **Larabot Docs**: Read `docs/` folder in the TGram repository
- **Laravel Framework**: https://laravel.com/docs
- **Telegram Bot API**: https://core.telegram.org/bots/api

## Version

Larabot requires `mk4u/tgram: ^1.1` or higher. The current tgram version provides full AI agent support including skills generation, architectural rules, and comprehensive documentation.