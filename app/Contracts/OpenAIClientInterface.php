<?php

namespace App\Contracts;

interface OpenAIClientInterface
{
    /**
     * Send a chat completion request to the OpenAI API.
     *
     * @param array $parameters
     * @return array
     */
    public function chatCompletion(array $parameters): array;
}
