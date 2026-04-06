<?php
declare(strict_types=1);

class ParseConfig {

    private function getOrFail(array $array, string $key) : string {
        if (!array_key_exists($key, $array)) {
            throw new RuntimeException("Invalid key {$key}");
        }
        return $array[$key];
    }

    public function parse(string $filename) : Config {
        $array = [];
        $file = file($filename);

        foreach ($file as $envVar) {
            if (str_starts_with($envVar, '#') || (trim($envVar) === '')) {
                continue;
            }
            $temp = explode('=', $envVar, 2);
            $temp[0] = trim($temp[0]);
            $temp[1] = trim($temp[1]);
            if ($temp[1] === '') {
                throw new RuntimeException("Error: key {$temp[0]} has missing value");
            }
            $array[$temp[0]] = $temp[1];
        }
        
        return new Config(
            appName: $this->getOrFail($array, 'APP_NAME'),
            environment: Environment::tryFrom($this->getOrFail($array, 'APP_ENV')) ?? throw new RuntimeException('Error: Invalid environment'),
            host: $this->getOrFail($array, 'DB_HOST'),
            port: is_numeric($this->getOrFail($array, 'DB_PORT')) ? (int) $array['DB_PORT'] : throw new RuntimeException('Error: Invalid port'),
            debug: match (strtolower($array['APP_DEBUG'])) {
                'true', '1', 'on', 'yes' => true,
                'false', '0', 'off', 'no' => false,
                default => throw new RuntimeException("Invalid APP_DEBUG value"),
            },
            driver: DatabaseDriver::tryFrom($this->getOrFail($array, 'DB_DRIVER')) ?? throw new RuntimeException('Error: Invalid driver')
        );
    }
}