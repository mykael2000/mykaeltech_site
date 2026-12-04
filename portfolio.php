<?php
/**
 * Portfolio Page
 * Showcases GitHub repositories with filterable cards
 */
require_once 'includes/config.php';

$pageTitle = 'Portfolio';

// Portfolio projects - admin-managed via /admin/projects.php
$projects = array_values(array_filter($GLOBALS['projects'], 'is_array'));
$defaultProjectImage = asset('logo.png');
foreach ($projects as &$p) {
    if (empty($p['image'])) {
        $p['image'] = $defaultProjectImage;
    }
    $p['tech_stack'] = $p['tech_stack'] ?? [];
    $p['stars'] = (int) ($p['stars'] ?? 0);
    $p['forks'] = (int) ($p['forks'] ?? 0);
}
unset($p);

include 'includes/header/header.php';
?>

<!-- Page Header -->
<section class="page-hero">
    <div class="hero-grid-overlay"></div>
    <div class="hero-orb orb-a"></div>
    <div class="hero-orb orb-b"></div>
    <div class="hero-orb orb-c"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
        <span class="hero-badge hero-anim-1"><i class="fas fa-briefcase"></i> Selected work</span>
        <h1 class="hero-title hero-anim-2" style="margin-top: 1.2rem;">Our <span class="text-gradient-hero">Portfolio</span></h1>
        <p class="page-hero-sub hero-anim-3">
            Explore our latest projects and successful implementations
        </p>
    </div>
</section>

<!-- Filter Buttons -->
<section class="py-8 bg-white border-b border-gray-200 sticky top-16 z-40">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-wrap justify-center gap-3">
            <button class="filter-btn active" data-filter="all">
                All Projects
            </button>
            <?php
            $filterLabels = ['web' => 'Web Development', 'mobile' => 'Mobile Apps', 'fintech' => 'Fintech', 'cloud' => 'Cloud Solutions', 'design' => 'Design Systems', 'other' => 'Other'];
            $presentCats = [];
            foreach ($projects as $p) { $presentCats[$p['category'] ?? 'web'] = true; }
            foreach ($filterLabels as $cat => $lbl):
                if (!isset($presentCats[$cat])) continue;
            ?>
            <button class="filter-btn" data-filter="<?php echo htmlspecialchars($cat); ?>">
                <?php echo htmlspecialchars($lbl); ?>
            </button>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Portfolio Grid -->
