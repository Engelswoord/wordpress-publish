<?php

namespace Grrr\WordpressPublish;

use Grrr\WordpressPublish\ValueObjects\RestRoute;
use WP_Error;
use WP_REST_Request;
use WP_REST_Response;

class Api
{
    const ROUTES = [
        [
            "namespace" => "grrr/wordpress-publish/v1",
            "slug" => "poll",
            "method" => "POST",
            "callback_fn_name" => "poll_status",
            "capability" => "edit_posts",
        ],
        [
            "namespace" => "grrr/wordpress-publish/v1",
            "slug" => "deploy",
            "method" => "POST",
            "callback_fn_name" => "deploy",
            "capability" => "edit_posts",
        ],
    ];

    /**
     * @var array<RestRoute>
     */
    private $routes = [];

    public function __construct(private CloudflareApi $cloudflareApi)
    {
        $this->routes = array_map(
            fn($endpoint) => new RestRoute($endpoint),
            self::ROUTES
        );
    }

    public function register(): void
    {
        add_action("rest_api_init", [$this, "register_api_endpoints"]);
    }

    /**
     * @return array<RestRoute>
     */
    public function routes(): array
    {
        return $this->routes;
    }

    public function register_api_endpoints(): void
    {
        foreach ($this->routes as $route) {
            register_rest_route($route->namespace, $route->slug, [
                "methods" => [$route->method],
                "callback" => [$this, $route->callback_fn_name],
                "permission_callback" => fn() => current_user_can(
                    $route->capability
                ),
            ]);
        }
    }

    /**
     * @param WP_REST_Request<array>|null $request
     * @return WP_REST_Response|WP_Error|Run
     */
    public function poll_status(
        ?WP_REST_Request $request = null
    ): WP_REST_Response|WP_Error|Run {
        $deployments = $this->cloudflareApi->getDeployments();
        if ($deployments instanceof WP_Error) {
            return $deployments;
        }

        $runs = Runs::createFromCloudflareResponse($deployments);

        $lastRun = $runs->getLastRun();
        if (!$lastRun) {
            return new WP_Error(404, "No deployments found.");
        }

        if ($request) {
            return new WP_REST_Response($lastRun, 200);
        }
        return $lastRun;
    }

    /**
     * @param WP_REST_Request<array>|null $request
     * @return WP_REST_Response|WP_Error|array
     */
    public function deploy(
        ?WP_REST_Request $request
    ): WP_Error|WP_REST_Response|array {
        $deployments = $this->cloudflareApi->getDeployments();
        if ($deployments instanceof WP_Error) {
            return $deployments;
        }

        $runs = Runs::createFromCloudflareResponse($deployments);

        $lastRun = $runs->getLastRun();

        if ($lastRun && $lastRun->isPublishing()) {
            if ($request) {
                return new WP_REST_Response([], 200);
            }
            return [];
        }

        $deployed = $this->cloudflareApi->triggerDeployHook();

        if ($deployed instanceof WP_Error) {
            return $deployed;
        }

        if ($request) {
            return new WP_REST_Response([], 200);
        }
        return [];
    }
}
