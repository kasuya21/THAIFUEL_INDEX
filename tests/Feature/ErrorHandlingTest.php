<?php

namespace Tests\Feature;

use App\Models\ErrorLog;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ErrorHandlingTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that errors are logged to database
     */
    public function test_errors_are_logged_to_database(): void
    {
        // Make a request that will cause an error (invalid route)
        $response = $this->getJson('/api/invalid-endpoint');
        
        // Assert error was logged
        $this->assertDatabaseHas('error_logs', [
            'error_type' => 'NotFoundHttpException',
        ]);
    }

    /**
     * Test that error logs include stack trace
     */
    public function test_error_logs_include_stack_trace(): void
    {
        // Make a request that will cause an error
        $response = $this->getJson('/api/invalid-endpoint');
        
        // Assert error log has stack trace
        $errorLog = ErrorLog::first();
        $this->assertNotNull($errorLog->stack_trace);
        // Stack trace should contain file paths or function names
        $this->assertTrue(strlen($errorLog->stack_trace) > 0);
    }

    /**
     * Test that error logs include timestamp
     */
    public function test_error_logs_include_timestamp(): void
    {
        // Make a request that will cause an error
        $response = $this->getJson('/api/invalid-endpoint');
        
        // Assert error log has created_at timestamp
        $errorLog = ErrorLog::first();
        $this->assertNotNull($errorLog->created_at);
    }

    /**
     * Test that error logs include context
     */
    public function test_error_logs_include_context(): void
    {
        // Make a request that will cause an error
        $response = $this->getJson('/api/invalid-endpoint');
        
        // Assert error log has context
        $errorLog = ErrorLog::first();
        $this->assertNotNull($errorLog->context);
        $this->assertArrayHasKey('url', $errorLog->context);
        $this->assertArrayHasKey('method', $errorLog->context);
        $this->assertArrayHasKey('ip_address', $errorLog->context);
    }

    /**
     * Test that API returns user-friendly error message
     */
    public function test_api_returns_user_friendly_error_message(): void
    {
        // Make a request that will cause an error
        $response = $this->getJson('/api/invalid-endpoint');
        
        // Assert response is JSON with user-friendly message
        $response->assertStatus(404);
        $response->assertJsonStructure(['message']);
    }

    /**
     * Test that error logs include severity level
     */
    public function test_error_logs_include_severity_level(): void
    {
        // Make a request that will cause an error
        $response = $this->getJson('/api/invalid-endpoint');
        
        // Assert error log has severity
        $errorLog = ErrorLog::first();
        $this->assertNotNull($errorLog->severity);
        $this->assertTrue(in_array($errorLog->severity, ['info', 'warning', 'error', 'critical']));
    }

    /**
     * Test that 404 errors have correct status code
     */
    public function test_404_errors_return_correct_status_code(): void
    {
        $response = $this->getJson('/api/invalid-endpoint');
        
        $response->assertStatus(404);
    }
}


