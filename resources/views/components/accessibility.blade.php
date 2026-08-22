<!-- Tombol Aksesibilitas -->
<button 
    id="accessibility-btn"
    class="accessibility-toggle"
    aria-label="{{ __('messages.accessibility.toggle') }}"
    aria-expanded="false">
    <i class="fas fa-universal-access"></i>
</button>

<!-- Panel Aksesibilitas -->
<div id="accessibility-panel" class="accessibility-panel" role="dialog" aria-label="{{ __('messages.accessibility.settings') }}">
    <div class="access-header">
        <h3>{{ __('messages.accessibility.settings') }}</h3>
        <button id="close-accessibility" class="close-btn" aria-label="{{ __('messages.accessibility.close') }}">
            <i class="fas fa-times"></i>
        </button>
    </div>

    <div class="access-content">
        <!-- Ukuran Teks -->
        <div class="access-section">
            <h4><i class="fas fa-text-height"></i> {{ __('messages.accessibility.font_size') }}</h4>
            <div class="access-controls">
                <button class="access-btn" id="decrease-font" aria-label="{{ __('messages.accessibility.decrease') }}">
                    <i class="fas fa-minus"></i> A
                </button>
                <button class="access-btn" id="reset-font" aria-label="{{ __('messages.accessibility.reset') }}">
                    <i class="fas fa-redo"></i> A
                </button>
                <button class="access-btn" id="increase-font" aria-label="{{ __('messages.accessibility.increase') }}">
                    <i class="fas fa-plus"></i> A
                </button>
            </div>
        </div>

        <!-- Mode Tampilan -->
        <div class="access-section">
            <h4><i class="fas fa-eye"></i> {{ __('messages.accessibility.display') }}</h4>
            <button class="access-option" id="high-contrast" aria-pressed="false">
                <i class="fas fa-adjust"></i>
                <span>{{ __('messages.accessibility.high_contrast') }}</span>
            </button>
            <button class="access-option" id="grayscale" aria-pressed="false">
                <i class="fas fa-palette"></i>
                <span>{{ __('messages.accessibility.grayscale') }}</span>
            </button>
            <button class="access-option" id="invert-colors" aria-pressed="false">
                <i class="fas fa-exchange-alt"></i>
                <span>{{ __('messages.accessibility.invert') }}</span>
            </button>
        </div>

        <!-- Keterbacaan -->
        <div class="access-section">
            <h4><i class="fas fa-book-open"></i> {{ __('messages.accessibility.readability') }}</h4>
            <button class="access-option" id="dyslexia-font" aria-pressed="false">
                <i class="fas fa-font"></i>
                <span>{{ __('messages.accessibility.dyslexia_font') }}</span>
            </button>
            <button class="access-option" id="wide-line-height" aria-pressed="false">
                <i class="fas fa-align-justify"></i>
                <span>{{ __('messages.accessibility.line_height') }}</span>
            </button>
            <button class="access-option" id="wide-letter-spacing" aria-pressed="false">
                <i class="fas fa-text-width"></i>
                <span>{{ __('messages.accessibility.letter_spacing') }}</span>
            </button>
        </div>

        <!-- Navigasi -->
        <div class="access-section">
            <h4><i class="fas fa-mouse-pointer"></i> {{ __('messages.accessibility.navigation') }}</h4>
            <button class="access-option" id="highlight-links" aria-pressed="false">
                <i class="fas fa-link"></i>
                <span>{{ __('messages.accessibility.highlight_links') }}</span>
            </button>
            <button class="access-option" id="big-cursor" aria-pressed="false">
                <i class="fas fa-hand-pointer"></i>
                <span>{{ __('messages.accessibility.big_cursor') }}</span>
            </button>
            <button class="access-option" id="reading-guide" aria-pressed="false">
                <i class="fas fa-ruler-horizontal"></i>
                <span>{{ __('messages.accessibility.reading_guide') }}</span>
            </button>
        </div>

        <!-- Language Switcher -->
        <div class="access-section">
            <h4><i class="fas fa-globe"></i> {{ __('messages.accessibility.language') }}</h4>
            @php
                $currentLocale = app()->getLocale();
                $supportedLocales = ['id', 'en', 'zh', 'ar'];
                $path = trim(request()->path(), '/');
                $segments = $path === '' ? [] : explode('/', $path);
                if (!empty($segments) && in_array($segments[0], $supportedLocales, true)) {
                    array_shift($segments);
                }
                $query = request()->getQueryString();
                $localeData = [
                    'id' => ['flag' => '🇮🇩', 'name' => 'ID', 'fullName' => 'Indonesia'],
                    'en' => ['flag' => '🇬🇧', 'name' => 'EN', 'fullName' => 'English'],
                    'zh' => ['flag' => '🇨🇳', 'name' => '中文', 'fullName' => '中文'],
                    'ar' => ['flag' => '🇸🇦', 'name' => 'AR', 'fullName' => 'العربية'],
                ];
            @endphp
            @foreach($localeData as $locale => $data)
                @php
                    $localePath = $locale . (count($segments) ? '/' . implode('/', $segments) : '');
                    $localeUrl = url($localePath) . ($query ? '?' . $query : '');
                @endphp
                <a href="{{ $localeUrl }}" 
                   class="access-option lang-option {{ $locale === $currentLocale ? 'active' : '' }}" 
                   data-lang="{{ $locale }}"
                   data-flag="{{ $data['flag'] }}"
                   data-name="{{ $data['name'] }}"
                   aria-pressed="{{ $locale === $currentLocale ? 'true' : 'false' }}"
                   aria-current="{{ $locale === $currentLocale ? 'true' : 'false' }}">
                    <span class="flag-icon">{{ $data['flag'] }}</span>
                    <span class="lang-name">{{ $data['fullName'] }}</span>
                </a>
            @endforeach
        </div>

        <!-- Animasi -->
        <div class="access-section">
            <h4><i class="fas fa-film"></i> Animasi</h4>
            <button class="access-option" id="reduce-animations" aria-pressed="false">
                <i class="fas fa-ban"></i>
                <span>{{ __('messages.accessibility.reduce_animations') }}</span>
            </button>
        </div>

        <!-- Reset -->
        <div class="access-section">
            <button class="access-reset" id="reset-all-accessibility">
                <i class="fas fa-undo"></i>
                {{ __('messages.accessibility.reset_all') }}
            </button>
        </div>
    </div>
</div>

<!-- Reading Guide Overlay -->
<div id="reading-guide-overlay" class="reading-guide"></div>
