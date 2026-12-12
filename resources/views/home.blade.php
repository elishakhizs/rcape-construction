
@extends('layouts.app')

@section('title', 'RCape Construction | Built with Purpose')

@section('content')

    {{-- HERO --}}
    <section class="hero-section">

        <div class="hero-background"><img src="/images/wired.jpeg" alt="Construction and welding services"></div>
        <div class="hero-overlay"></div>

        <div class="hero-content" data-reveal>

            <span class="hero-tag" data-reveal>
                BUILT WITH PURPOSE. BUILT TO LAST.
            </span>

            <h1 data-reveal>
                Strong Boundaries.
                <span>Lasting Solutions.</span>
            </h1>

            <p data-reveal class="reveal-delay-1">
                Professional fencing, security and construction
                solutions for residential, commercial and
                industrial properties.
            </p>

            <div class="hero-actions" data-reveal>
                <a href="{{ route('services') }}" class="btn-primary">
                    Explore Our Services <span>↗</span>
                </a>

                <a href="{{ route('contact') }}" class="btn-outline">
                    Discuss Your Project
                </a>
            </div>

            <div class="hero-bottom" data-reveal>
                <span>QUALITY MATERIALS</span>
                <span>PROFESSIONAL INSTALLATION</span>
                <span>BUILT TO LAST</span>
            </div>

        </div>

        <div class="hero-scroll">
            <span></span>
            SCROLL TO EXPLORE
        </div>

    </section>


    {{-- INTRODUCTION --}}
    <section class="intro-section section-padding" data-reveal>

        <div class="intro-grid">

            <div>
                <span class="section-label" data-reveal>
                    01 / WHO WE ARE
                </span>

                <h2 data-reveal>
                    Building with purpose.
                    <span>Protecting what matters.</span>
                </h2>
            </div>

            <div class="intro-description">

                <p data-reveal>
                    RCape Construction provides fencing and construction
                    solutions for residential, commercial and industrial
                    properties.
                </p>

                <p data-reveal class="reveal-delay-1">
                    From sourcing suitable fencing materials to
                    installation and construction work, we focus on
                    understanding each project's requirements and
                    providing practical solutions.
                </p>

                <a href="{{ route('contact') }}" class="text-link" data-reveal>
                    Let's Discuss Your Project ↗
                </a>

            </div>

        </div>

    </section>


    {{-- WHY CHOOSE US --}}
    <section class="why-section section-padding">

        <div class="why-grid">

            <div class="why-image" data-reveal>
                <img
                    src="https://images.unsplash.com/photo-1503387762-592deb58ef4e?auto=format&fit=crop&w=1200&q=85"
                    alt="Professional construction project">

                <div class="image-caption">
                    <span data-reveal>RCAPE CONSTRUCTION</span>
                    <h3 data-reveal>Quality in every project.</h3>
                </div>
            </div>

            <div class="why-content" data-reveal>

                <span class="section-label" data-reveal>
                    WHY RCAPE CONSTRUCTION
                </span>

                <h2 data-reveal>
                    More than just construction.
                    <span>Commitment.</span>
                </h2>

                <p data-reveal>
                    Every property has different requirements.
                    That's why we focus on understanding your
                    project before recommending suitable solutions.
                </p>

                <div class="feature-list">

                    <div class="feature-item" data-reveal>
                        <span class="feature-number">01</span>
                        <div>
                            <h4 data-reveal>Quality Materials</h4>
                            <p data-reveal>
                                We source suitable materials for your project requirements.
                            </p>
                        </div>
                    </div>

                    <div class="feature-item" data-reveal>
                        <span class="feature-number">02</span>
                        <div>
                            <h4 data-reveal>Professional Installation</h4>
                            <p data-reveal>
                                We focus on proper installation and attention to detail.
                            </p>
                        </div>
                    </div>

                    <div class="feature-item" data-reveal>
                        <span class="feature-number">03</span>
                        <div>
                            <h4 data-reveal>Solutions That Fit</h4>
                            <p data-reveal>
                                Our approach considers your property's needs and requirements.
                            </p>
                        </div>
                    </div>

                </div>

                <a href="{{ route('contact') }}" class="btn-primary" data-reveal>
                    Discuss Your Project ↗
                </a>

            </div>

        </div>

    </section>


    {{-- SERVICES PREVIEW --}}
    <section class="services-section section-padding">

        <div class="section-heading" data-reveal>

            <div>
                <span class="section-label" data-reveal>
                    02 / OUR SERVICES
                </span>

                <h2 data-reveal>
                    Complete solutions for your property.
                </h2>
            </div>

            <p data-reveal>
                Explore our range of fencing, security and
                construction services designed around your
                property's requirements.
            </p>

        </div>

        <div class="service-grid">

            <article class="service-card" data-reveal>
                <div class="service-image">
                    <img src="{{ asset('images/wired.jpeg') }}" alt="Wired fencing installation">
                    <span class="service-number">01</span>
                </div>

                <div class="service-info">
                    <span data-reveal>WIRE FENCING</span>
                    <h3 data-reveal>ClearVu & Mesh Fencing</h3>
                    <p data-reveal>
                        Durable fencing solutions designed to define
                        and protect property boundaries.
                    </p>
                    <a href="{{ route('services') }}">Explore Service ↗</a>
                </div>
            </article>


            <article class="service-card" data-reveal>
                <div class="service-image">
                    <img src="{{ asset('images/wooden.jpeg') }}" alt="Wooden fencing installation">
                    <span class="service-number">02</span>
                </div>

                <div class="service-info">
                    <span data-reveal>WOODEN FENCING</span>
                    <h3 data-reveal>Palisade Fencing</h3>
                    <p data-reveal>
                        Practical security fencing options for
                        residential and commercial properties.
                    </p>
                    <a href="{{ route('services') }}">Explore Service ↗</a>
                </div>
            </article>


            <article class="service-card" data-reveal>
                <div class="service-image">
                    <img src="{{ asset('images/iron.jpeg') }}" alt="Iron fencing installation">
                    <span class="service-number">03</span>
                </div>

                <div class="service-info">
                    <span data-reveal>WEILDING</span>
                    <h3 data-reveal>General Weilding</h3>
                    <p data-reveal>
                        General Construction solutions to support
                        your property's development requirements.
                    </p>
                    <a href="{{ route('services') }}">Explore Service ↗</a>
                </div>
            </article>

            <!-- PAVING -->
            <article class="service-card" data-reveal>
                <div class="service-image">
                    <img src="https://markpavers.co.za/wp-content/uploads/2026/10/WhatsApp-Image-2026-10-26-at-18.40.54-1-768x1024.jpeg" alt="Professional paving installation">
                    <span class="service-number">04</span>
                </div>

                <div class="service-info">
                    <span data-reveal>PAVING</span>
                    <h3 data-reveal>Professional Paving</h3>
                    <p data-reveal>
                        Quality paving solutions for driveways, walkways
                        and outdoor spaces, giving your property a clean finish.
                    </p>
                    <a href="{{ route('services') }}">Explore Service ↗</a>
                </div>
            </article>

            <!-- CUPBOARD FITTING -->
            <article class="service-card" data-reveal>
                <div class="service-image">
                    <img src="https://dreamspaces.ca/wp-content/uploads/2026/08/installation5.webp " alt="Custom cupboard fitting installation">
                    <span class="service-number">05</span>
                </div>

                <div class="service-info">
                    <span data-reveal>CUPBOARD FITTING</span>
                    <h3 data-reveal>Custom Cupboard Fitting</h3>
                    <p data-reveal>
                        Stylish and practical cupboard installations
                        designed to maximise space and improve your interiors.
                    </p>
                    <a href="{{ route('services') }}">Explore Service ↗</a>
                </div>
            </article>

            <!-- TILING -->
            <article class="service-card" data-reveal>
                <div class="service-image">
                    <img src="https://nikoinstallations.wordpress.com/wp-content/uploads/2026/11/tile-fixing-installation.-mij-technical-services.jpg">
                    <span class="service-number">06</span>
                </div>

                <div class="service-info">
                    <span data-reveal>TILING</span>
                    <h3 data-reveal>Professional Tiling</h3>
                    <p data-reveal>
                        Expert floor and wall tiling services for kitchens,
                        bathrooms and other residential or commercial spaces.
                    </p>
                    <a href="{{ route('services') }}">Explore Service ↗</a>
                </div>
            </article>

        </div>

        <div class="services-bottom" data-reveal>
            <a href="{{ route('services') }}" class="btn-primary">
                View All Services ↗
            </a>
        </div>

    </section>


    {{-- APPROACH --}}
    <section class="approach-section section-padding">

        <div class="approach-grid">

            <div class="approach-image" data-reveal>
                <img
                    src="https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?auto=format&fit=crop&w=1200&q=85"
                    alt="Modern completed property">
            </div>

            <div class="approach-content" data-reveal>

                <span class="section-label" data-reveal>
                    03 / THE RCAPE APPROACH
                </span>

                <h2 data-reveal>
                    The right solution.
                    <span>From start to finish.</span>
                </h2>

                <p data-reveal>
                    Every property has different requirements.
                    We focus on understanding your project,
                    sourcing suitable materials and working
                    towards a practical result.
                </p>

                <div class="approach-steps">

                    <div data-reveal>
                        <span>01</span>
                        <div>
                            <h4 data-reveal>Understand Your Needs</h4>
                            <p data-reveal>
                                We consider your property's requirements and the outcome you want to achieve.
                            </p>
                        </div>
                    </div>

                    <div data-reveal>
                        <span>02</span>
                        <div>
                            <h4 data-reveal>Source Suitable Materials</h4>
                            <p data-reveal>
                                We focus on sourcing appropriate materials for your fencing and construction needs.
                            </p>
                        </div>
                    </div>

                    <div data-reveal>
                        <span>03</span>
                        <div>
                            <h4 data-reveal>Focus on Quality</h4>
                            <p data-reveal>
                                We value communication, workmanship and attention to project requirements.
                            </p>
                        </div>
                    </div>

                </div>

            </div>

        </div>

    </section>


    {{-- FINAL CTA --}}
    <section class="project-cta" data-reveal>

        <div class="cta-overlay"></div>

        <div class="cta-content">

            <span class="section-label" data-reveal>
                04 / START YOUR PROJECT
            </span>

            <h2 data-reveal>
                Let's build something that lasts.
            </h2>

            <p data-reveal>
                Have a fencing, perimeter security or construction
                project in mind? Get in touch with RCape Construction
                and let's discuss your requirements.
            </p>

            <a href="{{ route('contact') }}" class="btn-primary" data-reveal>
                Discuss Your Project ↗
            </a>

        </div>

    </section>

@endsection
