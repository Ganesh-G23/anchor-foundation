@php
    $settings = $websiteSettings ?? [];
    $contact = $contactDetails ?? [];
    $impactEnabled = (int) ($settings['navbar_impact_enabled'] ?? 0) === 1;
    $causeEnabled = (int) ($settings['navbar_cause_enabled'] ?? 0) === 1;
    $email = $contact['email'] ?? $settings['email'] ?? 'anchorfoundation@gmail.com';
    $phone = $contact['mobile'] ?? $contact['phone'] ?? $settings['mobile'] ?? '091 1234567890';
    $mapsUrl = '';
    if (!empty($contact['latitude']) && !empty($contact['longitude'])) {
        $mapsUrl = 'https://www.google.com/maps?q=' . $contact['latitude'] . ',' . $contact['longitude'];
    } elseif (!empty($contact['address'])) {
        $mapsUrl = 'https://www.google.com/maps?q=' . urlencode($contact['address']);
    }
    $socials = website_social_urls($settings, $contact);
@endphp
<footer class="footer-modern {{ $footerClass ?? '' }}">

<div class="container">

<div class="row gy-5">

<div class="col-lg-3">

<img src="{{ asset('images/logo.png') }}" class="footer-logo mb-4">

<p>
The Anchor Foundation is committed to improving lives through
education, healthcare, social welfare and community development.
</p>

</div>

<div class="col-lg-3">
<div class="footer-box">
<h5>Explore</h5>

<ul>

<li><a href="{{ route('website.about') }}">About Us</a></li>

<li><a href="{{ route('website.gallery') }}">Gallery</a></li>

<li><a href="{{ route('website.members') }}">Executive Members</a></li>

<li><a href="{{ route('website.partners') }}">Partners</a></li>

@if($impactEnabled)
<li><a href="{{ route('website.impact') }}">Our Impact</a></li>
@endif

@if($causeEnabled)
<li><a href="{{ route('website.causes') }}">Causes</a></li>
@endif

<li><a href="{{ route('website.contact') }}">Contact</a></li>

</ul>
</div>
</div>

<div class="col-lg-3">
<div class="footer-box">
<h5>Support</h5>

<ul>

<li><a href="{{ route('website.privacy') }}">Privacy Policy</a></li>

<li><a href="{{ route('website.terms') }}">Terms & Conditions</a></li>

<li><a href="{{ route('website.refund') }}">Refund Policy</a></li>

<li><a href="{{ route('website.cookies') }}">Cookies Policy</a></li>

</ul>
</div>
</div>

<div class="col-lg-3">

<h5>Contact</h5>

<div class="contact-item">

<i class="fa-solid fa-envelope"></i>

<span>{{ $email }}</span>

</div>

<div class="contact-item">

<i class="fa-solid fa-phone"></i>

<span>{{ $phone }}</span>

</div>

<div class="contact-item">

<i class="fa-solid fa-location-dot"></i>

<span>View on Google Maps</span>

</div>

</div>

</div>

<hr>

<div class="footer-bottom">

<p>
&copy; {{ date('Y') }} The Anchor Foundation. All Rights Reserved.
</p>

<div class="social">

<a href="{{ $socials['facebook'] ?: '#' }}"><i class="fab fa-facebook-f"></i></a>

<a href="{{ $socials['twitter'] ?: '#' }}"><i class="fab fa-x-twitter"></i></a>

<a href="{{ $socials['instagram'] ?: '#' }}"><i class="fab fa-instagram"></i></a>

<a href="{{ $socials['youtube'] ?: '#' }}"><i class="fab fa-youtube"></i></a>

<a href="{{ $socials['linkedin'] ?: '#' }}"><i class="fab fa-linkedin-in"></i></a>

</div>

</div>

</div>

</footer>
