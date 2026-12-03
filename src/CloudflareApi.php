<?php namespace Grrr\WordpressPublish;

use WP_Error;
use WP_Http;

final class CloudflareApi
{
    public function __construct(
        private string $apiToken,
        private string $accountId,
        private string $projectName,
        private string $deployHook
    ) {
    }

    /**
     * @return array|WP_Error
     */
    public function getDeployments(): array|WP_Error
    {
        $url = sprintf(
            "https://api.cloudflare.com/client/v4/accounts/%s/pages/projects/%s/deployments?env=production&per_page=20",
            rawurlencode($this->accountId),
            rawurlencode($this->projectName)
        );
        $response = (new WP_Http())->request($url, [
            "method" => "GET",
            "headers" => [
                "Authorization" => "Bearer " . $this->apiToken,
                "Content-Type" => "application/json",
            ],
        ]);

        if ($response instanceof WP_Error) {
            return $response;
        }

        $responseBody = json_decode($response["body"], true);
        if (!is_array($responseBody)) {
            return new WP_Error(
                500,
                "Cloudflare API response is not valid JSON."
            );
        }

        if (
            $response["response"]["code"] >= 400 ||
            ($responseBody["success"] ?? false) !== true
        ) {
            return $this->createApiError($response, $responseBody);
        }

        $deployments = $responseBody["result"] ?? null;
        if (!is_array($deployments)) {
            return new WP_Error(
                500,
                "Cloudflare API response does not contain a deployments array."
            );
        }

        foreach ($deployments as $deployment) {
            if (
                !is_array($deployment) ||
                !is_string($deployment["id"] ?? null) ||
                !is_array($deployment["latest_stage"] ?? null) ||
                !is_string($deployment["latest_stage"]["status"] ?? null) ||
                !is_string($deployment["modified_on"] ?? null) ||
                !is_string($deployment["created_on"] ?? null)
            ) {
                return new WP_Error(
                    500,
                    "Cloudflare API returned a deployment with an invalid status."
                );
            }
        }

        return $deployments;
    }

    public function triggerDeployHook(): bool|WP_Error
    {
        $response = (new WP_Http())->request($this->deployHook, [
            "method" => "POST",
        ]);

        if ($response instanceof WP_Error) {
            return $response;
        }

        if (
            $response["response"]["code"] < 200 ||
            $response["response"]["code"] >= 300
        ) {
            return new WP_Error(
                $response["response"]["code"],
                "Cloudflare deploy hook error: " .
                    $response["response"]["message"]
            );
        }

        return true;
    }

    private function createApiError(
        array $response,
        array $responseBody
    ): WP_Error {
        $message = $response["response"]["message"];
        $errors = $responseBody["errors"] ?? [];
        if (
            is_array($errors) &&
            is_array($errors[0] ?? null) &&
            is_string($errors[0]["message"] ?? null)
        ) {
            $message = $errors[0]["message"];
        }

        return new WP_Error(
            $response["response"]["code"],
            "Cloudflare API error: " . $message
        );
    }
}
