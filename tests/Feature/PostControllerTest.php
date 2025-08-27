<?php

namespace Tests\Feature;

use App\Models\Post;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use PHPUnit\Framework\Attributes\Test;

class PostControllerTest extends TestCase
{
    use RefreshDatabase;
    use WithFaker;

    #[Test]
    public function can_get_all_posts(): void
    {
        // Arrange
        $posts = Post::factory()->count(3)->create();

        // Act
        $response = $this->getJson(route('posts.index'));

        // Assert
        $response->assertStatus(200)
            ->assertJsonCount(3, 'data')
            ->assertJsonStructure([
                'data' => [
                    '*' => ['id', 'title', 'body', 'author', 'created_at', 'updated_at']
                ]
            ]);
    }

    #[Test]
    public function can_store_new_post(): void
    {
        // Arrange
        $post = Post::factory()->make();
        $postData = [
            'title' => $post->title,
            'body' => $post->body,
            'author' => $post->author,
        ];

        // Act
        $response = $this->postJson(route('posts.store'), $postData);

        // Assert
        $response->assertStatus(201)
            ->assertJsonStructure([
                'data' => ['id', 'title', 'body', 'author', 'created_at', 'updated_at']
            ]);

        $this->assertDatabaseHas('posts', $postData);
    }

    #[Test]
    public function can_show_post(): void
    {
        // Arrange
        $post = Post::factory()->create();

        // Act
        $response = $this->getJson("/api/posts/{$post->id}");

        // Assert
        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => ['id', 'title', 'body', 'author', 'created_at', 'updated_at']
            ]);
    }

    #[Test]
    public function can_update_post(): void
    {
        // Arrange
        $post = Post::factory()->create();
        $updateData = [
            'title' => $this->faker->sentence,
            'body' => $this->faker->paragraph,
            'author' => $this->faker->name,
        ];

        // Act
        $response = $this->putJson(route('posts.update', $post), $updateData);

        // Assert
        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => ['id', 'title', 'body', 'author', 'created_at', 'updated_at']
            ]);

        $this->assertDatabaseHas('posts', $updateData);
    }

    #[Test]
    public function can_delete_post(): void
    {
        // Arrange
        $post = Post::factory()->create();

        // Act
        $response = $this->deleteJson("/api/posts/{$post->id}");

        // Assert
        $response->assertStatus(204);
        $this->assertDatabaseMissing('posts', ['id' => $post->id]);
    }

    #[Test]
    public function cannot_store_post_with_duplicate_title(): void
    {
        // Arrange
        $existingPost = Post::factory()->create();
        $postData = [
            'title' => $existingPost->title, // Using same title
            'body' => $this->faker->paragraph,
            'author' => $this->faker->name,
        ];

        // Act
        $response = $this->postJson('/api/posts', $postData);

        // Assert
        $response->assertStatus(422)
            ->assertJsonValidationErrors(['title']);
    }
}
