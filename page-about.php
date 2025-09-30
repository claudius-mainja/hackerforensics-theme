<?php
/**
 * Template Name: About Page
 */
get_header(); ?>

        <!-- Hero Section -->
        <section class="bg-primary text-white py-20 lg:py-32 relative overflow-hidden" aria-label="Hero section">
            <!-- Background Pattern -->
            <div class="absolute inset-0 opacity-10">
                <div class="absolute top-10 left-10 w-32 h-32 border border-white rounded-sm"></div>
                <div class="absolute top-40 right-20 w-24 h-24 border border-white rounded-sm"></div>
                <div class="absolute bottom-20 left-1/4 w-16 h-16 border border-white rounded-sm"></div>
            </div>
            
            <div class="container mx-auto px-4 lg:px-8 relative z-10">
                <div class="grid lg:grid-cols-2 gap-12 items-center">
                    <div class="fade-in">
                        <h1 class="dm-serif text-4xl lg:text-6xl font-bold mb-2 leading-tight">
                            Protecting Your Digital Future
                        </h1>
                        <p class="text-lg lg:text-xl mb-8 text-gray-200 leading-relaxed">
                            We are HackerForensics Solutions – your trusted partner in cybersecurity excellence. 
                            We transform complex digital threats into manageable security strategies that protect 
                            what matters most to your business.
                        </p>
                        <div class="flex flex-col sm:flex-row gap-4">
                            <a href="<?php echo esc_url(home_url('/services')); ?>" 
                               class="bg-accent text-white px-8 py-4 rounded-lg font-semibold hover:bg-opacity-90 transform hover:scale-105 transition-all duration-300 text-center focus:outline-none focus:ring-2 focus:ring-accent focus:ring-offset-2 focus:ring-offset-primary"
                               aria-label="Learn about our cybersecurity services">
                                Discover Our Solutions
                            </a>
                            <a href="mailto:info@hackersforensics.co.zw" 
                               class="border-2 border-white text-white px-8 py-4 rounded-lg font-semibold hover:bg-accent hover:text-primary transition-all duration-300 text-center focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-primary"
                               aria-label="Get in touch with our security experts">
                                Get Expert Consultation
                            </a>
                        </div>
                    </div>
                    <div class="">
                        <div class="relative">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/abouthero.png" 
                                 alt="Cybersecurity professional analyzing threat data on multiple monitors" 
                                 class="rounded-2xl shadow-2xl floating"
                                 loading="lazy">
                            <div class="absolute -bottom-6 -right-6 bg-accent text-white p-6 rounded-2xl shadow-xl">
                                <div class="text-2xl font-bold">24/7</div>
                                <div class="text-sm">Protection</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

 <!-- Who We Are Section -->
        <section class="py-10 bg-white" aria-label="About HackerForensics Solutions">
            <div class="container mx-auto px-4 lg:px-8">
                <div class="grid lg:grid-cols-2 gap-8 items-center">
                    <div class="">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/abouthero2.png" 
                             alt="Professional cybersecurity team collaborating on security solutions" 
                             class="rounded-2xl shadow-2xl hover-lift"
                             loading="lazy">
                    </div>
                    <div class="fade-in">
                        <h2 class="dm-serif text-4xl lg:text-5xl font-bold text-primary mb-2">
                            Who We Are
                        </h2>
                        <div class="space-y-6 text-gray-700 text-lg leading-relaxed">
                            <p>
                                At HackerForensics Solutions, we stand as guardians of the digital realm, 
                                protecting businesses from the ever-evolving landscape of cyber threats. 
                                We're not just another cybersecurity firm – we're your strategic partners 
                                in building a resilient digital future.
                            </p>
                            <p>
                                Our comprehensive approach combines cutting-edge technology with deep 
                                industry expertise. We specialize in <strong class="text-primary">risk assessment, 
                                digital forensics, and cyber risk management</strong>, delivering solutions 
                                that are both sophisticated and practical.
                            </p>
                            <p>
                                What sets us apart is our commitment to understanding your unique business 
                                challenges. We don't believe in one-size-fits-all solutions. Instead, 
                                we craft tailored security strategies that protect your operations, 
                                safeguard your data, and preserve your reputation.
                            </p>
                        </div>
                        <div class="mt-10 flex flex-wrap gap-4">
                            <div class="bg-gray-200 px-6 py-3 rounded-sm">
                                <span class="text-primary font-semibold">Risk Assessment</span>
                            </div>
                            <div class="bg-gray-200 px-6 py-3 rounded-sm">
                                <span class="text-primary font-semibold">Digital Forensics</span>
                            </div>
                            <div class="bg-gray-200 px-6 py-3 rounded-sm">
                                <span class="text-primary font-semibold">Cyber Risk Management</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
