<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Category;
use App\Models\Contact;
use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@bookhaven.test'],
            [
                'name' => 'Admin BookHaven',
                'phone' => '081234567890',
                'address' => 'Jl. Literasi No. 10, Jakarta',
                'role' => 'admin',
                'password' => Hash::make('password123'),
            ]
        );

        $user = User::updateOrCreate(
            ['email' => 'user@bookhaven.test'],
            [
                'name' => 'Raka Pembeli',
                'phone' => '081298765432',
                'address' => 'Jl. Cendekia No. 22, Bandung',
                'role' => 'user',
                'password' => Hash::make('password123'),
            ]
        );

        $categories = collect([
            ['name' => 'Teknologi', 'description' => 'Buku pengembangan software, web, dan data.'],
            ['name' => 'Bisnis', 'description' => 'Buku strategi bisnis, marketing, dan kepemimpinan.'],
            ['name' => 'Fiksi', 'description' => 'Novel populer yang ringan dan menghibur.'],
            ['name' => 'Pengembangan Diri', 'description' => 'Buku motivasi dan produktivitas untuk pembaca aktif.'],
        ])->map(function (array $category) {
            return Category::updateOrCreate(
                ['name' => $category['name']],
                [
                    'slug' => Str::slug($category['name']),
                    'description' => $category['description'],
                ]
            );
        })->keyBy('name');

        $books = [
            [
                'category' => 'Teknologi',
                'title' => 'Laravel untuk Pemula',
                'author' => 'Dimas Pratama',
                'publisher' => 'Inovasi Digital Press',
                'publish_year' => 2024,
                'price' => 125000,
                'stock' => 12,
                'cover_url' => 'https://images.unsplash.com/photo-1512820790803-83ca734da794?auto=format&fit=crop&w=900&q=80',
                'synopsis' => 'Panduan praktis membangun aplikasi web modern menggunakan Laravel dari dasar sampai deployment.',
                'is_featured' => true,
            ],
            [
                'category' => 'Teknologi',
                'title' => 'Dasar UI UX untuk Developer',
                'author' => 'Anisa Wicaksono',
                'publisher' => 'Studio Kreasi',
                'publish_year' => 2023,
                'price' => 98000,
                'stock' => 15,
                'cover_url' => 'https://images.unsplash.com/photo-1516979187457-637abb4f9353?auto=format&fit=crop&w=900&q=80',
                'synopsis' => 'Buku ini membahas cara membuat antarmuka yang nyaman dipakai sekaligus menarik dilihat.',
                'is_featured' => true,
            ],
            [
                'category' => 'Bisnis',
                'title' => 'Strategi Bisnis Digital',
                'author' => 'Salsa Ramadhani',
                'publisher' => 'Insight Publisher',
                'publish_year' => 2022,
                'price' => 110000,
                'stock' => 8,
                'cover_url' => 'https://images.unsplash.com/photo-1521587760476-6c12a4b040da?auto=format&fit=crop&w=900&q=80',
                'synopsis' => 'Mengenalkan pola pikir bisnis digital dan studi kasus perusahaan yang tumbuh pesat.',
                'is_featured' => false,
            ],
            [
                'category' => 'Fiksi',
                'title' => 'Senja di Ujung Kota',
                'author' => 'Rena Maharani',
                'publisher' => 'Langit Buku',
                'publish_year' => 2021,
                'price' => 87000,
                'stock' => 20,
                'cover_url' => 'https://images.unsplash.com/photo-1495446815901-a7297e633e8d?auto=format&fit=crop&w=900&q=80',
                'synopsis' => 'Novel tentang perjalanan pulang, persahabatan, dan keberanian memulai hidup baru.',
                'is_featured' => false,
            ],
            [
                'category' => 'Pengembangan Diri',
                'title' => 'Produktif Tanpa Drama',
                'author' => 'Reza Adiputra',
                'publisher' => 'Tumbuh Media',
                'publish_year' => 2025,
                'price' => 93000,
                'stock' => 11,
                'cover_url' => 'https://images.unsplash.com/photo-1519682337058-a94d519337bc?auto=format&fit=crop&w=900&q=80',
                'synopsis' => 'Berisi langkah-langkah sederhana untuk membangun rutinitas kerja yang konsisten.',
                'is_featured' => true,
            ],
            [
                'category' => 'Bisnis',
                'title' => 'Marketing Konten yang Menjual',
                'author' => 'Laras Putri',
                'publisher' => 'Arah Kreatif',
                'publish_year' => 2024,
                'price' => 102000,
                'stock' => 14,
                'cover_url' => 'https://images.unsplash.com/photo-1515879218367-8466d910aaa4?auto=format&fit=crop&w=900&q=80',
                'synopsis' => 'Panduan menyusun strategi konten yang lebih relevan dan konversi-oriented.',
                'is_featured' => false,
            ],
        ];

        foreach ($books as $book) {
            Book::updateOrCreate(
                ['title' => $book['title']],
                [
                    'category_id' => $categories[$book['category']]->id,
                    'slug' => Str::slug($book['title']),
                    'author' => $book['author'],
                    'publisher' => $book['publisher'],
                    'publish_year' => $book['publish_year'],
                    'price' => $book['price'],
                    'stock' => $book['stock'],
                    'cover_url' => $book['cover_url'],
                    'synopsis' => $book['synopsis'],
                    'is_featured' => $book['is_featured'],
                ]
            );
        }

        Contact::updateOrCreate(
            ['email' => 'visitor@example.com', 'subject' => 'Pertanyaan pengiriman'],
            [
                'user_id' => $user->id,
                'name' => 'Raka Pembeli',
                'message' => 'Apakah pengiriman tersedia untuk luar kota dan berapa estimasinya?',
            ]
        );

        $sampleOrder = Order::updateOrCreate(
            ['order_number' => 'ORD-SAMPLE-001'],
            [
                'user_id' => $user->id,
                'grand_total' => 223000,
                'payment_method' => 'payment_at_delivery',
                'payment_status' => 'pending',
                'order_status' => 'processing',
                'delivery_address' => $user->address,
                'recipient_name' => $user->name,
                'recipient_phone' => $user->phone,
                'notes' => 'Tolong dikemas rapi untuk hadiah.',
            ]
        );

        $bookOne = Book::where('title', 'Laravel untuk Pemula')->first();
        $bookTwo = Book::where('title', 'Dasar UI UX untuk Developer')->first();

        if ($bookOne && $bookTwo) {
            $sampleOrder->items()->delete();
            $sampleOrder->items()->createMany([
                [
                    'book_id' => $bookOne->id,
                    'book_title' => $bookOne->title,
                    'price' => $bookOne->price,
                    'quantity' => 1,
                    'subtotal' => $bookOne->price,
                ],
                [
                    'book_id' => $bookTwo->id,
                    'book_title' => $bookTwo->title,
                    'price' => $bookTwo->price,
                    'quantity' => 1,
                    'subtotal' => $bookTwo->price,
                ],
            ]);
        }
    }
}
