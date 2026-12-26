<?php

namespace Database\Seeders;

use App\Models\CatalogCategory;
use Illuminate\Database\Seeder;

class CatalogCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'SaaS',
                'slug' => 'saas',
                'description' => 'Product and dashboard sites for software teams.',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'Restaurant',
                'slug' => 'restaurant',
                'description' => 'Menus, reservations, and ordering flows for food businesses.',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'Event',
                'slug' => 'event',
                'description' => 'Conference, festival, and ticketed event sites.',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'name' => 'Membership',
                'slug' => 'membership',
                'description' => 'Newsletters, communities, and creator support pages.',
                'sort_order' => 4,
                'is_active' => true,
            ],
            [
                'name' => 'Portfolio',
                'slug' => 'portfolio',
                'description' => 'Studio, agency, and personal portfolio sites.',
                'sort_order' => 5,
                'is_active' => true,
            ],
            [
                'name' => 'E-Commerce',
                'slug' => 'ecommerce',
                'description' => 'Product catalogues and storefronts for online sellers.',
                'sort_order' => 6,
                'is_active' => true,
            ],
            [
                'name' => 'Wedding',
                'slug' => 'wedding',
                'description' => 'Digital invitations with stories, galleries, and RSVP.',
                'sort_order' => 7,
                'is_active' => true,
            ],
            [
                'name' => 'Architecture',
                'slug' => 'architecture',
                'description' => 'Firm profiles, property listings, and interior studios.',
                'sort_order' => 8,
                'is_active' => true,
            ],
        ];

        foreach ($categories as $category) {
            CatalogCategory::query()->updateOrCreate(
                ['slug' => $category['slug']],
                $category
            );
        }

        CatalogCategory::query()
            ->whereIn('slug', ['company-website', 'online-store', 'landing-page', 'member-portal'])
            ->delete();
    }
}
