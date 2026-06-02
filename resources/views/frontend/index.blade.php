@extends('layouts.app')

@section('title', 'Kasiye Taye - Professional ICT Specialist | Software Developer | Network Engineer')

@section('meta_description', 'Professional ICT specialist offering Software Development, Network Engineering, CCTV Installation, and Graphics Design services in Ethiopia. 5+ years experience.')

@section('content')
<!-- Hero Section -->
<section id="home" class="hero">
    <div class="container hero-content">
        <div class="row align-items-center min-vh-100">
            <div class="col-lg-7" data-aos="fade-right">
                <div class="badge bg-primary mb-3" style="border-radius: 50px; padding: 8px 20px;">
                    <i class="fas fa-code me-2"></i> Available for Work
                </div>
                <h1 class="glitch-text mb-3" data-text="Kasiye Taye">Kasiye Taye</h1>
                <div class="rotating-text mb-4" id="rotatingText"></div>
                <p class="lead text-white-50 mb-4">
                    An experienced ICT professional with expertise in Software Development, Network Administration, 
                    System Support, Graphics Design, and CCTV Installation. Over 5 years of experience delivering 
                    cutting-edge technology solutions.
                </p>
                <div class="d-flex gap-3 flex-wrap">
    <a href="{{ route('cv.download') }}" class="btn btn-primary-custom">
        <i class="fas fa-download me-2"></i>Download CV
    </a>
    <a href="#contact" class="btn btn-outline-light">
        <i class="fas fa-comment-dots me-2"></i>Hire Me
    </a>
</div>
                
                <!-- Stats -->
                <div class="row mt-5">
                    <div class="col-4">
                        <div class="stat-box">
                            <h3 class="counter" data-target="50">0</h3>
                            <p>Projects Completed</p>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="stat-box">
                            <h3 class="counter" data-target="5">0</h3>
                            <p>Years Experience</p>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="stat-box">
                            <h3 class="counter" data-target="100">0</h3>
                            <p>Happy Clients</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Profile Photo Section - Shows Kasiye's photo for all users -->
            <div class="col-lg-5 text-center" data-aos="fade-left">
                <div class="profile-wrapper">
                    <div class="profile-glow"></div>
                    
                    @php
                        // Get admin's profile photo (Kasiye's photo)
                        $adminPhoto = null;
                        $admin = \App\Models\User::where('is_admin', true)->first();
                        
                        if ($admin && $admin->profile_image && Storage::disk('public')->exists($admin->profile_image)) {
                            $adminPhoto = asset('storage/' . $admin->profile_image);
                        } elseif (file_exists(public_path('images/profile/kasiye.jpg'))) {
                            $adminPhoto = asset('images/profile/kasiye.jpg');
                        } elseif (file_exists(public_path('images/profile/profile-photo.jpg'))) {
                            $adminPhoto = asset('images/profile/profile-photo.jpg');
                        }
                    @endphp
                    
                    @if($adminPhoto)
                        <img src="{{ $adminPhoto }}" alt="Kasiye Taye" class="img-fluid profile-image">
                    @else
                        <div class="profile-placeholder">
                            <span>KT</span>
                        </div>
                    @endif
                    
                    <div class="social-icons">
                        <a href="https://www.linkedin.com/in/kasiye16/" class="social-icon" target="_blank" rel="noopener noreferrer">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                        <a href="https://github.com/kasiye12" class="social-icon" target="_blank" rel="noopener noreferrer">
                            <i class="fab fa-github"></i>
                        </a>
                        <a href="https://t.me/Kasiye33" class="social-icon" target="_blank" rel="noopener noreferrer">
                            <i class="fab fa-telegram"></i>
                        </a>
                        <a href="https://www.youtube.com/@KasuTechTips" class="social-icon" target="_blank" rel="noopener noreferrer">
                            <i class="fab fa-youtube"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- About Section -->
