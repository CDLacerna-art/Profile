<div class="card sidebar-card text-center">
    <div class="sidebar-banner"></div>

    <div class="card-body px-4 pb-4 pt-0">

        {{-- Circular profile picture --}}
        <div class="mb-3">
            @if ($profile->photo_url)
                <img src="{{ $profile->photo_url }}" class="avatar rounded-circle position-relative"
                     alt="Profile photo of {{ $profile->full_name }}">
            @else
                <div class="avatar rounded-circle position-relative d-inline-flex align-items-center justify-content-center text-secondary fs-1 fw-bold">
                    {{ $profile->initials }}
                </div>
            @endif
        </div>

        {{-- Name, course, year and section --}}
        <h1 class="h4 fw-bold mb-1">{{ $profile->full_name }}</h1>
        <p class="text-secondary mb-2">{{ $profile->course }}</p>
        <span class="year-badge">{{ $profile->year_section }}</span>

        {{-- Links --}}
        <div class="d-grid gap-2 mt-4 text-start">
            @if ($profile->facebook_url)
                <a href="{{ $profile->facebook_url }}" target="_blank" rel="noopener" class="social-link">
                    <i class="bi bi-facebook"></i>Facebook
                </a>
            @endif
            @if ($profile->email)
                <a href="mailto:{{ $profile->email }}" class="social-link">
                    <i class="bi bi-envelope-fill"></i>Gmail
                </a>
            @endif
            @if ($profile->github_url)
                <a href="{{ $profile->github_url }}" target="_blank" rel="noopener" class="social-link">
                    <i class="bi bi-github"></i>GitHub
                </a>
            @endif
        </div>

        <a href="{{ route('profile.edit') }}" class="btn btn-link btn-sm text-secondary mt-3">
            <i class="bi bi-pencil-square me-1"></i>Edit profile
        </a>
    </div>
</div>
