@extends('frontend.layout')

@section('title', 'Home')

@section('content')
<div class="flex items-center justify-center min-h-screen p-6 lg:p-8">
    <div class="max-w-4xl w-full">
        <div class="bg-white dark:bg-[#161615] dark:text-[#EDEDEC] shadow-lg rounded-lg p-8 lg:p-20">
            <h1 class="text-4xl font-bold mb-4">Welcome to the Frontend</h1>
            <p class="text-gray-600 dark:text-gray-400 mb-6">
                This is your public-facing frontend panel. Customize this page to showcase your application.
            </p>
            <div class="flex gap-4">
                <a href="{{ route('admin.dashboard') }}" class="px-6 py-3 bg-[#1b1b18] dark:bg-gray-700 text-white rounded-lg hover:bg-black dark:hover:bg-gray-600 transition">
                    Go to Admin Panel
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

