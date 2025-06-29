@extends('layouts.master')

@section('title')
    Success
@endsection

@section('css')
    <link rel="stylesheet" href="{{ asset(mix('/css/custom.css')) }}">
@endsection

@section('content')
    <div class="container mt-5">
        <div class="card shadow rounded">
            <div class="card-body text-center">
                <h4 class="text-success mb-3">
                    <i class="fas fa-check-circle"></i> تم تسجيل طلبك بنجاح
                </h4>
                <p class="mb-4">سيتم مراجعة بياناتك قريبًا من قبل الإدارة.</p>

                <a href="{{ route('homePage') }}" class="btn btn-primary">
                    العودة إلى الصفحة الرئيسية
                </a>
            </div>
        </div>
    </div>
@endsection
