@extends('layouts.app')

@section('content')
<div class="container">
    <div class="x_panel">
        <div class="x_title">
            <p class="h1">{{$user->fullname}}</p>
        </div>
        <!-- Nav tabs -->
        <ul class="nav nav-tabs" id="myTab" role="tablist">
            <li class="nav-item">
                <button class="nav-link active" id="home-tab" data-toggle="tab" href="#home" +type="button" role="tab" aria-controls="home" aria-selected="true">Facturación</button>
            </li>
            <li class="nav-item">
                <button class="nav-link" id="profile-tab" data-toggle="tab" href="#profile" +type="button" role="tab" aria-controls="profile" aria-selected="false">Información de facturación</button>
            </li>
            <li class="nav-item">
                <button class="nav-link" id="messages-tab" data-toggle="tab" href="#messages" +type="button" role="tab" aria-controls="messages" aria-selected="false">Messages</button>
            </li>
        </ul>
        <!-- Tab panes -->
        <div class="tab-content">
            <div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="home-tab"> @include('users.bills',['bills' => $user->bills]) </div>
            <div class="tab-pane fade" id="profile" role="tabpanel" aria-labelledby="profile-tab"> @dump($user->billingInfo) </div>
            <div class="tab-pane fade" id="messages" role="tabpanel" aria-labelledby="messages-tab"> messages </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')

<script>
$(document).ready(
    $('[data-toggle="tab"]').on('shown.bs.tab', function (e) {
        e.target // newly activated tab
        e.relatedTarget // previous active tab

        console.log(e.target, e.relatedTarget)
    })
    );
</script>
@endpush

