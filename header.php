<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <link rel="icon" type="image/x-icon" href="<?php echo get_template_directory_uri(); ?>/NewLogo_icon.png">
    <link rel="apple-touch-icon" href="<?php echo get_template_directory_uri(); ?>/NewLogo_icon.png">
    <link rel="shortcut icon" href="<?php echo get_template_directory_uri(); ?>/NewLogo_icon.png">
    
    <?php wp_head(); ?>
</head>
<body <?php body_class('montserrat bg-gray-50 text-gray-800'); ?> role="document">
    <a href="#main-content" class="sr-only focus:not-sr-only focus:absolute focus:top-4 focus:left-4 bg-accent-color text-white px-4 py-2 rounded z-50">
        Skip to main content
    </a>

    <nav class="fixed top-0 w-full bg-white/90 backdrop-blur-md shadow-lg z-40 transition-all duration-300" role="navigation" aria-label="Main navigation">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <div class="flex items-center">
                    <a href="<?php echo esc_url(home_url('/')); ?>" class="flex items-center transform hover:scale-105 transition-all duration-300">
                        <img src="<?php echo get_template_directory_uri(); ?>/NewLogo_full brand.png" alt="<?php bloginfo('name'); ?> Logo" class="h-20 w-auto">
                    </a>
                </div>
                
                <div class="hidden md:flex items-center space-x-8">
                    <a href="<?php echo esc_url(home_url('/')); ?>" class="text-gray-700 hover:text-[#21B0C7] transition-colors duration-300 font-medium">Home</a>
                    <a href="<?php echo esc_url(home_url('/about')); ?>" class="text-gray-700 hover:text-[#21B0C7] transition-colors duration-300 font-medium">Who We Are</a>
                    <a href="<?php echo esc_url(home_url('/services')); ?>" class="text-gray-700 hover:text-[#21B0C7] transition-colors duration-300 font-medium">What We Do</a>
                    <a href="<?php echo esc_url(home_url('/contact')); ?>" class="btn-primary text-white px-6 py-3 rounded-sm font-semibold">Get in Touch</a>
                </div>
                
                <button class="md:hidden p-2" id="mobile-menu-btn" aria-label="Toggle mobile menu" aria-expanded="false">
                    <div class="w-6 h-6 flex flex-col justify-center items-center">
                        <span class="block w-5 h-0.5 bg-gray-700 mb-1 transition-all duration-300"></span>
                        <span class="block w-5 h-0.5 bg-gray-700 mb-1 transition-all duration-300"></span>
                        <span class="block w-5 h-0.5 bg-gray-700 transition-all duration-300"></span>
                    </div>
                </button>
            </div>
            
            <div class="md:hidden hidden" id="mobile-menu" role="menu">
                <div class="px-2 pt-2 pb-3 space-y-1 bg-white border-t">
                    <a href="<?php echo esc_url(home_url('/')); ?>" class="block px-3 py-2 text-gray-700 hover:text-[#21B0C7]" role="menuitem">Home</a>
                    <a href="<?php echo esc_url(home_url('/about')); ?>" class="block px-3 py-2 text-gray-700 hover:text-[#21B0C7]" role="menuitem">Who We Are</a>
                    <a href="<?php echo esc_url(home_url('/services')); ?>" class="block px-3 py-2 text-gray-700 hover:text-[#21B0C7]" role="menuitem">What We Do</a>
                    <a href="<?php echo esc_url(home_url('/contact')); ?>" class="block px-3 py-2 text-gray-700 hover:text-[#21B0C7]" role="menuitem">Get in Touch</a>
                </div>
            </div>
        </div>
    </nav>