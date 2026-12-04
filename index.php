<?php
/**
 * Homepage - MykaelTech Website
 * Complete redesign: Aurora theme with animations & pop-ups
 */
require_once 'includes/config.php';
require_once 'includes/auth/functions.php';

$pageTitle = 'Home';
$services = $GLOBALS['services'];
$technologies = $GLOBALS['technologies'];
$testimonials = $GLOBALS['testimonials'];
$stats = $GLOBALS['stats'];
$home = $GLOBALS['homepage'];
$banners = array_values(array_filter($GLOBALS['banners'], fn($b) => !empty($b['enabled'])));
$faqsHome = array_values(array_filter($GLOBALS['faqs'], fn($f) => in_array($f['page'] ?? 'all', ['home', 'all'], true)));
$featuredProjects = array_values(array_filter($GLOBALS['projects'], fn($p) => !empty($p['featured'])));
if (!$featuredProjects) {
    $featuredProjects = array_slice($GLOBALS['projects'], 0, 3);
}
$featuredProjects = array_slice($featuredProjects, 0, 3);
$courses = array_values(array_filter($GLOBALS['courses'], 'is_array'));
$featuredCourses = array_values(array_filter($courses, fn($c) => !empty($c['featured'])));
$packages = array_values(array_filter($GLOBALS['packages'], 'is_array'));
$ctaUrl = fn($l) => is_string($l) && preg_match('#^https?://#', $l) ? $l : url($l ?: 'index.php');

$typewriterWords = htmlspecialchars(json_encode($home['typewriter_words'] ?? [], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT), ENT_QUOTES);

include 'includes/header/header.php';
?>

<!-- Scroll Progress Bar -->
<div class="scroll-progress-track"><div class="progress-bar" style="width: 0;"></div></div>

<!-- ============ HERO ============ -->
<section class="home-hero">
    <div class="hero-grid-overlay"></div>
    <div class="hero-orb orb-a"></div>
    <div class="hero-orb orb-b"></div>
    <div class="hero-orb orb-c"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
            <!-- Left: Copy -->
            <div class="text-center md:text-left">
                <span class="hero-badge hero-anim-1">
                    <span class="pulse-dot"></span>
                    <?php echo htmlspecialchars($home['hero_badge'] ?? ''); ?>
                </span>

                <h1 class="hero-title hero-anim-2">
                    <?php echo htmlspecialchars($home['hero_title'] ?? ''); ?> <span class="text-gradient-hero"><?php echo htmlspecialchars($home['hero_title_highlight'] ?? ''); ?></span>
                </h1>

                <p class="typewriter-line hero-anim-3">
                    We turn ideas into&nbsp;<span id="typewriter" data-words="<?php echo $typewriterWords; ?>">software products</span>
                </p>

                <p class="hero-sub hero-anim-3">
                    <?php echo htmlspecialchars($home['hero_subtitle'] ?? ''); ?>
                </p>

                <div class="hero-anim-4" style="display: flex; flex-wrap: wrap; gap: 1rem; justify-content: center;">
                    <a href="<?php echo $ctaUrl($home['cta_primary_link'] ?? 'register.php'); ?>" class="btn btn-white px-7 py-3.5 text-base">
                        <i class="fas fa-user-plus"></i><?php echo htmlspecialchars($home['cta_primary_text'] ?? 'Join the Community'); ?>
                    </a>
                    <a href="<?php echo $ctaUrl($home['cta_secondary_link'] ?? 'portfolio.php'); ?>" class="btn btn-glass px-7 py-3.5 text-base">
                        <i class="fas fa-briefcase"></i><?php echo htmlspecialchars($home['cta_secondary_text'] ?? 'View Portfolio'); ?>
                    </a>
                    <button type="button" class="btn btn-glass px-7 py-3.5 text-base" data-modal-open="quote-modal">
                        <i class="fas fa-paper-plane"></i>Get a Quote
                    </button>
                </div>

                <!-- Quick path CTAs -->
                <div class="hero-anim-5" style="display: flex; flex-wrap: wrap; gap: 0.75rem; justify-content: center; margin-top: 1.4rem;">
                    <a href="<?php echo url('contact.php'); ?>#work-with-us" class="pill-cta"><i class="fas fa-briefcase"></i>Work with us</a>
                    <a href="#packages" class="pill-cta"><i class="fas fa-rocket"></i>Build your platform with us</a>
                    <a href="#courses" class="pill-cta"><i class="fas fa-graduation-cap"></i>Learn with us</a>
                </div>
            </div>

            <!-- Right: Visual -->
            <div class="hero-visual hero-anim-6 hidden md:block">
                <div class="hero-frame">
                    <img src="<?php echo asset('images/workspace.jpg'); ?>" alt="<?php echo SITE_NAME; ?> workspace" onerror="this.style.display='none'">
                </div>
                <div class="float-card fc-top">
                    <div class="fc-icon"><i class="fas fa-rocket"></i></div>
                    <div>
                        <div class="fc-num">150+</div>
                        <div class="fc-label">Projects shipped</div>
                    </div>
                </div>
                <div class="float-card fc-bottom">
                    <div class="fc-icon"><i class="fas fa-star"></i></div>
                    <div>
                        <div class="fc-num">4.9/5</div>
                        <div class="fc-label">Client satisfaction</div>
                    </div>
                </div>
                <!-- Floating emoji chips -->
                <span class="float-emoji fe-1">💻</span>
                <span class="float-emoji fe-2">🚀</span>
                <span class="float-emoji fe-3">☁️</span>
                <span class="float-emoji fe-4">🎨</span>
                <span class="float-emoji fe-5">📊</span>
                <span class="float-emoji fe-6">🤝</span>
            </div>
        </div>

        <div class="hero-anim-5 text-center" style="margin-top: 3rem;">
            <span class="scroll-cue">
                <span>Scroll</span>
                <i class="fas fa-chevron-down"></i>
            </span>
        </div>
    </div>
