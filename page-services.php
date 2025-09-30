<?php
/**
 * Template Name: Services Page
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
                           Comprehensive Cybersecurity Solutions
                        </h1>
                        <p class="text-lg lg:text-xl mb-8 text-gray-200 leading-relaxed">
                    In today's digital landscape, protecting your business isn't just an option—it's essential. 
                    We provide complete cybersecurity solutions that keep your organization secure, compliant, 
                    and resilient against evolving threats.
                        </p>
                        <div class="flex flex-col sm:flex-row gap-4">
                            <a href="<?php echo esc_url(home_url('/about')); ?>" 
                               class="bg-accent text-white px-8 py-4 rounded-lg font-semibold hover:bg-opacity-90 transform hover:scale-105 transition-all duration-300 text-center focus:outline-none focus:ring-2 focus:ring-accent focus:ring-offset-2 focus:ring-offset-primary"
                               aria-label="Learn about our cybersecurity services">
                                Who We Are
                            </a>
                            <a href="mailto:info@hackerforensics.co.zw" 
                               class="border-2 border-white text-white px-8 py-4 rounded-lg font-semibold hover:bg-accent hover:text-primary transition-all duration-300 text-center focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-primary"
                               aria-label="Get in touch with our security experts">
                                Get Expert Consultation
                            </a>
                        </div>
                    </div>
                    <div class="">
                        <div class="relative">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/serviceshero.png" 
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

<!-- Main Services Overview -->
<section class="py-20 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16 fade-in-up">
            <h2 class="dm-serif text-4xl lg:text-5xl font-bold mb-6 text-primary">Cybersecurity Solutions</h2>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">
 We provide a comprehensive suite of services designed to safeguard your organization 
                    from every angle, ensuring your digital assets remain protected around the clock.
            </p>
        </div>
    </div>
</section>

 <!-- Cybersecurity Solutions Section -->
    <section class="py-10 px-4 sm:px-6 lg:px-8 bg-white" aria-labelledby="cybersecurity-solutions">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-16 slide-up">
                <h2 id="cybersecurity-solutions" class="dm-serif text-4xl md:text-5xl text-primary mb-6">
                    Cybersecurity Solutions
                </h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                    We provide a comprehensive suite of services designed to safeguard your organization 
                    from every angle, ensuring your digital assets remain protected around the clock.
                </p>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Network Security Card -->
                <div class="service-card p-8 rounded-2xl shadow-lg scale-hover slide-up">
                    <div class="w-16 h-16 bg-accent rounded-xl flex items-center justify-center mb-6 floating">
                        <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
                        </svg>
                    </div>
                    <h3 class="dm-serif text-2xl text-primary mb-4">Network Security & Intrusion Detection</h3>
                    <p class="text-gray-600 mb-6 leading-relaxed">
                        Protect your network infrastructure with advanced monitoring systems that detect and prevent unauthorized access attempts before they compromise your systems.
                    </p>
                </div>

                <!-- Application Security Card -->
                <div class="service-card p-8 rounded-2xl shadow-lg scale-hover slide-up">
                    <div class="w-16 h-16 bg-primary rounded-xl flex items-center justify-center mb-6 floating">
                        <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M20 6h-2.18c.11-.31.18-.65.18-1a2.996 2.996 0 0 0-5.5-1.65l-.5.67-.5-.68C10.96 2.54 10.05 2 9 2 7.34 2 6 3.34 6 5c0 .35.07.69.18 1H4c-1.11 0-1.99.89-1.99 2L2 19c0 1.11.89 2 2 2h16c1.11 0 2-.89 2-2V8c0-1.11-.89-2-2-2zm-5-2c.55 0 1 .45 1 1s-.45 1-1 1-1-.45-1-1 .45-1 1-1zM9 4c.55 0 1 .45 1 1s-.45 1-1 1-1-.45-1-1 .45-1 1-1z"/>
                        </svg>
                    </div>
                    <h3 class="dm-serif text-2xl text-primary mb-4">Application Security Assessments</h3>
                    <p class="text-gray-600 mb-6 leading-relaxed">
                        Comprehensive evaluation of your applications to identify vulnerabilities and ensure they meet the highest security standards throughout their lifecycle.
                    </p>
                </div>

                <!-- Threat Intelligence Card -->
                <div class="service-card p-8 rounded-2xl shadow-lg scale-hover slide-up">
                    <div class="w-16 h-16 bg-accent rounded-xl flex items-center justify-center mb-6 floating">
                        <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                        </svg>
                    </div>
                    <h3 class="dm-serif text-2xl text-primary mb-4">Cyber Threat Intelligence</h3>
                    <p class="text-gray-600 mb-6 leading-relaxed">
                        Stay ahead of emerging threats with our intelligence-driven approach that provides actionable insights to protect your organization proactively.
                    </p>
                </div>

                <!-- Employee Training Card -->
                <div class="service-card p-8 rounded-2xl shadow-lg scale-hover slide-up">
                    <div class="w-16 h-16 bg-primary rounded-xl flex items-center justify-center mb-6 floating">
                        <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M16 4c0-1.11.89-2 2-2s2 .89 2 2-.89 2-2 2-2-.89-2-2zm4 18v-6h2.5l-2.54-7.63A2.006 2.006 0 0 0 18.06 7c-.8 0-1.54.5-1.85 1.26l-1.92 5.75c-.15.45.15.99.64.99H16v6h4z"/>
                        </svg>
                    </div>
                    <h3 class="dm-serif text-2xl text-primary mb-4">Employee Training & Security Awareness</h3>
                    <p class="text-gray-600 mb-6 leading-relaxed">
                        Empower your team with comprehensive security training programs that transform your employees into your first line of defense against cyber threats.
                    </p>
                </div>

                <!-- Infrastructure Design Card -->
                <div class="service-card p-8 rounded-2xl shadow-lg scale-hover slide-up">
                    <div class="w-16 h-16 bg-accent rounded-xl flex items-center justify-center mb-6 floating">
                        <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/>
                        </svg>
                    </div>
                    <h3 class="dm-serif text-2xl text-primary mb-4">Security Infrastructure Design & Implementation</h3>
                    <p class="text-gray-600 mb-6 leading-relaxed">
                        Build robust security foundations with custom-designed infrastructure that scales with your business while maintaining the highest level of protection.
                    </p>
                </div>

                <!-- Penetration Testing Card -->
                <div class="service-card p-8 rounded-2xl shadow-lg scale-hover slide-up">
                    <div class="w-16 h-16 bg-primary rounded-xl flex items-center justify-center mb-6 floating">
                        <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M9 11H7v6h2v-6zm4 0h-2v6h2v-6zm4 0h-2v6h2v-6zm2.5-9H15V1c0-.55-.45-1-1-1h-4c-.55 0-1 .45-1 1v1H5.5c-.28 0-.5.22-.5.5s.22.5.5.5h1V19c0 1.1.9 2 2 2h8c1.1 0 2-.9 2-2V3h1c.28 0 .5-.22.5-.5s-.22-.5-.5-.5zM14 3V1.5h-4V3h4z"/>
                        </svg>
                    </div>
                    <h3 class="dm-serif text-2xl text-primary mb-4">Penetration Testing & Vulnerability Assessments</h3>
                    <p class="text-gray-600 mb-6 leading-relaxed">
                        Identify weaknesses before attackers do with comprehensive testing methodologies that simulate real-world attack scenarios and provide actionable remediation plans.
                    </p>
                </div>
            </div>

            <!-- CTA for Cybersecurity Solutions -->
            <div class="text-center mt-16">
                <a href="mailto:info@hackerforensics.co.zw" target="_blank" rel="noopener noreferrer">
                <button class="bg-accent text-white px-8 py-4 rounded-sm text-lg font-semibold hover:bg-primary transition-all duration-300 transform hover:scale-105 shadow-lg"
                        aria-label="Get started with our cybersecurity solutions">
                    Secure Your Business Today
                </button>
                </a>
            </div>
        </div>
    </section>

 <!-- Cyber Risk Management Section -->
    <section class="py-10 px-4 sm:px-6 lg:px-8 bg-gray-50" aria-labelledby="risk-management">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-16 slide-up">
                <h2 id="risk-management" class="dm-serif text-4xl md:text-5xl text-primary mb-6">
                    Cyber Risk Management
                </h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                    Proactive strategies designed to help your business stay ahead of risks, ensuring you're prepared 
                    for whatever challenges the digital landscape may bring.
                </p>
            </div>

            <div class="grid lg:grid-cols-2 gap-12 items-center">
                <div class="slide-up">
                    <div class="bg-white p-8 rounded-2xl shadow-lg">
                        <div class="space-y-8">
                            <div class="flex items-start space-x-4">
                                <div class="w-12 h-12 bg-accent rounded-lg flex items-center justify-center flex-shrink-0 icon-pulse">
                                    <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="dm-serif text-2xl text-primary mb-2">Comprehensive Risk Assessments</h3>
                                    <p class="text-gray-600">
                                        We conduct thorough evaluations of your current security posture, identifying potential vulnerabilities and providing clear, actionable recommendations for improvement.
                                    </p>
                                </div>
                            </div>

                            <div class="flex items-start space-x-4">
                                <div class="w-12 h-12 bg-primary rounded-lg flex items-center justify-center flex-shrink-0 icon-pulse">
                                    <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="dm-serif text-2xl text-primary mb-2">Policy Development & Compliance</h3>
                                    <p class="text-gray-600">
                                        We develop robust cybersecurity policies and compliance frameworks that align with both local and international standards, ensuring your organization meets all regulatory requirements.
                                    </p>
                                </div>
                            </div>

                            <div class="flex items-start space-x-4">
                                <div class="w-12 h-12 bg-accent rounded-lg flex items-center justify-center flex-shrink-0 icon-pulse">
                                    <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="dm-serif text-2xl text-primary mb-2">Security Controls Implementation</h3>
                                    <p class="text-gray-600">
                                        Implement and continuously monitor security controls that provide real-time protection while maintaining operational efficiency and user experience.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="slide-up">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/services2.png" 
                         alt="Professional team analyzing cybersecurity data and risk management strategies"
                         class="rounded-2xl shadow-2xl floating">
                </div>
            </div>

            <!-- CTA for Risk Management -->
            <div class="text-center mt-16">
                <a href="mailto:info@hackerforensics.co.zw" target="_blank" rel="noopener noreferrer">
                    <button class="bg-primary text-white px-8 py-4 rounded-sm text-lg font-semibold hover:bg-accent transition-all duration-300 transform hover:scale-105 shadow-lg"
                            aria-label="Start your risk assessment today">
                        Start Your Risk Assessment
                    </button>
                </a>
            </div>
        </div>
    </section>

     <!-- Digital Forensics Section -->
    <section class="py-10 px-4 sm:px-6 lg:px-8 bg-white" aria-labelledby="digital-forensics">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-16 slide-up">
                <h2 id="digital-forensics" class="dm-serif text-4xl md:text-5xl text-primary mb-6">
                    Digital Forensics & Incident Response
                </h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                    When security incidents occur, time is critical. Our expert team responds swiftly to minimize impact, 
                    preserve evidence, and restore your operations with confidence.
                </p>
            </div>

            <div class="grid md:grid-cols-2 gap-12 items-center mb-4">
                <div class="slide-up">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/services3.png" 
                         alt="Digital forensics expert analyzing computer systems for incident response"
                         class="rounded-2xl shadow-2xl floating">
                </div>

                <div class="slide-up">
                    <div class="space-y-8">
                        <div>
                            <h3 class="dm-serif text-2xl text-primary mb-4">24/7 Incident Response</h3>
                            <p class="text-gray-600 leading-relaxed">
                                Our emergency response team is available around the clock to handle security incidents. We follow established protocols to contain threats, assess damage, and begin recovery procedures immediately.
                            </p>
                        </div>

                        <div>
                            <h3 class="dm-serif text-2xl text-primary mb-4">Computer & Mobile Forensics</h3>
                            <p class="text-gray-600 leading-relaxed">
                                Advanced forensic techniques help us recover and analyze digital evidence from computers, mobile devices, and other digital storage media to understand the scope and nature of security incidents.
                            </p>
                        </div>

                        <div>
                            <h3 class="dm-serif text-2xl text-primary mb-4">Data Recovery & Digital Tracing</h3>
                            <p class="text-gray-600 leading-relaxed">
                                When data is compromised or lost, our recovery specialists work to restore your critical information while tracing the digital footprints of security incidents.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
                <div class="bg-gray-50 p-6 rounded-xl text-center scale-hover">
                    <div class="w-12 h-12 bg-accent rounded-sm flex items-center justify-center mx-auto mb-4">
                        <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                        </svg>
                    </div>
                    <h4 class="dm-serif text-lg text-primary mb-2">OSINT Investigations</h4>
                    <p class="text-gray-600 text-sm">Open source intelligence gathering and analysis</p>
                </div>

                <div class="bg-gray-50 p-6 rounded-xl text-center scale-hover">
                    <div class="w-12 h-12 bg-primary rounded-sm flex items-center justify-center mx-auto mb-4">
                        <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M7 4V2a1 1 0 0 1 2 0v2h6V2a1 1 0 0 1 2 0v2h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2z"/>
                        </svg>
                    </div>
                    <h4 class="dm-serif text-lg text-primary mb-2">Social Media Analysis</h4>
                    <p class="text-gray-600 text-sm">Comprehensive social media investigations and monitoring</p>
                </div>

                <div class="bg-gray-50 p-6 rounded-xl text-center scale-hover">
                    <div class="w-12 h-12 bg-accent rounded-sm flex items-center justify-center mx-auto mb-4">
                        <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                    </div>
                    <h4 class="dm-serif text-lg text-primary mb-2">Human Intelligence</h4>
                    <p class="text-gray-600 text-sm">Expert human intelligence support and analysis</p>
                </div>

                <div class="bg-gray-50 p-6 rounded-xl text-center scale-hover">
                    <div class="w-12 h-12 bg-primary rounded-sm flex items-center justify-center mx-auto mb-4">
                        <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                        </svg>
                    </div>
                    <h4 class="dm-serif text-lg text-primary mb-2">Evidence Preservation</h4>
                    <p class="text-gray-600 text-sm">Legal-grade evidence collection and preservation</p>
                </div>
            </div>

            <!-- Emergency Contact CTA -->
            <div class="mt-16 bg-red-50 border border-red-200 rounded-2xl p-8 text-center">
                <h3 class="dm-serif text-2xl text-red-600 mb-4">Security Emergency?</h3>
                <p class="text-gray-600 mb-6">If you're experiencing a security incident right now, contact our emergency response team immediately.</p>
                <a href="tel:+263773868314" class="inline-block mb-4">
                    <button class="bg-red-600 text-white px-8 py-4 rounded-sm text-lg font-semibold hover:bg-red-700 transition-all duration-300 transform hover:scale-105 shadow-lg"
                            aria-label="Contact emergency incident response team">
                        Emergency Response: +263 77 386 8314
                    </button>
                </a>
            </div>
        </div>
    </section>

        <!-- Secure Software Development Section -->
    <section class="py-10 px-4 sm:px-6 lg:px-8 bg-primary" aria-labelledby="software-development">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-16 slide-up">
                <h2 id="software-development" class="dm-serif text-4xl md:text-5xl text-white mb-2">
                    Secure Software Development
                </h2>
                <p class="text-xl text-gray-100 max-w-3xl mx-auto">
                    We design and build software solutions that are secure by design, incorporating security best practices 
                    from the ground up to protect your applications and user data.
                </p>
            </div>

            <div class="grid lg:grid-cols-2 gap-12">
                <!-- Web Application Development -->
                <div class="bg-white/10 backdrop-blur-lg rounded-2xl p-8 border border-white border-opacity-20 scale-hover slide-up">
                    <div class="w-16 h-16 bg-white/20 rounded-xl flex items-center justify-center mb-6">
                        <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M21 2H3c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h7l-2 3v1h8v-1l-2-3h7c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2zm0 12H3V4h18v10z"/>
                        </svg>
                    </div>
                    <h3 class="dm-serif text-3xl text-white mb-4">Web Application Development</h3>
                    <p class="text-gray-100 mb-6 leading-relaxed">
                        Our web applications are built with security as the foundation. We implement secure coding practices, 
                        input validation, authentication systems, and encryption to ensure your web presence is both powerful and protected.
                    </p>
                    <ul class="space-y-3 text-gray-100 mb-6">
                        <li class="flex items-center">
                            <svg class="w-5 h-5 mr-3 text-white" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                            </svg>
                            Secure authentication and authorization systems
                        </li>
                        <li class="flex items-center">
                            <svg class="w-5 h-5 mr-3 text-white" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                            </svg>
                            Data encryption and secure communication protocols
                        </li>
                        <li class="flex items-center">
                            <svg class="w-5 h-5 mr-3 text-white" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                            </svg>
                            Regular security audits and vulnerability assessments
                        </li>
                    </ul>
                    <a href="mailto:info@hackerforensics.co.zw" target="_blank" rel="noopener noreferrer">
                    <button class="text-white border border-white border-opacity-50 px-6 py-3 rounded-sm hover:bg-blue-100 hover:text-primary transition-all duration-300"
                            aria-label="Learn more about web application development">
                        Explore Web Solutions →
                    </button>
                    </a>
                </div>

                <!-- Mobile Application Development -->
                <div class="bg-white/10 backdrop-blur-lg rounded-2xl p-8 border border-white border/20 scale-hover slide-up">
                    <div class="w-16 h-16 bg-white/20 rounded-xl flex items-center justify-center mb-6">
                        <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M17 2H7c-1.1 0-2 .9-2 2v16c0 1.1.9 2 2 2h10c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2zm0 14H7V6h10v10z"/>
                        </svg>
                    </div>
                    <h3 class="dm-serif text-3xl text-white mb-4">Android Application Development</h3>
                    <p class="text-gray-100 mb-6 leading-relaxed">
                       We create secure, user-friendly Android applications that protect sensitive data while delivering exceptional user experiences. 
                        Our mobile solutions incorporate the latest security frameworks and best practices.
                    </p>
                    <ul class="space-y-3 text-gray-100 mb-6">
                        <li class="flex items-center">
                            <svg class="w-5 h-5 mr-3 text-white" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                            </svg>
                            Biometric authentication integration
                        </li>
                        <li class="flex items-center">
                            <svg class="w-5 h-5 mr-3 text-white" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                            </svg>
                            Secure data storage and transmission
                        </li>
                        <li class="flex items-center">
                            <svg class="w-5 h-5 mr-3 text-white" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                            </svg>
                            Anti-tampering and code obfuscation
                        </li>
                    </ul>
                    <a href="mailto:info@hackerforensics.co.zw" target="_blank" rel="noopener noreferrer">
                        <button class="text-white border border-white border-opacity-50 px-6 py-3 rounded-sm hover:bg-white hover:text-primary transition-all duration-300"
                                aria-label="Learn more about Android application development">
                            Explore Mobile Solutions →
                        </button>
                    </a>
                </div>
            </div>

            <!-- Development Process -->
            <div class="mt-16 bg-white/10 backdrop-blur-lg rounded-2xl p-8 border border-white border-opacity-20">
                <h3 class="dm-serif text-3xl text-white text-center mb-12">Our Secure Development Process</h3>
                <div class="grid md:grid-cols-4 gap-8">
                    <div class="text-center">
                        <div class="w-12 h-12 bg-white/20 rounded-sm flex items-center justify-center mx-auto mb-4">
                            <span class="text-white font-bold">1</span>
                        </div>
                        <h4 class="text-white font-semibold mb-2">Security Planning</h4>
                        <p class="text-gray-100 text-sm">Define security requirements and threat models from project inception</p>
                    </div>
                    <div class="text-center">
                        <div class="w-12 h-12 bg-white/20 rounded-sm flex items-center justify-center mx-auto mb-4">
                            <span class="text-white font-bold">2</span>
                        </div>
                        <h4 class="text-white font-semibold mb-2">Secure Coding</h4>
                        <p class="text-gray-100 text-sm">Implement security best practices throughout the development lifecycle</p>
                    </div>
                    <div class="text-center">
                        <div class="w-12 h-12 bg-white/20 rounded-sm flex items-center justify-center mx-auto mb-4">
                            <span class="text-white font-bold">3</span>
                        </div>
                        <h4 class="text-white font-semibold mb-2">Testing & Review</h4>
                        <p class="text-gray-100 text-sm">Comprehensive security testing and code reviews before deployment</p>
                    </div>
                    <div class="text-center">
                        <div class="w-12 h-12 bg-white/20 rounded-sm flex items-center justify-center mx-auto mb-4">
                            <span class="text-white font-bold">4</span>
                        </div>
                        <h4 class="text-white font-semibold mb-2">Ongoing Support</h4>
                        <p class="text-gray-100 text-sm">Continuous monitoring and updates to maintain security posture</p>
                    </div>
                </div>
            </div>

            <!-- Software Development CTA -->
            <div class="text-center mt-12">
                <a href="mailto:info@hackerforensics.co.zw" target="_blank" rel="noopener noreferrer">
                    <button class="bg-white text-primary px-8 py-4 rounded-sm text-lg font-semibold hover:bg-opacity-90 transition-all duration-300 transform hover:scale-105 shadow-lg"
                            aria-label="Start your secure software development project">
                        Start Your Secure Development Project
                    </button>
                </a>
            </div>
        </div>
    </section>


<!-- Service Process Section -->
<section class="py-20 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16 fade-in-up">
            <h2 class="dm-serif text-4xl lg:text-5xl font-bold mb-6 text-primary">Our Service Delivery Process</h2>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                A structured, proven approach to delivering exceptional cybersecurity services.
            </p>
        </div>
        
        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
            <div class="text-center fade-in-up">
                <div class="w-20 h-20 bg-primary rounded-full flex items-center justify-center mx-auto mb-4">
                    <span class="text-white text-2xl font-bold">1</span>
                </div>
                <h3 class="dm-serif text-xl font-bold mb-2 text-primary">Assessment</h3>
                <p class="text-gray-600">We begin by thoroughly understanding your environment, challenges, and security requirements.</p>
            </div>
            
            <div class="text-center fade-in-up">
                <div class="w-20 h-20 bg-accent rounded-full flex items-center justify-center mx-auto mb-4">
                    <span class="text-white text-2xl font-bold">2</span>
                </div>
                <h3 class="dm-serif text-xl font-bold mb-2 text-primary">Planning</h3>
                <p class="text-gray-600">We develop a customized strategy and roadmap tailored to your specific needs and goals.</p>
            </div>
            
            <div class="text-center fade-in-up">
                <div class="w-20 h-20 bg-primary rounded-full flex items-center justify-center mx-auto mb-4">
                    <span class="text-white text-2xl font-bold">3</span>
                </div>
                <h3 class="dm-serif text-xl font-bold mb-2 text-primary">Implementation</h3>
                <p class="text-gray-600">Our experts execute the plan with precision, keeping you informed throughout the process.</p>
            </div>
            
            <div class="text-center fade-in-up">
                <div class="w-20 h-20 bg-accent rounded-full flex items-center justify-center mx-auto mb-4">
                    <span class="text-white text-2xl font-bold">4</span>
                </div>
                <h3 class="dm-serif text-xl font-bold mb-2 text-primary">Monitoring</h3>
                <p class="text-gray-600">Continuous monitoring and support to ensure ongoing security and adapt to emerging threats.</p>
            </div>
        </div>
    </div>
</section>

<!-- Industries We Serve Section -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16 fade-in-up">
            <h2 class="dm-serif text-4xl lg:text-5xl font-bold mb-6 text-primary">Industries We Serve</h2>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                Our expertise spans across multiple sectors, providing industry-specific security solutions.
            </p>
        </div>
        
        <div class="grid md:grid-cols-3 lg:grid-cols-4 gap-6">
            <div class="bg-gray-50 p-6 rounded-xl border border-gray-200 hover:border-accent transition-colors">
                <h3 class="font-bold text-primary mb-2">Financial Services</h3>
                <p class="text-gray-600 text-sm">Banks, insurance, fintech</p>
            </div>
            <div class="bg-gray-50 p-6 rounded-xl border border-gray-200 hover:border-accent transition-colors">
                <h3 class="font-bold text-primary mb-2">Healthcare</h3>
                <p class="text-gray-600 text-sm">Hospitals, clinics, medical facilities</p>
            </div>
            <div class="bg-gray-50 p-6 rounded-xl border border-gray-200 hover:border-accent transition-colors">
                <h3 class="font-bold text-primary mb-2">Government</h3>
                <p class="text-gray-600 text-sm">Public sector organizations</p>
            </div>
            <div class="bg-gray-50 p-6 rounded-xl border border-gray-200 hover:border-accent transition-colors">
                <h3 class="font-bold text-primary mb-2">Education</h3>
                <p class="text-gray-600 text-sm">Schools, universities, institutions</p>
            </div>
            <div class="bg-gray-50 p-6 rounded-xl border border-gray-200 hover:border-accent transition-colors">
                <h3 class="font-bold text-primary mb-2">Retail & E-commerce</h3>
                <p class="text-gray-600 text-sm">Online and physical stores</p>
            </div>
            <div class="bg-gray-50 p-6 rounded-xl border border-gray-200 hover:border-accent transition-colors">
                <h3 class="font-bold text-primary mb-2">Manufacturing</h3>
                <p class="text-gray-600 text-sm">Industrial and production facilities</p>
            </div>
            <div class="bg-gray-50 p-6 rounded-xl border border-gray-200 hover:border-accent transition-colors">
                <h3 class="font-bold text-primary mb-2">Technology</h3>
                <p class="text-gray-600 text-sm">IT companies and startups</p>
            </div>
            <div class="bg-gray-50 p-6 rounded-xl border border-gray-200 hover:border-accent transition-colors">
                <h3 class="font-bold text-primary mb-2">Legal Services</h3>
                <p class="text-gray-600 text-sm">Law firms and legal professionals</p>
            </div>
        </div>
    </div>
</section>

<!-- Why Choose Our Services Section -->
<section class="py-20 bg-slate-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16 fade-in-up">
            <h2 class="dm-serif text-4xl lg:text-5xl font-bold mb-6 text-primary">Why Choose Our Services?</h2>
        </div>
        
        <div class="grid md:grid-cols-2 gap-8">
            <div class="bg-white p-8 rounded-2xl shadow-lg">
                <h3 class="dm-serif text-2xl font-bold mb-4 text-primary">Comprehensive Coverage</h3>
                <p class="text-gray-600 leading-relaxed">
                    From initial assessment to ongoing monitoring, we provide end-to-end security services that cover every aspect of your cybersecurity needs. You get a complete solution, not just pieces of a puzzle.
                </p>
            </div>
            
            <div class="bg-white p-8 rounded-2xl shadow-lg">
                <h3 class="dm-serif text-2xl font-bold mb-4 text-primary">Proven Methodologies</h3>
                <p class="text-gray-600 leading-relaxed">
                    Our services are built on industry best practices and internationally recognized frameworks. We use proven methodologies that deliver consistent, reliable results.
                </p>
            </div>
            
            <div class="bg-white p-8 rounded-2xl shadow-lg">
                <h3 class="dm-serif text-2xl font-bold mb-4 text-primary">Rapid Response</h3>
                <p class="text-gray-600 leading-relaxed">
                    When security incidents occur, every minute counts. Our incident response team is ready to act quickly, minimizing damage and accelerating recovery times.
                </p>
            </div>
            
            <div class="bg-white p-8 rounded-2xl shadow-lg">
                <h3 class="dm-serif text-2xl font-bold mb-4 text-primary">Scalable Solutions</h3>
                <p class="text-gray-600 leading-relaxed">
                    Whether you're a small business or large enterprise, our services scale to meet your needs. We grow with you, adapting our approach as your organization evolves.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-20 bg-primary text-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="dm-serif text-4xl font-bold mb-6">Ready to Enhance Your Security?</h2>
        <p class="text-xl text-gray-200 mb-8">
            Let's discuss which services best fit your organization's needs and create a customized security strategy.
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="mailto:info@hackersforensics.co.zw?subject=Service Inquiry" 
               class="bg-[#21B0C7] text-white px-8 py-4 rounded-sm font-semibold hover:bg-white hover:text-[#02355B] transition-all duration-300">
                Request a Consultation
            </a>
            <a href="<?php echo esc_url(home_url('/contact')); ?>" 
               class="border-2 border-[#21B0C7] text-[#21B0C7] px-8 py-4 rounded-sm font-semibold hover:bg-[#21B0C7] hover:text-white transition-all duration-300">
                Contact Us
            </a>
        </div>
    </div>
</section>

<?php get_footer(); ?>