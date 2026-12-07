<section class="card motto-card mb-3 mb-md-4">
    <div class="card-body p-4 p-md-5">
        <div class="section-label mb-3"><i class="bi bi-stars me-1"></i>Motto</div>
        {{-- Strips straight and curly quotes saved in the text, so they don't double --}}
        <p class="motto-text mb-0">&ldquo;{{ preg_replace('/^[\s"\x{201C}\x{201D}\x{2018}\x{2019}]+|[\s"\x{201C}\x{201D}\x{2018}\x{2019}]+$/u', '', $profile->motto ?? '') }}&rdquo;</p>
    </div>
</section>