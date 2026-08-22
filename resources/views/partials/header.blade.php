<header>
    <nav>
        <div class="logo">
            <a href="{{ url(app()->getLocale()) }}" class="logo-link">
                <div class="logo-img">
                    <img src="{{ asset('assets/logo_polines_blu_speed.png') }}" alt="Logo PPID Polines">
                </div>
            </a>
        </div>

        <ul class="nav-links">
            <li class="has-dropdown">
                <a href="#profil">{{ __('messages.nav.profile') }}</a>
                <ul class="dropdown">
                    <li><a href="https://web.polines.ac.id/id/tentang-polines/" target="_blank" rel="noopener noreferrer">{{ __('messages.nav.profile_polines') }}</a></li>
                    <li><a href="{{ url(app()->getLocale() . '/profil/profilppid') }}">{{ __('messages.nav.profile_ppid') }}</a></li>
                    <li><a href="{{ url(app()->getLocale() . '/profil/tugas') }}">{{ __('messages.nav.duties') }}</a></li>
                    <li><a href="{{ url(app()->getLocale() . '/profil/strukturorganisasi') }}">{{ __('messages.nav.structure') }}</a></li>
                    <li><a href="{{ url(app()->getLocale() . '/profil/visimisi') }}">{{ __('messages.nav.vision') }}</a></li>
                    <li><a href="{{ url(app()->getLocale() . '/profil/kontak') }}">{{ __('messages.nav.contact') }}</a></li>
                </ul>
            </li>
            <li class="has-dropdown">
                <a href="#formulir">{{ __('messages.nav.forms') }}</a>
                <ul class="dropdown">
                    <li><a href="{{ url(app()->getLocale() . '/formulir/permintaaninformasi') }}">{{ __('messages.nav.request_form') }}</a></li>
                    <li><a href="{{ url(app()->getLocale() . '/formulir/keberataninformasi') }}">{{ __('messages.nav.objection_form') }}</a></li>
                    <li><a href="{{ url(app()->getLocale() . '/tracking') }}"><i class="fas fa-search"></i> {{ __('messages.nav.tracking') }}</a></li>
                </ul>
            </li>
            <li class="has-dropdown">
                <a href="#informasi">{{ __('messages.nav.information') }}</a>
                <ul class="dropdown">
                    <li><a href="{{ url(app()->getLocale() . '/informasi/informasiberkala') }}">{{ __('messages.nav.regular_info') }}</a></li>
                    <li><a href="{{ url(app()->getLocale() . '/informasi/informasisertamerta') }}">{{ __('messages.nav.immediate_info') }}</a></li>
                    <li><a href="{{ url(app()->getLocale() . '/informasi/informasisetiapsaat') }}">{{ __('messages.nav.available_info') }}</a></li>
                    <li><a href="{{ url(app()->getLocale() . '/informasi/informasidikecualikan') }}">{{ __('messages.nav.excluded_info') }}</a></li>
                    <li><a href="{{ url(app()->getLocale() . '/informasi/regulasi') }}">{{ __('messages.nav.regulations') }}</a></li>
                    <li><a href="{{ url(app()->getLocale() . '/informasi/daftarinformasipublik') }}">{{ __('messages.nav.public_info_list') }}</a></li>
                    <li><a href="https://web.polines.ac.id/id/rencana-strategis/" target="_blank">{{ __('messages.nav.strategic_plan') }}</a></li>
                </ul>
            </li>
            <li class="has-dropdown">
                <a href="#layanan">{{ __('messages.nav.services') }}</a>
                <ul class="dropdown">
                    <li><a href="https://kemdikbud.lapor.go.id/" target="_blank">{{ __('messages.nav.request_procedure') }}</a></li>
                    <li><a href="{{ url(app()->getLocale() . '/layanan/prosedurkeberatan') }}">{{ __('messages.nav.objection_procedure') }}</a></li>
                    <li><a href="{{ url(app()->getLocale() . '/layanan/maklumat') }}">{{ __('messages.nav.pledge') }}</a></li>
                    <li><a href="{{ url(app()->getLocale() . '/layanan/standarpelayanan') }}">{{ __('messages.nav.service_standard') }}</a></li>
                    <li><a href="https://sitara.polines.ac.id/" target="_blank">{{ __('messages.nav.mail_tracking') }}</a></li>
                    <li><a href="https://web.polines.ac.id/id/whistleblowing-systems-wbs/" target="_blank">{{ __('messages.nav.whistleblowing') }}</a></li>
                </ul>
            </li>
            <li class="has-dropdown">
                <a href="#publikasi">{{ __('messages.nav.publications') }}</a>
                <ul class="dropdown">
                    <li><a href="{{ url(app()->getLocale() . '/publikasi/direktori') }}">{{ __('messages.nav.directory') }}</a></li>
                    <li><a href="{{ url(app()->getLocale() . '/publikasi/surveykepuasan') }}">{{ __('messages.nav.satisfaction_survey') }}</a></li>
                    <li><a href="{{ url(app()->getLocale() . '/publikasi/berita') }}">{{ __('messages.nav.news') }}</a></li>
                    <li><a href="https://web.polines.ac.id/id/category/pengumuman/">{{ __('messages.nav.announcements') }}</a></li>
                    <li><a href="{{ url(app()->getLocale() . '/informasi/informasisetiapsaat/pedoman') }}">{{ __('messages.nav.guidelines') }}</a></li>
                    <li><a href="https://p3m.polines.ac.id/" target="_blank">{{ __('messages.nav.research') }}</a></li>
                    <li><a href="{{ url(app()->getLocale() . '/informasi/informasisetiapsaat/datastatistik') }}">{{ __('messages.nav.statistics') }}</a></li>
                </ul>
            </li>
        </ul>

        {{-- Search --}}
        <div class="search-container">
            <div class="search-icon-wrap">
                <button class="search-button" aria-label="{{ __('messages.open_search') }}" style="background: none; border: none; cursor: pointer; padding: 0;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="8"></circle>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                    </svg>
                </button>
            </div>
            <div class="search-box-container">
                <input type="search" class="search-box" placeholder="{{ __('messages.search_placeholder') }}" aria-label="{{ __('messages.search_placeholder') }}">
            </div>
        </div>

        {{-- Mobile Menu Button --}}
        <button class="mobile-menu-btn" aria-label="Toggle menu">☰</button>
    </nav>
</header>