@extends('layouts.user', ['page' => $page, 'sidebar' => false])
@section('title', $title)

@section('page-breadcrumbs')
    @include('includes.user.breadcrumbs', [
        'title' => __('global.dashboard'),
        'lists' => [
            ['name' => __('global.dashboard'), 'url' => route('dashboard', ['locale' => app()->getLocale()])],
        ],
        'active' => __('global.dashboard'),
    ])
@endsection

@section('page-content')
    <div class="card">
        <div class="card-body py-4">

        </div>
    </div>

    <script></script>
@endsection
