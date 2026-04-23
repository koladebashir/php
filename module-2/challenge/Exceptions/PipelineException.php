<?php
declare(strict_types=1);

class PipelineException extends RuntimeException {
    public function __construct(int $index, string $input, ?Exception $e = null) {
        parent::__construct(message:"PipelineException @ stage[{$index}] when passed {$input}", previous: $e);
    }
}