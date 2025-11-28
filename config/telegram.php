<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Telegram Bot API Token
    |--------------------------------------------------------------------------
    |
    | Your bot's access token. Get it from @BotFather on Telegram.
    | Example: 123456789:ABCdefGHIjklMNOpqrsTUVwxyz
    |
    */
    'bot_token' => env('TELEGRAM_BOT_TOKEN', ''),

    /*
    |--------------------------------------------------------------------------
    | Telegram Chat ID
    |--------------------------------------------------------------------------
    |
    | The chat ID where notifications will be sent.
    | - For groups: Starts with a minus sign (e.g., -1001234567890)
    | - For channels: Use @channel_username or numeric ID
    | - For private chat: Use your numeric user ID
    |
    */
    'chat_id' => env('TELEGRAM_CHAT_ID', ''),

    /*
    |--------------------------------------------------------------------------
    | Async Requests [Optional]
    |--------------------------------------------------------------------------
    |
    | When set to True, All the requests would be made non-blocking (Async).
    |
    | Default: false
    | Possible Values: (Boolean) "true" OR "false"
    |
    */
    'async_requests' => env('TELEGRAM_ASYNC_REQUESTS', false),

    /*
    |--------------------------------------------------------------------------
    | HTTP Client Handler [Optional]
    |--------------------------------------------------------------------------
    |
    | If you'd like to use a custom HTTP Client Handler.
    | Should be an instance of \Telegram\Bot\HttpClients\HttpClientInterface
    |
    | Default: GuzzlePHP
    |
    */
    'http_client_handler' => null,

    /*
    |--------------------------------------------------------------------------
    | Base Bot Url [Optional]
    |--------------------------------------------------------------------------
    |
    | If you'd like to use a custom Base Bot Url.
    | Useful if you're working behind a proxy or with self-hosted Bot API.
    |
    | Default: https://api.telegram.org/bot
    |
    */
    'base_bot_url' => null,

    /*
    |--------------------------------------------------------------------------
    | Resolve Injected Dependencies [Optional]
    |--------------------------------------------------------------------------
    |
    | If you'd like to resolve injected dependencies from the container.
    |
    | Default: true
    | Possible Values: (Boolean) "true" OR "false"
    |
    */
    'resolve_injected_dependencies' => true,

    /*
    |--------------------------------------------------------------------------
    | Register Telegram Commands [Optional]
    |--------------------------------------------------------------------------
    |
    | If you'd like to use commands, you can register them here.
    | The commands will be registered automatically.
    |
    | Default: []
    | Possible Values: Array of command class names
    |
    */
    'commands' => [
        // Telegram\Bot\Commands\HelpCommand::class,
    ],

    /*
    |--------------------------------------------------------------------------
    | Command Prefix [Optional]
    |--------------------------------------------------------------------------
    |
    | This is the prefix for all commands.
    |
    | Default: /
    |
    */
    'command_prefix' => '/',

    /*
    |--------------------------------------------------------------------------
    | Webhook [Optional]
    |--------------------------------------------------------------------------
    |
    | Webhook configuration if you're using webhooks instead of long polling.
    |
    */
    'webhook' => [
        'url' => env('TELEGRAM_WEBHOOK_URL', ''),
        'certificate' => env('TELEGRAM_WEBHOOK_CERTIFICATE', ''),
        'max_connections' => env('TELEGRAM_WEBHOOK_MAX_CONNECTIONS', 40),
        'allowed_updates' => env('TELEGRAM_WEBHOOK_ALLOWED_UPDATES', ''),
    ],
];
