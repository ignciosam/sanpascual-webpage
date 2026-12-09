@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pages/contact.css') }}">
@endpush

@section('title', 'Contact Us')
@section('meta_description', 'Contact the Municipality of San Pascual, Batangas. Official address, email, telephone, office hours, and location details will be published here.')

@section('content')
    @php
        $email = config('municipality.email');
        $trunkline = config('municipality.trunkline');
        $map = config('municipality.map');
    @endphp

    <x-page-header
        eyebrow="Get in touch"
        title="Contact Us"
        lead="Reach the Municipal Government of San Pascual, Batangas. Official contact details will be published here once verified."
    />

    <div class="page-content">
        <div class="container">
            <x-content-notice title="Official contact details pending">
                Telephone numbers and the municipal email address have not yet been supplied. The contact form below is a frontend preview and is not connected to a mailing service.
            </x-content-notice>

            <div class="row g-4 align-items-start">
                <div class="col-lg-7">
                    <section class="contact-form-card" aria-labelledby="contact-form-heading">
                        <div class="contact-form-card__header">
                            <span class="eyebrow">Send a message</span>
                            <h2 id="contact-form-heading">Contact the Municipal Hall</h2>
                            <p>
                                Use this form to prepare an inquiry for the Municipal Government. Form delivery is not yet enabled
                                in this initial frontend build.
                            </p>
                            <span class="preview-badge">
                                <i class="bi bi-window" aria-hidden="true"></i>
                                Frontend preview
                            </span>
                        </div>

                        <div class="form-status" id="contactFormStatus" role="status" aria-live="polite" hidden>
                            <i class="bi bi-info-circle" aria-hidden="true"></i>
                            <p class="mb-0"></p>
                        </div>

                        <form class="contact-form" id="contactPreviewForm" data-contact-form>
                            <div class="row g-3">
                                <div class="col-12 col-md-6">
                                    <label class="form-label" for="contact-name">
                                        Full name <span class="required-mark" aria-hidden="true">*</span>
                                        <span class="visually-hidden">(required)</span>
                                    </label>
                                    <input
                                        type="text"
                                        class="form-control"
                                        id="contact-name"
                                        name="name"
                                        autocomplete="name"
                                        placeholder="Enter your full name"
                                        required
                                    >
                                </div>

                                <div class="col-12 col-md-6">
                                    <label class="form-label" for="contact-email">
                                        Email address <span class="required-mark" aria-hidden="true">*</span>
                                        <span class="visually-hidden">(required)</span>
                                    </label>
                                    <input
                                        type="email"
                                        class="form-control"
                                        id="contact-email"
                                        name="email"
                                        autocomplete="email"
                                        placeholder="name@example.com"
                                        required
                                    >
                                </div>

                                <div class="col-12 col-md-6">
                                    <label class="form-label" for="contact-phone">Contact number <span class="optional-mark">(optional)</span></label>
                                    <input
                                        type="tel"
                                        class="form-control"
                                        id="contact-phone"
                                        name="phone"
                                        autocomplete="tel"
                                        placeholder="Include area code if applicable"
                                    >
                                </div>

                                <div class="col-12 col-md-6">
                                    <label class="form-label" for="contact-subject">
                                        Subject <span class="required-mark" aria-hidden="true">*</span>
                                        <span class="visually-hidden">(required)</span>
                                    </label>
                                    <input
                                        type="text"
                                        class="form-control"
                                        id="contact-subject"
                                        name="subject"
                                        placeholder="Brief subject of your message"
                                        required
                                    >
                                </div>

                                <div class="col-12">
                                    <label class="form-label" for="contact-message">
                                        Message <span class="required-mark" aria-hidden="true">*</span>
                                        <span class="visually-hidden">(required)</span>
                                    </label>
                                    <textarea
                                        class="form-control"
                                        id="contact-message"
                                        name="message"
                                        rows="6"
                                        placeholder="Write your message here"
                                        aria-describedby="contact-form-note"
                                        required
                                    ></textarea>
                                </div>

                                <div class="col-12">
                                    <p class="form-note" id="contact-form-note">
                                        <i class="bi bi-shield-lock" aria-hidden="true"></i>
                                        Please do not include sensitive personal information. This preview does not transmit or store any data.
                                    </p>
                                </div>

                                <div class="col-12">
                                    <div class="form-actions">
                                        <button type="button" class="btn btn-maroon" data-contact-submit>
                                            Send message
                                            <i class="bi bi-send" aria-hidden="true"></i>
                                        </button>
                                        <span class="form-actions__note">No message will be sent from this preview.</span>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </section>
                </div>

                <aside class="col-lg-5" aria-label="Municipal contact information">
                    <div class="contact-info-card">
                        <span class="eyebrow eyebrow--compact">Municipal Hall</span>
                        <h2>Contact information</h2>
                        <p class="contact-info-card__intro">The Municipal Hall address is shown below. Additional contact channels will be published once verified.</p>

                        <ul class="contact-detail-list">
                            <li>
                                <span class="contact-detail-list__icon" aria-hidden="true"><i class="bi bi-geo-alt"></i></span>
                                <div>
                                    <span class="contact-detail-list__label">Address</span>
                                    <address>
                                        {{ config('municipality.address.line_1') }}<br>
                                        {{ config('municipality.address.line_2') }}
                                    </address>
                                    <small>{{ config('municipality.address.note') }}</small>
                                </div>
                            </li>

                            <li>
                                <span class="contact-detail-list__icon" aria-hidden="true"><i class="bi bi-envelope"></i></span>
                                <div>
                                    <span class="contact-detail-list__label">Email</span>
                                    @if ($email)
                                        <a href="mailto:{{ $email }}">{{ $email }}</a>
                                    @else
                                        <span class="pending-value">To be provided</span>
                                    @endif
                                    <small>Official government email address</small>
                                </div>
                            </li>

                            <li>
                                <span class="contact-detail-list__icon" aria-hidden="true"><i class="bi bi-telephone"></i></span>
                                <div>
                                    <span class="contact-detail-list__label">Telephone</span>
                                    @if ($trunkline)
                                        <a href="tel:{{ preg_replace('/[^0-9+]/', '', $trunkline) }}">{{ $trunkline }}</a>
                                    @else
                                        <span class="pending-value">To be provided</span>
                                    @endif
                                    <small>Municipal trunkline</small>
                                </div>
                            </li>

                            <li>
                                <span class="contact-detail-list__icon" aria-hidden="true"><i class="bi bi-clock"></i></span>
                                <div>
                                    <span class="contact-detail-list__label">Office hours</span>
                                    <strong>{{ config('municipality.office_hours') }}</strong>
                                    <small>Philippine Standard Time</small>
                                </div>
                            </li>
                        </ul>

                        <div class="contact-info-card__emergency">
                            <span class="contact-info-card__emergency-icon" aria-hidden="true"><i class="bi bi-telephone-fill"></i></span>
                            <div>
                                <span>In an emergency, call</span>
                                <a href="tel:911">911</a>
                            </div>
                        </div>
                    </div>
                </aside>
            </div>

            <section class="contact-map-section" aria-labelledby="contact-map-heading">
                <div class="contact-map-section__header">
                    <div>
                        <span class="eyebrow">Location</span>
                        <h2 id="contact-map-heading">Find the Municipal Hall</h2>
                    </div>
                    <a class="text-link" href="{{ $map['external_url'] }}" target="_blank" rel="noopener noreferrer">
                        Open in Google Maps
                        <i class="bi bi-box-arrow-up-right" aria-hidden="true"></i>
                    </a>
                </div>

                @if (filled($map['embed_url']))
                    <div class="contact-map contact-map--embed">
                        <iframe
                            src="{{ $map['embed_url'] }}"
                            title="Map of the Municipal Hall, San Pascual, Batangas"
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"
                            allowfullscreen
                        ></iframe>
                    </div>
                @else
                    <div class="contact-map contact-map--placeholder">
                        <span class="placeholder-label contact-map__badge">Map placeholder</span>
                        <span class="contact-map__pin" aria-hidden="true"><i class="bi bi-geo-alt-fill"></i></span>
                        <div class="contact-map__caption">
                            <strong>Municipal Hall</strong>
                            <span>Aquino Avenue, Poblacion, San Pascual</span>
                        </div>
                    </div>
                @endif
            </section>
        </div>
    </div>
@endsection
