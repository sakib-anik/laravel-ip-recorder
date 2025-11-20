@extends('layouts.backend.app')
@section('title', 'Login Ips')
@push('css')
<link rel="stylesheet" type="text/css" href="https://unpkg.com/file-upload-with-preview@4.0.2/dist/file-upload-with-preview.min.css">
<script src="https://unpkg.com/file-upload-with-preview@4.0.2/dist/file-upload-with-preview.min.js"></script>
<link rel="stylesheet" type="text/css" href="{{ asset('backend/app-assets/vendors/css/tables/datatable/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('backend/app-assets/vendors/css/tables/datatable/responsive.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('backend/app-assets/vendors/css/tables/datatable/buttons.bootstrap4.min.css') }}">
<style>
    @media (max-width: 768px) {
        .amount-display {
                text-align: center;
                margin-bottom: 1rem;
        }
        
        .amount-display h5 {
            font-size: 0.9rem;
            margin-bottom: 0.5rem;
        }
    }
</style>
@endpush
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="card">
    <div class="card-header border-bottom">
        <div class="row">
            <div class="col-md-10">
                <h3 class="card-title">Login Ips</h3>
            </div>
        </div>
    </div>
    <br/>
    <div class="container">
        <div class="table-responsive">
        <table class="table zero-configuration">
            <thead>
                <tr>
                    <th>Id</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>IP Address</th>
                    <th>Logged On</th>
                </tr>
            </thead>
            <tbody>
              @foreach($ips as $ip)
                  <tr>
                      <td>{{ $ip->id }}</td>
                      <td>{{ 
                          $ip->name
                      }}</td>
                      <td>{{ $ip->email }}</td>
                      <td>{{ $ip->ip }}</td>
                      <td>{{ \Carbon\Carbon::parse($ip->created_at)->format('d/m/Y h:i A') }}</td>
                  </tr>
              @endforeach
            </tbody>
            </table>
        </div>
    </div>
    
    <div class="d-flex justify-content-between align-items-center row py-3 gap-3 gap-md-0">
        &nbsp;
    </div>
    <div class="d-flex justify-content-between align-items-center row py-3 gap-3 gap-md-0">
        &nbsp;
    </div>
    </div>
</div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/signature_pad/1.5.3/signature_pad.min.js"></script>

@endsection
@push('js')
<script src="{{ asset('backend/app-assets/vendors/js/tables/datatable/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('backend/app-assets/vendors/js/tables/datatable/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('backend/app-assets/vendors/js/tables/datatable/dataTables.buttons.min.js') }}"></script>
<script src="{{ asset('backend/app-assets/vendors/js/tables/datatable/buttons.html5.min.js') }}"></script>
<script src="{{ asset('backend/app-assets/vendors/js/tables/datatable/buttons.print.min.js') }}"></script>
<script src="{{ asset('backend/app-assets/vendors/js/tables/datatable/buttons.bootstrap4.min.js') }}"></script>
<script src="{{ asset('backend/app-assets/vendors/js/tables/datatable/pdfmake.min.js') }}"></script>
<script src="{{ asset('backend/app-assets/vendors/js/tables/datatable/vfs_fonts.js') }}"></script>
<script src="{{ asset('backend/app-assets/js/scripts/datatables/datatable.js') }}"></script>
@endpush