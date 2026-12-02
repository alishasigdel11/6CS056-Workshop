<?php

use App\Models\Student;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

it('updates a student through the API', function (): void {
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
        $student = Student::create([
            'name' => 'Original Student',
            'email' => 'student@example.com',
            'phone' => '9800000000',
            'address' => 'Original address',
            'date_of_birth' => '2000-01-01',
        ]);

        $response = $this->putJson("/api/students/{$student->id}", [
            'name' => 'Updated Student',
            'email' => 'student@example.com',
            'phone' => '9811111111',
            'address' => 'Updated address',
            'date_of_birth' => '2001-02-03',
        ]);

        $response->assertOk()
            ->assertJsonPath('data.name', 'Updated Student');

        $this->assertDatabaseHas('students', [
            'id' => $student->id,
            'name' => 'Updated Student',
            'email' => 'student@example.com',
            'phone' => '9811111111',
        ]);
    } finally {
        Schema::dropIfExists('students');
    }
});
