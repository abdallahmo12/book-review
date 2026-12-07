<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Review;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReviewFactoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_review_factory_can_assign_a_book(): void
    {
        $book = Book::factory()->create();

        $review = Review::factory()->for($book)->create();

        $this->assertTrue($review->book->is($book));
        $this->assertLessThanOrEqual(255, mb_strlen($review->review));
        $this->assertTrue($review->updated_at->greaterThanOrEqualTo($review->created_at));
    }
}
