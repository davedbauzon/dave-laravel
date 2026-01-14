@extends('layouts.app')

@section('content')
    <!-- Hero Section -->
    <section id="hero" class="hero section">

        <div class="container">
            <div class="row g-0 align-items-center">
                <div class="col-lg-6 hero-content" data-aos="fade-right" data-aos-delay="100">
                    <div class="content-wrapper">
                        <h1 class="hero-title">Innovative <span class="typed"
                                data-typed-items="Developer, Engineer, Creator, Designer"></span></h1>
                        <p class="lead">I craft engaging digital experiences with a focus on clean design and smart solutions, turning ideas into elegant, functional products.</p>

                        <div class="hero-stats" data-aos="fade-up" data-aos-delay="200">
                            <div class="stat-item">
                                <span class="purecounter" data-purecounter-start="0" data-purecounter-end="50"
                                    data-purecounter-duration="2">0</span>
                                <span class="stat-label">Projects Completed</span>
                            </div>
                            <div class="stat-item">
                                <span class="purecounter" data-purecounter-start="0" data-purecounter-end="{{$user?->experience ? intval($user->experience) : 0}}"
                                    data-purecounter-duration="2">0</span>
                                <span class="stat-label">Years Experience</span>
                            </div>
                            <div class="stat-item">
                                <span class="purecounter" data-purecounter-start="0" data-purecounter-end="20"
                                    data-purecounter-duration="2">0</span>
                                <span class="stat-label">Happy Clients</span>
                            </div>
                        </div>

                        <div class="hero-actions" data-aos="fade-up" data-aos-delay="300">
                            <a href="#portfolio" class="btn btn-primary">View My Work</a>
                            <a href="#contact" class="btn btn-outline">Get In Touch</a>
                        </div>

                        <div class="social-links" data-aos="fade-up" data-aos-delay="400">
                            @if($setting?->fb_url)
                                <a href="{{ $setting->fb_url }}" target="_blank" rel="noopener">
                                    <i class="bi bi-facebook"></i>
                                </a>
                            @endif

                            @if($setting?->linkedin_url)
                                <a href="{{ $setting->linkedin_url }}" target="_blank" rel="noopener">
                                    <i class="bi bi-linkedin"></i>
                                </a>
                            @endif

                            @if($setting?->github_url)
                                <a href="{{ $setting->github_url }}" target="_blank" rel="noopener">
                                    <i class="bi bi-github"></i>
                                </a>
                            @endif

                            @if($setting?->freelance_url && $setting->freelance_url !== '#li')
                                <a href="{{ $setting->freelance_url }}" target="_blank" rel="noopener">
                                    <i class="bi bi-briefcase"></i>
                                </a>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="col-lg-6 hero-image" data-aos="fade-left" data-aos-delay="200">
                    <div class="image-container">
                        <div class="floating-elements">
                            <div class="floating-card card-1" data-aos="zoom-in" data-aos-delay="300">
                                <i class="bi bi-palette"></i>
                                <span>User Experience</span>
                            </div>
                            <div class="floating-card card-2" data-aos="zoom-in" data-aos-delay="400">
                                <i class="bi bi-code-slash"></i>
                                <span>Frontend & Backend</span>
                            </div>
                            <div class="floating-card card-3" data-aos="zoom-in" data-aos-delay="500">
                                <i class="bi bi-lightning"></i>
                                <span>Smart Solutions</span>
                            </div>
                        </div>
                        <img src="{{ $user->profile_pic ? asset('storage/' . $user->profile_pic) : ''}}" alt="Portfolio Hero" class="img-fluid hero-main-image">
                        <div class="image-overlay"></div>
                    </div>
                </div>

            </div>
        </div>

    </section><!-- /Hero Section -->

    <!-- About Section -->
    <section id="about" class="about section">

        <!-- Section Title -->
        <div class="container section-title">
            <h2>About</h2>
            <p>Passionate about creating meaningful digital experiences.</p>
        </div><!-- End Section Title -->

        <div class="container" data-aos="fade-up" data-aos-delay="100">

            <div class="row align-items-center">

                <div class="col-lg-5" data-aos="fade-right" data-aos-delay="200">
                    <div class="profile-image-wrapper">
                        <div class="profile-image">
                            <img src="{{ $setting->about_photo ? asset('storage/' . $setting->about_photo) : ''}}" alt="Profile" class="img-fluid">
                        </div>
                        <div class="signature-section">
                            <h3>{{$setting->about_title}}</h3>
                            <p class="quote">From frontend experiences to backend architecture, I build solutions that work end to end.</p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-7" data-aos="fade-left" data-aos-delay="300">
                    <div class="about-content">
                        <div class="intro">
                            <h2>Hi, I'm {{$user->name}} - {{$setting->about_title}}</h2>
                            <p>{{$setting->about_description}}</p>
                        </div>

                        <div class="skills-grid">
                            <div class="skill-item" data-aos="zoom-in" data-aos-delay="400">
                                <div class="skill-icon">
                                    <i class="bi bi-palette"></i>
                                </div>
                                <h4>UI/UX Design</h4>
                                <p>Designing intuitive, responsive interfaces that enhance user experience.</p>
                            </div>
                            <div class="skill-item" data-aos="zoom-in" data-aos-delay="450">
                                <div class="skill-icon">
                                    <i class="bi bi-code-slash"></i>
                                </div>
                                <h4>Full Stack Development</h4>
                                <p>Building scalable web applications using modern frontend and backend technologies.</p>
                            </div>
                            <div class="skill-item" data-aos="zoom-in" data-aos-delay="500">
                                <div class="skill-icon">
                                    <i class="bi bi-server"></i>
                                </div>
                                <h4>Backend & Databases</h4>
                                <p>Creating robust APIs and managing data efficiently for high-performance apps.</p>
                            </div>
                        </div>

                        <div class="journey-timeline" data-aos="fade-up" data-aos-delay="300">
                            <div class="timeline-item">
                                <div class="year">2017</div>
                                <div class="description">Graduated with Bachelor of Science in Computer Science
                                </div>
                            </div>
                            <div class="timeline-item">
                                <div class="year">2017</div>
                                <div class="description">Joined RubySourcing as Junior Frontend Developer</div>
                            </div>
                            <div class="timeline-item">
                                <div class="year">2026</div>
                                <div class="description">Launched freelance career specializing in creative web solutions
                                </div>
                            </div>
                        </div>

                        <div class="cta-section" data-aos="fade-up" data-aos-delay="400">
                            <div class="fun-fact">
                                <span class="emoji">☕</span>
                                <span class="text">Coffee-fueled designer based in Philippines</span>
                            </div>
                            <div class="action-buttons">
                                <a href="#portfolio" class="btn btn-primary">View My Work</a>
                                <a href="{{ asset('import/resume/Krayven Dave Bauzon Resume.pdf') }}" class="btn btn-outline" download="Krayven_Bauzon_Resume.pdf">Download Resume</a>
                            </div>
                        </div>

                    </div>
                </div>

            </div>

        </div>

    </section><!-- /About Section -->

    <!-- Skills Section -->
    <section id="skills" class="skills section">

        <div class="container" data-aos="fade-up" data-aos-delay="100">

            <div class="row">
                <div class="col-lg-8">
                    <div class="skills-grid">
                        <div class="row g-4">
                            @php
                                $categoryIcons = [
                                    'Frontend Development' => 'bi-code-slash',
                                    'Backend Development' => 'bi-server',
                                    'Design & Tools' => 'bi-palette',
                                    'Cloud & DevOps' => 'bi-cloud',
                                ];
                            @endphp

                            @foreach($skills as $category => $skillsInCategory)
                                <div class="col-md-6" data-aos="flip-left" data-aos-delay="{{ 200 + $loop->index * 100 }}">
                                    <div class="skill-card">
                                        <div class="skill-header">
                                            <i class="bi {{ $categoryIcons[$category] ?? 'bi-star' }}"></i>
                                            <h3>{{ $category }}</h3>
                                        </div>
                                        <div class="skills-animation">
                                            @foreach($skillsInCategory as $skill)
                                                <div class="skill-item">
                                                    <div class="skill-info">
                                                        <span class="skill-name">{{ $skill->name }}</span>
                                                        <span class="skill-percentage">{{ $skill->percent }}%</span>
                                                    </div>
                                                    <div class="skill-bar progress">
                                                        <div class="progress-bar" role="progressbar"
                                                            aria-valuenow="{{ $skill->percent }}"
                                                            aria-valuemin="0"
                                                            aria-valuemax="100"
                                                            style="width: {{ $skill->percent }}%;"></div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div><!-- End Skill Card -->
                                </div>
                            @endforeach
                        </div>
                    </div><!-- End Skills Grid -->
                </div>

                <div class="col-lg-4">
                    <div class="skills-summary" data-aos="fade-left" data-aos-delay="200">
                        <h3>Professional Expertise</h3>
                        <p>Senior Full Stack Developer with 7+ years of experience in PHP, Laravel, Wordpress, Codeigniter, MySQL, and React. Skilled in building scalable web applications, leading projects, and optimizing system performance while collaborating with cross-functional teams.</p>

                        <div class="summary-stats">
                            <div class="stat-item" data-aos="zoom-in" data-aos-delay="300">
                                <div class="stat-circle">
                                    <i class="bi bi-trophy"></i>
                                </div>
                                <div class="stat-info">
                                    <span class="stat-number">{{$user->experience}}+</span>
                                    <span class="stat-label">Years Experience</span>
                                </div>
                            </div>

                            <div class="stat-item" data-aos="zoom-in" data-aos-delay="400">
                                <div class="stat-circle">
                                    <i class="bi bi-diagram-3"></i>
                                </div>
                                <div class="stat-info">
                                    <span class="stat-number">50+</span>
                                    <span class="stat-label">Projects Completed</span>
                                </div>
                            </div>

                            <div class="stat-item" data-aos="zoom-in" data-aos-delay="500">
                                <div class="stat-circle">
                                    <i class="bi bi-people"></i>
                                </div>
                                <div class="stat-info">
                                    <span class="stat-number">20+</span>
                                    <span class="stat-label">Happy Clients</span>
                                </div>
                            </div>
                        </div>

                        <div class="skills-badges" data-aos="fade-up" data-aos-delay="600">
                            <h4>Expertise</h4>
                            <div class="badge-list">
                                <div class="skill-badge">PHP</div>
                                <div class="skill-badge">Laravel</div>
                                <div class="skill-badge">Wordpress</div>
                                <div class="skill-badge">Codeigniter</div>
                            </div>
                        </div>
                    </div><!-- End Skills Summary -->
                </div>
            </div>

        </div>

    </section><!-- /Skills Section -->

    <!-- Resume Section -->
    <section id="resume" class="resume section">

        <!-- Section Title -->
        <div class="container section-title">
            <h2>Careers</h2>
            <p>Experienced in delivering quality projects across web and software development.</p>
        </div><!-- End Section Title -->

        <div class="container" data-aos="fade-up" data-aos-delay="100">

            <div class="row">
                <!-- Professional Experience -->
                <div class="col-lg-6" data-aos="fade-right" data-aos-delay="200">
                    <div class="experience-section">
                        <div class="section-header">
                            <h2><i class="bi bi-briefcase"></i> Professional Journey</h2>
                            <p class="section-subtitle">
                                Over the years, I have contributed to diverse projects and honed my expertise.
                            </p>
                        </div>

                        <div class="experience-cards">
                            @foreach($experiences as $experience)
                                <div class="experience-card" data-aos="zoom-in" data-aos-delay="{{ 300 + $loop->index * 100 }}">
                                    <div class="card-header">
                                        <div class="role-info">
                                            <h3>{{ $experience->title }}</h3>
                                            <h4>{{ $experience->association }}</h4>
                                        </div>
                                        <span class="duration">{{ $experience->from }} - {{ $experience->to }}</span>
                                    </div>
                                    <div class="card-body">
                                        <p>{{ $experience->description }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Education Timeline -->
                <div class="col-lg-6" data-aos="fade-left" data-aos-delay="200">
                    <div class="education-section">
                        <div class="section-header">
                            <h2><i class="bi bi-mortarboard"></i> Academic Excellence</h2>
                            <p class="section-subtitle">
                                Strong academic foundation with focus on practical skills and continuous learning.
                            </p>
                        </div>

                        <div class="education-timeline">
                            <div class="timeline-track"></div>

                            @foreach($educations as $education)
                                <div class="education-item" data-aos="slide-up" data-aos-delay="{{ 300 + $loop->index * 100 }}">
                                    <div class="timeline-marker"></div>
                                    <div class="education-content">
                                        <div class="degree-header">
                                            <h3>{{ $education->title }}</h3>
                                            <span class="year">{{ $education->from }} - {{ $education->to }}</span>
                                        </div>
                                        <h4 class="institution">{{ $education->association }}</h4>
                                        <p>{{ $education->description }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

        </div>

    </section><!-- /Resume Section -->

    <!-- Services Section -->
    <section id="services" class="services section">

        <div class="container section-title">
            <h2>Services</h2>
            <p>I provide a range of professional services to help bring your ideas to life efficiently and effectively.</p>
        </div>

        <div class="container" data-aos="fade-up" data-aos-delay="100">
            <div class="row g-4">
                @foreach($services as $service)
                    <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="{{ 100 * $loop->iteration }}">
                        <div class="service-item">
                            <div class="icon">
                                <i class="{{ $service->icon }}"></i>
                            </div>
                            <h3>{{ $service->name }}</h3>
                            <p>{{ $service->description }}</p>
                            <div class="card-links">
                                <a href="#" class="link-item">
                                    Learn More
                                    <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Portfolio Section -->
    <section id="portfolio" class="portfolio section">

        <!-- Section Title -->
        <div class="container section-title">
            <h2>Portfolio</h2>
            <p>A selection of my recent projects showcasing my skills and expertise.</p>
        </div>

        <div class="container-fluid" data-aos="fade-up" data-aos-delay="100">

            <div class="isotope-layout" data-default-filter="*" data-layout="masonry" data-sort="original-order">

                <!-- Portfolio Filters -->
                <ul class="portfolio-filters isotope-filters" data-aos="fade-up" data-aos-delay="200">
                    <li data-filter="*" class="filter-active">
                        <i class="bi bi-grid-3x3"></i> All Projects
                    </li>
                    @foreach($categories as $category)
                        <li data-filter=".filter-{{ strtolower($category->name) }}">
                            {{ $category->name }}
                        </li>
                    @endforeach
                </ul>

                <!-- Portfolio Items -->
                <div class="row g-4 isotope-container" data-aos="fade-up" data-aos-delay="300">
                    @foreach($portfolios as $portfolio)
                        <div class="col-xl-3 col-lg-4 col-md-6 portfolio-item isotope-item filter-{{ strtolower($portfolio->category->name) }}">
                            <article class="portfolio-entry">
                                <figure class="entry-image">
                                    <img src="{{ $portfolio->image ? asset('storage/' . $portfolio->image) : asset('img/portfolio/portfolio-ph.jpg') }}" 
                                        class="img-fluid" 
                                        alt="{{ $portfolio->title }}" 
                                        loading="lazy">
                                    <div class="entry-overlay">
                                        <div class="overlay-content">
                                            <div class="entry-meta">{{ $portfolio->category->name }}</div>
                                            <h3 class="entry-title">{{ $portfolio->title }}</h3>
                                            <div class="entry-links">
                                                <a href="{{ $portfolio->image ? asset('storage/' . $portfolio->image) : asset('img/portfolio/portfolio-ph.jpg') }}" 
                                                class="glightbox"
                                                data-gallery="portfolio-gallery-{{ strtolower($portfolio->category->name) }}"
                                                data-glightbox="title: {{ $portfolio->title }}">
                                                    <i class="bi bi-arrows-angle-expand"></i>
                                                </a>
                                                @if($portfolio->project_url)
                                                    <a href="{{ $portfolio->project_url }}" target="_blank">
                                                        <i class="bi bi-arrow-right"></i>
                                                    </a>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </figure>
                            </article>
                        </div>
                    @endforeach
                </div><!-- End Portfolio Container -->

            </div>

        </div>

    </section><!-- /Portfolio Section -->

    <!-- Testimonials Section -->
    <section id="testimonials" class="testimonials section">
        <!-- Section Title -->
        <div class="container section-title">
            <h2>Testimonials</h2>
            <p>Hear from our satisfied clients and collaborators about their experiences working with us. From web development to project management, our team consistently delivers excellence and innovation.</p>
        </div><!-- End Section Title -->

        <div class="container" data-aos="fade-up" data-aos-delay="100">

            <div class="row">
                <div class="col-12">
                    <div class="testimonials-container">
                        <div class="swiper testimonials-slider init-swiper" data-aos="fade-up" data-aos-delay="300">
                            <script type="application/json" class="swiper-config">
                                {
                                    "loop": true,
                                    "speed": 600,
                                    "autoplay": {
                                        "delay": 5000
                                    },
                                    "slidesPerView": 1,
                                    "spaceBetween": 30,
                                    "pagination": {
                                        "el": ".swiper-pagination",
                                        "type": "bullets",
                                        "clickable": true
                                    },
                                    "navigation": {
                                        "nextEl": ".swiper-button-next",
                                        "prevEl": ".swiper-button-prev"
                                    },
                                    "breakpoints": {
                                        "768": {
                                            "slidesPerView": 2
                                        },
                                        "992": {
                                            "slidesPerView": 3
                                        }
                                    }
                                }
                            </script>

                            <div class="swiper-wrapper">
                                @foreach($reviewers as $review)
                                    <div class="swiper-slide">
                                        <div class="testimonial-item">
                                            <div class="stars">
                                                <i class="bi bi-star-fill"></i>
                                                <i class="bi bi-star-fill"></i>
                                                <i class="bi bi-star-fill"></i>
                                                <i class="bi bi-star-fill"></i>
                                                <i class="bi bi-star-fill"></i>
                                            </div>
                                            <p>{{ $review->description }}</p>
                                            <div class="testimonial-profile">
                                                @if ($review && $review->image)
                                                <img src="{{ asset('storage/' . $review->image) }}" 
                                                    alt="{{ $review->name }}" 
                                                    class="img-fluid rounded-circle">
                                                @endif
                                                <div>
                                                    <h3>{{ $review->name }}</h3>
                                                    <h4>{{ $review->job }}</h4>
                                                </div>
                                            </div>
                                        </div>
                                    </div><!-- End testimonial item -->
                                @endforeach
                            </div>

                            <!-- Swiper Navigation Arrows -->
                            <div class="swiper-button-next"></div>
                            <div class="swiper-button-prev"></div>

                            <div class="swiper-pagination"></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-12 text-center" data-aos="fade-up">
                    <div class="overall-rating">
                        <div class="rating-number">4.8</div>
                        <div class="rating-stars">
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-half"></i>
                        </div>
                        <p>Based on {{ $reviewers->count() }} reviews</p>
                        <div class="rating-platforms">
                            <span>Goodreads</span>
                            <span>Amazon</span>
                            <span>Barnes &amp; Noble</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section><!-- /Testimonials Section -->

    <!-- Faq Section -->
    <section id="faq" class="faq section">

    <!-- Section Title -->
    <div class="container section-title">
        <h2>Frequently Asked Questions</h2>
        <p>Answers to common questions about my skills, workflow, and development approach</p>
    </div><!-- End Section Title -->

    <div class="container">
        <div class="row justify-content-center">
        <div class="col-lg-12" data-aos="fade-up" data-aos-delay="100">

            <div class="faq-container">

            <div class="faq-item faq-active">
                <h3>What technologies do you specialize in?</h3>
                <div class="faq-content">
                <p>
                    I specialize in full stack web development using PHP (Laravel, CodeIgniter, WordPress) on the backend and modern
                    JavaScript frameworks like React and Vue on the frontend. I also work extensively with REST APIs,
                    authentication systems, and MVC architecture.
                </p>
                </div>
                <i class="faq-toggle bi bi-chevron-right"></i>
            </div><!-- End Faq item-->

            <div class="faq-item">
                <h3>Can you build complete web applications from scratch?</h3>
                <div class="faq-content">
                <p>
                    Yes. I can handle the full development lifecycle — from planning and database design to backend logic,
                    frontend UI, API integration, deployment, and maintenance. I ensure the application is secure,
                    scalable, and responsive across all devices.
                </p>
                </div>
                <i class="faq-toggle bi bi-chevron-right"></i>
            </div><!-- End Faq item-->

            <div class="faq-item">
                <h3>Which frontend technologies do you use?</h3>
                <div class="faq-content">
                <p>
                    I use HTML, CSS, Bootstrap, and JavaScript to create responsive interfaces, along with React and Vue
                    for dynamic user experiences. I also work with jQuery and AJAX for seamless data interactions without
                    page reloads.
                </p>
                </div>
                <i class="faq-toggle bi bi-chevron-right"></i>
            </div><!-- End Faq item-->

            <div class="faq-item">
                <h3>How do you handle databases and performance optimization?</h3>
                <div class="faq-content">
                <p>
                    I work primarily with MySQL, focusing on efficient database design, query optimization, indexing,
                    and data integrity. I also handle backups, recovery strategies, and performance tuning to ensure
                    fast and reliable applications.
                </p>
                </div>
                <i class="faq-toggle bi bi-chevron-right"></i>
            </div><!-- End Faq item-->

            <div class="faq-item">
                <h3>What tools and platforms do you use in your workflow?</h3>
                <div class="faq-content">
                <p>
                    My workflow includes Git for version control, Visual Studio Code for development, Trello for task
                    management, and tools like cPanel, FileZilla, Navicat, and MySQL Workbench for server and database
                    management. I also work with WordPress and Node.js when required.
                </p>
                </div>
                <i class="faq-toggle bi bi-chevron-right"></i>
            </div><!-- End Faq item-->

            <div class="faq-item">
                <h3>Do you consider design, SEO, and cross-browser compatibility?</h3>
                <div class="faq-content">
                <p>
                    Absolutely. I use Figma and Photoshop for UI planning and basic design work, follow SEO best practices,
                    ensure cross-browser compatibility, and test across devices. I also apply system troubleshooting
                    skills to deliver stable and user-friendly solutions.
                </p>
                </div>
                <i class="faq-toggle bi bi-chevron-right"></i>
            </div><!-- End Faq item-->

            </div>

        </div><!-- End Faq Column-->
        </div>
    </div>

    </section><!-- /Faq Section -->

    <!-- Contact Section -->
    <section id="contact" class="contact section dark-background">
        <!-- Section Title -->
        <div class="container section-title">
            <h2>Contact</h2>
            <p>Have questions or want to work together? Reach out and let's connect!</p>
        </div><!-- End Section Title -->

        <div class="container" data-aos="fade-up" data-aos-delay="100">

            <div class="row g-4 g-lg-5">
                <div class="col-lg-5">
                    <div class="info-box" data-aos="fade-up" data-aos-delay="200">
                        <h3>Contact Info</h3>
                        <p>We’d love to hear from you! Whether it’s a project inquiry, collaboration, or just a hello, send us a message.</p>

                        <div class="info-item" data-aos="fade-up" data-aos-delay="300">
                            <div class="icon-box">
                                <i class="bi bi-geo-alt"></i>
                            </div>
                            <div class="content">
                                <h4>Adress</h4>
                                <p>{{$user?->address}}</p>
                            </div>
                        </div>

                        <div class="info-item" data-aos="fade-up" data-aos-delay="400">
                            <div class="icon-box">
                                <i class="bi bi-telephone"></i>
                            </div>
                            <div class="content">
                                <h4>Phone Number</h4>
                                <p>{{$user?->phone}}</p>
                            </div>
                        </div>

                        <div class="info-item" data-aos="fade-up" data-aos-delay="500">
                            <div class="icon-box">
                                <i class="bi bi-envelope"></i>
                            </div>
                            <div class="content">
                                <h4>Email Address</h4>
                                <p>{{$setting?->contact_mail}}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-7">
                    <div class="contact-form" data-aos="fade-up" data-aos-delay="300">
                        <h3>Get In Touch</h3>
                        <p>Fill out the form below with your details and we’ll get back to you within 24 hours. Let’s start something amazing!</p>

                        @if(session('message'))
                            <div class="alert alert-success text-center mb-4">
                                {{ session('message') }}
                            </div>
                        @endif

                        <form action="{{ route('contact') }}" method="POST" class="php-email-form" data-aos="fade-up" data-aos-delay="200">
                            @csrf
                            <div class="row gy-4">

                                <div class="col-md-6">
                                    <input type="text" name="name" class="form-control" placeholder="Your Name"
                                        required="">
                                </div>

                                <div class="col-md-6 ">
                                    <input type="email" class="form-control" name="email" placeholder="Your Email"
                                        required="">
                                </div>

                                <div class="col-12">
                                    <input type="text" class="form-control" name="subject" placeholder="Subject"
                                        required="">
                                </div>

                                <div class="col-12">
                                    <textarea class="form-control" name="message" rows="6" placeholder="Message" required=""></textarea>
                                </div>

                                <div class="col-12 text-center">
                                    <div class="loading">Loading</div>
                                    <div class="error-message"></div>
                                    <div class="sent-message">Your message has been sent. Thank you!</div>

                                    <button type="submit" class="btn">Send Message</button>
                                </div>

                            </div>
                        </form>

                    </div>
                </div>

            </div>

        </div>

    </section><!-- /Contact Section -->
@endsection
