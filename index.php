<?php get_header(); ?>

<!-- Hero Section -->
<section id="home" class="relative min-h-screen flex items-center justify-center overflow-hidden cyber-grid" role="banner">
    <main id="main-content">
        <div class="absolute inset-0 z-0">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/landingpage.png" 
                 alt="landing page background with cybersecurity theme" 
                 class="w-full h-full object-cover opacity-10">
            <div class="absolute inset-0 bg-slate-100 mix-blend-multiply"></div>
        </div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 py-32 md:py-32">
            <div class="grid lg:grid-cols-2 gap-12 items-center">
                <div class="slide-in-left">
                    <h2 class="dm-serif text-4xl lg:text-6xl font-bold mb-6" style="color: #02355B;">
                   Trusted Partner in 
                        <span class="typewriter block" style="color: #21B0C7;">Cybersecurity</span>
                    </h2>
                    <p class="text-xl text-gray-600 mb-8 leading-relaxed">
                        We safeguard businesses against the growing challenges of the digital age. Our comprehensive cybersecurity solutions protect your organization while enabling you to thrive securely in today's connected world.
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4">
                        <a href="#what-we-do" class="bg-primary hover:bg-[#21B0C7] text-white px-8 py-4 rounded-sm font-semibold text-center">
                            Explore Our Solutions
                        </a>
                        <a href="mailto:info@hackerforensic.co.zw" target="_blank" class="border-2 border-[#02355B] text-[#02355B] px-8 py-4 rounded-sm font-semibold hover:bg-[#02355B] hover:text-white transition-all duration-300 text-center">
                            Schedule Free Consultation
                        </a>
                    </div>
                </div>
                <div class="slide-in-right relative">
                    <div class="floating">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/HeroBanner.png" 
                             alt="Cybersecurity professional monitoring digital security systems" 
                             class="rounded-2xl shadow-2xl w-full h-96 object-cover">
                    </div>
                    <div class="absolute -bottom-4 -left-4 w-24 h-24 bg-[#21B0C7] rounded-sm pulse-glow flex items-center justify-center">
                        <span class="text-white text-3xl">🔒</span>
                    </div>
                </div>
            </div>
        </div>
    </main>
</section>

<!-- Who We Are Section -->
<section id="who-we-are" class="py-20 bg-primary" role="region" aria-labelledby="who-we-are-heading">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16 fade-in-up">
            <h2 id="who-we-are-heading" class="dm-serif text-4xl lg:text-5xl font-bold text-white mb-2">Who We Are</h2>
            <p class="text-xl text-gray-200 max-w-3xl mx-auto">
                We are cybersecurity specialists committed to protecting your digital assets and empowering your business to operate with confidence in an increasingly connected world.
            </p>
        </div>
        
        <div class="grid lg:grid-cols-2 gap-12 items-center">
            <div class="fade-in-up">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/aboutlanding.png" 
                     alt="Cybersecurity team collaborating on digital security solutions" 
                     class="rounded-2xl shadow-lg w-full h-96 object-cover">
            </div>
            <div class="fade-in-up">
                <div class="grid gap-8">
                    <div>
                        <h3 class="dm-serif text-2xl font-bold mb-2 text-white">Our Mission</h3>
                        <p class="text-gray-200 leading-relaxed">
                            To empower businesses with the knowledge, tools, and strategies needed to achieve lasting cyber resilience. We serve as your first line of defense, providing reliable protection and expert guidance in today's ever-evolving digital landscape.
                        </p>
                    </div>
                    <div>
                        <h3 class="dm-serif text-2xl font-bold mb-4 text-white">Our Vision</h3>
                        <p class="text-gray-200 leading-relaxed">
                            We envision a secure digital future where businesses can embrace technology with complete confidence, knowing their data, systems, and people are fully protected against emerging cyber threats.
                        </p>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="mt-20 grid md:grid-cols-3 gap-8">
            <div class="card-hover bg-gray-50 p-8 rounded-2xl text-center">
                <h3 class="dm-serif text-xl font-bold mb-2 text-primary">Client-Centered</h3>
                <p class="text-gray-600">Every solution is carefully designed around your unique business needs and challenges, ensuring maximum effectiveness and value.</p>
            </div>
            <div class="card-hover bg-gray-50 p-8 rounded-2xl text-center">
                <h3 class="dm-serif text-xl font-bold mb-2 text-primary">Future-Focused</h3>
                <p class="text-gray-600">We stay ahead of emerging threats and adapt our strategies to protect you before new challenges arise in the cyber landscape.</p>
            </div>
            <div class="card-hover bg-gray-50 p-8 rounded-2xl text-center">
                <h3 class="dm-serif text-xl font-bold mb-2 text-primary">Resource-Driven</h3>
                <p class="text-gray-600">Equipped with cutting-edge tools, skilled experts, and innovative solutions to tackle any cybersecurity challenge effectively.</p>
            </div>
        </div>
    </div>
