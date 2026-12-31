@extends('layouts.app')
@section('title', 'Contact Us')
@section('meta_description', 'Contact CAREGOFIRST LIMITED Medical Company for product information, healthcare equipment
    enquiries and customer support. Quality Medical Supplies For Better Healthcare.')
@section('content')
    <section class="contact-hero">
        <div class="container contact-hero-inner">
            <div><span class="eyebrow"><span class="eyebrow-dot"></span> CONTACT CAREGOFIRST</span>
                <h1>{{ $contact->title ?? 'Your Healthcare Supply Partner .' }}</h1>
                <p>{{ $contact->description ?? 'Whether you need product information or support with a requirement, our team is ready to hear from you.' }}
                </p>
            </div>
            <div class="contact-hero-promise"><span>✚</span><strong>Quality Medical Supplies For Better
                    Healthcare.</strong><small>We're here to help.</small></div>
        </div>
    </section>

    <section class="section container contact-page-layout">
        <aside class="contact-sidebar">
            <span class="eyebrow">GET IN TOUCH</span>
            <h2>How can we help?</h2>
            <p>Send us your question or enquiry. Share a few details and our team will get back to you.</p>
            <div class="contact-info-list">
                @if ($contact && $contact->email)
                    <div class="contact-info-card"><span class="contact-info-icon">✉</span>
                        <div><small>EMAIL US</small><a href="mailto:{{ $contact->email }}">{{ $contact->email }}</a></div>
                    </div>
                @else
                    <div class="contact-info-card"><span class="contact-info-icon">✉</span>
                        <div><small>EMAIL US</small><span>Send us an enquiry using the form.</span></div>
                    </div>
                @endif
                @if ($contact && $contact->phone)
                    <div class="contact-info-card"><span class="contact-info-icon">☎</span>
                        <div><small>CALL OUR TEAM</small><a
                                href="tel:{{ preg_replace('/\D/', '', $contact->phone) }}">{{ $contact->phone }}</a></div>
                    </div>
                @else
                    <div class="contact-info-card"><span class="contact-info-icon">☎</span>
                        <div><small>CALL OUR TEAM</small><span>Contact details available on request</span></div>
                    </div>
                @endif
                @if ($contact && $contact->address)
                    <div class="contact-info-card"><span class="contact-info-icon">⌖</span>
                        <div><small>OUR LOCATION</small><span>{{ $contact->address }}</span></div>
                    </div>
                @endif
            </div>
            @if ($contact && $contact->whatsapp)
                <div class="contact-info-card"><span class="contact-info-icon">☏</span>
                    <div><small>WHATSAPP</small><a target="_blank" rel="noopener"
                            href="https://wa.me/{{ preg_replace('/\D/', '', $contact->whatsapp) }}">{{ $contact->whatsapp }}</a>
                    </div>
                </div>
            @endif
            @if ($contact && $contact->map_url)
                <div class="contact-info-card"><span class="contact-info-icon">⌖</span>
                    <div><small>FIND US</small><a target="_blank" rel="noopener" href="{{ $contact->map_url }}">View
                            location on map</a></div>
                </div>
            @endif
            <div class="contact-sidebar-note"><span>♡</span>
                <p><strong>Quality Medical Supplies For Better Healthcare.</strong><br>Thank you for considering CAREGOFIRST
                    LIMITED as your healthcare products partner.</p>
            </div>
        </aside>

        <div class="contact-form-panel">
            <div class="contact-form-heading"><span class="eyebrow">SEND AN ENQUIRY</span>
                <h2>Tell us what you need.</h2>
                <p>Complete the form below and we'll be in touch.</p>
            </div>
            <form class="contact-form contact-form-modern" method="POST" action="{{ route('contact.send') }}">@csrf
                @if (session('success'))
                    <div class="alert-success"><strong>Message received.</strong><br>{{ session('success') }}</div>
                @endif
                @if ($errors->any())
                    <div class="alert-error">Please review the highlighted fields and try again.</div>
                @endif
                <div class="form-row">
                    <label>Your name <span>*</span><input name="name" value="{{ old('name') }}"
                            placeholder="Enter your full name" autocomplete="name" required>
                        @error('name')
                            <small>{{ $message }}</small>
                        @enderror
                    </label>
                    <label>Email address <span>*</span><input type="email" name="email" value="{{ old('email') }}"
                            placeholder="you@company.com" autocomplete="email" required>
                        @error('email')
                            <small>{{ $message }}</small>
                        @enderror
                    </label>
                </div>
                <div class="form-row">
                    <label>Phone number <em>(optional)</em><input name="phone" value="{{ old('phone') }}"
                            placeholder="Your contact number" autocomplete="tel">
                        @error('phone')
                            <small>{{ $message }}</small>
                        @enderror
                    </label>
                    <label>Subject <span>*</span><input name="subject" value="{{ old('subject', request('subject')) }}"
                            placeholder="How can we assist?" required>
                        @error('subject')
                            <small>{{ $message }}</small>
                        @enderror
                    </label>
                </div>
                <label>Your message <span>*</span>
                    <textarea name="message" rows="6"
                        placeholder="Tell us about the product, equipment or support you are looking for..." required>{{ old('message') }}</textarea>
                    @error('message')
                        <small>{{ $message }}</small>
                    @enderror
                </label>
                <div class="contact-submit-row">
                    <p><span>✦</span> Your information will be used to respond to your enquiry.</p><button class="btn"
                        type="submit">Send message <span>↗</span></button>
                </div>
            </form>
        </div>
    </section>
    <section class="contact-bottom-band">
        <div class="container"><span class="eyebrow light">Quality Medical Supplies For Better Healthcare</span>
            <h2>We're looking forward to hearing from you.</h2>
        </div>
    </section>
@endsection
