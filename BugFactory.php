<?php

namespace Database\Factories;

use App\Models\Bug;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Bug>
 */
class BugFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $projects = ['E-Commerce Portal', 'Student Management System', 'Hospital ERP', 'Mobile Banking App', 'Flight Reservation'];
        $categories = ['UI/UX', 'Backend', 'Database', 'Security', 'Performance', 'Payment Gateway'];
        $priorities = ['Low', 'Medium', 'High', 'Critical'];
        $statuses = ['Open', 'In Progress', 'Resolved', 'Closed'];
        $developers = ['Rahul Sharma', 'Priya Patel', 'Amit Verma', 'Sneha Desai', 'Vikram Singh'];
        $reporters = ['Neha Gupta', 'Karan Malhotra', 'Sneha Desai', 'Ankit Shah', 'Rohan Mehta'];

        $reportedDate = fake()->dateTimeBetween('-1 month', 'now');
        $expectedDate = fake()->boolean(70) ? (clone $reportedDate)->modify('+'.fake()->numberBetween(3, 14).' days') : null;

        return [
            'title' => fake()->sentence(6),
            'description' => fake()->paragraph(3),
            'project_name' => fake()->randomElement($projects),
            'reported_by' => fake()->randomElement($reporters),
            'assigned_to' => fake()->boolean(80) ? fake()->randomElement($developers) : null,
            'category' => fake()->randomElement($categories),
            'priority' => fake()->randomElement($priorities),
            'status' => fake()->randomElement($statuses),
            'screenshot' => null,
            'reported_date' => $reportedDate->format('Y-m-d'),
            'expected_resolution_date' => $expectedDate ? $expectedDate->format('Y-m-d') : null,
        ];
    }
}