</section>

<!-- What We Do Section -->
<section id="what-we-do" class="py-20 bg-slate-100" role="region" aria-labelledby="what-we-do-heading">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16 fade-in-up">
            <h2 id="what-we-do-heading" class="dm-serif text-4xl lg:text-5xl font-bold mb-6 text-primary">Our Business Solutions</h2>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                We provide comprehensive cybersecurity services that cover every aspect of digital protection, from prevention and assessment to incident response and recovery.
            </p>
        </div>
        
        <div class="grid lg:grid-cols-2 xl:grid-cols-4 gap-8">
            <div class="xl:col-span-2">
                <div class="card-hover bg-white p-8 rounded-2xl shadow-lg h-full">
                    <div class="flex items-center mb-6">
                        <h3 class="dm-serif text-2xl font-bold text-primary">Cybersecurity Solutions</h3>
                    </div>
                    <p class="text-gray-600 font-medium mb-6">Comprehensive protection services to safeguard your organization against all types of cyber threats.</p>
                    <ul class="space-y-3 text-gray-600 font-regular">
                        <li class="flex items-center"><span class="text-[#21B0C7] mr-2">✓</span> Network Security & Intrusion Detection</li>
                        <li class="flex items-center"><span class="text-[#21B0C7] mr-2">✓</span> Application Security Assessments</li>
                        <li class="flex items-center"><span class="text-[#21B0C7] mr-2">✓</span> Cyber Threat Intelligence</li>
                        <li class="flex items-center"><span class="text-[#21B0C7] mr-2">✓</span> Employee Training & Security Awareness</li>
                        <li class="flex items-center"><span class="text-[#21B0C7] mr-2">✓</span> Penetration Testing & Vulnerability Assessments</li>
                    </ul>
                </div>
            </div>
            
            <div class="card-hover bg-white p-8 rounded-2xl shadow-lg">
                <div class="flex items-center mb-6">
                    <h3 class="dm-serif text-xl font-bold text-primary">Risk Management</h3>
                </div>
                <p class="text-gray-600 mb-6">Proactive strategies to identify and mitigate risks before they impact your business.</p>
                <ul class="space-y-2 text-sm text-gray-600">
                    <li class="flex items-center"><span class="text-[#21B0C7] mr-2">•</span> Risk Assessments</li>
                    <li class="flex items-center"><span class="text-[#21B0C7] mr-2">•</span> Policy Development</li>
                    <li class="flex items-center"><span class="text-[#21B0C7] mr-2">•</span> Compliance Frameworks</li>
                </ul>
            </div>
            
            <div class="card-hover bg-white p-8 rounded-2xl shadow-lg">
                <div class="flex items-center mb-6">
                    <h3 class="dm-serif text-xl font-bold text-primary">Digital Forensics</h3>
                </div>
                <p class="text-gray-600 mb-6">Swift incident response and investigation services to minimize impact and restore confidence.</p>
                <ul class="space-y-2 text-sm text-gray-600">
                    <li class="flex items-center"><span class="text-[#21B0C7] mr-2">•</span> Incident Response</li>
                    <li class="flex items-center"><span class="text-[#21B0C7] mr-2">•</span> Computer Forensics</li>
                    <li class="flex items-center"><span class="text-[#21B0C7] mr-2">•</span> Data Recovery</li>
                </ul>
            </div>
        </div>
        
        <div class="text-center mt-12">
            <a href="<?php echo esc_url(home_url('/contact')); ?>" class="bg-primary hover:bg-[#21B0C7] text-white px-8 py-4 rounded-sm font-semibold inline-block">
                Discuss Your Security Needs
            </a>
        </div>
    </div>
