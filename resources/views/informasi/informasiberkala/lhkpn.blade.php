@extends('layouts.app')

@section('title', __('messages.lhkpn.title') . ' - PPID Polines')

@section('content')

<section class="features">
    <div class="features-container">

        <h1 class="section-title" style="text-align:center; color:#0099cc;">{{ __('messages.lhkpn.title') }}</h1>

        <div class="content-section">
            <h4 style="text-align:center; font-size: 16px; font-weight: 600; margin: 16px 0 32px 0;">{{ __('messages.lhkpn.subtitle') }}</h4>

            <div class="table-responsive">
                <table class="info-table">
                    <thead>
                        <tr>
                            <th style="width: 70px;">{{ __('messages.lhkpn.no') }}</th>
                            <th>{{ __('messages.lhkpn.name') }}</th>
                            <th style="width: 130px;">{{ __('messages.lhkpn.document') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>1.</td>
                            <td>Dr. Eni Dwi Wardihani, S.T., M.T.</td>
                            <td><a class="download-link" href="https://ppid.polines.ac.id/sites/default/files/1.%20Dr.%20ENI%20DWI%20WARDIHANI%20%2C%20S.T.%2C%20M.T..pdf">{{ __('messages.lhkpn.view') }}</a></td>
                        </tr>
                        <tr>
                            <td>2.</td>
                            <td>Dr. Samuel Beta Kuntarjo, Ing.Tech., M.T.</td>
                            <td><a class="download-link" href="https://ppid.polines.ac.id/sites/default/files/2.%20Dr.%20SAMUEL%20BETA%20KUNTARDJO%20%2C%20Ing.Tech%2C%20M.T..pdf">{{ __('messages.lhkpn.view') }}</a></td>
                        </tr>
                        <tr>
                            <td>3.</td>
                            <td>Dr. Karnowahadi, S.E., M.M.</td>
                            <td><a class="download-link" href="https://ppid.polines.ac.id/sites/default/files/3.%20Dr.%20KARNOWAHADI%20%2C%20S.E.%2C%20M.M.%20%282%29.pdf">{{ __('messages.lhkpn.view') }}</a></td>
                        </tr>
                        <tr>
                            <td>4.</td>
                            <td>Dianita Ratna K.,ST.,MT.</td>
                            <td><a class="download-link" href="https://ppid.polines.ac.id/sites/default/files/5.%20Wadir%204%20Dianita.pdf">{{ __('messages.lhkpn.view') }}</a></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</section>
@endsection