</section>

     <!-- Mission & Vision Section -->
        <section class="py-10 bg-gray-50" aria-label="Our mission and vision">
            <div class="container mx-auto px-4 lg:px-8">
                <div class="text-center mb-2 fade-in">
                    <h2 class="dm-serif text-4xl lg:text-5xl font-bold text-primary mb-2">
                        Our Purpose & Direction
                    </h2>
                    <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                        Every decision we make, every solution we create, and every relationship we build 
                        is guided by our core mission and vision for a secure digital future.
                    </p>
                </div>

                <div class="grid md:grid-cols-2 gap-4">
                    <!-- Mission Card -->
                    <div class="bg-white rounded-2xl p-10 shadow-xl hover-lift scale-in">
                        <div class="mb-8">
                            <div class="w-16 h-16 bg-accent rounded-2xl flex items-center justify-center mb-2">
                                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <h3 class="dm-serif text-3xl font-bold text-primary mb-2">Our Mission</h3>
                        </div>
                        <p class="text-gray-700 text-lg leading-relaxed mb-2">
                            To empower businesses with the <strong class="text-primary">knowledge, tools, and strategies</strong> 
                            needed to achieve lasting cyber resilience. We aim to be the first choice for 
                            organizations seeking reliable protection and guidance in today's ever-changing digital landscape.
                        </p>
                        <p class="text-gray-600">
                            We believe that cybersecurity shouldn't be a barrier to innovation – it should be 
                            the foundation that enables your business to thrive confidently in the digital age.
                        </p>
                    </div>

                    <!-- Vision Card -->
                    <div class="bg-white rounded-2xl p-10 shadow-xl hover-lift scale-in">
                        <div class="mb-8">
                            <div class="w-16 h-16 bg-primary rounded-2xl flex items-center justify-center mb-2">
                                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                </svg>
                            </div>
                            <h3 class="dm-serif text-3xl font-bold text-primary mb-2">Our Vision</h3>
                        </div>
                        <p class="text-gray-700 text-lg leading-relaxed mb-2">
                            A secure digital future where businesses can embrace technology with confidence, 
                            knowing that their data, systems, and people are fully protected.
                        </p>
                        <p class="text-gray-600">
                            We envision a world where cybersecurity is seamlessly integrated into business 
                            operations, enabling organizations to innovate without fear and grow without limits.
                        </p>
                    </div>
                </div>
            </div>
        </section>


        <!-- Core Values Section -->
        <section class="py-10 bg-white" aria-label="Our core values">
            <div class="container mx-auto px-4 lg:px-8">
                <div class="text-center mb-8 fade-in">
                    <h2 class="dm-serif text-4xl lg:text-5xl font-bold text-primary mb-2">
                        Our Core Values
                    </h2>
                    <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                        These fundamental principles shape how we work, serve our clients, and contribute 
                        to a more secure digital world.
                    </p>
                </div>

                <div class="grid md:grid-cols-3 gap-8">
                    <!-- Client-Centered -->
                    <div class="text-center group hover-lift scale-in">
                        <div class="w-20 h-20 bg-gradient-to-br from-primary to-accent rounded-3xl mx-auto mb-8 flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                            <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                            </svg>
                        </div>
                        <h3 class="dm-serif text-2xl font-bold text-primary mb-2">Client-Centered</h3>
                        <p class="text-gray-700 text-lg leading-relaxed">
                            Every solution we design revolves around your unique business needs. 
                            We take time to understand your challenges, goals, and industry requirements 
                            to deliver cybersecurity solutions that truly fit your organization.
                        </p>
                    </div>

                    <!-- Future-Focused -->
                    <div class="text-center group hover-lift scale-in">
                        <div class="w-20 h-20 bg-gradient-to-br from-accent to-primary rounded-3xl mx-auto mb-8 flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                            <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                            </svg>
                        </div>
                        <h3 class="dm-serif text-2xl font-bold text-primary mb-2">Future-Focused</h3>
                        <p class="text-gray-700 text-lg leading-relaxed">
                            We don't just respond to today's threats – we anticipate tomorrow's challenges. 
                            Our proactive approach ensures your security measures evolve with emerging threats, 
                            keeping you protected ahead of time.
                        </p>
                    </div>

                    <!-- Resource-Driven -->
                    <div class="text-center group hover-lift scale-in">
                        <div class="w-20 h-20 bg-gradient-to-br from-primary to-accent rounded-3xl mx-auto mb-8 flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                            <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                            </svg>
                        </div>
                        <h3 class="dm-serif text-2xl font-bold text-primary mb-2">Resource-Driven</h3>
                        <p class="text-gray-700 text-lg leading-relaxed">
                            We're equipped with cutting-edge tools, skilled experts, and innovative solutions. 
                            Our investment in advanced resources ensures you receive the most effective 
                            and efficient cybersecurity services available.
                        </p>
                    </div>
                </div>
            </div>
        </section>


  <!-- Team Excellence Section -->
        <section class="py-10 bg-gray-50" aria-label="Our team and expertise">
            <div class="container mx-auto px-4 lg:px-8">
                <div class="grid lg:grid-cols-2 gap-16 items-center">
                    <div class="fade-in">
                        <h2 class="dm-serif text-4xl lg:text-5xl font-bold text-primary mb-8">
                            Expert Team, <span class="gradient-text">Proven Results</span>
                        </h2>
                        <div class="space-y-6 text-gray-700 text-lg leading-relaxed">
                            <p>
                                Our strength lies in our people. Every member of the HackerForensics team 
                                brings years of specialized experience, industry certifications, and a 
                                passion for cybersecurity excellence.
                            </p>
                            <p>
                                From certified ethical hackers to forensic analysts, from risk management 
                                specialists to incident response experts, our diverse team ensures 
                                comprehensive coverage of all your cybersecurity needs.
                            </p>
                            <p>
                                We stay ahead of the curve through continuous learning, industry partnerships, 
                                and hands-on experience with the latest threats and defense technologies.
                            </p>
                        </div>
                        <div class="mt-10">
                            <a href="/pages/services.html" 
                               class="inline-flex items-center bg-primary text-white px-8 py-4 rounded-lg font-semibold hover:bg-opacity-90 transform hover:scale-105 transition-all duration-300 focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2"
                               aria-label="Meet our cybersecurity experts">
                                Our Business Solutions
                                <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                                </svg>
                            </a>
                        </div>
                    </div>
                    <div class="">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/abouteam.png" 
                             alt="Diverse team of cybersecurity professionals working together" 
                             class="rounded-2xl shadow-2xl hover-lift"
                             loading="lazy">
                    </div>
                </div>
            </div>
        </section>
<!-- CTA Section -->
<section class="py-20 bg-primary text-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="dm-serif text-4xl font-bold mb-6">Partner With Us</h2>
        <p class="text-xl text-gray-200 mb-8">
            Ready to work with a team that puts your security first? Let's discuss how we can protect and empower your organization.
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="<?php echo esc_url(home_url('/contact')); ?>" 
               class="bg-[#21B0C7] text-white px-8 py-4 rounded-sm font-semibold hover:bg-white hover:text-[#02355B] transition-all duration-300">
                Get in Touch
            </a>
            <a href="<?php echo esc_url(home_url('/services')); ?>" 
               class="border-2 border-[#21B0C7] text-[#21B0C7] px-8 py-4 rounded-sm font-semibold hover:bg-[#21B0C7] hover:text-white transition-all duration-300">
                View Our Services
            </a>
        </div>
    </div>
</section>

<?php get_footer(); ?>