</section>

<!-- Why Choose Us Section -->
<section class="py-20 bg-accent/60" role="region" aria-labelledby="why-choose-heading">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16 fade-in-up">
            <h2 id="why-choose-heading" class="dm-serif text-4xl lg:text-5xl font-bold mb-6" style="color: #02355B;">Why Choose HackerForensics Solutions?</h2>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                We combine technical expertise with a deep understanding of business needs to deliver cybersecurity solutions that truly protect and empower your organization.
            </p>
        </div>
        
        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
            <div class="text-center card-hover bg-gray-50 p-6 rounded-2xl">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/reason 1.png" 
                     alt="Team of cybersecurity experts collaborating" 
                     class="w-full h-40 object-cover rounded-lg mb-4">
                <h3 class="dm-serif text-lg font-bold mb-2" style="color: #02355B;">Proven Expertise</h3>
                <p class="text-gray-600 text-sm">A team of highly skilled professionals dedicated to cybersecurity excellence and continuous learning.</p>
            </div>
            <div class="text-center card-hover bg-gray-50 p-6 rounded-2xl">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/reason 2.png" 
                     alt="Customized cybersecurity solutions planning" 
                     class="w-full h-40 object-cover rounded-lg mb-4">
                <h3 class="dm-serif text-lg font-bold mb-2" style="color: #02355B;">Tailored Solutions</h3>
                <p class="text-gray-600 text-sm">We customize every strategy to align perfectly with your business goals and security requirements.</p>
            </div>
            <div class="text-center card-hover bg-gray-50 p-6 rounded-2xl">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/reason 3.png" 
                     alt="Comprehensive cybersecurity protection layers" 
                     class="w-full h-40 object-cover rounded-lg mb-4">
                <h3 class="dm-serif text-lg font-bold mb-2" style="color: #02355B;">End-to-End Protection</h3>
                <p class="text-gray-600 text-sm">From prevention to response, we cover every layer of security your organization needs.</p>
            </div>
            <div class="text-center card-hover bg-gray-50 p-6 rounded-2xl">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/reason 4.png" 
                     alt="Dedicated cybersecurity support team" 
                     class="w-full h-40 object-cover rounded-lg mb-4">
                <h3 class="dm-serif text-lg font-bold mb-2" style="color: #02355B;">Trusted Support</h3>
                <p class="text-gray-600 text-sm">Dedicated help and training services to keep your team prepared and informed about security best practices.</p>
            </div>
        </div>
    </div>
</section>

<!-- Clients and Partners Section -->
<section class="py-20 bg-gray-50" role="region" aria-labelledby="clients-partners-heading">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16 fade-in-up">
            <h2 id="clients-partners-heading" class="dm-serif text-4xl lg:text-5xl font-bold mb-6" style="color: #02355B;">Our Clients & Partners</h2>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                We proudly serve organizations across various industries, from small businesses to large enterprises, helping them build robust cybersecurity defenses.
            </p>
        </div>
        
        <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-8 items-center">
            <div class="bg-white p-6 rounded-lg shadow-sm card-hover flex items-center justify-center h-20">
               <img src="<?php echo get_template_directory_uri(); ?>/assets/images/client 1.png" alt="">
            </div>
            <div class="bg-white p-6 rounded-lg shadow-sm card-hover flex items-center justify-center h-20">
               <img src="<?php echo get_template_directory_uri(); ?>/assets/images/client 2.png" alt="">
            </div>
            <div class="bg-white p-6 rounded-lg shadow-sm card-hover flex items-center justify-center h-20">
               <img src="<?php echo get_template_directory_uri(); ?>/assets/images/client 3.png" alt="">
            </div>
            <div class="bg-white p-6 rounded-lg shadow-sm card-hover flex items-center justify-center h-20">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/client 4.png" alt="">
            </div>
            <div class="bg-white p-6 rounded-lg shadow-sm card-hover flex items-center justify-center h-20">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/client 5.png" alt="">
            </div>
            <div class="bg-white p-6 rounded-lg shadow-sm card-hover flex items-center justify-center h-20">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/client_client 6.png" alt="">
            </div>
            <div class="bg-white p-6 rounded-lg shadow-sm card-hover flex items-center justify-center h-20">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/client_client 7.png" alt="">
            </div>
        </div>
        
        <div class="text-center mt-12">
            <p class="text-lg text-gray-600 mb-6">Join hundreds of satisfied clients who trust us with their cybersecurity needs.</p>
            <a href="mailto:info@hackersforensics.co.zw" target="_blank" class="btn-primary text-white px-8 py-4 rounded-sm font-semibold inline-block">
                Start Your Security Journey
            </a>
        </div>
    </div>
