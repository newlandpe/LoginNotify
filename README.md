<img src=".github/logo.png" align="right" width="128" alt="LoginNotify logo">

# LoginNotify

[![Build](https://github.com/newlandpe/LoginNotify/actions/workflows/build.yml/badge.svg)](https://github.com/newlandpe/LoginNotify/actions/workflows/build.yml)

A PocketMine-MP plugin that dispatches player login and failed authentication notifications through [BindingManager](https://github.com/newlandpe/BindingManager). It serves as both a ready-to-use addon and an integration example for BindingManager's event API.

## Features

- **XAuth v2 Integration:** Listens for `PlayerAuthenticateEvent` (distinguishing `manual`, `auto`, and `registration` logins) and optionally `PlayerAuthenticationFailedEvent` when XAuth is installed.
- **Standalone Fallback:** Falls back to `PlayerLoginEvent` (`MONITOR`, ignoring cancelled logins) when XAuth is not installed.
- **Configurable Notifications:** Toggle each notification type and customize HTML-formatted message templates in `config.yml`.
- **Safe HTML Escaping:** Escapes player names and IP addresses before dispatching notifications for Telegram HTML delivery.

## Dependencies

- **Required:** [BindingManager](https://github.com/newlandpe/BindingManager) (delivers dispatched `SendNotificationEvent` notifications).
- **Optional:** [XAuth](https://github.com/newlandpe/xauth-pmmp) (enables post-authentication notifications and failed attempt alerts).

## Working Principle

- With **XAuth** installed, LoginNotify registers `XAuthEventListener` and fires notifications only after XAuth completes authentication (or records a failed attempt).
- Without **XAuth**, LoginNotify registers `EventListener` and fires notifications on non-cancelled `PlayerLoginEvent`s.
- All messages are dispatched as `newlandpe\BindingManager\Event\SendNotificationEvent`. Delivery channels and user preferences are managed by BindingManager.

## Installation

To get LoginNotify running on your server, follow these steps:

1. Download the latest `LoginNotify.phar` from the [Build](https://github.com/newlandpe/LoginNotify/actions/workflows/build.yml) workflow artifacts or [Releases](https://github.com/newlandpe/LoginNotify/releases).
2. Place `LoginNotify.phar` into the `plugins/` folder of your PocketMine-MP server.
3. Ensure BindingManager (and optionally XAuth) is installed.
4. Restart your server.

## Configuration

`plugin_data/LoginNotify/config.yml`:

```yaml
notify:
  # Notify on manual password logins (or every login when XAuth is not installed).
  manual: true
  # Notify on automatic session logins (requires XAuth).
  auto: false
  # Notify when a player completes registration (requires XAuth).
  registration: true
  # Notify on failed authentication attempts (requires XAuth).
  failed_attempts: false

# HTML-formatted message templates sent through BindingManager.
# Available placeholders: {player}, {ip}, {type}, {attempts}
messages:
  login: "Player <b>{player}</b> logged in from IP: <code>{ip}</code> ({type})"
  registration: "Player <b>{player}</b> registered from IP: <code>{ip}</code>"
  failed_attempt: "Failed login attempt #{attempts} for <b>{player}</b> from IP: <code>{ip}</code>"
```

## Contributing

Contributions are welcome and appreciated! Here's how you can contribute:

1. Fork the project
2. Create your feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

Please make sure to update tests as appropriate and adhere to the existing coding style.

## License

This project is licensed under the CSSM Unlimited License v2.0 (CSSM-ULv2). Please note that this is a custom license. See the [LICENSE](LICENSE) file for details.