<section id="about" class="section py-5">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center mb-5" data-aos="fade-up">
                <h2 class="section-title">About <span class="text-primary">Me</span></h2>
                <p class="text-white-50">Get to know me better</p>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-6" data-aos="fade-right">
                <h3 class="mb-4">Who Am I?</h3>
                <p>I am a passionate and results-driven ICT professional with comprehensive expertise across multiple domains. My diverse skill set allows me to provide complete technology solutions from software development to network infrastructure and security systems.</p>
                
                <div class="info-box mt-4">
                    <div class="row">
                        <div class="col-md-6">
                            <p><i class="fas fa-user text-primary me-2"></i> <strong>Name:</strong> Kasiye Taye</p>
                            <p><i class="fas fa-map-marker-alt text-primary me-2"></i> <strong>Location:</strong> Addis Ababa, Ethiopia</p>
                            <p><i class="fas fa-graduation-cap text-primary me-2"></i> <strong>Education:</strong> BSc Computer Science</p>
                        </div>
                        <div class="col-md-6">
                            <p><i class="fas fa-envelope text-primary me-2"></i> <strong>Email:</strong> kasiye620@gmail.com</p>
                            <p><i class="fas fa-phone text-primary me-2"></i> <strong>Phone:</strong> +251 945393580</p>
                            <p><i class="fas fa-globe text-primary me-2"></i> <strong>Website:</strong> kasutechtips.com</p>
                        </div>
                    </div>
                </div>
                
                <!-- Download CV Button -->
                <div class="mt-4">
                    <a href="#" class="btn btn-primary-custom">
                        <i class="fas fa-download me-2"></i>Download Full CV
                    </a>
                    <a href="#contact" class="btn btn-outline-light ms-3">
                        <i class="fas fa-paper-plane me-2"></i>Hire Me
                    </a>
                </div>
            </div>
            <div class="col-lg-6" data-aos="fade-left">
                <h3 class="mb-4">What I Do?</h3>
                <div class="skills-grid">
                    <div class="skill-item mb-3">
                        <div class="d-flex justify-content-between">
                            <span><i class="fab fa-laravel text-primary me-2"></i>Laravel / PHP</span>
                            <span>90%</span>
                        </div>
                        <div class="skill-progress">
                            <div class="skill-progress-bar" data-width="90"></div>
                        </div>
                    </div>
                    <div class="skill-item mb-3">
                        <div class="d-flex justify-content-between">
                            <span><i class="fab fa-python text-primary me-2"></i>Python / Django</span>
                            <span>85%</span>
                        </div>
                        <div class="skill-progress">
                            <div class="skill-progress-bar" data-width="85"></div>
                        </div>
                    </div>
                    <div class="skill-item mb-3">
                        <div class="d-flex justify-content-between">
                            <span><i class="fas fa-network-wired text-primary me-2"></i>Network Engineering</span>
                            <span>88%</span>
                        </div>
                        <div class="skill-progress">
                            <div class="skill-progress-bar" data-width="88"></div>
                        </div>
                    </div>
                    <div class="skill-item mb-3">
                        <div class="d-flex justify-content-between">
                            <span><i class="fas fa-video text-primary me-2"></i>CCTV Installation</span>
                            <span>92%</span>
                        </div>
                        <div class="skill-progress">
                            <div class="skill-progress-bar" data-width="92"></div>
                        </div>
                    </div>
                    <div class="skill-item mb-3">
                        <div class="d-flex justify-content-between">
                            <span><i class="fas fa-paint-brush text-primary me-2"></i>Graphics Design</span>
                            <span>85%</span>
                        </div>
                        <div class="skill-progress">
                            <div class="skill-progress-bar" data-width="85"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Services Section with Swiper Carousel -->