</section>

<!-- ============ BANNERS ============ -->
<?php if ($banners): ?>
<section class="py-6" style="background: #fff;">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 <?php echo count($banners) > 1 ? 'md:grid-cols-2' : ''; ?> gap-6">
            <?php foreach ($banners as $bi => $banner):
                $bStyle = $banner['style'] ?? 'info';
                $bBg = $bStyle === 'promo' ? 'linear-gradient(120deg,#0891b2,#7c3aed)' : ($bStyle === 'alert' ? 'linear-gradient(120deg,#f59e0b,#ef4444)' : 'linear-gradient(120deg,#0ea5e9,#6366f1)');
                $bColor = $bStyle === 'alert' ? '#1f2937' : '#fff';
            ?>
            <div class="banner-card scroll-animate" style="background: <?php echo $bBg; ?>; border-radius: 1rem; padding: 1.4rem 1.6rem; color: <?php echo $bColor; ?>; display:flex; align-items:center; justify-content:space-between; gap:1rem; flex-wrap:wrap; animation-delay: <?php echo $bi * 0.1; ?>s;">
                <div>
                    <strong style="font-size:1.05rem;"><?php echo htmlspecialchars($banner['title'] ?? ''); ?></strong>
                    <?php if (!empty($banner['text'])): ?>
                    <p style="margin:0.3rem 0 0; font-size:0.9rem; opacity:0.92;"><?php echo htmlspecialchars($banner['text']); ?></p>
                    <?php endif; ?>
                </div>
                <?php if (!empty($banner['cta_label']) && !empty($banner['cta_url'])): ?>
                <a href="<?php echo $ctaUrl($banner['cta_url']); ?>" class="btn" style="background:#fff; color:#0f172a; padding:0.5rem 1.1rem; font-size:0.85rem; white-space:nowrap;"><?php echo htmlspecialchars($banner['cta_label']); ?></a>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- ============ TECH MARQUEE ============ -->
<div class="marquee-band" aria-label="Technologies we use">
    <div class="marquee-track">
        <?php for ($m = 0; $m < 2; $m++): ?>
        <div class="marquee-group" <?php echo $m === 1 ? 'aria-hidden="true"' : ''; ?>>
            <?php foreach ($technologies as $tech): ?>
            <span class="marquee-item"><span class="ico"><?php echo $tech['icon']; ?></span><?php echo htmlspecialchars($tech['name']); ?></span>
            <?php endforeach; ?>
        </div>
        <?php endfor; ?>
    </div>
</div>

<!-- ============ STATS BAND ============ -->
<section class="stats-band py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center scroll-animate" style="margin-bottom: 2.8rem;">
            <span class="section-kicker on-dark"><i class="fas fa-chart-line"></i> By the numbers</span>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
            <?php foreach ($stats as $index => $stat): ?>
            <div class="stat-card scroll-animate reveal-delay-<?php echo ($index % 4) + 1; ?>">
                <div class="stat-ico"><i class="fas <?php echo ['fa-rocket', 'fa-smile', 'fa-calendar-check', 'fa-users'][$index % 4]; ?>"></i></div>
                <div class="counter" data-target="<?php echo (int) $stat['value']; ?>" data-suffix="<?php echo htmlspecialchars($stat['suffix']); ?>">0</div>
                <div class="stat-label"><?php echo htmlspecialchars($stat['label']); ?></div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ============ WORKSHOP IMAGES ============ -->
<section class="py-10" style="background: #f8fafc;">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="img-tile scroll-animate">
                <img src="<?php echo asset('images/technology.jpg'); ?>" alt="Technology" onerror="this.parentNode.style.display='none'">
                <div class="img-tile-overlay"><span>⚡</span> Modern tech stack</div>
            </div>
            <div class="img-tile scroll-animate reveal-delay-1">
                <img src="<?php echo asset('images/collaboration.jpg'); ?>" alt="Team collaboration" onerror="this.parentNode.style.display='none'">
                <div class="img-tile-overlay"><span>🤝</span> We ship as one team</div>
            </div>
            <div class="img-tile scroll-animate reveal-delay-2">
                <img src="<?php echo asset('images/workspace.jpg'); ?>" alt="Workspace" onerror="this.parentNode.style.display='none'">
                <div class="img-tile-overlay"><span>🛠️</span> Where ideas become products</div>
            </div>
        </div>
    </div>
</section>

