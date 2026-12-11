<?php

use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

it('updates a student through the API', function (): void {

    // Create users table
    Schema::create('users', function (Blueprint $table): void {
        $table->id();
        $table->string('name');
        $table->string('email')->unique();
        $table->timestamp('email_verified_at')->nullable();
        $table->string('password');
        $table->rememberToken();
        $table->timestamps();
    });

    // Create students table
    Schema::create('students', function (Blueprint $table): void {
        $table->id();
        $table->string('name');
        $table->string('email')->unique();
        $table->string('phone');
        $table->text('address')->nullable();
        $table->date('date_of_birth')->nullable();
        $table->timestamps();
    });

    try {
        // Create and authenticate a user
        $user = User::factory()->create();
        $this->actingAs($user);

        // Create a student
        $student = Student::create([
            'name' => 'Original Student',
            'email' => 'student@example.com',
            'phone' => '9800000000',
            'address' => 'Original address',
            'date_of_birth' => '2000-01-01',
        ]);

        // Send API update request
        $response = $this->putJson("/api/students/{$student->id}", [
            'name' => 'Updated Student',
            'email' => 'student@example.com',
            'phone' => '9811111111',
            'address' => 'Updated address',
            'date_of_birth' => '2001-02-03',
        ]);

        $response->assertOk()
            ->assertJsonPath('data.name', 'Updated Student');

        // Verify database update
        $this->assertDatabaseHas('students', [
            'id' => $student->id,
            'name' => 'Updated Student',
            'email' => 'student@example.com',
            'phone' => '9811111111',
        ]);

    } finally {
        Schema::dropIfExists('students');
        Schema::dropIfExists('users');
    }
});