<section id="services" class="section bg-gradient">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center mb-5" data-aos="fade-up">
                <h2 class="section-title">My <span class="text-primary">Services</span></h2>
                <p class="text-white-50">What I can do for you</p>
            </div>
        </div>
        <div class="swiper services-slider" data-aos="fade-up">
            <div class="swiper-wrapper">
                @foreach($services as $service)
                <div class="swiper-slide">
                    <div class="service-card">
                        <div class="service-icon">
                            <i class="{{ $service->icon }}"></i>
                        </div>
                        <h4>{{ $service->title }}</h4>
                        <p>{{ $service->description }}</p>
                        <a href="#contact" class="service-link">Learn More <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>
                @endforeach
            </div>
            <div class="swiper-pagination"></div>
        </div>
    </div>
</section>

<!-- Projects Section with Filtering -->
<section id="projects" class="section">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center mb-5" data-aos="fade-up">
                <h2 class="section-title">Recent <span class="text-primary">Projects</span></h2>
                <p class="text-white-50">Some of my best work</p>
            </div>
        </div>
        <div class="row mb-4" data-aos="fade-up">
            <div class="col-12 text-center">
                <div class="filter-buttons">
                    <button class="filter-btn active" data-filter="all">All</button>
                    <button class="filter-btn" data-filter="web">Web Development</button>
                    <button class="filter-btn" data-filter="network">Network</button>
                    <button class="filter-btn" data-filter="cctv">CCTV</button>
                    <button class="filter-btn" data-filter="design">Design</button>
                </div>
            </div>
        </div>
        <div class="row project-grid">
            @foreach($featuredProjects as $project)
            <div class="col-lg-4 col-md-6 mb-4 project-item" data-category="{{ strtolower($project->category) }}">
                <div class="project-card">
                    <div class="project-image">
                        <img src="{{ asset('storage/' . $project->image) }}" alt="{{ $project->title }}">
                        <div class="project-overlay">
                            <div class="project-actions">
                                <a href="#" class="btn btn-light btn-sm" data-bs-toggle="modal" data-bs-target="#projectModal{{ $project->id }}">
                                    <i class="fas fa-eye"></i> View
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="project-content">
                        <h4>{{ $project->title }}</h4>
                        <p class="text-white-50 small">{{ $project->category }}</p>
                        <p>{{ Str::limit($project->description, 100) }}</p>
                        <div class="tech-stack">
                            @foreach(explode(',', $project->technologies) as $tech)
                            <span class="tech-tag">{{ trim($tech) }}</span>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        <div class="text-center mt-4">
            <a href="{{ route('projects.index') }}" class="btn btn-primary-custom">View All Projects</a>
        </div>
    </div>
</section>