<!-- ============ SERVICES ============ -->
<section class="py-20" style="background: #fff;">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center scroll-animate" style="margin-bottom: 3rem;">
            <span class="section-kicker"><i class="fas fa-layer-group"></i> <?php echo htmlspecialchars($home['services_kicker'] ?? 'What we do'); ?></span>
            <h2 class="section-heading text-gray-900" style="margin-top: 1rem;"><?php echo htmlspecialchars($home['services_heading'] ?? 'Our Services'); ?></h2>
            <p class="text-lg text-gray-600" style="margin-top: 0.9rem; max-width: 44rem; margin-left: auto; margin-right: auto;">
                <?php echo htmlspecialchars($home['services_sub'] ?? ''); ?>
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <?php foreach (array_slice($services, 0, 3) as $service): ?>
            <div class="service-card svc-interactive scroll-animate"
                 data-detail-trigger
                 role="button" tabindex="0"
                 data-title="<?php echo htmlspecialchars($service['name'], ENT_QUOTES); ?>"
                 data-icon="<?php echo htmlspecialchars($service['icon'] ?? '🚀', ENT_QUOTES); ?>"
                 data-badge="Service"
                 data-desc="<?php echo htmlspecialchars($service['description'] ?? '', ENT_QUOTES); ?>"
                 data-features="<?php echo htmlspecialchars(json_encode(array_values($service['features'] ?? []), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT), ENT_QUOTES); ?>"
                 data-cta-href="<?php echo route('services'); ?>"
                 data-cta-label="View details & pricing">
                <span class="shine"></span>
                <div class="svc-icon-wrap"><?php echo $service['icon'] ?? '🚀'; ?></div>
                <h3 class="text-xl font-bold text-gray-900" style="margin-bottom: 0.6rem;"><?php echo htmlspecialchars($service['name']); ?></h3>
                <p class="text-gray-600" style="font-size: 0.95rem;"><?php echo htmlspecialchars($service['description'] ?? ''); ?></p>

                <ul style="margin: 1.1rem 0; display: flex; flex-direction: column; gap: 0.5rem;">
                    <?php foreach (array_slice($service['features'] ?? [], 0, 3) as $feature): ?>
                    <li style="display: flex; gap: 0.55rem; align-items: flex-start; font-size: 0.875rem; color: #374151;">
                        <i class="fas fa-check-circle" style="color: #10b981; margin-top: 0.25rem;"></i>
                        <span><?php echo htmlspecialchars($feature); ?></span>
                    </li>
                    <?php endforeach; ?>
                </ul>

                <?php if (!empty($service['starting_price'])): ?>
                <span class="price-chip"><i class="fas fa-tag"></i> From <?php echo htmlspecialchars($service['starting_price']); ?></span>
                <?php endif; ?>

                <span class="svc-cta">Quick view <i class="fas fa-arrow-right"></i></span>
            </div>
            <?php endforeach; ?>
        </div>

        <div class="text-center scroll-animate" style="margin-top: 3rem; display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
            <a href="<?php echo route('services'); ?>" class="btn btn-primary px-7 py-3">
                View All Services <i class="fas fa-arrow-right"></i>
            </a>
            <button type="button" class="btn btn-outline px-7 py-3" data-modal-open="quote-modal">
                <i class="fas fa-calculator"></i>Request a Quote
            </button>
        </div>
    </div>
