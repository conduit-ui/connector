<?php

namespace ConduitUi\GitHubConnector\Tests\Stubs;

/**
 * Mock stream wrapper for testing HTTP calls.
 */
class MockHttpStreamWrapper
{
    public static string $mockResponse = '{}';

    private int $position = 0;

    /** @var resource|null */
    public $context;

    public function stream_open(string $path, string $mode, int $options, ?string &$opened_path): bool
    {
        return true;
    }

    public function stream_read(int $count): string
    {
        $result = substr(self::$mockResponse, $this->position, $count);
        $this->position += strlen($result);

        return $result;
    }

    public function stream_eof(): bool
    {
        return $this->position >= strlen(self::$mockResponse);
    }

    public function stream_stat(): array
    {
        return [];
    }
}
