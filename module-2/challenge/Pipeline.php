<?php
declare(strict_types=1);

class Pipeline {
    private array $pipe = [];
    private mixed $result;

    public function addStage(Closure $closure) : void {
        array_push($this->pipe, $closure);
    }

    public function runPipe(mixed $startingValue) : void {
        $this->result = $startingValue;
        foreach ($this->pipe as $index => $stage) {
            try {
                $this->result = $stage($this->result);
            } catch (Exception $previous) {
                throw new PipelineException($index, $this->result, $previous);
            }
        }
    }

    public function getResult() : mixed {
        return $this->result;
    }
}