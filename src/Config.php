<?php namespace Grrr\WordpressPublish;

class Config
{
    public function __construct(
        public readonly string $cloudflareApiToken,
        public readonly string $cloudflareAccountId,
        public readonly string $cloudflareProjectName,
        public readonly string $cloudflareDeployHook
    ) {
    }

    public static function fromConstants(): self
    {
        if (
            self::hasConstants([
                "ENGELSWOORD_WORDPRESS_PUBLISH_CLOUDFLARE_API_TOKEN",
                "ENGELSWOORD_WORDPRESS_PUBLISH_CLOUDFLARE_ACCOUNT_ID",
                "ENGELSWOORD_WORDPRESS_PUBLISH_CLOUDFLARE_PROJECT_NAME",
                "ENGELSWOORD_WORDPRESS_PUBLISH_CLOUDFLARE_DEPLOY_HOOK",
            ])
        ) {
            return new self(
                constant("ENGELSWOORD_WORDPRESS_PUBLISH_CLOUDFLARE_API_TOKEN"),
                constant("ENGELSWOORD_WORDPRESS_PUBLISH_CLOUDFLARE_ACCOUNT_ID"),
                constant("ENGELSWOORD_WORDPRESS_PUBLISH_CLOUDFLARE_PROJECT_NAME"),
                constant("ENGELSWOORD_WORDPRESS_PUBLISH_CLOUDFLARE_DEPLOY_HOOK")
            );
        }

        throw new \Exception(
            "Missing required constants. See README.md for the available and required constants."
        );
    }

    protected static function hasConstants(array $constantNames): bool
    {
        $definedConstants = array_filter(
            $constantNames,
            fn($name) => defined($name)
        );
        return $constantNames === $definedConstants;
    }
}
