@extends('common.main')
@section('title', 'Edit Post')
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
        --soft-bg: #fdf4f9;
    }

    .posts-page {
        font-family: 'DM Sans', sans-serif;
        background: linear-gradient(135deg, #fff0f6 0%, #fce4ec 40%, #ede7f6 100%);
        min-height: 100vh;
        color: #3a003a;
        padding: 2.5rem 1.5rem;
        position: relative;
    }

    .posts-page::before {
        content: '';
        position: fixed;
        inset: 0;
        background:
            radial-gradient(ellipse 600px 400px at 10% 20%, rgba(240,98,146,0.08) 0%, transparent 70%),
            radial-gradient(ellipse 500px 500px at 90% 80%, rgba(171,71,188,0.10) 0%, transparent 70%);
        pointer-events: none;
        z-index: 0;
    }

    .posts-wrapper {
        position: relative;
        z-index: 1;
        max-width: 860px;
        margin: 0 auto;
        display: flex;
        flex-direction: column;
        gap: 2.5rem;
    }

    .page-heading { text-align: center; }

    .page-heading h1 {
        font-family: 'Playfair Display', serif;
        font-size: clamp(1.8rem, 4vw, 2.6rem);
        font-weight: 600;
        color: var(--fuchsia-600);
        letter-spacing: 0.01em;
    }

    .dots-divider {
        text-align: center;
        color: var(--pink-200);
        letter-spacing: 0.4em;
        font-size: 1.1rem;
        margin: 0.4rem 0 0;
    }

    .card {
        background: rgba(255,255,255,0.85);
        border: 1.5px solid var(--pink-100);
        border-radius: 20px;
        padding: 2.2rem 2rem;
        backdrop-filter: blur(8px);
        box-shadow: 0 4px 32px rgba(233,30,140,0.08), 0 1px 4px rgba(123,31,162,0.06);
    }

    .card-title {
        font-family: 'Playfair Display', serif;
        font-size: 1.25rem;
        color: var(--fuchsia-600);
        margin-bottom: 1.4rem;
        letter-spacing: 0.02em;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        justify-content: center;
    }

    .form-group { margin-bottom: 1.2rem; }

    .form-group label {
        display: block;
        font-size: 0.78rem;
        font-weight: 500;
        color: var(--violet-600);
        margin-bottom: 0.4rem;
        letter-spacing: 0.06em;
        text-transform: uppercase;
    }

    .form-group input,
    .form-group textarea,
    .form-group select {
        width: 100%;
        padding: 0.65rem 1rem;
        border: 1.5px solid var(--pink-200);
        border-radius: 10px;
        font-family: 'DM Sans', sans-serif;
        font-size: 0.95rem;
        background: var(--pink-50);
        color: #3a003a;
        outline: none;
        transition: border-color 0.2s, box-shadow 0.2s;
        resize: vertical;
    }

    .form-group input:focus,
    .form-group textarea:focus,
    .form-group select:focus {
        border-color: var(--fuchsia-400);
        box-shadow: 0 0 0 3px rgba(214,51,132,0.12);
    }

    .form-group textarea { min-height: 100px; }

    .error-msg {
        color: var(--fuchsia-600);
        font-size: 0.8rem;
        margin-top: 0.3rem;
        display: block;
    }

    .btn-submit {
        background: linear-gradient(135deg, var(--fuchsia-400), var(--violet-400));
        color: #fff;
        border: none;
        border-radius: 10px;
        padding: 0.7rem 2rem;
        font-family: 'DM Sans', sans-serif;
        font-size: 0.95rem;
        font-weight: 500;
        cursor: pointer;
        transition: opacity 0.2s, transform 0.15s;
        letter-spacing: 0.02em;
        margin: 0.4rem auto 0;
        display: block;
    }

    .btn-submit:hover { opacity: 0.88; transform: translateY(-1px); }
    .btn-submit:active { transform: scale(0.97); }

    .btn-back {
        display: block;
        text-align: center;
        margin-top: 0.9rem;
        color: var(--violet-600);
        font-size: 0.88rem;
        text-decoration: none;
        transition: color 0.2s;
    }

    .btn-back:hover { color: var(--fuchsia-600); }

    @media (max-width: 600px) {
        .card { padding: 1.5rem 1.2rem; }
    }
</style>

<div class="posts-page">
    <div class="posts-wrapper">

        <div class="page-heading">
            <h1>✧Edit Post✧</h1>
            <div class="dots-divider">✦ ✦ ✦</div>
        </div>

        <div class="card">
            <div class="card-title">Update Your Post 🌷</div>

            <form method="POST" action="{{ route('post.edit-submit', $post->id) }}">
                @csrf

                <div class="form-group">
                    <label for="title">Title</label>
                    <input
                        type="text"
                        id="title"
                        name="title"
                        placeholder="Enter post title..."
                        value="{{ old('title', $post->title) }}"
                    >
                    @error('title')
                        <span class="error-msg">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea
                        id="description"
                        name="description"
                        placeholder="Write your description here..."
                    >{{ old('description', $post->description) }}</textarea>
                    @error('description')
                        <span class="error-msg">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="status">Status</label>
                    <select id="status" name="status">
                        @foreach($statuses as $status)
                            <option value="{{ $status->id }}"
                                {{ old('status', $post->status) == $status->id ? 'selected' : '' }}>
                                {{ $status->display_name }}
                            </option>
                        @endforeach
                    </select>
                    @error('status')
                        <span class="error-msg">{{ $message }}</span>
                    @enderror
                </div>

                <button type="submit" class="btn-submit">Save Changes ✦</button>
                <a href="{{ route('posts.index') }}" class="btn-back">← Back to Timeline</a>
            </form>
        </div>

    </div>
</div>

@endsection
