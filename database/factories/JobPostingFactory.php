<?php

namespace Database\Factories;

use App\Models\CompanyProfile;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\JobPosting>
 */
class JobPostingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'company_profile_id' => CompanyProfile::factory(),
            'title' => $this->faker->jobTitle(),
            'salary_range' => $this->faker->randomElement([
                'Rp. 5.000.000 - Rp. 8.000.000',
                'Rp. 8.000.000 - Rp. 10.000.000',
                'Rp. 10.000.000 - Rp. 15.000.000',
                'Negotiable',
                'Competitive Salary'
            ]),
            'requirements' => $this->faker->paragraphs(3, true),
            'contact_whatsapp' => $this->faker->phoneNumber(),
            'contact_email' => $this->faker->unique->safeEmail(),
            'application_link' => $this->faker->boolean(70) ? $this->faker->url() : null,
            'status' => $this->faker->randomElement(['open', 'closed', 'open']),
            'location' => $this->faker->city(),
            'description' => $this->faker->paragraphs(2, true),
            'job_type' => $this->faker->randomElement([
                'full_time',
                'part_time',
                'contract',
                'freelance',
                'internship'
            ]),
            'category_id' => $this->faker->randomElement(['frontend', 'backend', 'fullstack', 'mobile', 'devops'])
        ];
    }

    public function closed()
    {
        return $this->state(function (array $attributes) {
            return [
                'status' => 'closed',
            ];
        });
    }

    public function noApplicationLink()
    {
        return $this->state(function (array $attributes) {
            return [
                'application_link' => null,
            ];
        });
    }
}
