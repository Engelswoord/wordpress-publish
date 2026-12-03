<?php namespace Grrr\WordpressPublish;

final class Runs
{
    public static function createFromCloudflareResponse(array $response): self
    {
        $runs = array_map(function (array $data) {
            return Run::createFromCloudflareResponse($data);
        }, $response);
        return new self($runs);
    }

    /**
     * @param Run[] $runs
     */
    public function __construct(private array $runs)
    {
    }

    /**
     * Get the deployment that was started most recently.
     */
    public function getLastRun(): ?Run
    {
        $runs = $this->runs;

        usort($runs, function (Run $a, Run $b) {
            return strtotime($a->run_started_at) <=>
                strtotime($b->run_started_at);
        });

        return array_pop($runs);
    }
}
