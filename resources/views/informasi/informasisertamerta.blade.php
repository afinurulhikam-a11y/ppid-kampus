@extends('layouts.app')

@section('title', __('messages.info_serta_merta.title') . ' - PPID Polines')

@section('content')

<section class="features">
    <div class="features-container">

        <h2 class="section-title" style="text-align:center; color:#03428B; margin-bottom: 16px;">{{ strtoupper(__('messages.info_serta_merta.title')) }}</h2>

        <div class="content-section">
            <p style="text-align:center; font-size: 15px; color: #555; margin: 0 auto 40px auto; max-width: 700px; line-height: 1.6;">
                {{ __('messages.info_serta_merta.subtitle') }}
            </p>

            <div class="table-responsive" style="max-width: 800px; margin: 0 auto;">
                <table class="info-table" style="box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
                    <thead>
                        <tr>
                            <th style="background: linear-gradient(135deg, #03428B 0%, #0066cc 100%); color: white; padding: 18px; font-size: 15px; font-weight: 600; letter-spacing: 0.5px;">{{ strtoupper(__('messages.info_serta_merta.year')) }}</th>
                            <th style="background: linear-gradient(135deg, #03428B 0%, #0066cc 100%); color: white; padding: 18px; width: 140px; text-align: center; font-size: 15px; font-weight: 600;"></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr style="transition: all 0.2s ease;">
                            <td style="text-align: center; font-weight: 600; font-size: 16px; padding: 24px; color: #333;">2024</td>
                            <td style="text-align: center; padding: 24px;">
                                <a class="download-link" href="https://drive.google.com/drive/u/0/folders/1ItpH0VMhWZv6ruyy4_dBvtPYH9TC74GK" style="padding: 8px 24px; font-size: 14px;">{{ __('messages.info_serta_merta.view') }}</a>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <p style="text-align: center; font-size: 13px; color: #888; margin-top: 32px;">
                <i class="fas fa-info-circle" style="margin-right: 6px;"></i>
                {{ __('messages.info_serta_merta.info_footer') }}
            </p>
        </div>

    </div>
</section>

<style>
.info-table tbody tr:hover {
    background-color: #f8f9fa;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}
</style>

@endsection

