@extends('index')

@section('main-panel')
<div class="row">
  <form id="retailLogForm" class="d-flex flex-md-row flex-column gap-4" action="{{ route('log.barang.store') }}" method="POST">
    @csrf
    @include('log.retail.partials.prev-items-card')
    @include('log.retail.partials.add-items-card')
  </form>
</div>

{{-- Transaction Confirmation Modal --}}
@include('components.transaction-confirmation-modal', [
    'modalId' => 'retailConfirmationModal',
    'title' => 'Konfirmasi Log Barang Retail',
    'formId' => 'retailLogForm',
])

@endsection

@push("scripts")

@endpush
