<?php

namespace Database\Seeders;

use App\Enums\Availability;
use App\Enums\BidStatus;
use App\Enums\BudgetType;
use App\Enums\ProjectStatus;
use App\Enums\UserRole;
use App\Models\Bid;
use App\Models\City;
use App\Models\Country;
use App\Models\FreelancerProfile;
use App\Models\Project;
use App\Models\Review;
use App\Models\Skill;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seeds the database with realistic, consistent data covering all entities:
     * countries, cities, users (clients + freelancers + admin), profiles, skills,
     * tags, projects, bids, attachments, and reviews.
     */
    public function run(): void
    {
        // --- Countries & Cities ---
        $jordan = Country::create(['name' => 'Jordan', 'code' => 'JO']);
        $egypt = Country::create(['name' => 'Egypt', 'code' => 'EG']);
        $uae = Country::create(['name' => 'UAE', 'code' => 'AE']);

        $amman = City::create(['country_id' => $jordan->id, 'name' => 'Amman']);
        $irbid = City::create(['country_id' => $jordan->id, 'name' => 'Irbid']);
        $cairo = City::create(['country_id' => $egypt->id, 'name' => 'Cairo']);
        $dubai = City::create(['country_id' => $uae->id, 'name' => 'Dubai']);

        // --- Skills ---
        $php = Skill::create(['name' => 'PHP']);
        $laravel = Skill::create(['name' => 'Laravel']);
        $js = Skill::create(['name' => 'JavaScript']);
        $react = Skill::create(['name' => 'React']);
        $figma = Skill::create(['name' => 'Figma']);
        $python = Skill::create(['name' => 'Python']);

        // --- Tags ---
        $webDev = Tag::create(['name' => 'Web Development']);
        $mobileDev = Tag::create(['name' => 'Mobile Development']);
        $design = Tag::create(['name' => 'UI/UX Design']);
        $api = Tag::create(['name' => 'API Integration']);
        $ecommerce = Tag::create(['name' => 'E-Commerce']);

        // --- Admin (Founder) ---
        $admin = User::factory()->admin()->create([
            'city_id' => $amman->id,
            'first_name' => 'Admin',
            'last_name' => 'Founder',
            'email' => 'admin@hirehub.com',
        ]);

        // --- Clients ---
        $client1 = User::factory()->create([
            'city_id' => $amman->id,
            'first_name' => 'Ahmad',
            'last_name' => 'Khaled',
            'email' => 'ahmad@client.com',
        ]);
        $client2 = User::factory()->create([
            'city_id' => $cairo->id,
            'first_name' => 'Sara',
            'last_name' => 'Nasser',
            'email' => 'sara@client.com',
        ]);

        // --- Freelancers (verified) ---
        $freelancer1 = User::factory()->freelancer()->create([
            'city_id' => $dubai->id,
            'first_name' => 'Omar',
            'last_name' => 'Saeed',
            'email' => 'omar@freelancer.com',
        ]);
        $freelancer2 = User::factory()->freelancer()->create([
            'city_id' => $irbid->id,
            'first_name' => 'Lina',
            'last_name' => 'Yousef',
            'email' => 'lina@freelancer.com',
        ]);
        $freelancer3 = User::factory()->freelancer()->create([
            'city_id' => $cairo->id,
            'first_name' => 'Khaled',
            'last_name' => 'Ali',
            'email' => 'khaled@freelancer.com',
        ]);

        // Unverified freelancer — to test verified middleware
        $unverifiedFreelancer = User::factory()->freelancer()->unverified()->create([
            'city_id' => $amman->id,
            'first_name' => 'Noor',
            'last_name' => 'Hamdan',
            'email' => 'noor@freelancer.com',
        ]);

        // --- Freelancer Profiles ---
        FreelancerProfile::create([
            'user_id' => $freelancer1->id,
            'bio' => 'Full-stack developer with 5+ years of experience in Laravel and Vue.js.',
            'hourly_rate' => 5000, // $50.00 stored as cents
            'phone' => '+971501234567',
            'availability' => Availability::Available->value,
            'portfolio_links' => ['https://github.com/omar', 'https://omar.dev'],
        ]);
        FreelancerProfile::create([
            'user_id' => $freelancer2->id,
            'bio' => 'UI/UX designer specializing in mobile-first design and Figma prototyping.',
            'hourly_rate' => 3500, // $35.00
            'phone' => '+962791234567',
            'availability' => Availability::Available->value,
            'portfolio_links' => ['https://dribbble.com/lina'],
        ]);
        FreelancerProfile::create([
            'user_id' => $freelancer3->id,
            'bio' => 'Backend engineer focused on API architecture and Python automation.',
            'hourly_rate' => 4000, // $40.00
            'phone' => '+201012345678',
            'availability' => Availability::Busy->value,
            'portfolio_links' => [],
        ]);

        // --- Skills (pivot with years_of_experience) ---
        $freelancer1->skills()->sync([
            $php->id => ['years_of_experience' => 5],
            $laravel->id => ['years_of_experience' => 4],
            $js->id => ['years_of_experience' => 3],
        ]);
        $freelancer2->skills()->sync([
            $figma->id => ['years_of_experience' => 4],
            $react->id => ['years_of_experience' => 2],
        ]);
        $freelancer3->skills()->sync([
            $python->id => ['years_of_experience' => 6],
            $php->id => ['years_of_experience' => 3],
            $laravel->id => ['years_of_experience' => 2],
        ]);

        // --- Projects ---
        $project1 = Project::create([
            'client_id' => $client1->id,
            'title' => 'Build a REST API for an E-Commerce Platform',
            'description' => 'We need a fully functional REST API built with Laravel for our e-commerce platform. Must include authentication, product management, orders, and payment integration.',
            'budget_type' => BudgetType::Fixed->value,
            'budget_amount' => 150000, // $1500.00
            'deadline' => now()->addDays(30),
            'status' => ProjectStatus::Open->value,
        ]);
        $project2 = Project::create([
            'client_id' => $client1->id,
            'title' => 'Mobile App UI/UX Design for Delivery Service',
            'description' => 'Design the complete UI/UX for a food delivery mobile app. Must include user flows, wireframes, and high-fidelity mockups in Figma.',
            'budget_type' => BudgetType::Fixed->value,
            'budget_amount' => 80000, // $800.00
            'deadline' => now()->addDays(14),
            'status' => ProjectStatus::Open->value,
        ]);
        $project3 = Project::create([
            'client_id' => $client2->id,
            'title' => 'Ongoing Laravel Maintenance and Feature Development',
            'description' => 'Looking for a senior Laravel developer for ongoing maintenance, bug fixes, and new feature development on our SaaS platform.',
            'budget_type' => BudgetType::Hourly->value,
            'budget_amount' => 6000, // $60.00/hr
            'deadline' => now()->addDays(60),
            'status' => ProjectStatus::Open->value,
        ]);
        // Closed project — for testing scope filters
        $project4 = Project::create([
            'client_id' => $client2->id,
            'title' => 'Website Redesign Completed Project',
            'description' => 'This project has been completed. Full website redesign with responsive design and modern UI patterns.',
            'budget_type' => BudgetType::Fixed->value,
            'budget_amount' => 200000, // $2000.00
            'deadline' => now()->subDays(10),
            'status' => ProjectStatus::Closed->value,
        ]);

        // --- Project Tags ---
        $project1->tags()->sync([$webDev->id, $api->id, $ecommerce->id]);
        $project2->tags()->sync([$design->id, $mobileDev->id]);
        $project3->tags()->sync([$webDev->id, $api->id]);

        // --- Project Attachments ---
        $project1->attachments()->create([
            'file_path' => 'projects/attachments/requirements.pdf',
            'file_name' => 'requirements.pdf',
        ]);

        // --- Bids ---
        $bid1 = Bid::create([
            'project_id' => $project1->id,
            'freelancer_id' => $freelancer1->id,
            'amount' => 140000, // $1400.00 stored as cents
            'cover_letter' => 'I have extensive experience building REST APIs with Laravel. I have worked on similar e-commerce projects and can deliver a clean, well-documented API within the deadline.',
            'delivery_days' => 25,
            'status' => BidStatus::Pending->value,
        ]);
        $bid2 = Bid::create([
            'project_id' => $project1->id,
            'freelancer_id' => $freelancer3->id,
            'amount' => 130000, // $1300.00
            'cover_letter' => 'I specialize in API architecture and have delivered multiple e-commerce backends. I can integrate payment gateways and build scalable authentication systems efficiently.',
            'delivery_days' => 28,
            'status' => BidStatus::Pending->value,
        ]);
        $bid3 = Bid::create([
            'project_id' => $project2->id,
            'freelancer_id' => $freelancer2->id,
            'amount' => 75000, // $750.00
            'cover_letter' => 'As a UI/UX specialist, I have designed multiple delivery and logistics apps. I use Figma for all my work and can deliver high-fidelity prototypes with user testing feedback.',
            'delivery_days' => 12,
            'status' => BidStatus::Accepted->value,
        ]);
        // Update project2 status to in_progress since bid3 was accepted
        $project2->update(['status' => ProjectStatus::InProgress->value]);

        $bid4 = Bid::create([
            'project_id' => $project3->id,
            'freelancer_id' => $freelancer1->id,
            'amount' => 5500, // $55.00/hr
            'cover_letter' => 'I am available for ongoing Laravel development work. I have maintained several SaaS platforms and am experienced with CI/CD, testing, and performance optimization.',
            'delivery_days' => 60,
            'status' => BidStatus::Pending->value,
        ]);

        // --- Bid Attachments ---
        $bid1->attachments()->create([
            'file_path' => 'bids/attachments/portfolio-sample.pdf',
            'file_name' => 'portfolio-sample.pdf',
        ]);

        // --- Reviews (polymorphic) ---
        // Project review — client reviews the completed project
        Review::create([
            'reviewer_id' => $client1->id,
            'reviewable_id' => $project4->id,
            'reviewable_type' => Project::class,
            'rating' => 4.5,
            'comment' => 'Great work on the redesign. Clean code and delivered on time.',
        ]);

        // Freelancer review — client reviews the freelancer after project completion
        Review::create([
            'reviewer_id' => $client1->id,
            'reviewable_id' => FreelancerProfile::where('user_id', $freelancer2->id)->first()->id,
            'reviewable_type' => FreelancerProfile::class,
            'rating' => 4.8,
            'comment' => 'Excellent designer with great communication. Highly recommend.',
        ]);
        Review::create([
            'reviewer_id' => $client2->id,
            'reviewable_id' => FreelancerProfile::where('user_id', $freelancer1->id)->first()->id,
            'reviewable_type' => FreelancerProfile::class,
            'rating' => 4.2,
            'comment' => 'Good developer, delivered quality code but slightly behind schedule.',
        ]);
    }
}
