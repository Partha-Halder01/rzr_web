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
        // Delete all existing testimonials
        Testimonial::truncate();

        // Add realistic testimonials
        $testimonials = [
            [
                'name' => 'Rajesh Kumar',
                'role' => 'Fleet Manager, Mumbai Transport Services',
                'rating' => 5,
                'text' => 'We have been using RZR Premium Lubricants for our entire fleet of 50+ vehicles for the past 2 years. The engine performance has improved significantly, and our maintenance costs have reduced by 30%. Highly recommend their 20W-40 engine oil!',
                'avatar' => null,
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'name' => 'Priya Sharma',
                'role' => 'Owner, Delhi Auto Workshop',
                'rating' => 5,
                'text' => 'As a workshop owner, I recommend RZR lubricants to all my customers. The quality is exceptional, and the prices are very competitive. Their motorcycle oil keeps engines running smoothly even in extreme conditions.',
                'avatar' => null,
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'name' => 'Amit Patel',
                'role' => 'Bike Enthusiast, Royal Enfield Owner',
                'rating' => 5,
                'text' => 'I take my riding seriously, and RZR Premium Lubricants is my go-to choice. My Royal Enfield runs smoother, cooler, and the engine sound is much quieter. Best synthetic oil I have ever used!',
                'avatar' => null,
                'is_active' => true,
                'sort_order' => 3,
            ],
            [
                'name' => 'Suresh Reddy',
                'role' => 'E-Rickshaw Driver, Hyderabad',
                'rating' => 5,
                'text' => 'Using RZR products for my e-rickshaw battery maintenance. Their specialized EV solutions have extended my battery life by months. Great value for money!',
                'avatar' => null,
                'is_active' => true,
                'sort_order' => 4,
            ],
            [
                'name' => 'Vikram Singh',
                'role' => 'Mechanic, Chandigarh Auto Care',
                'rating' => 5,
                'text' => 'In my 15 years of experience, RZR is one of the best lubricant brands available in India. Their customer service is excellent, and the product quality is consistently top-notch.',
                'avatar' => null,
                'is_active' => true,
                'sort_order' => 5,
            ],
            [
                'name' => 'Anjali Mehta',
                'role' => 'Logistics Coordinator, Pune Logistics Ltd',
                'rating' => 4,
                'text' => 'We switched to RZR lubricants 6 months ago for our delivery bikes. The fuel efficiency has improved, and our riders report smoother rides. Very satisfied with the results.',
                'avatar' => null,
                'is_active' => true,
                'sort_order' => 6,
            ],
        ];

        foreach ($testimonials as $testimonial) {
            Testimonial::create($testimonial);
        }
    }
}
