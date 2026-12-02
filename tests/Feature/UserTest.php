<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;

class UserTest extends TestCase
{
    use RefreshDatabase;
    public function test_user_create(): void
    {
        User::factory()->create([
            'name' => '山田太郎',
            'email' => 'taro@example.com'
        ]);

        $this->assertDatabaseHas('users', [
            'name' => '山田太郎',
            'email' => 'taro@example.com'
        ]);
    }

    public function test_user_mail_duplicate(): void
    {
        $this->expectException(\Illuminate\Database\QueryException::class);

        User::factory()->create([
            'name' => '山田次郎',
            'email' => 'jiro@example.com'
        ]);

        User::factory()->create([
            'name' => '佐藤次郎',
            'email' => 'jiro@example.com'
        ]);
    }
}