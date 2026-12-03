<?php namespace Grrr\WordpressPublish;

final class Run
{
    public static function createFromCloudflareResponse(array $response): self
    {
        $stageStatus = $response["latest_stage"]["status"];
        $isComplete = in_array(
            $stageStatus,
            ["success", "failure", "canceled", "skipped"],
            true
        );

        return new self(
            $response["id"],
            $isComplete ? "completed" : "in_progress",
            $response["modified_on"],
            $stageStatus,
            $response["created_on"]
        );
    }

    public function __construct(
        public string $id,
        public string $status,
        public string $updated_at,
        public ?string $conclusion,
        public string $run_started_at
    ) {
    }

    public function isPublishing(): bool
    {
        return $this->status !== "completed";
    }
}
