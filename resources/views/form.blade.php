@extends('common.main')
@section('title', 'Form')
@section('content')

<style>
    :root {
        --pink-50: #fff0f6;
        --pink-100: #ffd6e8;
        --pink-200: #ffadd2;
        --pink-400: #f06292;
        --pink-600: #e91e8c;
        --fuchsia-400: #d63384;
        --fuchsia-600: #c2185b;
        --violet-100: #ede7f6;
        --violet-200: #ce93d8;
        --violet-400: #ab47bc;
        --violet-600: #7b1fa2;
        --violet-800: #4a148c;
        --white: #ffffff;
    }

    body {
        font-family: 'DM Sans', sans-serif;
        background: linear-gradient(135deg, #fff0f6 0%, #fce4ec 40%, #ede7f6 100%);
        min-height: 100vh;
        margin: 0;
    }

    .login-card { 
        max-width: 500px; 
        margin: 10px auto; 
        padding: 20px; 
        background: rgba(255, 255, 255, 0.85);
        border-radius: 10px; 
        box-shadow: 0 10px 15px rgba(0,0,0,0.1); 
        border: 1.5px solid var(--pink-100);
        backdrop-filter: blur(8px);
    }

    .login-card h2 {
        font-family: 'Playfair Display', serif;
        font-size: 1.8rem;
        color: var(--fuchsia-600);
        text-align: center; 
        margin-bottom:10px; 
        font-weight: 700;
    }

    .login-icon {
        display: block;
        text-align: center;
        font-size: 2.5rem;
        color: var(--fuchsia-400);
        margin-bottom: 15px;
    }

    .form-label {
        font-size: 0.82rem;
        font-weight: 500;
        color: var(--violet-600);
        text-transform: uppercase;
        letter-spacing: 0.04em;
    }

    .form-control {
        border: 1.5px solid var(--pink-200);
        border-radius: 10px;
        background: var(--pink-50);
        transition: all 0.2s ease;
    }

    .form-control:focus {
        border-color: var(--fuchsia-400);
        box-shadow: 0 0 0 3px rgba(214, 51, 132, 0.12);
        background: var(--white);
        outline: none;
    }

    .btn-submit {
        background: linear-gradient(135deg, var(--fuchsia-400), var(--violet-400));
        color: #fff;
        border: none;
        border-radius: 10px;
        padding: 0.75rem;
        font-weight: 500;
        transition: transform 0.15s, opacity 0.2s;
        width: 100%;
        margin-top: 10px;
    }

    .btn-submit:hover {
        opacity: 0.9;
        transform: translateY(-1px);
        color: #fff;
    }

    .btn-submit:active {
        transform: scale(0.98);
    }
</style>

<div class="container mt-4">
    <div class="login-card">
        <h2>Welcome ✦</h2>

        <form action="{{ route('form.submit') }}" method="POST">
            @csrf
            
            @if($errors->any())
                @foreach($errors->all() as $error )
                    <div class="alert alert-danger" role="alert">
                    {{$error}}
                    </div>
                @endforeach
            @endif

            

            <div class="mb-3">
                <label for="first_name" class="form-label">First Name</label>
                <input type="text" class="form-control" id="first_name" name="first_name" placeholder="Enter your First Name">
            </div>

            <div class="mb-3">
                <label for="middle_name" class="form-label">Middle Name</label>
                <input type="text" class="form-control" id="middle_name" name="middle_name" placeholder="Enter your Middle Name">
            </div>

            <div class="mb-3">
                <label for="last_name" class="form-label">Last Name</label>
                <input type="text" class="form-control" id="last_name" name="last_name" placeholder="Enter your Last Name">
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Email Address</label>
                <input type="text" class="form-control" id="email" name="email" placeholder="name@email.com">
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" id="password" name="password" placeholder="••••••••">
            </div>

            <button type="submit" class="btn btn-submit">
                Submit <i class="bi bi-arrow-right-circle ms-1"></i>
            </button>
        </form>
    </div>
</div>

@endsection

