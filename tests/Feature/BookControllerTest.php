<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookControllerTest extends TestCase
{
    use RefreshDatabase;

    protected $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
    }

    public function test_can_view_all_books(): void
    {
        $books = Book::factory()->count(5)->create();

        $response = $this->get(route('books.index'));

        $response->assertStatus(200);
        $response->assertViewIs('books.index');
        $response->assertViewHas('books');

        foreach ($books as $book) {
            $response->assertSeeText($book->title);
            $response->assertSeeText($book->author);
        }
    }

    public function test_can_view_book_detail(): void
    {
        $book = Book::factory()->create([
            'title' => 'Test Book',
            'author' => 'Test Author',
            'description' => 'Test Description'
        ]);

        $response = $this->get(route('books.show', $book));

        $response->assertStatus(200);
        $response->assertViewIs('books.show');
        $response->assertViewHas('book', $book);
        $response->assertSeeText('Test Book');
        $response->assertSeeText('Test Author');
        $response->assertSeeText('Test Description');
    }

    public function test_unauthenticated_user_cannot_view_create_form(): void
    {
        $response = $this->get(route('books.create'));

        $response->assertRedirect(route('login'));
    }

    public function test_authenticated_user_can_view_create_form(): void
    {
        $response = $this->actingAs($this->user)
            ->get(route('books.create'));

        $response->assertStatus(200);
        $response->assertViewIs('books.create');
    }

    public function test_unauthenticated_user_cannot_create_book(): void
    {
        $response = $this->post(route('books.store'), [
            'title' => 'New Book',
            'author' => 'New Author',
            'quantity' => 5
        ]);

        $response->assertRedirect(route('login'));
        $this->assertDatabaseMissing('books', ['title' => 'New Book']);
    }

    public function test_authenticated_user_can_create_book(): void
    {
        $bookData = [
            'title' => 'Laravel for Beginners',
            'author' => 'Taylor Otwell',
            'description' => 'Learn Laravel from scratch',
            'published_year' => 2023,
            'isbn' => '978-1-234567-89-0',
            'quantity' => 10
        ];

        $response = $this->actingAs($this->user)
            ->post(route('books.store'), $bookData);

        $response->assertRedirect(route('books.index'));
        $this->assertDatabaseHas('books', [
            'title' => 'Laravel for Beginners',
            'author' => 'Taylor Otwell'
        ]);
    }

    public function test_create_book_requires_title_and_author(): void
    {
        $response = $this->actingAs($this->user)
            ->post(route('books.store'), [
                'quantity' => 5
            ]);

        $response->assertSessionHasErrors(['title', 'author']);
    }

    public function test_create_book_isbn_must_be_unique(): void
    {
        $existingBook = Book::factory()->create(['isbn' => '978-1-111111-11-1']);

        $response = $this->actingAs($this->user)
            ->post(route('books.store'), [
                'title' => 'New Book',
                'author' => 'New Author',
                'isbn' => '978-1-111111-11-1',
                'quantity' => 5
            ]);

        $response->assertSessionHasErrors('isbn');
    }

    public function test_unauthenticated_user_cannot_view_edit_form(): void
    {
        $book = Book::factory()->create();

        $response = $this->get(route('books.edit', $book));

        $response->assertRedirect(route('login'));
    }

    public function test_authenticated_user_can_view_edit_form(): void
    {
        $book = Book::factory()->create();

        $response = $this->actingAs($this->user)
            ->get(route('books.edit', $book));

        $response->assertStatus(200);
        $response->assertViewIs('books.edit');
        $response->assertViewHas('book', $book);
    }

    public function test_unauthenticated_user_cannot_update_book(): void
    {
        $book = Book::factory()->create([
            'title' => 'Old Title',
            'quantity' => 5
        ]);

        $response = $this->put(route('books.update', $book), [
            'title' => 'New Title',
            'author' => 'Updated Author',
            'quantity' => 10
        ]);

        $response->assertRedirect(route('login'));
        $this->assertDatabaseHas('books', [
            'id' => $book->id,
            'title' => 'Old Title'
        ]);
    }

    public function test_authenticated_user_can_update_book(): void
    {
        $book = Book::factory()->create([
            'title' => 'Old Title',
            'quantity' => 5
        ]);

        $updatedData = [
            'title' => 'Updated Title',
            'author' => $book->author,
            'quantity' => 20
        ];

        $response = $this->actingAs($this->user)
            ->put(route('books.update', $book), $updatedData);

        $response->assertRedirect(route('books.show', $book));
        $this->assertDatabaseHas('books', [
            'id' => $book->id,
            'title' => 'Updated Title',
            'quantity' => 20
        ]);
    }

    public function test_unauthenticated_user_cannot_delete_book(): void
    {
        $book = Book::factory()->create();

        $response = $this->delete(route('books.destroy', $book));

        $response->assertRedirect(route('login'));
        $this->assertDatabaseHas('books', ['id' => $book->id]);
    }

    public function test_authenticated_user_can_delete_book(): void
    {
        $book = Book::factory()->create();

        $response = $this->actingAs($this->user)
            ->delete(route('books.destroy', $book));

        $response->assertRedirect(route('books.index'));
        $this->assertDatabaseMissing('books', ['id' => $book->id]);
    }

    public function test_books_index_uses_pagination(): void
    {
        Book::factory()->count(15)->create();

        $response = $this->get(route('books.index'));

        $response->assertStatus(200);
        $response->assertViewHas('books');
        $this->assertEquals(10, $response['books']->count());
    }
}
