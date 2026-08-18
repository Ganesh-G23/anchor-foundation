@extends('layouts.website')

@section('content')
@include('partials.inner-hero', ['heroTitle' => 'Executive Members'])

<section class="team-section py-5">
    <div class="container">

        @forelse($members as $index => $member)
        <div class="member-card{{ $index === count($members) - 1 ? ' mb-0' : '' }}">

            <div class="member-image">
                <img src="{{ website_pick_image($member['image_path'] ?? null, asset('images/teams.jpg')) }}" alt="">
            </div>

            <div class="member-content">

                <div class="top-info">

                    <div>

                        <span class="badge-role">{{ $member['designation'] ?? 'Member' }}</span>

                        <h2>{{ $member['name'] ?? '—' }}</h2>

                        <div class="contact-list">

                            <span><i class="fa-solid fa-phone"></i> {{ $member['phone'] ?? '' }}</span>

                            <span><i class="fa-solid fa-envelope"></i> {{ $member['email'] ?? '' }}</span>

                        </div>

                    </div>

                    <div class="social-icons">

                        <a href="{{ $member['facebook_url'] ?? '#' }}"><i class="fab fa-facebook-f"></i></a>

                        <a href="{{ $member['linkedin_url'] ?? '#' }}"><i class="fab fa-linkedin-in"></i></a>

                        <a href="{{ $member['instagram_url'] ?? '#' }}"><i class="fab fa-instagram"></i></a>

                        <a href="{{ $member['twitter_url'] ?? '#' }}"><i class="fab fa-x-twitter"></i></a>

                    </div>

                </div>

                <div class="divider"></div>

                <p>
                   {{ website_strip_html($member['short_desc'] ?? $member['description'] ?? '') }}
                </p>



            </div>

        </div>
        @empty
        @endforelse
    </div>
</section>
@endsection