</section>
<!-- ============ WHY CHOOSE US (BENTO) ============ -->
<section class="py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center scroll-animate" style="margin-bottom: 3rem;">
            <span class="section-kicker"><i class="fas fa-gem"></i> <?php echo htmlspecialchars($home['why_kicker'] ?? 'Why MykaelTech'); ?></span>
            <h2 class="section-heading text-gray-900" style="margin-top: 1rem;"><?php echo htmlspecialchars($home['why_heading'] ?? 'Why Choose MykaelTech?'); ?></h2>
            <p class="text-lg text-gray-600" style="margin-top: 0.9rem; max-width: 44rem; margin-left: auto; margin-right: auto;">
                <?php echo htmlspecialchars($home['why_sub'] ?? ''); ?>
            </p>
        </div>

        <div class="bento-grid">
            <div class="bento-tile span-4 tile-dark tile-glow scroll-animate">
                <div class="bento-icon" style="background: rgba(255,255,255,0.1); border-color: rgba(255,255,255,0.2); color: #67e8f9;">
                    <i class="fas fa-lightbulb"></i>
                </div>
                <h3 class="text-xl font-bold" style="margin-bottom: 0.6rem;">Innovation First</h3>
                <p style="line-height: 1.7;">
                    We stay ahead of technology trends to deliver cutting-edge solutions — from
                    modern cloud infrastructure and AI-assisted workflows to precise financial
                    modeling, so your business always moves forward.
                </p>
                <div style="display: flex; gap: 0.6rem; flex-wrap: wrap; margin-top: 1.3rem;">
                    <span class="feature-pill" style="background: rgba(255,255,255,0.08); border-color: rgba(255,255,255,0.16); color: #e2e8f0;"><i class="fas fa-check"></i> Cloud-native</span>
                    <span class="feature-pill" style="background: rgba(255,255,255,0.08); border-color: rgba(255,255,255,0.16); color: #e2e8f0;"><i class="fas fa-check"></i> AI-assisted delivery</span>
                    <span class="feature-pill" style="background: rgba(255,255,255,0.08); border-color: rgba(255,255,255,0.16); color: #e2e8f0;"><i class="fas fa-check"></i> Secure by default</span>
                </div>
            </div>

            <div class="bento-tile span-2 scroll-animate reveal-delay-1">
                <div class="bento-num">15+</div>
                <h3 class="text-base font-bold text-gray-900">Years of Excellence</h3>
                <p class="text-gray-600" style="font-size: 0.9rem; margin-top: 0.4rem;">A proven track record across industries and continents.</p>
            </div>

            <div class="bento-tile span-2 scroll-animate">
                <div class="bento-icon"><i class="fas fa-calculator"></i></div>
                <h3 class="text-base font-bold text-gray-900">Tech + Accounting DNA</h3>
                <p class="text-gray-600" style="font-size: 0.9rem; margin-top: 0.4rem;">Rare dual expertise — products engineered with the finance team in mind.</p>
            </div>

            <div class="bento-tile span-2 scroll-animate reveal-delay-1">
                <div class="bento-icon"><i class="fas fa-headset"></i></div>
                <h3 class="text-base font-bold text-gray-900">Dedicated Support</h3>
                <p class="text-gray-600" style="font-size: 0.9rem; margin-top: 0.4rem;">Real humans, fast responses, and long-term partnership after launch.</p>
            </div>

            <div class="bento-tile span-2 scroll-animate reveal-delay-2">
                <div class="bento-icon"><i class="fas fa-graduation-cap"></i></div>
                <h3 class="text-base font-bold text-gray-900">Community Powered</h3>
                <p class="text-gray-600" style="font-size: 0.9rem; margin-top: 0.4rem;">A learning community of builders — mentors, courses, and real projects.</p>
            </div>
            <div class="bento-tile span-3 scroll-animate" style="padding: 0; min-height: 17rem;">
                <div class="bento-media">
                    <img src="<?php echo asset('images/collaboration.jpg'); ?>" alt="Team collaboration" onerror="this.parentNode.style.display='none'">
                    <div class="bento-caption">
                        <h3 class="text-xl font-bold">A team that ships</h3>
                        <p style="font-size: 0.92rem; margin-top: 0.3rem;">Designers, engineers and accountants working as one unit.</p>
                    </div>
                </div>
            </div>

            <div class="bento-tile span-3 scroll-animate reveal-delay-1">
                <div class="grid grid-cols-2" style="gap: 1rem;">
                    <div style="background: var(--surface-light); border: 1px solid var(--border-light); border-radius: 16px; padding: 1rem; text-align: center;">
                        <div class="bento-num" style="font-size: 1.8rem;">150+</div>
                        <p class="text-gray-600" style="font-size: 0.8rem;">Projects</p>
                    </div>
                    <div style="background: var(--surface-light); border: 1px solid var(--border-light); border-radius: 16px; padding: 1rem; text-align: center;">
                        <div class="bento-num" style="font-size: 1.8rem;">85+</div>
                        <p class="text-gray-600" style="font-size: 0.8rem;">Happy clients</p>
                    </div>
                    <div style="background: var(--surface-light); border: 1px solid var(--border-light); border-radius: 16px; padding: 1rem; text-align: center;">
                        <div class="bento-num" style="font-size: 1.8rem;">98%</div>
                        <p class="text-gray-600" style="font-size: 0.8rem;">Retention rate</p>
                    </div>
                    <div style="background: var(--surface-light); border: 1px solid var(--border-light); border-radius: 16px; padding: 1rem; text-align: center;">
                        <div class="bento-num" style="font-size: 1.8rem;">24h</div>
                        <p class="text-gray-600" style="font-size: 0.8rem;">Response time</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- ============ FEATURED PROJECTS ============ -->
<section class="py-20" style="background: #fff;">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center scroll-animate" style="margin-bottom: 3rem;">
            <span class="section-kicker"><i class="fas fa-diagram-project"></i> <?php echo htmlspecialchars($home['projects_kicker'] ?? 'Selected work'); ?></span>
            <h2 class="section-heading text-gray-900" style="margin-top: 1rem;"><?php echo htmlspecialchars($home['projects_heading'] ?? 'Featured Projects'); ?></h2>
            <p class="text-lg text-gray-600" style="margin-top: 0.9rem; max-width: 44rem; margin-left: auto; margin-right: auto;">
                <?php echo htmlspecialchars($home['projects_sub'] ?? ''); ?>
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <?php
            $projGradients = [
                'linear-gradient(135deg,#0891b2,#7c3aed)',
                'linear-gradient(135deg,#10b981,#0d9488)',
                'linear-gradient(135deg,#f97316,#ec4899)',
            ];
            $projIcons = ['fa-briefcase', 'fa-cloud', 'fa-graduation-cap'];
            foreach ($featuredProjects as $pi => $fp):
                $fpCat = ucfirst($fp['category'] ?? 'Project');
            ?>
            <div class="proj-card scroll-animate <?php echo $pi === 1 ? 'reveal-delay-1' : ($pi === 2 ? 'reveal-delay-2' : ''); ?>"
                 data-detail-trigger
                 role="button" tabindex="0"
                 data-title="<?php echo htmlspecialchars($fp['name'] ?? '', ENT_QUOTES); ?>"
                 data-icon="🚀"
                 data-badge="<?php echo htmlspecialchars($fpCat, ENT_QUOTES); ?>"
                 data-desc="<?php echo htmlspecialchars($fp['description'] ?? '', ENT_QUOTES); ?>"
                 data-features="<?php echo htmlspecialchars(json_encode(array_values($fp['tech_stack'] ?? []), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT), ENT_QUOTES); ?>"
                 data-cta-href="<?php echo route('portfolio'); ?>"
                 data-cta-label="See case studies">
                <div class="proj-thumb" style="background: <?php echo $projGradients[$pi % 3]; ?>;">
                    <?php if (!empty($fp['image'])): ?>
                    <img src="<?php echo htmlspecialchars($fp['image']); ?>" alt="" style="width:100%;height:100%;object-fit:cover;opacity:0.85;" onerror="this.style.display='none'">
                    <?php else: ?>
                    <i class="fas <?php echo $projIcons[$pi % 3]; ?>" style="color: #fff;"></i>
                    <?php endif; ?>
                    <span class="proj-view"><i class="fas fa-eye"></i> Quick view</span>
                </div>
                <div class="proj-body">
                    <span class="badge badge-primary"><?php echo htmlspecialchars($fpCat); ?></span>
                    <h3 class="text-lg font-bold text-gray-900" style="margin-top: 0.7rem; margin-bottom: 0.4rem;"><?php echo htmlspecialchars($fp['name'] ?? ''); ?></h3>
                    <p class="text-gray-600" style="font-size: 0.9rem;"><?php echo htmlspecialchars(mb_strimwidth($fp['description'] ?? '', 0, 90, '…')); ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <div class="text-center scroll-animate" style="margin-top: 3rem;">
            <a href="<?php echo route('portfolio'); ?>" class="btn btn-outline px-7 py-3">
                View Full Portfolio <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    </div>
