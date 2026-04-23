<?php
declare(strict_types=1);

require_once __DIR__ . '/Exceptions/PipelineException.php';
require_once __DIR__ . '/Pipeline.php';

$pipeline = new Pipeline();
$pipeline->addStage(
    function(string $s) : string {
        return trim($s);
    }
);
$pipeline->addStage(
    function(string $s) : void {
        throw new Exception('failed to understand string');
    }
);

try {
    $pipeline->runPipe(' kolade ');
} catch (PipelineException $e) {
    var_dump($e->getPrevious());
    echo "Exception occurred: {$e->getMessage()}" . PHP_EOL;
}

echo $pipeline->getResult() . PHP_EOL;