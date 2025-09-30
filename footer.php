<footer class="bg-gray-900 text-white py-16" role="contentinfo">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-4 gap-8">
                <div class="lg:col-span-2">
                    <div class="flex items-center space-x-3 mb-1">
                        <div>
                           <img src="<?php echo get_template_directory_uri(); ?>/NewLogo_white.png" alt="<?php bloginfo('name'); ?> Logo" class="h-20 w-auto">
                        </div>
                    </div>
                    <p class="text-gray-300 leading-relaxed mb-6 max-w-md">
                        Protecting businesses against cyber threats while enabling them to thrive securely in today's digital landscape. We combine technical expertise with practical solutions that work.
                    </p>
                </div>
                
                <div>
                    <h4 class="dm-serif text-lg font-bold mb-4">Our Services</h4>
                    <ul class="space-y-2 text-gray-300">
                        <li><a href="<?php echo esc_url(home_url('/services')); ?>" class="hover:text-[#21B0C7] transition-colors duration-300">Cybersecurity Solutions</a></li>
                        <li><a href="<?php echo esc_url(home_url('/services')); ?>" class="hover:text-[#21B0C7] transition-colors duration-300">Risk Management</a></li>
                        <li><a href="<?php echo esc_url(home_url('/services')); ?>" class="hover:text-[#21B0C7] transition-colors duration-300">Digital Forensics</a></li>
                        <li><a href="<?php echo esc_url(home_url('/services')); ?>" class="hover:text-[#21B0C7] transition-colors duration-300">Incident Response</a></li>
                        <li><a href="<?php echo esc_url(home_url('/services')); ?>" class="hover:text-[#21B0C7] transition-colors duration-300">Security Training</a></li>
                    </ul>
                </div>
                
                <div>
                    <h4 class="dm-serif text-lg font-bold mb-4">Quick Contact</h4>
                    <div class="space-y-4 text-gray-300">
                        <div>
                            <p class="font-medium text-white mb-1">General Enquiries</p>
                            <a href="mailto:info@hackersforensics.co.zw" class="text-[#21B0C7] hover:text-white transition-colors duration-300">
                                info@hackersforensics.co.zw
                            </a>
                        </div>
                        <div>
                            <p class="font-medium text-white mb-1">Training Programs</p>
                            <a href="mailto:trainings@hackerforensics.co.zw" class="text-[#21B0C7] hover:text-white transition-colors duration-300">
                                trainings@hackerforensics.co.zw
                            </a>
                        </div>
                        <div>
                            <p class="font-medium text-white mb-1">Emergency Support</p>
                            <a href="mailto:help@hackerforensics.co.zw" class="text-[#21B0C7] hover:text-white transition-colors duration-300">
                                help@hackerforensics.co.zw
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="border-t border-gray-700 mt-12 pt-8 flex flex-col md:flex-row justify-between items-center">
                <p class="text-gray-400 text-sm">
                    © <?php echo date('Y'); ?> <?php bloginfo('name'); ?>. All rights reserved.
                </p>
                <p class="text-gray-400 text-sm mt-4 md:mt-0">
                    Designed and developed by <a href="https://www.claudius-mainja.com" class="text-[#21B0C7] hover:text-white transition-colors duration-300" target="_blank" rel="noopener noreferrer">Claudius Mainja</a>
                </p>
            </div>
        </div>
    </footer>

    <?php wp_footer(); ?>
</body>
</html>