</section>
<!-- ============ COURSES ============ -->
<?php if ($courses): ?>
<section class="py-20" id="courses" style="background: #f8fafc;">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center scroll-animate" style="margin-bottom: 3rem;">
            <span class="section-kicker"><i class="fas fa-graduation-cap"></i> Learn with us</span>
            <h2 class="section-heading text-gray-900" style="margin-top: 1rem;">Courses &amp; Learning Tracks</h2>
            <p class="text-lg text-gray-600" style="margin-top: 0.9rem; max-width: 44rem; margin-left: auto; margin-right: auto;">
                Practical, project-based courses taught by people who ship — from your first line of PHP to production-grade apps.
            </p>
        </div>

        <?php if ($featuredCourses): ?>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6" style="margin-bottom: 2.5rem;">
            <?php foreach (array_slice($featuredCourses, 0, 3) as $ci => $course): ?>
            <div class="course-card course-card-featured scroll-animate <?php echo $ci === 1 ? 'reveal-delay-1' : ($ci === 2 ? 'reveal-delay-2' : ''); ?>">
                <div class="course-icon"><?php echo $course['icon'] ?? '📚'; ?></div>
                <span class="badge badge-primary" style="align-self:flex-start;"><?php echo htmlspecialchars($course['category'] ?? 'Course'); ?></span>
                <h3 style="font-size:1.15rem;font-weight:800;color:#fff;margin:0.4rem 0;"><?php echo htmlspecialchars($course['title'] ?? ''); ?></h3>
                <p style="color:rgba(255,255,255,0.85);font-size:0.88rem;line-height:1.6;"><?php echo htmlspecialchars(mb_strimwidth($course['description'] ?? '', 0, 120, '…')); ?></p>
                <div style="display:flex;gap:0.5rem;flex-wrap:wrap;margin-top:0.8rem;">
                    <span class="course-meta"><i class="fas fa-layer-group"></i><?php echo htmlspecialchars($course['level'] ?? ''); ?></span>
                    <span class="course-meta"><i class="fas fa-clock"></i><?php echo htmlspecialchars($course['duration'] ?? ''); ?></span>
                    <span class="course-meta"><i class="fas fa-tag"></i><?php echo htmlspecialchars($course['price'] ?? ''); ?></span>
                </div>
                <a href="<?php echo url('contact.php'); ?>#work-with-us" class="btn btn-white" style="margin-top:1rem;padding:0.55rem 1.2rem;font-size:0.85rem;align-self:flex-start;">Enroll interest</a>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <?php foreach ($courses as $ci => $course): ?>
            <div class="course-card scroll-animate" style="animation-delay: <?php echo ($ci % 4) * 0.08; ?>s">
                <div class="course-icon"><?php echo $course['icon'] ?? '📚'; ?></div>
                <span class="badge" style="background:#eef2ff;color:#4f46e5;align-self:flex-start;"><?php echo htmlspecialchars($course['category'] ?? 'Course'); ?></span>
                <h3 style="font-size:1.05rem;font-weight:800;color:#0f172a;margin:0.5rem 0 0.3rem;"><?php echo htmlspecialchars($course['title'] ?? ''); ?></h3>
                <p style="color:#475569;font-size:0.85rem;line-height:1.6;"><?php echo htmlspecialchars(mb_strimwidth($course['description'] ?? '', 0, 110, '…')); ?></p>
                <?php if (!empty($course['features'])): ?>
                <ul style="margin:0.7rem 0 0;padding-left:1.1rem;color:#334155;font-size:0.82rem;line-height:1.9;">
                    <?php foreach (array_slice($course['features'], 0, 3) as $feat): ?>
                    <li><?php echo htmlspecialchars($feat); ?></li>
                    <?php endforeach; ?>
                </ul>
                <?php endif; ?>
                <div style="display:flex;gap:0.5rem;flex-wrap:wrap;margin-top:0.9rem;">
                    <span class="course-meta light"><i class="fas fa-layer-group"></i><?php echo htmlspecialchars($course['level'] ?? ''); ?></span>
                    <span class="course-meta light"><i class="fas fa-clock"></i><?php echo htmlspecialchars($course['duration'] ?? ''); ?></span>
                    <span class="course-meta light"><i class="fas fa-tag"></i><?php echo htmlspecialchars($course['price'] ?? ''); ?></span>
                </div>
                <a href="<?php echo url('contact.php'); ?>#work-with-us" class="btn btn-outline" style="margin-top:1rem;padding:0.5rem 1rem;font-size:0.82rem;align-self:flex-start;">Enroll interest</a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- ============ PACKAGES & PRICING ============ -->
