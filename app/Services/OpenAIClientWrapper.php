<?php

namespace App\Services;

use App\Contracts\OpenAIClientInterface;
use OpenAI;

class OpenAIClientWrapper implements OpenAIClientInterface
{
    /** @var \OpenAI\Client */
    protected $client;

    public function __construct()
    {
        $apiKey = env('OPENAI_API_KEY');
        if (empty($apiKey)) {
            throw new \RuntimeException('OpenAI API key is not configured. Please set OPENAI_API_KEY in your .env file.');
        }
        
        $this->client = OpenAI::client($apiKey);
    }

    /**
     * @inheritDoc
     */
    public function chatCompletion(array $parameters): array
    {
        $response = $this->client->chat()->create($parameters);
        
        // Convert the response to an array for consistency
        return json_decode(json_encode($response), true);
    }
}
