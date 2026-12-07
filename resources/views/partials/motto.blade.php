<section class="card motto-card mb-3 mb-md-4">
    <div class="card-body p-4 p-md-5">
        <div class="section-label mb-3"><i class="bi bi-stars me-1"></i>Motto</div>
        {{-- Removes quotes already saved in the text, so they don't double --}}
        <p class="motto-text mb-0">&ldquo;{{ preg_replace('/^[\s"“”]+|[\s"“”]+$/u', '', $profile->motto ?? '') }}&rdquo;</p>
    </div>
</section>