<?php if ($packages): ?>
<section class="py-20" id="packages" style="background: #fff;">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center scroll-animate" style="margin-bottom: 3rem;">
            <span class="section-kicker"><i class="fas fa-tags"></i> Build your platform with us</span>
            <h2 class="section-heading text-gray-900" style="margin-top: 1rem;">Packages &amp; Pricing</h2>
            <p class="text-lg text-gray-600" style="margin-top: 0.9rem; max-width: 44rem; margin-left: auto; margin-right: auto;">
                Transparent packages for websites, apps and platforms — pick one or tell us what you need.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php foreach ($packages as $pi => $pkg): ?>
            <div class="package-card scroll-animate <?php echo !empty($pkg['popular']) ? 'package-card-popular' : ''; ?>" style="animation-delay: <?php echo ($pi % 3) * 0.1; ?>s">
                <?php if (!empty($pkg['popular'])): ?><span class="package-pop-badge">Most Popular</span><?php endif; ?>
                <span class="badge" style="background:#f0fdf4;color:#15803d;align-self:flex-start;"><?php echo htmlspecialchars($pkg['type'] ?? 'Service'); ?></span>
                <h3 style="font-size:1.2rem;font-weight:800;color:#0f172a;margin:0.5rem 0 0.2rem;"><?php echo htmlspecialchars($pkg['name'] ?? ''); ?></h3>
                <p style="color:#64748b;font-size:0.85rem;margin-bottom:0.6rem;"><?php echo htmlspecialchars($pkg['tagline'] ?? ''); ?></p>
                <div style="font-size:1.9rem;font-weight:800;color:#0891b2;margin:0.4rem 0 1rem;"><?php echo htmlspecialchars($pkg['price'] ?? ''); ?></div>
                <ul style="flex:1;display:flex;flex-direction:column;gap:0.5rem;margin-bottom:1.2rem;">
                    <?php foreach (array_slice($pkg['features'] ?? [], 0, 6) as $feat): ?>
                    <li style="display:flex;gap:0.55rem;align-items:flex-start;font-size:0.88rem;color:#334155;">
                        <i class="fas fa-check-circle" style="color:#10b981;margin-top:0.25rem;"></i>
                        <span><?php echo htmlspecialchars($feat); ?></span>
                    </li>
                    <?php endforeach; ?>
                </ul>
                <button type="button" class="btn <?php echo !empty($pkg['popular']) ? 'btn-primary' : 'btn-outline'; ?>" style="width:100%;" data-modal-open="quote-modal" data-quote-service="<?php echo htmlspecialchars($pkg['name'] ?? '', ENT_QUOTES); ?>">
                    <i class="fas fa-paper-plane"></i>Get this package
                </button>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- ============ TESTIMONIALS SLIDER ============ -->
<section class="py-20">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center scroll-animate" style="margin-bottom: 2.6rem;">
            <span class="section-kicker"><i class="fas fa-comments"></i> Testimonials</span>
            <h2 class="section-heading text-gray-900" style="margin-top: 1rem;">What Clients Say</h2>
            <p class="text-lg text-gray-600" style="margin-top: 0.9rem;">Trusted by businesses around the world</p>
        </div>

        <div id="tst-slider" class="scroll-animate" style="position: relative;">
            <div class="tst-slider">
                <div class="tst-track">
                    <?php foreach ($testimonials as $testimonial): ?>
                    <div class="tst-slide">
                        <div class="tst-card">
                            <div class="tst-quote-ico"><i class="fas fa-quote-left"></i></div>
                            <div style="display: flex; gap: 0.2rem; justify-content: center; color: #f59e0b; margin-bottom: 1.1rem;">
                                <?php for ($i = 0; $i < (int) ($testimonial['rating'] ?? 5); $i++): ?>
                                <i class="fas fa-star"></i>
                                <?php endfor; ?>
                            </div>
                            <p style="font-size: 1.05rem; line-height: 1.8; color: #475569; font-style: italic;">
                                "<?php echo htmlspecialchars($testimonial['text']); ?>"
                            </p>
                            <div style="display: flex; align-items: center; gap: 0.8rem; justify-content: center; margin-top: 1.6rem;">
                                <div class="avatar avatar-md" style="background: linear-gradient(135deg, var(--brand-primary), var(--brand-secondary)); color: #fff; font-weight: 700;">
                                    <?php echo strtoupper(substr($testimonial['name'], 0, 1)); ?>
                                </div>
                                <div style="text-align: left;">
                                    <p class="font-semibold text-gray-900 text-sm"><?php echo htmlspecialchars($testimonial['name']); ?></p>
                                    <p class="text-gray-500" style="font-size: 0.8rem;"><?php echo htmlspecialchars($testimonial['role']); ?>, <?php echo htmlspecialchars($testimonial['company']); ?></p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <button type="button" class="tst-nav-btn tst-prev" aria-label="Previous testimonial"><i class="fas fa-chevron-left"></i></button>
            <button type="button" class="tst-nav-btn tst-next" aria-label="Next testimonial"><i class="fas fa-chevron-right"></i></button>
            <div class="tst-dots" role="tablist" aria-label="Testimonial slides"></div>
        </div>
    </div>
