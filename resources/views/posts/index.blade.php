@extends('common.main')
@section('title', 'Posts')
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
        gap: 1rem;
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
        padding: 1.1rem 1rem;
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

    .alert-success {
        background: rgba(255, 214, 232, 0.5);
        border: 1.5px solid var(--pink-200);
        border-radius: 10px;
        padding: 0.75rem 1rem;
        color: var(--fuchsia-600);
        font-size: 0.9rem;
        margin-bottom: 1.4rem;
        font-weight: 500;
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

    .form-group textarea { min-height: 70px; } 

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

    .search-row {
        display: flex;
        justify-content: center;
    }

    .search-row input {
        padding: 0.4rem 0.9rem;
        border: 1.5px solid var(--pink-600);
        border-right: none;
        border-radius: 8px 0 0 8px;
        font-family: 'DM Sans', sans-serif;
        font-size: 0.88rem;
        background: #ffd6e7;
        color: #333;
        outline: none;
        width: 260px;
    }

    .search-row button {
        background: var(--pink-600);
        color: #fff;
        border: none;
        border-radius: 0 8px 8px 0;
        padding: 0.4rem 1rem;
        font-family: 'DM Sans', sans-serif;
        font-size: 0.88rem;
        cursor: pointer;
    }
    .search-row button:hover { opacity: 0.88; }

    .posts-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.92rem;
    }

    .posts-table thead tr {
        background: linear-gradient(135deg, rgba(214,51,132,0.10), rgba(171,71,188,0.10));
    }

    .posts-table th {
        text-align: left;
        padding: 0.5rem 0.75rem;
        font-size: 0.75rem;
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 0.07em;
        color: var(--violet-600);
        border-bottom: 1.5px solid var(--pink-100);
    }

    .posts-table td {
        padding: 0.45rem 0.75rem; 
        color: #3a003a;
        border-bottom: 1px solid rgba(255,173,210,0.25);
        vertical-align: middle;
    }

    .posts-table tbody tr:hover { background: rgba(255,240,246,0.6); }
    .posts-table tbody tr:last-child td { border-bottom: none; }

    .empty-row td {
        text-align: center;
        color: var(--violet-400);
        font-style: italic;
        padding: 1.5rem;
        font-family: 'Playfair Display', serif;
    }

    .status-badge {
        display: inline-block;
        padding: 0.2rem 0.7rem;
        border-radius: 20px;
        font-size: 0.78rem;
        font-weight: 500;
        background: rgba(214,51,132,0.12);
        color: var(--fuchsia-600);
        border: 1px solid var(--pink-200);
    }

    .edit-link { color: var(--violet-600); font-size: 1.1rem; transition: color 0.2s; }
    .edit-link:hover { color: var(--fuchsia-600); }

    .btn-delete {
        background: none;
        border: none;
        padding: 0;
        color: var(--pink-600);
        font-size: 1rem;
        cursor: pointer;
    }

    @media (max-width: 600px) {
        .card { padding: 0.8rem 0.7rem; }
        .posts-table th, .posts-table td { padding: 0.4rem 0.5rem; font-size: 0.82rem; }
    }
</style>

<div class="posts-page">
    <div class="posts-wrapper">

        {{-- Heading --}}
        <div class="page-heading">
            <h1>✧Timeline✧</h1>
            <div class="dots-divider">✦ ✦ ✦</div>
        </div>

        {{-- Form Card --}}
        <div class="card">
            <div class="card-title">Create a New Post! 🌷</div>

            @if(session('success'))
                <div class="alert-success">✦ {{ session('success') }}</div>
            @endif

            <form action="{{ route('post') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="title">Title</label>
                    <input type="text" id="title" name="title" placeholder="Enter post title..." value="{{ old('title') }}">
                    @error('title')<span class="error-msg">{{ $message }}</span>@enderror
                </div>
                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" placeholder="Write your description here...">{{ old('description') }}</textarea>
                    @error('description')<span class="error-msg">{{ $message }}</span>@enderror
                </div>
                <div class="form-group">
                    <label for="status">Status</label>
                    <select id="status" name="status">
                        <option value="">-- Select Status --</option>
                        @foreach($statuses as $status)
                            <option value="{{ $status->id }}" {{ old('status') == $status->id ? 'selected' : '' }}>
                                {{ $status->display_name }}
                            </option>
                        @endforeach
                    </select>
                    @error('status')<span class="error-msg">{{ $message }}</span>@enderror
                </div>
                <button type="submit" class="btn-submit">Submit ✦</button>
            </form>
        </div>

        {{-- Search --}}
        <div class="search-row">
            <form method="GET" action="{{ route('post.search') }}" class="d-flex">
                <input type="search" name="param" placeholder="Search posts..." value="{{ request('param') }}">
                <button type="submit">Search</button>
            </form>
        </div>

        {{-- Table Card --}}
        <div class="card">
            <div class="card-title">All Posts! 💗</div>
            <table class="posts-table">
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Description</th>
                        <th>Created By</th>
                        <th>Status</th>
                        <th>Created Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($posts as $post)
                    <tr>
                        <td>{{ $post->title }}</td>
                        <td>{{ $post->description }}</td>
                        <td>{{ $post->created_by }}</td>
                        <td><span class="status-badge">{{ $post->status_display_name }}</span></td>
                        <td>{{ $post->created_at }}</td>
                        <td>
                            <div style="display:flex; gap:8px; justify-content:center; align-items:center;">
                                @if(strtolower($post->status_display_name) != 'published')
                                    <a href="{{ route('post.edit-post', $post->id) }}" class="edit-link">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                @endif
                                <form method="POST" action="{{ route('post.delete', $post->id) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-delete">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr class="empty-row">
                        <td colspan="6">No posts yet... ✦</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</div>

@endsection