<!-- Experience Timeline -->
<section id="experience" class="section bg-gradient">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center mb-5" data-aos="fade-up">
                <h2 class="section-title">Work <span class="text-primary">Experience</span></h2>
                <p class="text-white-50">My professional journey</p>
            </div>
        </div>
        <div class="timeline">
            @foreach($experiences as $experience)
            <div class="timeline-item" data-aos="fade-up">
                <div class="timeline-dot"></div>
                <div class="timeline-content">
                    <div class="timeline-date">{{ $experience->start_date->format('M Y') }} - {{ $experience->is_current ? 'Present' : $experience->end_date->format('M Y') }}</div>
                    <h4>{{ $experience->position }}</h4>
                    <h5 class="text-primary">{{ $experience->company_name }}</h5>
                    <p>{{ $experience->description }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Certifications with Badges -->
<section id="certifications" class="section">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center mb-5" data-aos="fade-up">
                <h2 class="section-title">Certifications & <span class="text-primary">Badges</span></h2>
                <p class="text-white-50">Professional credentials</p>
            </div>
        </div>
        <div class="row">
            @foreach($certifications as $cert)
            <div class="col-lg-3 col-md-4 col-6 mb-4" data-aos="fade-up">
                <div class="cert-card text-center">
                    <div class="cert-icon">
                        <i class="fas fa-certificate"></i>
                    </div>
                    <h6>{{ $cert->title }}</h6>
                    <small class="text-white-50">{{ $cert->institution }}</small>
                    <p class="small mt-2">{{ $cert->issue_date->format('Y') }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Testimonials Carousel -->
<section id="testimonials" class="section bg-gradient">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center mb-5" data-aos="fade-up">
                <h2 class="section-title">Client <span class="text-primary">Testimonials</span></h2>
                <p class="text-white-50">What people say about me</p>
            </div>
        </div>
        <div class="swiper testimonials-slider" data-aos="fade-up">
            <div class="swiper-wrapper">
                <div class="swiper-slide">
                    <div class="testimonial-card">
                        <div class="testimonial-content">
                            <i class="fas fa-quote-left text-primary"></i>
                            <p>Excellent work on our network infrastructure! Very professional and knowledgeable.</p>
                        </div>
                        <div class="testimonial-author">
                            <h6>John Doe</h6>
                            <small>IT Manager, Company XYZ</small>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="testimonial-card">
                        <div class="testimonial-content">
                            <i class="fas fa-quote-left text-primary"></i>
                            <p>Amazing Laravel developer! Delivered our project on time with high quality.</p>
                        </div>
                        <div class="testimonial-author">
                            <h6>Jane Smith</h6>
                            <small>CEO, Tech Startup</small>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="testimonial-card">
                        <div class="testimonial-content">
                            <i class="fas fa-quote-left text-primary"></i>
                            <p>The CCTV installation was perfect. Great attention to detail and customer service.</p>
                        </div>
                        <div class="testimonial-author">
                            <h6>Mike Johnson</h6>
                            <small>Business Owner</small>
                        </div>
                    </div>
                </div>
            </div>
            <div class="swiper-pagination"></div>
        </div>
    </div>
</section>

<!-- Contact Section with Map -->
<section id="contact" class="section">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center mb-5" data-aos="fade-up">
                <h2 class="section-title">Get In <span class="text-primary">Touch</span></h2>
                <p class="text-white-50">Let's work together</p>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-5 mb-4" data-aos="fade-right">
                <div class="contact-info">
                    <div class="info-item mb-4">
                        <div class="icon-box">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div>
                            <h5>Visit Me</h5>
                            <p>Addis Ababa, Ethiopia</p>
                        </div>
                    </div>
                    <div class="info-item mb-4">
                        <div class="icon-box">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div>
                            <h5>Email Me</h5>
                            <p>kasiye620@gmail.com</p>
                        </div>
                    </div>
                    <div class="info-item mb-4">
                        <div class="icon-box">
                            <i class="fas fa-phone-alt"></i>
                        </div>
                        <div>
                            <h5>Call Me</h5>
                            <p>+251 945393580</p>
                        </div>
                    </div>
                    <div class="map-container mt-4">
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3939.0!2d38.7468!3d9.03!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zOcKwMDEnNDguMCJOIDM4wrA0NCc0OC4wIkU!5e0!3m2!1sen!2set!4v1234567890" 
                                width="100%" height="250" style="border:0; border-radius: 15px;" allowfullscreen="" loading="lazy"></iframe>
                    </div>
                </div>
            </div>
            <div class="col-lg-7" data-aos="fade-left">
                <div class="contact-form">
                    <form action="{{ route('contact.send') }}" method="POST" id="contactForm">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <input type="text" name="name" id="name" required>
                                    <label for="name">Your Name</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <input type="email" name="email" id="email" required>
                                    <label for="email">Email Address</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <input type="tel" name="phone" id="phone">
                                    <label for="phone">Phone Number</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <input type="text" name="subject" id="subject" required>
                                    <label for="subject">Subject</label>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-group">
                                    <textarea name="message" id="message" rows="5" required></textarea>
                                    <label for="message">Your Message</label>
                                </div>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary-custom w-100">
                                    <i class="fas fa-paper-plane me-2"></i>Send Message
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    // Rotating Text Animation
    const roles = ['Software Developer', 'Graphics Designer', 'Network Engineer', 'CCTV Specialist', 'System Administrator'];
    let roleIndex = 0;
    let charIndex = 0;
    let isDeleting = false;
    const rotatingText = document.getElementById('rotatingText');
    
    function typeEffect() {
        const currentRole = roles[roleIndex];
        if (isDeleting) {
            rotatingText.textContent = currentRole.substring(0, charIndex - 1);
            charIndex--;
        } else {
            rotatingText.textContent = currentRole.substring(0, charIndex + 1);
            charIndex++;
        }
        
        if (!isDeleting && charIndex === currentRole.length) {
            isDeleting = true;
            setTimeout(typeEffect, 2000);
        } else if (isDeleting && charIndex === 0) {
            isDeleting = false;
            roleIndex = (roleIndex + 1) % roles.length;
            setTimeout(typeEffect, 500);
        } else {
            setTimeout(typeEffect, isDeleting ? 50 : 100);
        }
    }
    
    typeEffect();
    
    // Counter Animation
    const counters = document.querySelectorAll('.counter');
    const speed = 200;
    
    counters.forEach(counter => {
        const updateCount = () => {
            const target = parseInt(counter.getAttribute('data-target'));
            const count = parseInt(counter.innerText);
            const increment = target / speed;
            
            if (count < target) {
                counter.innerText = Math.ceil(count + increment);
                setTimeout(updateCount, 20);
            } else {
                counter.innerText = target;
            }
        };
        
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    updateCount();
                    observer.unobserve(entry.target);
                }
            });
        });
        
        observer.observe(counter);
    });
    
    // Project Filtering
    const filterButtons = document.querySelectorAll('.filter-btn');
    const projectItems = document.querySelectorAll('.project-item');
    
    filterButtons.forEach(button => {
        button.addEventListener('click', () => {
            const filter = button.getAttribute('data-filter');
            
            filterButtons.forEach(btn => btn.classList.remove('active'));
            button.classList.add('active');
            
            projectItems.forEach(item => {
                if (filter === 'all' || item.getAttribute('data-category') === filter) {
                    item.style.display = 'block';
                    item.style.animation = 'fadeIn 0.5s ease';
                } else {
                    item.style.display = 'none';
                }
            });
        });
    });
    
    // Swiper Initialization
    new Swiper('.services-slider', {
        slidesPerView: 1,
        spaceBetween: 30,
        pagination: { el: '.swiper-pagination', clickable: true },
        breakpoints: {
            768: { slidesPerView: 2 },
            992: { slidesPerView: 3 }
        },
        autoplay: { delay: 3000 }
    });
    
    new Swiper('.testimonials-slider', {
        slidesPerView: 1,
        spaceBetween: 30,
        pagination: { el: '.swiper-pagination', clickable: true },
        breakpoints: {
            768: { slidesPerView: 2 },
            992: { slidesPerView: 3 }
        },
        autoplay: { delay: 4000 }
    });
    
    // Form submission with AJAX
    $('#contactForm').on('submit', function(e) {
        e.preventDefault();
        const form = $(this);
        const submitBtn = form.find('button[type="submit"]');
        const originalText = submitBtn.html();
        
        submitBtn.html('<i class="fas fa-spinner fa-spin me-2"></i>Sending...').prop('disabled', true);
        
        $.ajax({
            url: form.attr('action'),
            method: 'POST',
            data: form.serialize(),
            success: function(response) {
                Swal.fire({
                    icon: 'success',
                    title: 'Message Sent!',
                    text: 'Thank you for reaching out. I will get back to you soon.',
                    confirmButtonColor: '#2563eb'
                });
                form[0].reset();
            },
            error: function() {
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'Something went wrong. Please try again.',
                    confirmButtonColor: '#2563eb'
                });
            },
            complete: function() {
                submitBtn.html(originalText).prop('disabled', false);
            }
        });
    });
