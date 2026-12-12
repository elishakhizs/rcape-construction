
@extends('layouts.app')

@section('title', 'Our Services | RCape Construction')

@section('content')

    {{-- SERVICES HERO --}}
    <section class="services-hero">
        <div class="services-hero-overlay"></div>

        <div class="services-hero-content" data-reveal>
            <span class="section-eyebrow">WHAT WE DO</span>

            <h1>
                Practical Solutions.
                <span>Built to Last.</span>
            </h1>

            <p>
                From reliable fencing solutions to general construction,
                we focus on quality workmanship, dependable materials
                and results that stand the test of time.
            </p>

            <a href="{{ route('contact') }}" class="service-button">
                Request a Quote <span>↗</span>
            </a>
        </div>

        <div class="services-hero-bottom">
            <span>OUR SERVICES</span>
            <span>QUALITY · RELIABILITY · PROFESSIONALISM</span>
        </div>
    </section>


    {{-- INTRODUCTION --}}
    <section class="services-intro section-padding">
        <div class="services-intro-left" data-reveal>
            <span class="section-eyebrow">OUR EXPERTISE</span>

            <h2>
                The right solution
                <span>for every project.</span>
            </h2>
        </div>

        <div class="services-intro-right" data-reveal>
            <p>
                Every property and project has different requirements.
                That is why we focus on understanding your needs before
                recommending a suitable solution.
            </p>

            <p>
                Whether you need a secure boundary, a modern fencing
                installation or general construction support, RCape
                Construction aims to deliver work with care and attention
                to detail.
            </p>
        </div>
    </section>


    {{-- SERVICE 01 --}}
    <section class="service-detail-section">
        <div class="service-detail-image" data-reveal>
            <img
                src="https://images.unsplash.com/photo-1558618666-fcd25c85cd64?auto=format&fit=crop&w=1200&q=85"
                alt="Metal fencing installation around a property"
            >
            <span class="service-number">01</span>
        </div>

        <div class="service-detail-content" data-reveal>
            <span class="section-eyebrow">SECURITY & BOUNDARY SOLUTIONS</span>

            <h2>Wooden <span>Fencing</span></h2>

            <p>
                Wire fencing provides a strong and practical boundary
                solution for properties that require security, durability
                and a clearly defined perimeter.
            </p>

            <ul class="service-features">
                <li>Property boundary protection</li>
                <li>Residential and commercial applications</li>
                <li>Durable metal fencing solutions</li>
                <li>Professional installation approach</li>
            </ul>

            <a href="{{ route('contact') }}" class="text-link">
                Enquire About Wooden Fencing <span>↗</span>
            </a>
        </div>
    </section>


    {{-- SERVICE 02 --}}
    <section class="service-detail-section reverse">
        <div class="service-detail-image" data-reveal>
            <img
                src="https://images.unsplash.com/photo-1517581177682-a085bb7ffb15?auto=format&fit=crop&w=1200&q=85"
                alt="Modern perimeter fencing"
            >
            <span class="service-number">02</span>
        </div>

        <div class="service-detail-content" data-reveal>
            <span class="section-eyebrow">MODERN FENCING SOLUTIONS</span>

            <h2>ClearVu & <span>Mesh Fencing</span></h2>

            <p>
                ClearVu and mesh fencing offer modern perimeter solutions
                that combine visibility, defined boundaries and practical
                property protection.
            </p>

            <ul class="service-features">
                <li>Modern perimeter fencing options</li>
                <li>Residential and commercial properties</li>
                <li>Visibility through the fence line</li>
                <li>Solutions suited to different site requirements</li>
            </ul>

            <a href="{{ route('contact') }}" class="text-link">
                Enquire About ClearVu & Mesh Fencing <span>↗</span>
            </a>
        </div>
    </section>


    {{-- SERVICE 03 --}}
    <section class="service-detail-section">
        <div class="service-detail-image" data-reveal>
            <img
                src="https://images.unsplash.com/photo-1503387762-592deb58ef4e?auto=format&fit=crop&w=1200&q=85"
                alt="Construction project and building structure"
            >
            <span class="service-number">03</span>
        </div>

        <div class="service-detail-content" data-reveal>
            <span class="section-eyebrow">BUILDING & DEVELOPMENT</span>

            <h2>General <span>Construction</span></h2>

            <p>
                We provide general construction support for projects
                requiring practical planning, attention to detail and
                a commitment to quality workmanship.
            </p>

            <ul class="service-features">
                <li>General building and construction work</li>
                <li>Property improvement projects</li>
                <li>Construction support and coordination</li>
                <li>Solutions based on project requirements</li>
            </ul>

            <a href="{{ route('contact') }}" class="text-link">
                Discuss Your Construction Project <span>↗</span>
            </a>
        </div>
    </section>


    {{-- SERVICE 04 --}}
    <section class="service-detail-section">
        <div class="service-detail-image" data-reveal>
            <img
                src="https://markpavers.co.za/wp-content/uploads/2026/10/WhatsApp-Image-2026-10-26-at-18.40.54-1-768x1024.jpeg" alt="Professional paving installation"
                alt="Professional paving installation"
            >
            <span class="service-number">04</span>
        </div>

        <div class="service-detail-content" data-reveal>
            <span class="section-eyebrow">PAVING & OUTDOOR SPACES</span>

            <h2>Professional <span>Paving</span></h2>

            <p>
                We provide quality paving solutions that enhance
                the appearance, functionality and value of your property.
                From driveways to outdoor walkways, we focus on neat
                finishes and durable workmanship.
            </p>

            <ul class="service-features">
                <li>Driveway paving and installation</li>
                <li>Walkways and pathway paving</li>
                <li>Outdoor paving and landscaping</li>
                <li>Paving repairs and improvements</li>
            </ul>

            <a href="{{ route('contact') }}" class="text-link">
                Discuss Your Paving Project <span>↗</span>
            </a>
        </div>
    </section>

    {{-- SERVICE 05 --}}
    <section class="service-detail-section">
        <div class="service-detail-image" data-reveal>
            <img
                src="https://dreamspaces.ca/wp-content/uploads/2026/08/installation5.webp " alt="Custom cupboard fitting installation"
                alt="Modern fitted kitchen cupboards"
            >
            <span class="service-number">05</span>
        </div>

        <div class="service-detail-content" data-reveal>
            <span class="section-eyebrow">INTERIOR DESIGN & FITTING</span>

            <h2>Cupboard <span>Fitting</span></h2>

            <p>
                We offer practical and stylish cupboard fitting
                solutions designed to maximise available space
                while improving the appearance and functionality
                of your interior spaces.
            </p>

            <ul class="service-features">
                <li>Kitchen cupboard installation</li>
                <li>Bedroom wardrobes and cupboards</li>
                <li>Custom storage solutions</li>
                <li>Cupboard repairs and adjustments</li>
            </ul>

            <a href="{{ route('contact') }}" class="text-link">
                Discuss Your Cupboard Project <span>↗</span>
            </a>
        </div>
    </section>

    {{-- SERVICE 06 --}}
    <section class="service-detail-section">
        <div class="service-detail-image" data-reveal>
            <img
                src="https://nikoinstallations.wordpress.com/wp-content/uploads/2026/11/tile-fixing-installation.-mij-technical-services.jpg"
                alt="Modern tiling and interior finishing"
            >
            <span class="service-number">06</span>
        </div>

        <div class="service-detail-content" data-reveal>
            <span class="section-eyebrow">FLOORING & INTERIOR FINISHING</span>

            <h2>Professional <span>Tiling</span></h2>

            <p>
                We deliver professional tiling services that
                bring elegance and durability to residential
                and commercial spaces. Our focus is on accurate
                installation and clean, quality finishes.
            </p>

            <ul class="service-features">
                <li>Floor tiling installation</li>
                <li>Wall and bathroom tiling</li>
                <li>Kitchen tiling and splashbacks</li>
                <li>Tile replacement and repairs</li>
            </ul>

            <a href="{{ route('contact') }}" class="text-link">
                Discuss Your Tiling Project <span>↗</span>
            </a>
        </div>
    </section>

    {{-- WHY CHOOSE US --}}
    <section class="services-benefits section-padding">
        <div class="benefits-heading" data-reveal>
            <span class="section-eyebrow">THE RCAPE APPROACH</span>

            <h2>
                Work built around
                <span>your requirements.</span>
            </h2>

            <p>
                We believe good results begin with understanding the project
                and maintaining a clear focus on quality.
            </p>
        </div>

        <div class="benefits-grid">
            <article class="benefit-card" data-reveal>
                <span class="benefit-icon">01</span>
                <h3>Quality Focus</h3>
                <p>
                    Attention to materials, workmanship and the details
                    that contribute to a dependable result.
                </p>
            </article>

            <article class="benefit-card" data-reveal>
                <span class="benefit-icon">02</span>
                <h3>Practical Solutions</h3>
                <p>
                    Recommendations guided by the needs and requirements
                    of each individual project.
                </p>
            </article>

            <article class="benefit-card" data-reveal>
                <span class="benefit-icon">03</span>
                <h3>Professional Approach</h3>
                <p>
                    Clear communication and a considered approach
                    throughout the project.
                </p>
            </article>
        </div>
    </section>


    {{-- FINAL CTA --}}
    <section class="services-cta">
        <div class="services-cta-content" data-reveal>
            <span class="section-eyebrow">LET'S GET STARTED</span>

            <h2>
                Have a project
                <span>in mind?</span>
            </h2>

            <p>
                Tell us what you need. Let's discuss a practical solution
                for your property or construction project.
            </p>

            <a href="{{ route('contact') }}" class="service-button">
                Contact RCape Construction <span>↗</span>
            </a>
        </div>
    </section>

@endsection