</section>

<!-- ============ FAQ ============ -->
<?php if ($faqsHome): ?>
<section class="py-20 bg-gray-50">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center scroll-animate" style="margin-bottom: 2.6rem;">
            <span class="section-kicker"><i class="fas fa-circle-question"></i> <?php echo htmlspecialchars($home['faq_kicker'] ?? 'Good to know'); ?></span>
            <h2 class="section-heading text-gray-900" style="margin-top: 1rem;"><?php echo htmlspecialchars($home['faq_heading'] ?? 'Frequently Asked Questions'); ?></h2>
            <p class="text-lg text-gray-600" style="margin-top: 0.9rem;"><?php echo htmlspecialchars($home['faq_sub'] ?? ''); ?></p>
        </div>
        <div class="space-y-4">
            <?php foreach ($faqsHome as $index => $faq): ?>
            <div class="accordion-item scroll-animate" style="animation-delay: <?php echo $index * 0.08; ?>s">
                <button class="accordion-header">
                    <span class="text-lg font-semibold text-gray-900"><?php echo htmlspecialchars($faq['question'] ?? ''); ?></span>
                    <i class="fas fa-chevron-down accordion-icon transition-transform duration-300 text-brand-primary"></i>
                </button>
                <div class="accordion-content">
                    <p class="text-gray-700"><?php echo htmlspecialchars($faq['answer'] ?? ''); ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- ============ CALL TO ACTION ============ -->
<section class="py-20" style="position: relative; overflow: hidden; background: linear-gradient(120deg, #0891b2 0%, #6d28d9 100%);">
    <div class="hero-orb orb-a" style="top: -180px; left: -80px; opacity: 0.35;"></div>
    <div class="hero-orb orb-b" style="bottom: -180px; right: -60px; opacity: 0.35;"></div>
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
        <span class="section-kicker on-dark scroll-animate"><i class="fas fa-rocket"></i> Let's build together</span>
        <h2 class="section-heading scroll-animate" style="margin-top: 1.1rem; color: #fff;"><?php echo htmlspecialchars($home['cta_band_heading'] ?? 'Ready to Transform Your Business?'); ?></h2>
        <p class="scroll-animate" style="font-size: 1.15rem; margin-top: 1rem; color: rgba(255,255,255,0.9);">
            <?php echo htmlspecialchars($home['cta_band_sub'] ?? "Let's discuss how we can help you achieve your technology and business goals."); ?>
        </p>
        <div class="scroll-animate" style="margin-top: 2.2rem; display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
            <a href="<?php echo route('contact'); ?>" class="btn btn-white px-7 py-3.5 text-base">
                <i class="fas fa-envelope"></i>Contact Us Today
            </a>
            <button type="button" class="btn btn-glass px-7 py-3.5 text-base" data-modal-open="quote-modal">
                <i class="fas fa-paper-plane"></i>Get a Free Quote
            </button>
            <a href="<?php echo route('services'); ?>" class="btn btn-glass px-7 py-3.5 text-base">
                <i class="fas fa-rocket"></i>View Our Services
            </a>
        </div>
    </div>
</section>
<!-- ============ DETAIL POP-UP ============ -->
<div class="modal-overlay hidden" id="detail-modal" role="dialog" aria-modal="true" aria-labelledby="detail-modal-title">
    <div class="modal-content">
        <div class="modal-head">
            <div style="display: flex; gap: 1rem; align-items: flex-start;">
                <div class="modal-hero-icon" data-field="icon">🚀</div>
                <div>
                    <span class="badge badge-primary" data-field="badge">Service</span>
                    <h3 id="detail-modal-title" data-field="title" style="margin-top: 0.5rem; font-size: 1.4rem;">Title</h3>
                </div>
            </div>
            <button type="button" class="modal-close" data-modal-close aria-label="Close pop-up"><i class="fas fa-times"></i></button>
        </div>
        <div class="modal-body">
            <p data-field="desc" style="color: var(--ink-text-secondary); line-height: 1.75;"></p>
            <div data-field="features" style="display: flex; flex-wrap: wrap; gap: 0.55rem; margin-top: 1.2rem;"></div>
            <div style="display: flex; gap: 0.8rem; flex-wrap: wrap; margin-top: 1.6rem;">
                <a data-field="cta" href="#" class="btn btn-primary">Learn more</a>
                <button type="button" class="btn btn-outline" data-modal-open="quote-modal" data-modal-close>
                    <i class="fas fa-paper-plane"></i>Get a Quote
                </button>
            </div>
        </div>
    </div>
</div>