</script>

<style>
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    .bg-gradient {
        background: linear-gradient(135deg, rgba(37,99,235,0.05) 0%, rgba(139,92,246,0.05) 100%);
    }
    
    .profile-wrapper {
        position: relative;
        display: inline-block;
    }
    
    .profile-glow {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        width: 120%;
        height: 120%;
        background: radial-gradient(circle, rgba(37,99,235,0.3) 0%, transparent 70%);
        border-radius: 50%;
        animation: pulse 3s ease infinite;
    }
    
    .profile-image {
        position: relative;
        z-index: 1;
        border-radius: 50%;
        border: 4px solid var(--primary);
        box-shadow: var(--box-shadow);
    }
    
    .social-icons {
        position: absolute;
        bottom: 20px;
        left: 50%;
        transform: translateX(-50%);
        display: flex;
        gap: 15px;
        z-index: 2;
    }
    
    .social-icon {
        width: 40px;
        height: 40px;
        background: var(--primary);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        transition: var(--transition);
        text-decoration: none;
    }
    
    .social-icon:hover {
        transform: translateY(-5px);
        background: var(--primary-dark);
    }
    
    .stat-box {
        text-align: center;
        padding: 15px;
        background: rgba(255,255,255,0.05);
        border-radius: 15px;
        backdrop-filter: blur(10px);
    }
    
    .stat-box h3 {
        font-size: 2rem;
        font-weight: bold;
        color: var(--primary);
    }
    
    .info-box {
        background: rgba(255,255,255,0.05);
        padding: 20px;
        border-radius: 15px;
        backdrop-filter: blur(10px);
    }
    
    .filter-buttons {
        display: flex;
        gap: 15px;
        justify-content: center;
        flex-wrap: wrap;
    }
    
    .filter-btn {
        padding: 8px 25px;
        background: transparent;
        border: 2px solid var(--primary);
        color: white;
        border-radius: 50px;
        transition: var(--transition);
    }
    
    .filter-btn:hover,
    .filter-btn.active {
        background: var(--primary);
        border-color: var(--primary);
    }
    
    .tech-stack {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-top: 15px;
    }
    
    .tech-tag {
        padding: 4px 12px;
        background: rgba(37,99,235,0.2);
        border-radius: 20px;
        font-size: 12px;
        color: var(--primary-light);
    }
    
    .cert-card {
        padding: 20px;
        background: rgba(255,255,255,0.05);
        border-radius: 15px;
        backdrop-filter: blur(10px);
        transition: var(--transition);
    }
    
    .cert-card:hover {
        transform: translateY(-5px);
        background: rgba(37,99,235,0.1);
    }
    
    .cert-icon {
        font-size: 2rem;
        color: var(--primary);
        margin-bottom: 15px;
    }
    
    .testimonial-card {
        padding: 30px;
        background: rgba(255,255,255,0.05);
        border-radius: 20px;
        backdrop-filter: blur(10px);
        text-align: center;
    }
    
    .testimonial-content {
        margin-bottom: 20px;
    }
    
    .testimonial-content i {
        font-size: 2rem;
        margin-bottom: 15px;
        display: block;
    }
    
    .testimonial-content p {
        font-style: italic;
    }
    
    .contact-info .info-item {
        display: flex;
        align-items: center;
        gap: 20px;
    }
    
    .icon-box {
        width: 60px;
        height: 60px;
        background: rgba(37,99,235,0.2);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        color: var(--primary);
    }
    
    .service-link {
        color: var(--primary);
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 10px;
        margin-top: 15px;
        transition: var(--transition);
    }
    
    .service-link:hover {
        gap: 15px;
    }
    
    .swiper-pagination-bullet {
        background: white !important;
    }
    
    .swiper-pagination-bullet-active {
        background: var(--primary) !important;
    }
    
    @media (max-width: 768px) {
        .filter-buttons {
            gap: 8px;
        }
        .filter-btn {
            padding: 5px 15px;
            font-size: 12px;
        }
        .stat-box h3 {
            font-size: 1.5rem;
        }
    }
</style>
@endsection