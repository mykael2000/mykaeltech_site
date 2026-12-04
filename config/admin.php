<?php

/** 
 * MykaelTech — Build. Learn. Belong.
 *
 * A Laravel-powered technology community platform combining professional
 * services, portfolio showcase, learning updates, community events,
 * and a CV generator — all under one roof.
 *
 * @author  MykaelTech Team
 * @version 1.0.0
 * @link    https://mykaeltech.dev
 */

return [
    'name' => 'MykaelTech',
    'tagline' => 'Build. Learn. Belong.',
    'brand' => [
        'name' => 'MykaelTech', 'slug' => 'mykaeltech',
        'color' => '#0891b2', 'gradient' => 'from-brand-500 to-violet-600',
    ],
    'contact' => [
        'email' => 'hello@mykaeltech.dev', 'phone' => '+1 (555) 000-0000',
        'address' => 'San Francisco, CA',
    ],
    'social' => [
        'twitter' => 'https://twitter.com/mykaeltech',
        'github'  => 'https://github.com/mykaeltech',
        'linkedin'=> 'https://linkedin.com/company/mykaeltech',
        'youtube' => 'https://youtube.com/@mykaeltech',
    ],
    'seo' => [
        'default_image' => 'https://mykaeltech.dev/og-image.jpg',
        'twitter_handle' => '@mykaeltech',
        'analytics_id' => env('GOOGLE_ANALYTICS_ID', ''),
    ],
    'resources' => [
        'services'     => ['label' => 'Services',          'icon' => '🧩'],
        'projects'     => ['label' => 'Portfolio',         'icon' => '💼'],
        'posts'        => ['label' => 'Learn posts',       'icon' => '📝'],
        'events'       => ['label' => 'Events',            'icon' => '📅'],
        'team'         => ['label' => 'Team members',      'icon' => '👥'],
        'testimonials' => ['label' => 'Testimonials',       'icon' => '💬'],
        'tech-facts'   => ['label' => 'Tech facts',        'icon' => '🤖'],
    ],
    'admin' => [
        'name' => 'MykaelTech Admin', 'dark_mode' => true,
        'nav' => [
            'items' => [
                'Dashboard' => ['route' => 'admin.index', 'icon' => 'heroicon-o-home', 'active' => 'admin.*'],
                'Services'  => ['route' => '/admin/services', 'icon' => 'heroicon-o-cube', 'active' => 'services*'],
                'Projects'  => ['route' => '/admin/projects', 'icon' => 'heroicon-o-folder', 'active' => 'projects*'],
                'Posts'     => ['route' => '/admin/posts', 'icon' => 'heroicon-o-pencil', 'active' => 'posts*'],
                'Events'    => ['route' => '/admin/events', 'icon' => 'heroicon-o-calendar', 'active' => 'events*'],
                'Settings'  => ['route' => 'admin.settings', 'icon' => 'heroicon-o-cog-6-tooth', 'active' => 'admin.settings*'],
            ],
        ],
    ],
    'footer' => [
        'copyright' => '© ' . now()->year . ' MykaelTech',
        'credits'   => 'Built with Laravel • Tailwind CSS',
    ],
    'dashboard' => [
        'widgets' => [
            'recent_posts' => ['title' => 'Recent Posts', 'model' => App\Models\Post::class, 'limit' => 5],
            'recent_events' => ['title' => 'Upcoming Events', 'model' => App\Models\Event::class, 'limit' => 5],
            'stats' => [
                'title' => 'Quick Stats',
                'providers' => [
                    ['label' => 'Services', 'model' => App\Models\Service::class],
                    ['label' => 'Projects', 'model' => App\Models\Project::class],
                    ['label' => 'Members',  'model' => \App\Models\CommunityMember::class],
                    ['label' => 'Posts',     'model' => App\Models\Post::class],
                ],
            ],
        ],
    ],
];