<!-- ============ QUOTE POP-UP ============ -->
<div class="modal-overlay hidden" id="quote-modal" role="dialog" aria-modal="true" aria-labelledby="quote-modal-title">
    <div class="modal-content" style="max-width: 620px;">
        <div class="modal-head">
            <div style="display: flex; gap: 1rem; align-items: flex-start;">
                <div class="modal-hero-icon"><i class="fas fa-paper-plane"></i></div>
                <div>
                    <span class="badge badge-primary">Free · No obligation</span>
                    <h3 id="quote-modal-title" style="margin-top: 0.5rem; font-size: 1.4rem;">Request a Free Quote</h3>
                </div>
            </div>
            <button type="button" class="modal-close" data-modal-close aria-label="Close pop-up"><i class="fas fa-times"></i></button>
        </div>
        <div class="modal-body">
            <p style="color: var(--ink-text-secondary); font-size: 0.92rem; margin-bottom: 1.3rem;">
                Tell us about your project and we'll get back to you within 24 hours.
            </p>
            <form action="<?php echo route('contact'); ?>" method="post" data-validate>
                <input type="hidden" name="csrf_token" value="<?php echo generateCsrfToken(); ?>">
                <input type="hidden" name="quote_request" value="1">
                <div class="form-grid-2">
                    <div>
                        <label class="form-label" for="quote-name">Name *</label>
                        <input type="text" id="quote-name" name="name" placeholder="Your name" required>
                    </div>
                    <div>
                        <label class="form-label" for="quote-email">Email *</label>
                        <input type="email" id="quote-email" name="email" placeholder="you@company.com" required>
                    </div>
                    <div>
                        <label class="form-label" for="quote-phone">Phone</label>
                        <input type="text" id="quote-phone" name="phone" placeholder="Optional">
                    </div>
                    <div>
                        <label class="form-label" for="quote-service">Service</label>
                        <select id="quote-service" name="service">
                            <option value="General Inquiry">General inquiry</option>
                            <?php foreach ($services as $service): ?>
                            <option value="<?php echo htmlspecialchars($service['name'], ENT_QUOTES); ?>"><?php echo htmlspecialchars($service['name']); ?></option>
                            <?php endforeach; ?>
                            <?php foreach ($packages as $pkg): ?>
                            <option value="<?php echo htmlspecialchars($pkg['name'] ?? '', ENT_QUOTES); ?>">Package: <?php echo htmlspecialchars($pkg['name'] ?? ''); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div style="grid-column: 1 / -1;">
                        <label class="form-label" for="quote-budget">Budget range</label>
                        <select id="quote-budget" name="budget">
                            <option value="Not sure">Not sure yet</option>
                            <option value="Under $5,000">Under $5,000</option>
                            <option value="$5,000 - $15,000">$5,000 – $15,000</option>
                            <option value="$15,000 - $50,000">$15,000 – $50,000</option>
                            <option value="$50,000+">$50,000+</option>
                        </select>
                    </div>
                    <div style="grid-column: 1 / -1;">
                        <label class="form-label" for="quote-message">Project details *</label>
                        <textarea id="quote-message" name="message" rows="4" placeholder="What are you looking to build?" required></textarea>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 1.3rem; padding: 0.9rem;">
                    <i class="fas fa-paper-plane"></i>Send Quote Request
                </button>
            </form>
        </div>
    </div>
</div>
<!-- ============ PROMO POP-UP (once per session) ============ -->
<div class="modal-overlay hidden" id="promo-modal" role="dialog" aria-modal="true" aria-labelledby="promo-modal-title">
    <div class="modal-content" style="max-width: 440px;">
        <div class="promo-content">
            <button type="button" class="modal-close" data-modal-close aria-label="Close pop-up" style="position: absolute; top: 1rem; right: 1rem;"><i class="fas fa-times"></i></button>
            <div class="promo-burst"><i class="fas fa-gift"></i></div>
            <span class="badge badge-primary">Community perk</span>
            <h3 id="promo-modal-title" style="margin-top: 0.8rem;">First project? Take 10% off 🎉</h3>
            <p style="color: var(--ink-text-secondary); font-size: 0.95rem; line-height: 1.7; margin-top: 0.6rem;">
                Join the MykaelTech community today and get <strong>10% off</strong> your first
                project, plus free access to our CV generator and learning tracks.
            </p>
            <div style="display: flex; flex-direction: column; gap: 0.7rem; margin-top: 1.6rem;">
                <a href="<?php echo route('join'); ?>" class="btn btn-primary" data-modal-close>
                    <i class="fas fa-user-plus"></i>Claim My 10% Off
                </a>
                <button type="button" class="btn btn-ghost" data-modal-close style="font-weight: 500;">Maybe later</button>
            </div>
        </div>
    </div>
</div>

<!-- ============ TOAST NOTIFICATION ============ -->
<div class="toast-pop" id="site-toast" role="status" aria-live="polite">
    <div class="toast-ico"><i class="fas fa-bullhorn"></i></div>
    <div style="flex: 1;">
        <strong style="display: block; color: #fff; font-size: 0.9rem; margin-bottom: 0.2rem;">Now open for collaborations</strong>
        <span style="font-size: 0.82rem; color: #94a3b8;">Free 30-min consultation this month — limited slots.</span>
        <button type="button" class="btn btn-primary" style="margin-top: 0.6rem; padding: 0.4rem 0.9rem; font-size: 0.78rem;" data-modal-open="quote-modal" data-toast-cta>
            Book my slot
        </button>
    </div>
    <button type="button" class="toast-close-x" aria-label="Dismiss notification"><i class="fas fa-times"></i></button>
</div>

<?php include 'includes/footer/footer.php'; ?>