</section>

<!-- Get in Touch Section -->
<section id="get-in-touch" class="py-20 bg-[#02355B] text-white" role="region" aria-labelledby="get-in-touch-heading">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 id="get-in-touch-heading" class="dm-serif text-4xl lg:text-5xl font-bold mb-6">Ready to Secure Your Digital Future?</h2>
            <p class="text-xl text-blue-100 max-w-3xl mx-auto">
                Take the first step towards comprehensive cybersecurity protection. Our experts are ready to assess your needs and design a security strategy that fits your business perfectly.
            </p>
        </div>
        
        <div class="grid lg:grid-cols-3 gap-8">
            <div class="text-center card-hover bg-white/10 backdrop-blur-md p-8 rounded-2xl">
                <h3 class="dm-serif text-xl font-bold mb-4">General Enquiries</h3>
                <p class="text-blue-100 mb-4">Get in touch for cybersecurity consultations and general information about our services.</p>
                <a href="mailto:info@hackersforensics.co.zw" class="text-[#21B0C7] hover:text-white transition-colors duration-300 font-medium">
                    info@hackersforensics.co.zw
                </a>
            </div>
            
            <div class="text-center card-hover bg-white/10 backdrop-blur-md p-8 rounded-2xl">
                <h3 class="dm-serif text-xl font-bold mb-4">Training Programs</h3>
                <p class="text-blue-100 mb-4">Enhance your team's cybersecurity knowledge with our comprehensive training programs.</p>
                <a href="mailto:trainings@hackerforensics.co.zw" class="text-[#21B0C7] hover:text-white transition-colors duration-300 font-medium">
                    trainings@hackerforensics.co.zw
                </a>
            </div>
            
            <div class="text-center card-hover bg-white/10 backdrop-blur-md p-8 rounded-2xl">
                <h3 class="dm-serif text-xl font-bold mb-4">Emergency Support</h3>
                <p class="text-blue-100 mb-4">Need immediate assistance? Our help desk is here to provide rapid support when you need it most.</p>
                <a href="mailto:help@hackerforensics.co.zw" class="text-[#21B0C7] hover:text-white transition-colors duration-300 font-medium">
                    help@hackerforensics.co.zw
                </a>
            </div>
        </div>
        
        <div class="text-center mt-16">
            <div class="inline-block bg-white/10 backdrop-blur-sm p-8 rounded-2xl">
                <h3 class="dm-serif text-2xl font-bold mb-4">Start Your Security Assessment Today</h3>
                <p class="text-blue-100 mb-6 max-w-2xl">
                    Don't wait for a security incident to happen. Let us help you identify vulnerabilities and strengthen your defenses before threats become reality.
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="mailto:info@hackersforensics.co.zw?subject=Free Security Assessment" 
                       class="bg-[#21B0C7] text-white px-8 py-4 rounded-sm font-semibold hover:bg-white hover:text-[#02355B] transition-all duration-300">
                        Request Free Assessment
                    </a>
                    <a href="mailto:info@hackersforensics.co.zw?subject=Schedule Consultation" 
                       class="border-2 border-[#21B0C7] text-[#21B0C7] px-8 py-4 rounded-sm font-semibold hover:bg-[#21B0C7] hover:text-white transition-all duration-300">
                        Schedule Consultation
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php get_footer(); ?>