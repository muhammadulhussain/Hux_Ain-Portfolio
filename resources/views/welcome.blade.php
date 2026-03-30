@extends('layouts.frontend')

@section('title', 'Hux_Ain - Full-Stack Laravel Developer')

@section('styles')
<style>
    /* Hero Section Animations */
    @keyframes float {
        0%, 100% {
            transform: translateY(0px);
        }
        50% {
            transform: translateY(-15px);
        }
    }

    @keyframes glow {
        0%, 100% {
            box-shadow: 0 0 20px rgba(37, 99, 235, 0.4),
                        0 0 40px rgba(37, 99, 235, 0.2),
                        0 0 60px rgba(37, 99, 235, 0.1);
        }
        50% {
            box-shadow: 0 0 30px rgba(37, 99, 235, 0.6),
                        0 0 60px rgba(37, 99, 235, 0.3),
                        0 0 90px rgba(37, 99, 235, 0.2);
        }
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes gradient-shift {
        0% {
            background-position: 0% 50%;
        }
        50% {
            background-position: 100% 50%;
        }
        100% {
            background-position: 0% 50%;
        }
    }

    .profile-photo-container {
        position: relative;
        animation: float 4s ease-in-out infinite;
    }

    .profile-photo-glow {
        position: absolute;
        top: -10px;
        left: -10px;
        right: -10px;
        bottom: -10px;
        border-radius: 50%;
        background: linear-gradient(45deg, #2563eb, #10b981, #8b5cf6, #2563eb);
        background-size: 400% 400%;
        animation: gradient-shift 3s ease infinite, glow 3s ease-in-out infinite;
        z-index: -1;
        opacity: 0.7;
    }

    .profile-photo {
        border: 4px solid transparent;
        background: linear-gradient(45deg, #2563eb, #10b981) border-box;
        -webkit-mask: linear-gradient(#fff 0 0) padding-box, linear-gradient(#fff 0 0);
        -webkit-mask-composite: xor;
        mask-composite: exclude;
        transition: all 0.5s ease;
    }

    .profile-photo:hover {
        transform: scale(1.05);
        animation-play-state: paused;
    }

    .hero-title {
        animation: fadeInUp 0.8s ease-out 0.3s both;
    }

    .hero-subtitle {
        animation: fadeInUp 0.8s ease-out 0.5s both;
    }

    .hero-buttons {
        animation: fadeInUp 0.8s ease-out 0.7s both;
    }

    .social-links {
        animation: fadeInUp 0.8s ease-out 0.9s both;
    }

    .social-links a {
        transition: all 0.3s ease;
    }

    .social-links a:hover {
        color: var(--primary-color) !important;
        transform: translateY(-3px);
    }

    .btn-animated {
        position: relative;
        overflow: hidden;
        transition: all 0.3s ease;
    }

    .btn-animated::before {
        content: '';
        position: absolute;
        top: 50%;
        left: 50%;
        width: 0;
        height: 0;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.2);
        transform: translate(-50%, -50%);
        transition: width 0.6s, height 0.6s;
    }

    .btn-animated:hover::before {
        width: 300px;
        height: 300px;
    }
</style>
@endsection

@section('content')
<!-- Hero Section -->
<section class="hero-section text-center py-5" style="background: radial-gradient(ellipse at center, rgba(37, 99, 235, 0.1) 0%, transparent 70%);">
    <div class="container">
        <div class="row align-items-center min-vh-100 py-5">
            <div class="col-lg-12">
                @if($profile['social_name'])
                    <p class="text-primary fw-bold mb-2" style="animation: fadeInUp 0.8s ease-out 0.1s both;">
                        <i class="fas fa-arrow-right me-2"></i>Hello, I'm {{ $profile['name'] }}
                    </p>
                @endif

                <!-- Profile Photo with Beautiful Animation -->
                @if(file_exists(public_path('build/assets/hux_ain.jpg')))
                <div class="mb-4 profile-photo-container d-inline-block">
                    <div class="profile-photo-glow"></div>
                    <img src="{{ asset('build/assets/hux_ain.jpg') }}"
                         alt="Muhammad-ul-Hussain (Hux_Ain)"
                         class="profile-photo img-fluid rounded-circle shadow-lg"
                         style="max-width: 220px; width: 100%; height: auto; object-fit: cover; border: 4px solid transparent;">
                </div>
                @endif

                <h1 class="display-3 fw-bold mb-3 text-white hero-title">{{ $profile['title'] }}</h1>
                <p class="lead text-secondary mb-4 hero-subtitle">{{ $profile['subtitle'] }}</p>

                <div class="d-flex gap-3 justify-content-center mb-5 flex-wrap hero-buttons">
                    <a href="{{ route('contact') }}" class="btn btn-primary btn-lg px-4 py-3 btn-animated">
                        <i class="fas fa-envelope me-2"></i>Hire Me / Contact
                    </a>
                    <a href="#" class="btn btn-outline-light btn-lg px-4 py-3 btn-animated" onclick="alert('Add your resume PDF to public/resume.pdf')">
                        <i class="fas fa-download me-2"></i>Download Resume
                    </a>
                </div>

                <!-- Social Links -->
                <div class="d-flex justify-content-center gap-4 mb-5 social-links">
                    @if($profile['github'])
                        <a href="{{ $profile['github'] }}" target="_blank" class="text-secondary fs-4" title="GitHub">
                            <i class="fab fa-github"></i>
                        </a>
                    @endif
                    @if($profile['linkedin'])
                        <a href="{{ $profile['linkedin'] }}" target="_blank" class="text-secondary fs-4" title="LinkedIn">
                            <i class="fab fa-linkedin"></i>
                        </a>
                    @endif
                    <a href="tel:{{ $profile['phone'] }}" class="text-secondary fs-4" title="Phone">
                        <i class="fas fa-phone"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- About Section -->
<section class="about-section section-padding">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 offset-lg-2">
                <h2 class="section-title">About Me</h2>
                <div class="card p-4 text-light">
                    <p class="lead text-light">{{ $profile['about'] }}</p>
                    <p class="mt-3 text-light">
                        I'm pursuing a BS in Software Engineering at <strong>Iqra University</strong> and currently working as a <strong>Web Developer at Gerry's IT</strong>.
                        I specialize in building scalable web applications, designing robust REST APIs, and managing Linux server deployments.
                    </p>
                    <p class="mt-3 text-light">
                        My focus is on writing clean, maintainable code and solving complex problems with elegant solutions.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Featured Projects Preview -->
@if($featuredProjects->count() > 0)
<section class="projects-preview section-padding bg-darker">
    <div class="container">
        <div class="row mb-5">
            <div class="col-lg-8">
                <h2 class="section-title">Featured Projects</h2>
            </div>
            <div class="col-lg-4 text-end">
                <a href="{{ route('projects') }}" class="btn btn-outline-primary">View All Projects</a>
            </div>
        </div>

        <div class="row g-4">
            @foreach($featuredProjects as $project)
            <div class="col-md-4">
                <div class="card h-100">
                    @if($project->image_path)
                        <img src="{{ asset('images/' . $project->image_path) }}" alt="{{ $project->title }}" class="card-img-top" style="height: 200px; object-fit: cover;">
                    @endif
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">{{ $project->title }}</h5>
                        <p class="card-text text-secondary small">{{ Str::limit($project->description, 100) }}</p>
                        <div class="mt-auto">
                            @php $tech = is_array($project->tech_stack) ? $project->tech_stack : json_decode($project->tech_stack, true); @endphp
                            @if($tech)
                                <div class="mb-2">
                                    @foreach($tech as $t)
                                        <span class="badge bg-secondary me-1 mb-1">{{ $t }}</span>
                                    @endforeach
                                </div>
                            @endif
                            <div class="d-flex justify-content-between align-items-center mt-2">
                                @if($project->github_link)
                                    <a href="{{ $project->github_link }}" target="_blank" class="btn btn-sm btn-outline-light">
                                        <i class="fab fa-github"></i>
                                    </a>
                                @endif
                                @if($project->live_link)
                                    <a href="{{ $project->live_link }}" target="_blank" class="btn btn-sm btn-primary">
                                        <i class="fas fa-external-link-alt"></i> Live
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- Skills Section -->
<section class="skills-section section-padding">
    <div class="container">
        <h2 class="section-title">Tech Stack</h2>

        @foreach($categories as $category)
            @if(isset($groupedSkills[$category]) && $groupedSkills[$category]->count() > 0)
                <h4 class="text-{{ $category == 'backend' ? 'primary' : ($category == 'frontend' ? 'success' : 'warning') }} mb-3 mt-4">
                    {{ ucfirst($category) }}
                </h4>
                <div class="row g-3 mb-4">
                    @foreach($groupedSkills[$category] as $skill)
                        <div class="col-6 col-md-4 col-lg-3">
                            <div class="card p-3 h-100">
                                <div class="d-flex align-items-center">
                                    @if($skill->icon_class)
                                        <i class="{{ $skill->icon_class }} fa-2x me-3 text-primary"></i>
                                    @endif
                                    <div>
                                        <h6 class="mb-1">{{ $skill->name }}</h6>
                                        <div class="progress" style="height: 4px; width: 100px;">
                                            <div class="progress-bar" style="width: {{ $skill->proficiency_level }}%"></div>
                                        </div>
                                        <small class="text-secondary">{{ $skill->proficiency_level }}%</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        @endforeach

        <div class="text-center mt-4">
            <a href="{{ route('skills') }}" class="btn btn-outline-primary">View All Skills</a>
        </div>
    </div>
</section>

<!-- Experience Preview -->
<section class="experience-section section-padding bg-darker">
    <div class="container">
        <div class="row mb-5">
            <div class="col-lg-8">
                <h2 class="section-title">Recent Experience</h2>
            </div>
            <div class="col-lg-4 text-end">
                <a href="{{ route('experience') }}" class="btn btn-outline-primary">View Full Timeline</a>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-8 offset-lg-2">
                <div class="timeline">
                    @foreach($experiences as $exp)
                        <div class="timeline-item">
                            <div class="card p-3">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <h5 class="card-title mb-1">{{ $exp->title }}</h5>
                                        <p class="text-primary mb-1">{{ $exp->company }}</p>
                                        <small class="text-secondary">
                                            {{ $exp->start_date->format('M Y') }} -
                                            @if($exp->is_current)
                                                <span class="badge bg-success">Present</span>
                                            @else
                                                {{ $exp->end_date->format('M Y') }}
                                            @endif
                                        </small>
                                    </div>
                                </div>
                                @if($exp->description)
                                    <p class="card-text text-secondary small mt-2 mb-0">{{ Str::limit($exp->description, 150) }}</p>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="cta-section section-padding text-center">
    <div class="container">
        <div class="card bg-primary p-5">
            <h2 class="mb-3">Interested in working together?</h2>
            <p class="lead mb-4">I'm currently available for freelance and contract projects.</p>
            <div class="d-flex justify-content-center gap-3 flex-wrap">
                <a href="tel:{{ $profile['phone'] }}" class="btn btn-light btn-lg px-4">
                    <i class="fas fa-phone me-2"></i>{{ $profile['phone'] }}
                </a>
                <a href="{{ route('contact') }}" class="btn btn-outline-light btn-lg px-4">
                    <i class="fas fa-envelope me-2"></i>Send Message
                </a>
            </div>
        </div>
    </div>
</section>
@endsection
