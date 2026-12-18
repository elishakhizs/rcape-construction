
@extends('layouts.app')

@section('title', 'Contact Us | RCape Construction')

@section('content')

    {{-- CONTACT HERO --}}
    <section class="contact-hero">
        <div class="contact-hero-overlay"></div>

        <div class="contact-hero-content" data-reveal>
            <span class="section-eyebrow">LET'S TALK ABOUT YOUR PROJECT</span>

            <h1>
                Let's build
                <span>something lasting.</span>
            </h1>

            <p>
                Have a fencing or construction project in mind?
                Get in touch with our team and tell us what you need.
            </p>

            <a href="#contact-form" class="contact-button">
                Send an Enquiry <span>↘</span>
            </a>
        </div>
    </section>


    {{-- CONTACT INTRO --}}
    <section class="contact-intro">
        <div data-reveal>
            <span class="section-eyebrow">GET IN TOUCH</span>

            <h2>
                Every great project
                starts with a conversation.
            </h2>
        </div>

        <p data-reveal>
            Share a few details about your project using the form.
            We'll use the information to understand your requirements
            and respond to your enquiry.
        </p>
    </section>


    {{-- CONTACT DETAILS AND FORM --}}
    <section class="contact-main" id="contact-form">

        <div class="contact-information" data-reveal>
            <span class="section-eyebrow">CONTACT INFORMATION</span>

            <h2>
                We're ready
                <span>to hear from you.</span>
            </h2>

            <p class="contact-information-intro">
                Whether you're planning a new installation or need
                construction support, send us your enquiry.
            </p>

            <div class="contact-info-item">
                <div class="contact-info-icon">✉</div>
                <div>
                    <h3>Email</h3>
                    <p>Use our enquiry form to contact our team.</p>
                </div>
            </div>

            <div class="contact-info-item">
                <div class="contact-info-icon">⌖</div>
                <div>
                    <h3>Service Area</h3>
                    <p>Please include your project location in your message.</p>
                </div>
            </div>

            <div class="contact-info-item">
                <div class="contact-info-icon">◷</div>
                <div>
                    <h3>Project Enquiries</h3>
                    <p>Tell us about your requirements and preferred timeline.</p>
                </div>
            </div>

            <div class="contact-note">
                <span>RC</span>
                <p>
                    Strong boundaries. Lasting solutions.
                    Quality-focused construction.
                </p>
            </div>
        </div>


        <div class="contact-form-wrapper" data-reveal>

            <div class="contact-form-heading">
                <span class="section-eyebrow">PROJECT ENQUIRY</span>
                <h2>Tell us about your project.</h2>
                <p>Complete the form below and submit your enquiry.</p>
            </div>

            @if (session('success'))
                <div class="form-success" role="status">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="form-error-summary" role="alert">
                    {{ session('error') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="form-error-summary" role="alert">
                    Please check the form and correct the highlighted fields.
                </div>
            @endif

            <form action="{{ route('contact.store') }}" method="POST">
                @csrf

                <div class="form-row">
                    <div class="form-group">
                        <label for="name">Full Name *</label>
                        <input
                            type="text"
                            id="name"
                            name="name"
                            maxlength="255"
                            value="{{ old('name') }}"
                            placeholder="Enter your full name"
                            required
                        >
                        @error('name')
                            <small class="field-error">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="email">Email Address *</label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            maxlength="255"
                            value="{{ old('email') }}"
                            placeholder="Enter your email"
                            required
                        >
                        @error('email')
                            <small class="field-error">{{ $message }}</small>
                        @enderror
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="phone">Phone Number</label>
                        <input
                            type="tel"
                            id="phone"
                            name="phone"
                            maxlength="30"
                            value="{{ old('phone') }}"
                            placeholder="Enter your phone number"
                        >
                        @error('phone')
                            <small class="field-error">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="service">Service Required *</label>
                        <select id="service" name="service" required>
                            <option value="">Select a service</option>

                            @foreach ([
                                'Wooden Fencing',
                                'Palisade Fencing',
                                'ClearVu and Mesh Fencing',
                                'Welding',
                                'General Construction',
                                'Paving',
                                'Cupboard Fitting',
                                'Tiling',
                                'Other Enquiry',
                            ] as $service)
                                <option value="{{ $service }}" {{ old('service') === $service ? 'selected' : '' }}>
                                    {{ $service }}
                                </option>
                            @endforeach
                        </select>
                        @error('service')
                            <small class="field-error">{{ $message }}</small>
                        @enderror
                    </div>
                </div>

                <div class="form-group">
                    <label for="message">Tell Us About Your Project *</label>
                    <textarea
                        id="message"
                        name="message"
                        rows="6"
                        maxlength="5000"
                        placeholder="Describe your project, location and requirements..."
                        required
                    >{{ old('message') }}</textarea>
                    @error('message')
                        <small class="field-error">{{ $message }}</small>
                    @enderror
                </div>

                <button type="submit" class="contact-submit">
                    Submit Enquiry <span>↗</span>
                </button>

                <p class="form-privacy">
                    Your information will be used to respond to your enquiry.
                </p>
            </form>
        </div>
    </section>


    {{-- BOTTOM CTA --}}
    <section class="contact-bottom-cta">
        <div data-reveal>
            <span class="section-eyebrow">RCAPE CONSTRUCTION</span>

            <h2>
                Let's turn your
                <span>plans into progress.</span>
            </h2>

            <p>
                Start the conversation today and tell us what you
                would like to build or improve.
            </p>

            <a href="#contact-form" class="contact-button">
                Start Your Enquiry <span>↗</span>
            </a>
        </div>
    </section>

@endsection
