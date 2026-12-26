@extends('admin.layouts.app')

@section('title', 'Enquiries | Tibet Admin')

@section('content')
    <div class="page-head">
        <div>
            <h1>Enquiries</h1>
            <p>Recent traveler permit &amp; tour requests</p>
        </div>
    </div>

    <div class="metis-card" style="overflow-x: auto;">
        <table class="metis-table">
            <thead>
                <tr>
                    <th>Traveler</th>
                    <th>Route / Tour</th>
                    <th>Country</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><strong>Elena Rostova</strong></td>
                    <td>8 Days Tibet Everest Base Camp Group Tour</td>
                    <td>Germany</td>
                    <td><span class="pill-badge pill-green">Confirmed</span></td>
                </tr>
                <tr>
                    <td><strong>Arvind Nair</strong></td>
                    <td>Mount Kailash &amp; Manasarovar Kora</td>
                    <td>India</td>
                    <td><span class="pill-badge pill-blue">Permit Processing</span></td>
                </tr>
                <tr>
                    <td><strong>Claire Beaumont</strong></td>
                    <td>Namtso Lake &amp; Lhasa Cultural Tour</td>
                    <td>France</td>
                    <td><span class="pill-badge pill-red">New</span></td>
                </tr>
            </tbody>
        </table>
    </div>
@endsection
