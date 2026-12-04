<?php
/**
 * Footer template - included on all pages
 * Contains footer content and closing HTML structure
 */
?>
    </main>
    
    <!-- Footer -->
    <footer class="bg-gray-900 text-white mt-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-8">
                <!-- Company Info -->
                <div class="col-span-1 md:col-span-2 lg:col-span-2">
                    <div class="flex items-center space-x-3 mb-4">
                        <img src="<?php echo SITE_LOGO; ?>" alt="<?php echo SITE_NAME; ?> Logo" class="h-10 w-10">
                        <h3 class="text-2xl font-bold"><?php echo SITE_NAME; ?></h3>
                    </div>
                    <p class="text-gray-400 mb-4">
                        <?php echo COMPANY_DESCRIPTION; ?>
                    </p>
                    <div class="flex space-x-4">
                        <a href="<?php echo CEO_GITHUB; ?>" target="_blank" rel="noopener noreferrer" 
                           class="text-gray-400 hover:text-white transition-colors" aria-label="GitHub">
                            <i class="fab fa-github text-2xl"></i>
                        </a>
                        <a href="<?php echo CEO_LINKEDIN; ?>" target="_blank" rel="noopener noreferrer" 
                           class="text-gray-400 hover:text-white transition-colors" aria-label="LinkedIn">
                            <i class="fab fa-linkedin text-2xl"></i>
                        </a>
                        <a href="mailto:<?php echo SITE_EMAIL; ?>" 
                           class="text-gray-400 hover:text-white transition-colors" aria-label="Email">
                            <i class="fas fa-envelope text-2xl"></i>
                        </a>
                        <a href="tel:<?php echo str_replace([' ', '(', ')', '-'], '', SITE_PHONE); ?>" 
                           class="text-gray-400 hover:text-white transition-colors" aria-label="Phone">
                            <i class="fas fa-phone text-2xl"></i>
                        </a>
                    </div>
                </div>
                
                <!-- Quick Links -->
                <div>
                    <h4 class="text-lg font-semibold mb-4">Quick Links</h4>
                    <ul class="space-y-2">
                        <li><a href="<?php echo url('index.php'); ?>" class="text-gray-400 hover:text-white transition-colors">Home</a></li>
                        <li><a href="<?php echo url('services.php'); ?>" class="text-gray-400 hover:text-white transition-colors">Services</a></li>
                        <li><a href="<?php echo url('portfolio.php'); ?>" class="text-gray-400 hover:text-white transition-colors">Portfolio</a></li>
                        <li><a href="<?php echo url('team.php'); ?>" class="text-gray-400 hover:text-white transition-colors">Team</a></li>
                        <li><a href="<?php echo url('contact.php'); ?>" class="text-gray-400 hover:text-white transition-colors">Contact</a></li>
                    </ul>
                </div>
                
                <!-- Newsletter -->
                <div>
                    <h4 class="text-lg font-semibold mb-4">Newsletter</h4>
                    <p class="text-gray-400 text-sm mb-3">Get product updates and tech tips. No spam.</p>
                    <?php
                    $nlStatus = $_GET['newsletter'] ?? '';
                    $nlMsgs = [
                        'added' => ['success', 'Thanks for subscribing! Check your inbox soon.'],
                        'updated' => ['success', 'You\'re already subscribed — welcome back!'],
                        'removed' => ['success', 'You have been unsubscribed.'],
                        'invalid' => ['error', 'Please enter a valid email address.'],
                    ];
                    if (isset($nlMsgs[$nlStatus])): [$nlType, $nlMsg] = $nlMsgs[$nlStatus]; ?>
                    <div class="alert alert-<?php echo $nlType; ?> mb-3" style="padding:0.6rem 0.8rem;font-size:0.85rem;">
                        <i class="fas <?php echo $nlType === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'; ?> mr-1"></i><?php echo $nlMsg; ?>
                    </div>
                    <?php endif; ?>
                    <form method="POST" action="<?php echo url('newsletter.php'); ?>" style="display:flex;gap:0.5rem;">
                        <input type="hidden" name="redirect" value="<?php echo htmlspecialchars(basename($_SERVER['PHP_SELF'] ?? 'index.php'), ENT_QUOTES); ?>">
                        <input type="email" name="email" required placeholder="Your email" class="form-input" style="padding:0.55rem 0.8rem;font-size:0.88rem;">
                        <button type="submit" class="btn btn-primary" style="padding:0.55rem 1rem;white-space:nowrap;" aria-label="Subscribe">
                            <i class="fas fa-paper-plane"></i>
                        </button>
                    </form>
                </div>

                <!-- Contact Info -->
                <div>
                    <h4 class="text-lg font-semibold mb-4">Contact Us</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li class="flex items-start">
                            <i class="fas fa-envelope mt-1 mr-2"></i>
                            <a href="mailto:<?php echo SITE_EMAIL; ?>" class="hover:text-white transition-colors">
                                <?php echo SITE_EMAIL; ?>
                            </a>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-phone mt-1 mr-2"></i>
                            <a href="tel:<?php echo str_replace([' ', '(', ')', '-'], '', SITE_PHONE); ?>" class="hover:text-white transition-colors">
                                <?php echo SITE_PHONE; ?>
                            </a>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-map-marker-alt mt-1 mr-2"></i>
                            <span><?php echo COMPANY_ADDRESS; ?></span>
                        </li>
                    </ul>
                </div>
            </div>
            
            <!-- Bottom Bar -->
            <div class="border-t border-gray-800 mt-8 pt-8 text-center text-gray-400">
                <p>&copy; <?php echo date('Y'); ?> <?php echo SITE_NAME; ?>. All rights reserved.</p>
                <p class="mt-2 text-sm">Built with ❤️ by <?php echo SITE_NAME; ?></p>
            </div>
        </div>
        
        <!-- Back to Top Button -->
        <button id="back-to-top" 
                class="fixed bottom-8 right-8 bg-blue-600 text-white p-3 rounded-full shadow-lg hover:bg-blue-700 transition-all opacity-0 pointer-events-none z-40"
                aria-label="Back to top">
            <i class="fas fa-arrow-up"></i>
        </button>
    </footer>
    
    <!-- Main JavaScript -->
    <script src="<?php echo JS_URL; ?>/main.js"></script>
</body>
</html>
