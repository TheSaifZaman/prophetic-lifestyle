<?php

namespace App\Services;

use App\Contracts\OpenAIClientInterface;
use Illuminate\Support\Facades\Log;

class PropheticGuidanceService
{
    protected OpenAIClientInterface $client;
    protected string $systemPrompt;

    public function __construct(OpenAIClientInterface $client)
    {
        $this->client = $client;
        
        $this->systemPrompt = "You are an Islamic scholar providing guidance based on the teachings and lifestyle of Prophet Muhammad (PBUH). 
        Your responses should be:
        - Based on authentic hadith and Quranic teachings
        - Practical and actionable
        - Compassionate and understanding
        - Focused on the Prophetic way of life
        - Culturally sensitive and inclusive
        
        When asked about daily routines or lifestyle advice, provide specific examples from the Seerah (biography of the Prophet).";
    }

    /**
     * Get guidance based on a user's question
     *
     * @param string $question The user's question
     * @return string The AI-generated response
     * @throws \InvalidArgumentException If the question is empty or too long
     * @throws \RuntimeException If there's an error with the OpenAI API
     */
    public function getGuidance(string $question): string
    {
        // Input validation
        $question = trim($question);
        if (empty($question)) {
            throw new \InvalidArgumentException('Question cannot be empty');
        }
        
        if (mb_strlen($question) > 1000) {
            throw new \InvalidArgumentException('Question is too long. Maximum 1000 characters allowed.');
        }

        try {
            $response = $this->client->chatCompletion([
                'model' => 'gpt-4',
                'messages' => [
                    ['role' => 'system', 'content' => $this->systemPrompt],
                    ['role' => 'user', 'content' => $question],
                ],
                'temperature' => 0.7,
                'top_p' => 1,
                'frequency_penalty' => 0,
                'presence_penalty' => 0,
            ]);

            if (!isset($response['choices'][0]['message']['content'])) {
                Log::error('Unexpected response format from AI service', ['response' => $response]);
                throw new \RuntimeException('Unexpected response format from AI service');
            }

            $content = trim($response['choices'][0]['message']['content']);
            
            // Sanitize the response
            $content = $this->sanitizeResponse($content);
            
            return $content;
        } catch (\Exception $e) {
            Log::error('Unexpected error in getGuidance: ' . $e->getMessage());
            throw new \RuntimeException('An unexpected error occurred. Please try again.', 0, $e);
        }
    }
    
    /**
     * Sanitize the AI response
     *
     * @param string $response
     * @return string
     */
    protected function sanitizeResponse(string $response): string
    {
        // Remove any potentially harmful HTML/JS
        $response = strip_tags($response);
        
        // Trim whitespace
        $response = trim($response);
        
        // Ensure the response is not empty
        if (empty($response)) {
            return 'I apologize, but I could not generate a response. Please try again with a different question.';
        }
        
        return $response;
    }
    
    /**
     * Get a daily routine based on the Sunnah of Prophet Muhammad (PBUH)
     *
     * @return string A structured daily routine
     * @throws \RuntimeException If there's an error generating the routine
     */
    public function getDailyRoutine(): string
    {
        $prompt = "Create a detailed daily routine based on the Sunnah of Prophet Muhammad (PBUH). 
        Structure the response with the following sections:
        1. Fajr (Pre-Dawn) - Include the Prophet's morning practices
        2. Duha (Morning) - Work and productivity based on his example
        3. Dhuhr (Noon) - Midday practices and rest
        4. Asr (Afternoon) - Afternoon activities and family time
        5. Maghrib (Sunset) - Evening practices and breaking fast (if applicable)
        6. Isha (Night) - Night prayers and sleep routine
        
        For each section:
        - Specify the time range
        - List activities with references to authentic hadith
        - Include the Prophet's sunnah practices
        - Provide practical tips for implementation
        
        Keep the tone encouraging and practical, suitable for modern Muslims.";
        
        try {
            return $this->getGuidance($prompt);
        } catch (\Exception $e) {
            Log::error('Error generating daily routine: ' . $e->getMessage());
            throw new \RuntimeException('Unable to generate daily routine at this time. Please try again later.');
        }
    }
}
