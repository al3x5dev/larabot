# Larabot — AGENTS.md

**Larabot** es un wrapper de Laravel para el SDK TGram, facilitando la creación de bots de Telegram en aplicaciones Laravel. Proporciona un Service Provider, comandos Artisan y configuración lista para usar encima de `mk4u/tgram`.

## Propósito

| Característica | Descripción |
|----------------|-------------|
| **Laravel integration** | Service Provider que inicializa el bot, publica configuración y registra comandos Artisan |
| **tgram compatibility** | Usa `mk4u/tgram` como motor subyacente para todas las API calls de Telegram |
| **Artisan commands** | 12 comandos `php artisan tgram:*` para scaffolding, setup y gestión |
| **AI skills** | Lee `AGENTS.md` y `docs/ai-skill-guide.md` para patrones de agentes IA |
| **Configuration** | `config/bot.php` leído vía `Env::get()`, secrets en `.env`, nuca en config files |

## Integración con TGram

Larabot es un wrapper que usa tgram bajo el capó. La versión actual requiere **`mk4u/tgram: ^1.1`** o superior.

### Flujo de trabajo típico

1. **Instalar tgram skills para agentes IA**

   ```bash
   # Desde la raíz del proyecto tgram (no Laravel)
   php vendor/bin/tgram skill
   ```

   Esto genera:
   - `.claude/skills/tgram/SKILL.md` — Patrones SDK para Claude Code
   - `.claude/skills/tgram-cli/SKILL.md` — Flujo CLI: `install`, `register`, `hook:*`, `poll`
   - Actualiza `AGENTS.md` con marcadores `<!-- tgram:skills:start/end -->`

2. **Entender el código Larabot**

   - `src/BotServiceProvider.php` — Singleton Bot, configuración, comandos Artisan
   - `config/bot.php` — `token`, `secret`, `admins`, `debug`, `abs_path` desde `.env`
   - `Commands/` — 12 comandos Artisan: `BotCommand`, `BotRegisterCommand`, `BotPollCommand`, etc.
   - `docs/` — Documentación de features (install, cli, methods, commands, callbacks, handler, conversation, keyboard, format, logger, middlewares, rich-message-examples)

3. **Puntos de entrada**

   - `boot()` — Publica config, registra comandos Artisan, singleton Bot
   - `register()` — Fusiona config, crea singleton Bot con cache PSR-16
   - `php artisan tgram:install` — Interactive setup (prompts for token, secret, admins, debug)

### Commands Artisan disponibles

| Comando | Descripción |
|---------|-------------|
| `php artisan tgram:install` | Interactive setup: token, secret, admins, debug |
| `php artisan tgram:register` | Rebuild `storage/commands.json` y `callbacks.json` |
| `php artisan tgram:hook:set [url]` | Set webhook con secret token |
| `php artisan tgram:hook:delete` | Remove webhook |
| `php artisan tgram:hook:info` | Show webhook status |
| `php artisan tgram:hook:about` | Show bot info (getMe) |
| `php artisan tgram:command` | Scaffold un command class |
| `php artisan tgram:callback` | Scaffold un callback class |
| `php artisan tgram:conversation` | Scaffold un conversation class |
| `php artisan tgram:handler` | Scaffold un handler class |
| `php artisan tgram:middleware` | Scaffold un middleware class |
| `php artisan tgram:poll [seconds]` | Long polling developer mode |

### Flujo de actualización después de agregar un comando

1. Crear la clase en `src/Commands/` (o usar `php artisan tgram:command`)
2. Ejecutar: `php artisan tgram:register`
3. Los keys en `storage/commands.json` incluyen `/` (ej. `/start`)
4. Los middleware usan el nombre **sin** barra (ej. `start`)

## Estructura de archivos importantes

```
/larabot/
├── config/              # config/bot.php - configuración leyendo .env
├── src/                 # Source logic
│   ├── BotServiceProvider.php  # Bootstrap, singleton, commands
│   └── Commands/            # 12 comandos Artisan
├── bot/                 # Generated runtime classes (gitignored)
├── storage/             # Generated files (gitignored)
│   ├── commands.json    # Map of command classes
│   └── callbacks.json # Map of callback classes
├── .env                 # BOT_TOKEN, BOT_SECRET, BOT_MANAGERS, BOT_DEBUG
├── AGENTS.md            # ← Este archivo: reglas para agentes IA
├── composer.json        # Requires mk4u/tgram ^1.1+
└── composer.lock        # Locked dependencies
```

## Flujo de skills para agentes IA

1. **Ejecutar** `php vendor/bin/tgram skill` en el directorio raíz (fuera de Laravel)
2. **Archivos generados**:
   - `.claude/skills/tgram/SKILL.md` — Patrones: entidades, commands, callbacks, teclados, conversaciones, middlewares
   - `.claude/skills/tgram-cli/SKILL.md` — CLI workflow: install, register, hook:*, poll
   - `.codex/skills/` — Mismo contenido para Codex y agentes similares
3. **Actualizar AGENTS.md** — El command también inyecta una sección `## TGram AI skills` en `AGENTS.md` si existen los marcadores `<!-- tgram:skills:start/end -->`

## Lectura recomendada para agentes

- `AGENTS.md` — Reglas arquitectónicas y flujo Larabot
- `docs/ai-skill-guide.md` — Documentación completa 15 secciones estilo leafphp.dev
- `composer.json` — Dependencias: `mk4u/tgram ^1.1`, `illuminate/support ^13.0`
- `config/bot.php` — Cómo se leen los secrets de `.env`
- `src/BotServiceProvider.php` — Cómo se inicializa el Bot

## Gotchas (recuerda)

- `storage/commands.json` keys include `/`; middleware command keys do **not**
- Secrets live in `.env`; real environment variables override `.env`
- `Config` es singleton inicializado una vez con `token` + `abs_path`
- Nunca edites `vendor/` ni `composer.lock` directamente
- Ejecuta `php artisan tgram:register` después de crear o renombrar commands/callbacks
- Para skills IA: `php vendor/bin/tgram skill` (no `composer skill` ni `artisan tgram:skill`)

## Más información

- **Repositorio TGram**: https://github.com/al3x5dev/tgram
- **Docs TGram**: https://github.com/al3x5dev/tgram/docs
- **API Telegram**: https://core.telegram.org/bots/api
- **Laravel**: https://laravel.com/docs