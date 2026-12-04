<?php
/**
 * Default content for admin-managed collections.
 * Each function returns the built-in fallback used when no JSON override exists.
 */

function default_homepage(): array {
    return [
        'hero_badge' => 'A community of builders, not just an agency',
        'hero_title' => 'Build. Learn.',
        'hero_title_highlight' => 'Belong.',
        'typewriter_words' => ['software products', 'fintech platforms', 'cloud solutions', 'learning experiences', 'professional CVs'],
        'hero_subtitle' => 'MykaelTech bridges technology and accounting — explore our services, showcase your portfolio, track your learning, and generate a professional CV, all in one place.',
        'cta_primary_text' => 'Join the Community',
        'cta_primary_link' => 'register.php',
        'cta_secondary_text' => 'View Portfolio',
        'cta_secondary_link' => 'portfolio.php',
        'services_kicker' => 'What we do',
        'services_heading' => 'Our Services',
        'services_sub' => 'Comprehensive technology and accounting solutions tailored to your business needs — click any card for a quick look.',
        'projects_kicker' => 'Selected work',
        'projects_heading' => 'Featured Projects',
        'projects_sub' => "A glimpse of the products we've shipped for our clients and community — click a card to peek inside.",
        'why_kicker' => 'Why MykaelTech',
        'why_heading' => 'Why Choose MykaelTech?',
        'why_sub' => 'We deliver excellence through innovation, expertise, and dedication — bridging technology and accounting for maximum impact.',
        'faq_kicker' => 'Good to know',
        'faq_heading' => 'Frequently Asked Questions',
        'faq_sub' => 'Quick answers to common questions about working with MykaelTech.',
        'cta_band_heading' => 'Ready to Transform Your Business?',
        'cta_band_sub' => "Let's discuss how we can help you achieve your technology and business goals.",
    ];
}

function default_banners(): array {
    return [];
}

function default_faqs(): array {
    return [
        ['question' => 'How long does a typical project take?', 'answer' => 'Project timelines vary based on scope and complexity. A simple website might take 2-4 weeks, while complex enterprise solutions can take 3-6 months.', 'page' => 'services'],
        ['question' => 'Do you offer ongoing support and maintenance?', 'answer' => 'Yes! We offer comprehensive maintenance and support packages including monitoring, updates, bug fixes, and technical support.', 'page' => 'services'],
        ['question' => 'What is your pricing structure?', 'answer' => 'We offer flexible pricing: fixed-price projects, hourly rates, or monthly retainers. We provide detailed quotes after understanding your requirements.', 'page' => 'services'],
        ['question' => 'Can you work with our existing team?', 'answer' => 'Absolutely! We excel at collaboration and can seamlessly integrate with your existing team.', 'page' => 'services'],
        ['question' => 'Do you provide training for our staff?', 'answer' => 'Yes, we offer comprehensive training programs tailored to your team\'s needs.', 'page' => 'services'],
        ['question' => 'What is the best way to reach you?', 'answer' => 'You can reach us through the contact form, email us directly at ' . (defined('SITE_EMAIL') ? SITE_EMAIL : 'info@mykaeltech.com') . ', or call us. We typically respond within 24 hours on business days.', 'page' => 'contact'],
        ['question' => 'Do you offer free consultations?', 'answer' => 'Yes! We offer a free initial consultation to discuss your project requirements.', 'page' => 'contact'],
        ['question' => 'Do you work with international clients?', 'answer' => 'Yes, we work with clients globally and can accommodate virtual meetings across time zones.', 'page' => 'contact'],
        ['question' => 'How do I generate a CV?', 'answer' => 'Create a free account, open your dashboard, and use the CV Builder to create and download a professional CV in minutes.', 'page' => 'home'],
        ['question' => 'Is the newsletter really free?', 'answer' => 'Yes — subscribe for product updates, tech tips, and community news. Unsubscribe anytime.', 'page' => 'home'],
    ];
}