<section class="py-20 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php foreach ($projects as $index => $project): ?>
            <div class="portfolio-item bg-white rounded-xl shadow-lg overflow-hidden transition-all duration-300 opacity-100 transform scale-100 scroll-animate" 
                 data-category="<?php echo $project['category']; ?>"
                 style="animation-delay: <?php echo $index * 0.1; ?>s">
                <!-- Project Image -->
                <div class="relative h-48 bg-gradient-to-br from-blue-400 to-purple-500 overflow-hidden group">
                    <img src="<?php echo $project['image']; ?>" 
                         alt="<?php echo htmlspecialchars($project['name']); ?>"
                         class="w-full h-full object-cover opacity-75 group-hover:scale-110 transition-transform duration-300">
                    <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-30 transition-all duration-300 flex items-center justify-center">
                        <div class="opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex gap-4">
                            <?php if ($project['github_url'] !== '#'): ?>
                            <a href="<?php echo $project['github_url']; ?>" target="_blank" rel="noopener noreferrer"
                               class="bg-white text-gray-900 p-3 rounded-full hover:bg-gray-100 transition-colors">
                                <i class="fab fa-github text-xl"></i>
                            </a>
                            <?php endif; ?>
                            <?php if ($project['demo_url'] && $project['demo_url'] !== '#'): ?>
                            <a href="<?php echo $project['demo_url']; ?>" target="_blank" rel="noopener noreferrer"
                               class="bg-white text-gray-900 p-3 rounded-full hover:bg-gray-100 transition-colors">
                                <i class="fas fa-external-link-alt text-xl"></i>
                            </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                
                <!-- Project Info -->
                <div class="p-6">
                    <h3 class="text-xl font-bold text-gray-900 mb-2"><?php echo htmlspecialchars($project['name']); ?></h3>
                    <p class="text-gray-600 mb-4 line-clamp-3"><?php echo htmlspecialchars($project['description']); ?></p>
                    
                    <!-- Tech Stack -->
                    <div class="flex flex-wrap gap-2 mb-4">
                        <?php foreach ($project['tech_stack'] as $tech): ?>
                        <span class="px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-sm font-medium">
                            <?php echo $tech; ?>
                        </span>
                        <?php endforeach; ?>
                    </div>
                    
                    <!-- Stats -->
                    <div class="flex items-center gap-4 text-sm text-gray-600 border-t border-gray-200 pt-4">
                        <div class="flex items-center gap-1">
                            <i class="fas fa-star text-yellow-500"></i>
                            <span><?php echo $project['stars']; ?></span>
                        </div>
                        <div class="flex items-center gap-1">
                            <i class="fas fa-code-branch text-gray-500"></i>
                            <span><?php echo $project['forks']; ?></span>
                        </div>
                        <div class="ml-auto">
                            <span class="px-2 py-1 bg-green-100 text-green-700 rounded text-xs font-medium">
                                <?php echo ucfirst($project['category']); ?>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- GitHub Profile Section -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-gradient-to-br from-gray-900 to-gray-800 text-white rounded-2xl shadow-2xl p-8 md:p-12">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-center">
                <div>
                    <div class="flex items-center mb-6">
                        <i class="fab fa-github text-6xl mr-4"></i>
                        <div>
                            <h2 class="text-3xl font-bold">View on GitHub</h2>
                            <p class="text-gray-300">@mykael2000</p>
                        </div>
                    </div>
                    <p class="text-gray-300 mb-6 text-lg">
                        Explore our open-source contributions and public repositories on GitHub. We believe in sharing knowledge and contributing to the developer community.
                    </p>
                    <a href="<?php echo CEO_GITHUB; ?>" target="_blank" rel="noopener noreferrer"
                       class="inline-flex items-center bg-white text-gray-900 px-8 py-4 rounded-lg font-bold text-lg hover:bg-gray-100 transition-all shadow-lg">
                        <i class="fab fa-github mr-3 text-2xl"></i>
                        Visit GitHub Profile
                    </a>
                </div>
                
                <div class="grid grid-cols-2 gap-4">
                    <div class="bg-white bg-opacity-10 backdrop-blur-sm rounded-lg p-6 text-center">
                        <div class="text-4xl font-bold mb-2">150+</div>
                        <div class="text-gray-300">Repositories</div>
                    </div>
                    <div class="bg-white bg-opacity-10 backdrop-blur-sm rounded-lg p-6 text-center">
                        <div class="text-4xl font-bold mb-2">2K+</div>
                        <div class="text-gray-300">Contributions</div>
                    </div>
                    <div class="bg-white bg-opacity-10 backdrop-blur-sm rounded-lg p-6 text-center">
                        <div class="text-4xl font-bold mb-2">500+</div>
                        <div class="text-gray-300">Stars</div>
                    </div>
                    <div class="bg-white bg-opacity-10 backdrop-blur-sm rounded-lg p-6 text-center">
                        <div class="text-4xl font-bold mb-2">100+</div>
                        <div class="text-gray-300">Followers</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Manage Portfolio -->
<section class="py-20 bg-gray-50">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-blue-50 border-2 border-blue-200 rounded-xl p-8">
            <h3 class="text-2xl font-bold text-gray-900 mb-4 flex items-center">
                <i class="fas fa-info-circle text-brand-primary mr-3"></i>
                Managing the Portfolio
            </h3>
            <div class="space-y-3 text-gray-700">
                <p>Projects are managed from the admin panel — no code changes needed.</p>
                <ol class="list-decimal list-inside space-y-2 ml-4">
                    <li>Log in to the <a href="<?php echo url('admin/index.php'); ?>" class="text-brand-primary font-semibold">admin panel</a></li>
                    <li>Open <strong>Projects</strong> in the sidebar</li>
                    <li>Add, edit, or remove works — tick "Featured" to also show them on the homepage</li>
                </ol>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action -->
<section class="py-20 bg-gradient-to-br from-brand-primary via-brand-secondary to-violet-600 text-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-4xl md:text-5xl font-bold mb-6">Like What You See?</h2>
        <p class="text-xl mb-8">
            Let's work together to bring your ideas to life
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="<?php echo url('contact.php'); ?>" class="bg-white text-brand-primary px-8 py-4 rounded-lg font-bold text-lg hover:bg-yellow-300 hover:text-blue-800 transition-all shadow-lg">
                Start a Project
            </a>
            <a href="<?php echo url('services.php'); ?>" class="border-2 border-white text-white px-8 py-4 rounded-lg font-bold text-lg hover:bg-white hover:text-brand-primary transition-all">
                View Services
            </a>
        </div>
    </div>
</section>

<?php include 'includes/footer/footer.php'; ?>
