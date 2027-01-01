@extends('layouts.app')
@section('title', 'Procurement Services')
@section('meta_description', 'Request medical equipment and healthcare product quotations from CAREGOFIRST LIMITED for
    institutional procurement in Tanzania.')
@section('content')
    <section class="page-hero"><span class="eyebrow">INSTITUTIONAL PROCUREMENT</span>
        <h1>Procurement support that starts with understanding your needs.</h1>
        <p>Share your product list, quantities and technical requirements. CAREGOFIRST LIMITED will review the enquiry and
            follow up with your organisation.</p>
    </section>
    <section class="section container info-page-grid">
        <div><span class="eyebrow">HOW IT WORKS</span>
            <h2>A clear quotation process</h2>
            <ol class="procurement-steps">
                <li><strong>Send your requirements</strong>
                    <p>Add products to your quotation list, enter quantities and include specifications or preferred brands.
                    </p>
                </li>
                <li><strong>Our team reviews your request</strong>
                    <p>We review the submitted product details and may contact you to clarify technical or delivery
                        requirements.</p>
                </li>
                <li><strong>Receive a quotation response</strong>
                    <p>Our team follows up with the quotation details and any relevant product information available for the
                        request.</p>
                </li>
                <li><strong>Track your request</strong>
                    <p>Use the quotation reference number and email address to check the current processing status.</p>
                </li>
            </ol><a class="btn" href="{{ route('quote.cart') }}">Start a quotation request</a>
        </div>
        <div class="info-highlight"><span>▤</span>
            <h3>Institutional and bulk enquiries</h3>
            <p>For tenders, bulk orders or detailed product schedules, include the relevant documents and specifications
                when contacting our team. Availability, lead times and compliance documentation are confirmed for each
                enquiry.</p><a href="{{ route('contact') }}" class="text-link">Contact our team →</a>
        </div>
    </section>
@endsection
