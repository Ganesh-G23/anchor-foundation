<section class="about-hero">
    <div class="container">
        <nav class="breadcrumb-box">
            <a href="{{ route('website.home') }}">Home</a>
            @if(!empty($breadcrumbParent))
            <span>/</span>
            <a href="{{ $breadcrumbParentUrl }}">{{ $breadcrumbParent }}</a>
            @endif
            <span>/</span>
            <span>{{ $heroTitle }}</span>
        </nav>

        <h1>{{ $heroHeading ?? $heroTitle }}</h1>
        <p>
            Together we Anchor Hope in every life we touch.
        </p>
    </div>
</section>
