@extends('layouts.app')

@section('title', __('messages.info_serta_merta.title') . ' - PPID Polines')

@section('content')

<section class="features">
    <div class="features-container">

        <h1 class="section-title u-textalign">{{ strtoupper(__('messages.info_serta_merta.title')) }}</h1>

        <div class="content-section">
            <p class="u-textalign-2">
                {{ __('messages.info_serta_merta.subtitle') }}
            </p>

            <div class="table-responsive u-maxwidth">
                <table class="info-table u-boxshadow">
                    <thead>
                        <tr>
                            <th class="u-background-3">{{ strtoupper(__('messages.info_serta_merta.year')) }}</th>
                            <th class="u-background-4"></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="u-transition">
                            <td class="u-textalign-3">2024</td>
                            <td class="u-textalign-4">
                                <a class="download-link u-padding" href="https://drive.google.com/drive/u/0/folders/1ItpH0VMhWZv6ruyy4_dBvtPYH9TC74GK">{{ __('messages.info_serta_merta.view') }}</a>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <p class="u-textalign-5">
                <i class="fas fa-info-circle u-marginright"></i>
                {{ __('messages.info_serta_merta.info_footer') }}
            </p>
        </div>

    </div>
</section>

<style nonce="{{ Vite::cspNonce() }}">
.info-table tbody tr:hover {
    background-color: #f8f9fa;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}
</style>

@endsection

