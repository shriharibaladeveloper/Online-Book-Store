<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    public function run()
    {
        $byName = Category::pluck('id', 'name');

        $books = [
            [
                'title'       => 'The Pragmatic Programmer',
                'author'      => 'Andrew Hunt, David Thomas',
                'category'    => 'Science & Technology',
                'isbn'        => '9780201616224',
                'price'       => 39.99,
                'stock'       => 12,
                'description' => 'A classic guide to becoming a better, more effective programmer.',
                'cover_image' => 'https://covers.openlibrary.org/b/isbn/9780201616224-L.jpg',
            ],
            [
                'title'       => 'Clean Code',
                'author'      => 'Robert C. Martin',
                'category'    => 'Science & Technology',
                'isbn'        => '9780132350884',
                'price'       => 42.50,
                'stock'       => 8,
                'description' => 'A handbook of agile software craftsmanship with practical principles.',
                'cover_image' => 'https://covers.openlibrary.org/b/isbn/9780132350884-L.jpg',
            ],
            [
                'title'       => 'Atomic Habits',
                'author'      => 'James Clear',
                'category'    => 'Non-Fiction',
                'isbn'        => '9780735211292',
                'price'       => 24.00,
                'stock'       => 25,
                'description' => 'An easy and proven way to build good habits and break bad ones.',
                'cover_image' => 'https://covers.openlibrary.org/b/isbn/9780735211292-L.jpg',
            ],
            [
                'title'       => 'The Lean Startup',
                'author'      => 'Eric Ries',
                'category'    => 'Business',
                'isbn'        => '9780307887894',
                'price'       => 27.95,
                'stock'       => 0,
                'description' => 'How constant innovation creates radically successful businesses.',
                'cover_image' => 'https://covers.openlibrary.org/b/isbn/9780307887894-L.jpg',
            ],
            [
                'title'       => 'Sapiens: A Brief History of Humankind',
                'author'      => 'Yuval Noah Harari',
                'category'    => 'Non-Fiction',
                'isbn'        => '9780062316097',
                'price'       => 32.00,
                'stock'       => 15,
                'description' => 'A sweeping narrative of the history of our species.',
                'cover_image' => 'https://covers.openlibrary.org/b/isbn/9780062316097-L.jpg',
            ],
            [
                'title'       => 'The Great Gatsby',
                'author'      => 'F. Scott Fitzgerald',
                'category'    => 'Fiction',
                'isbn'        => '9780743273565',
                'price'       => 14.99,
                'stock'       => 30,
                'description' => 'A portrait of the Jazz Age in all of its decadence and excess.',
                'cover_image' => 'https://covers.openlibrary.org/b/isbn/9780743273565-L.jpg',
            ],
            [
                'title'       => 'Steve Jobs',
                'author'      => 'Walter Isaacson',
                'category'    => 'Biography',
                'isbn'        => '9781451648539',
                'price'       => 29.99,
                'stock'       => 6,
                'description' => 'The exclusive biography of Apple co-founder Steve Jobs.',
                'cover_image' => 'https://covers.openlibrary.org/b/isbn/9781451648539-L.jpg',
            ],
            [
                'title'       => 'The Very Hungry Caterpillar',
                'author'      => 'Eric Carle',
                'category'    => 'Children',
                'isbn'        => '9780399226908',
                'price'       => 12.50,
                'stock'       => 40,
                'description' => 'A beloved picture book about a caterpillar’s transformation.',
                'cover_image' => 'https://covers.openlibrary.org/b/isbn/9780399226908-L.jpg',
            ],
        ];

        foreach ($books as $data) {
            $category = $data['category'];
            unset($data['category']);

            $data['category_id'] = $byName[$category] ?? null;
            $data['is_available'] = $data['stock'] > 0;

            Book::updateOrCreate(['isbn' => $data['isbn']], $data);
        }
    }
}
