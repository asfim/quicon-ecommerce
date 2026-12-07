<?php

namespace Database\Seeders;

use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class TestimonialSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $notes = [
            'Nusrat Jahan' => 'The slingback heels look straight out of a luxury boutique and the cushioned insole kept my feet completely pain-free through an entire wedding reception!',
            'Tasnim Rahman' => 'Ordered two pairs of everyday flats in size 38. True-to-size fit, super soft lining with zero shoe bite, and delivery inside Dhaka was so quick.',
            'Farzana Karim' => 'Elegant finish, rich maroon and coffee shades, and thoughtful packaging. QuiconBD has easily become my favorite women\'s shoe store in Bangladesh.',
        ];

        foreach ($notes as $name => $description) {
            Testimonial::firstOrCreate(['name' => $name], ['rating' => 5, 'description' => $description, 'is_active' => true]);
        }
    }
}
