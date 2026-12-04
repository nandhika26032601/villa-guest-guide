@extends('layouts.admin', ['menu' => 'admin', 'page' => $page, 'sidebar' => false])
@section('title', $title)

@section('page-breadcrumbs')
    @include('includes.user.breadcrumbs', [
        'first_route' => route('dashboard', ['locale' => app()->getLocale()]),
        'first_name' => __('global.user'),
        'title' => $title,
        'lists' => [['name' => $title, 'url' => '#']],
        'active' => $title,
        'action' => [
            // [
            //     'name' => __('global.new'),
            //     'btn' => 'btn-success',
            //     'onclick' => 'add();',
            //     'icon' => 'ki-outline ki-plus-circle',
            // ],
        ],
    ])
@endsection

@section('page-content')
    <div class="card">
        <div class="card-body">
            <div class="container-fluid py-5">

                <div class="d-flex flex-wrap align-items-center
                justify-content-between mb-5">

                    <div>
                        <h2 class="fw-bold mb-1">
                            Nearest Hospital
                        </h2>

                        <p class="text-muted mb-0">
                            Manage nearest hospital information
                            for villa guests.
                        </p>
                    </div>

                    @if ($hospital)
                        <span class="badge
                {{ $hospital->is_active ? 'bg-success' : 'bg-secondary' }}">

                            {{ $hospital->is_active ? 'ACTIVE' : 'INACTIVE' }}

                        </span>
                    @else
                        <span class="badge bg-warning text-dark">
                            NOT CONFIGURED
                        </span>
                    @endif

                </div>

                @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <div class="fw-semibold mb-2">
                            Please check the following errors:
                        </div>

                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('nearest-hospital.crup', ['locale' => app()->getLocale()]) }}"
                    id="formNearestHospital" onsubmit="event.preventDefault(); crup();">

                    @csrf

                    <div class="card shadow-sm border-0">

                        <div class="card-header bg-white py-4">
                            <h4 class="card-title fw-bold mb-0">
                                Hospital Information
                            </h4>
                        </div>

                        <div class="card-body p-4">

                            <div class="row g-4">

                                {{-- Hospital Name --}}
                                <div class="col-12">

                                    <label for="name" class="form-label fw-semibold">
                                        Hospital Name
                                        <span class="text-danger">*</span>
                                    </label>
                                    <input type="hidden" name="id" id="id" value="{{ $hospital?->id }}">

                                    <input type="hidden" name="mode" id="mode"
                                        value="{{ $hospital ? 'edit' : 'add' }}">
                                    <input type="text" class="form-control @error('name') is-invalid @enderror"
                                        id="name" name="name" maxlength="200" placeholder="Enter hospital name"
                                        value="{{ old('name', $hospital?->name) }}" required>

                                    @error('name')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>

                                {{-- Address --}}
                                <div class="col-12">

                                    <label for="address" class="form-label fw-semibold">
                                        Hospital Address
                                        <span class="text-danger">*</span>
                                    </label>

                                    <textarea class="form-control @error('address') is-invalid @enderror" name="address" id="address" rows="3"
                                        placeholder="Enter complete hospital address" required>{{ old('address', $hospital?->address) }}</textarea>

                                    @error('address')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>

                                {{-- Phone --}}
                                <div class="col-md-6">

                                    <label for="phone" class="form-label fw-semibold">
                                        Phone Number
                                    </label>

                                    <input type="tel" class="form-control @error('phone') is-invalid @enderror"
                                        id="phone" name="phone" maxlength="50" placeholder="+62 ..."
                                        value="{{ old('phone', $hospital?->phone) }}">

                                    @error('phone')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>

                                {{-- Distance --}}
                                <div class="col-md-3">

                                    <label for="distance_km" class="form-label fw-semibold">
                                        Distance (KM)
                                    </label>

                                    <input type="number" class="form-control @error('distance_km') is-invalid @enderror"
                                        id="distance_km" name="distance_km" min="0" max="99999.99" step="0.01"
                                        placeholder="0.00" value="{{ old('distance_km', $hospital?->distance_km) }}">

                                    @error('distance_km')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>

                                {{-- Estimated Minutes --}}
                                <div class="col-md-3">

                                    <label for="estimated_minutes" class="form-label fw-semibold">
                                        Travel Time (Minutes)
                                    </label>

                                    <input type="number"
                                        class="form-control @error('estimated_minutes') is-invalid @enderror"
                                        id="estimated_minutes" name="estimated_minutes" min="0" max="65535"
                                        step="1" placeholder="10"
                                        value="{{ old('estimated_minutes', $hospital?->estimated_minutes) }}">

                                    @error('estimated_minutes')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>

                                {{-- Google Maps --}}
                                <div class="col-12">

                                    <label for="google_maps_url" class="form-label fw-semibold">
                                        Google Maps URL
                                    </label>

                                    <div class="input-group">

                                        <input type="url"
                                            class="form-control @error('google_maps_url') is-invalid @enderror"
                                            id="google_maps_url" name="google_maps_url" maxlength="2048"
                                            placeholder="https://maps.google.com/..."
                                            value="{{ old('google_maps_url', $hospital?->google_maps_url) }}">

                                        @if ($hospital?->google_maps_url)
                                            <a href="{{ $hospital->google_maps_url }}" target="_blank"
                                                rel="noopener noreferrer" class="btn btn-outline-primary">
                                                Open Maps
                                            </a>
                                        @endif

                                    </div>

                                    @error('google_maps_url')
                                        <div class="text-danger small mt-1">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>

                            </div>

                            <div class="separator my-7"></div>
                            <hr class="my-5">

                            <h5 class="fw-bold mb-4">
                                Additional Description
                            </h5>

                            <div class="row g-4">

                                {{-- Description EN --}}
                                <div class="col-md-6">

                                    <label for="description_en" class="form-label fw-semibold">
                                        Description (English)
                                    </label>

                                    <textarea class="form-control @error('description_en') is-invalid @enderror" name="description_en"
                                        id="description_en" rows="4" maxlength="2000" placeholder="Optional hospital information">{{ old('description_en', $hospital?->description_en) }}</textarea>

                                    @error('description_en')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>

                                {{-- Description ID --}}
                                <div class="col-md-6">

                                    <label for="description_id" class="form-label fw-semibold">
                                        Description (Indonesia)
                                    </label>

                                    <textarea class="form-control @error('description_id') is-invalid @enderror" name="description_id"
                                        id="description_id" rows="4" maxlength="2000" placeholder="Informasi tambahan rumah sakit">{{ old('description_id', $hospital?->description_id) }}</textarea>

                                    @error('description_id')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>

                            </div>

                            <hr class="my-5">

                            {{-- Status --}}
                            <div class="d-flex align-items-center
                            justify-content-between">

                                <div>
                                    <label for="is_active" class="fw-semibold">
                                        Show in Guest Guide
                                    </label>

                                    <div class="text-muted fs-7">
                                        Enable this hospital information
                                        on the guest website.
                                    </div>
                                </div>

                                <div class="form-check form-switch">
                                    <input type="checkbox" class="form-check-input" name="is_active" id="is_active"
                                        value="1" @checked($hospital?->is_active ?? true)>
                                </div>

                            </div>

                        </div>

                        {{-- Footer --}}
                        <div class="card-footer bg-white
                        d-flex justify-content-end py-4">

                            <button type="submit" class="btn btn-primary px-5">

                                <i class="ki-outline ki-save-2 fs-2 me-2"></i>

                                {{ $hospital ? 'Save Changes' : 'Save Hospital' }}

                            </button>

                        </div>

                    </div>

                </form>

            </div>
        </div>
    </div>
@endsection
@push('scripts')
    <script type="text/javascript">
        async function crup() {
            const formId = 'formNearestHospital';
            const form = document.getElementById(formId);

            if (!validateForm(form)) return;
            if (!await confirmAlert()) return;

            const formData = new FormData(form);

            formData.set('mode', $('#mode').val());
            formData.set('id', $('#id').val());

            formData.set(
                'is_active',
                $('#is_active').is(':checked') ? 1 : 0
            );

            sendAjax(formId, {
                url: form.action,
                type: "POST",
                data: formData,
                success: function(response) {
                    successAlert(response);
                    closeAlert();

                    window.location.reload();
                },
                error: function(response) {
                    warningAlert(
                        response.responseJSON?.message ??
                        response.responseJSON ??
                        response.responseText
                    );
                }
            });
        }
    </script>
@endpush
