# WordPress Publish

Allows CMS users to publish a Next.js frontend from WordPress using Cloudflare Pages.

The plugin reads the current production deployment status from the Cloudflare Pages API and triggers new builds through a Cloudflare Pages deploy hook.

The frontend deploy is also triggered when a scheduled post is published in WordPress.

Based on the GitHub Actions plugin from grrr-amsterdam/wordpress-publish

## Installation via Composer

### Composer

First, add the `repositories` directive to your `composer.json`:

```
"repositories": [
    {
        "type": "vcs",
        "url": "https://github.com/engelswoord/wordpress-publish"
    }
]
```

Second, require this package in your project:

```sh
composer require engelswoord/wordpress-publish
```

Configure a Cloudflare API token with **Pages Read** permission for the account containing your Pages project. In the Cloudflare dashboard, create a deploy hook for the production branch under your Pages project's **Settings > Build**. Define the following constants in your WordPress configuration (do not commit their values to your repository):

```php
define(
  "ENGELSWOORD_WORDPRESS_PUBLISH_CLOUDFLARE_API_TOKEN",
  "your-cloudflare-api-token"
);
define(
  "ENGELSWOORD_WORDPRESS_PUBLISH_CLOUDFLARE_ACCOUNT_ID",
  "your-cloudflare-account-id"
);
define(
  "ENGELSWOORD_WORDPRESS_PUBLISH_CLOUDFLARE_PROJECT_NAME",
  "your-pages-project-name"
);
define(
  "ENGELSWOORD_WORDPRESS_PUBLISH_CLOUDFLARE_DEPLOY_HOOK",
  "https://api.cloudflare.com/client/v4/pages/webhooks/deploy_hooks/your-hook-id"
);
```

The API token is used to retrieve production deployment status. The deploy hook URL is a secret and is used to start a build; its configured branch determines what Cloudflare Pages builds.