function default_team(): array {
    $ceo = [
        'name' => defined('CEO_NAME') ? CEO_NAME : 'Michael Erameh',
        'role' => defined('CEO_TITLE') ? CEO_TITLE : 'CEO & Founder',
        'bio' => defined('CEO_BIO') ? CEO_BIO : 'Visionary leader with 10+ years of experience in technology and financial services.',
        'email' => defined('CEO_EMAIL') ? CEO_EMAIL : 'michael@mykaeltech.com',
        'github' => defined('CEO_GITHUB') ? CEO_GITHUB : 'https://github.com/mykael2000',
        'linkedin' => defined('CEO_LINKEDIN') ? CEO_LINKEDIN : 'https://linkedin.com/in/michael-erameh',
        'image_placeholder' => 'M',
        'skills' => ['Leadership', 'Software Architecture', 'Business Strategy', 'Fintech'],
        'is_ceo' => true,
    ];
    return [
        $ceo,
        [
            'name' => 'Sarah Johnson',
            'role' => 'Lead Developer',
            'bio' => 'Full-stack developer with expertise in modern web technologies and cloud solutions.',
            'email' => 'sarah@mykaeltech.com',
            'github' => '#',
            'linkedin' => '#',
            'image_placeholder' => 'SJ',
            'skills' => ['React', 'Node.js', 'AWS', 'Docker'],
            'is_ceo' => false,
        ],
        [
            'name' => 'David Chen',
            'role' => 'Senior UI/UX Designer',
            'bio' => 'Creative designer focused on crafting beautiful, user-centered digital experiences.',
            'email' => 'david@mykaeltech.com',
            'github' => '#',
            'linkedin' => '#',
            'image_placeholder' => 'DC',
            'skills' => ['UI Design', 'UX Research', 'Figma', 'Prototyping'],
            'is_ceo' => false,
        ],
    ];
}

function default_projects(): array {
    $logo = defined('BASE_URL') ? BASE_URL . '/public/logo.png' : '/public/logo.png';
    return [
        ['name' => 'Mykaeltech Website', 'description' => 'Modern PHP-based company website with TailwindCSS, featuring authentication, services showcase, and portfolio.', 'tech_stack' => ['PHP', 'TailwindCSS', 'JavaScript'], 'category' => 'web', 'github_url' => 'https://github.com/mykael2000/mykaeltech_site', 'demo_url' => '', 'image' => $logo, 'stars' => 0, 'forks' => 0, 'featured' => true],
        ['name' => 'SmartPay Dashboard', 'description' => 'Real-time payment analytics platform with automated reconciliation and reporting.', 'tech_stack' => ['PHP', 'MySQL', 'JavaScript'], 'category' => 'fintech', 'github_url' => '#', 'demo_url' => '#', 'image' => $logo, 'stars' => 78, 'forks' => 23, 'featured' => true],
        ['name' => 'LearnHub LMS', 'description' => 'Community learning platform with courses, certifications, and CV generation.', 'tech_stack' => ['PHP', 'TailwindCSS', 'JavaScript'], 'category' => 'web', 'github_url' => '#', 'demo_url' => '#', 'image' => $logo, 'stars' => 56, 'forks' => 14, 'featured' => true],
        ['name' => 'E-Commerce Platform', 'description' => 'Full-featured e-commerce solution with payment integration, inventory management, and admin dashboard.', 'tech_stack' => ['Laravel', 'Vue.js', 'MySQL'], 'category' => 'web', 'github_url' => '#', 'demo_url' => '#', 'image' => $logo, 'stars' => 45, 'forks' => 12, 'featured' => false],
        ['name' => 'Cloud Infrastructure Automation', 'description' => 'Infrastructure as Code solution for AWS deployment with automated scaling and monitoring.', 'tech_stack' => ['Terraform', 'AWS', 'Python'], 'category' => 'cloud', 'github_url' => '#', 'demo_url' => '', 'image' => $logo, 'stars' => 34, 'forks' => 8, 'featured' => false],
        ['name' => 'Mobile Banking App', 'description' => 'Secure mobile banking application with biometric authentication and real-time transactions.', 'tech_stack' => ['React Native', 'Node.js', 'PostgreSQL'], 'category' => 'mobile', 'github_url' => '#', 'demo_url' => '#', 'image' => $logo, 'stars' => 92, 'forks' => 31, 'featured' => false],
        ['name' => 'Design System Library', 'description' => 'Comprehensive UI component library with accessibility features and documentation.', 'tech_stack' => ['React', 'TypeScript', 'Storybook'], 'category' => 'design', 'github_url' => '#', 'demo_url' => '#', 'image' => $logo, 'stars' => 156, 'forks' => 42, 'featured' => false],
    ];
}
