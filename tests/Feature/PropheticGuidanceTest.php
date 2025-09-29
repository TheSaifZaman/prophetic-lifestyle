<?php

namespace Tests\Feature;

use App\Services\PropheticGuidanceService;
use App\Contracts\OpenAIClientInterface;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Mockery;
use Mockery\MockInterface;

class PropheticGuidanceTest extends TestCase
{
    use RefreshDatabase;

    /** @var OpenAIClientInterface|MockInterface */
    private $openAIMock;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Create a mock of our OpenAIClientInterface
        $this->openAIMock = Mockery::mock(OpenAIClientInterface::class);
        
        // Bind the mock to the service container
        $this->app->instance(OpenAIClientInterface::class, $this->openAIMock);
    }

    protected function tearDown(): void
    {
        parent::tearDown();
        Mockery::close();
    }

    /**
     * Test the guidance service with a valid question.
     *
     * @return void
     */
    public function test_get_guidance_with_valid_question()
    {
        // Mock the expected API response
        $this->openAIMock->shouldReceive('chatCompletion')
            ->once()
            ->andReturn([
                'choices' => [
                    [
                        'message' => [
                            'content' => 'Test response from AI'
                        ]
                    ]
                ]
            ]);
        
        $service = new PropheticGuidanceService($this->openAIMock);
        $response = $service->getGuidance("What was Prophet Muhammad's (PBUH) morning routine?");
        
        $this->assertIsString($response);
        $this->assertEquals('Test response from AI', $response);
    }

    /**
     * Test the guidance service with an empty question.
     *
     * @return void
     */
    public function test_get_guidance_with_empty_question()
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Question cannot be empty');
        
        $service = new PropheticGuidanceService($this->openAIMock);
        $service->getGuidance("");
    }

    /**
     * Test the guidance service with a question that's too long.
     *
     * @return void
     */
    public function test_get_guidance_with_too_long_question()
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Question is too long');
        
        $longString = str_repeat('a', 1001); // 1001 characters
        
        $service = new PropheticGuidanceService($this->openAIMock);
        $service->getGuidance($longString);
    }

    /**
     * Test the daily routine generation.
     *
     * @return void
     */
    public function test_get_daily_routine()
    {
        // Mock the expected API response for daily routine
        $this->openAIMock->shouldReceive('chatCompletion')
            ->once()
            ->andReturn([
                'choices' => [
                    [
                        'message' => [
                            'content' => 'Daily routine test response'
                        ]
                    ]
                ]
            ]);
        
        $service = new PropheticGuidanceService($this->openAIMock);
        $routine = $service->getDailyRoutine();
        
        $this->assertIsString($routine);
        $this->assertEquals('Daily routine test response', $routine);
    }
    
    public function test_get_daily_routine_with_api_error()
    {
        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('Unable to generate daily routine at this time. Please try again later.');
        
        // Mock an API error for daily routine
        $this->openAIMock->shouldReceive('chatCompletion')
            ->once()
            ->andThrow(new \Exception('API error'));
        
        $service = new PropheticGuidanceService($this->openAIMock);
        $service->getDailyRoutine();
    }
    
    /**
     * Test handling of API errors.
     *
     * @return void
     */
    public function test_handles_api_errors()
    {
        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('An unexpected error occurred. Please try again.');
        
        // Mock an API error
        $this->openAIMock->shouldReceive('chatCompletion')
            ->once()
            ->andThrow(new \Exception('API error'));
        
        $service = new PropheticGuidanceService($this->openAIMock);
        $service->getGuidance('Test question');
    }
}
