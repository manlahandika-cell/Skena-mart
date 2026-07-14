@extends('layout.app')

@section('title', 'Login')

@section('content')
<div class="px-margin-mobile py-12 max-w-md mx-auto">
    <h1 class="font-headline-xl text-headline-xl text-primary-fixed-dim mb-6 text-center">MASUK</h1>

    @if(session('success'))
        <div class="bg-primary-container text-on-primary p-4 rounded-xl mb-6 border-2 border-black font-bold">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="bg-error-container text-on-error-container p-4 rounded-xl mb-6 border-2 border-error">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="bg-error-container text-on-error-container p-4 rounded-xl mb-6 border-2 border-error">
            <ul class="list-disc pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('login.submit') }}" method="POST" class="flex flex-col gap-4">
        @csrf
        <div>
            <label class="font-label-sm text-label-sm text-on-surface-variant uppercase mb-2 block">Email</label>
            <input type="email" name="email" required value="{{ old('email') }}"
                class="w-full bg-surface-container-low border-2 border-outline-variant py-3 px-4 font-body-md text-on-surface focus:border-primary-container outline-none">
        </div>
        <div>
            <label class="font-label-sm text-label-sm text-on-surface-variant uppercase mb-2 block">Password</label>
            <input type="password" name="password" required
                class="w-full bg-surface-container-low border-2 border-outline-variant py-3 px-4 font-body-md text-on-surface focus:border-primary-container outline-none">
        </div>
        <button type="submit"
            class="w-full py-4 bg-primary-container text-on-primary font-label-sm text-label-sm uppercase tracking-widest border-2 border-black sticker-shadow hover:translate-y-1 active:shadow-none transition-all mt-4">
            MASUK
        </button>
    </form>

    <p class="text-center mt-6 font-body-md text-on-surface-variant">
        Belum punya akun? <a href="{{ route('register') }}" class="text-primary-fixed-dim underline">Daftar di sini</a>
    </p>
</div>
@endsection