@extends('layout.master')

@section('konten')
    <div class="container">
        <div class="p-4 px-md-5 mb-4 text-white rounded-4 shadow-sm" style="background: linear-gradient(135deg, #6B1D1D 0%, #8A2B2B 100%);">
            <div class="row align-items-center g-3">
                <div class="col-lg-8">
                    <span class="badge bg-light text-dark rounded-pill px-3 py-1 mb-2 fw-semibold">
                        {{ __('messages.tagline') }}
                    </span>
                    <h2 class="fw-bold mb-2" style="font-family: Georgia, serif;">{{ __('messages.hero_title') }}</h2>
                    <p class="mb-3 opacity-75">{{ __('messages.hero_desc') }}</p>

                    <div class="d-flex flex-wrap gap-2">
                        @guest
                            <a href="{{ route('register') }}" class="btn btn-light rounded-pill px-4 btn-sm py-2 fw-semibold" style="color: #6B1D1D;">
                                {{ __('messages.start_selling_buying') }}
                            </a>
                        @else
                            @if (auth()->user()->role == 'penjual')
                                <a href="{{ route('book.create') }}" class="btn btn-light rounded-pill px-4 btn-sm py-2 fw-semibold" style="color: #6B1D1D;">
                                    + {{ __('messages.upload_book') }}
                                </a>
                            @elseif (auth()->user()->role == 'pembeli')
                                <a href="{{ route('request.index') }}" class="btn btn-light rounded-pill px-4 btn-sm py-2 fw-semibold" style="color: #6B1D1D;">
                                    {{ __('messages.request_a_book') }}
                                </a>
                            @endif
                        @endguest
                    </div>
                </div>
            </div>
        </div>

        <section id="katalog-section" class="mb-4">
            <div class="card card-soft rounded-4 p-3 bg-white mb-3">
                <form id="filterForm" action="{{ route('home') }}" method="GET" class="row g-2 align-items-center">
                    <input type="hidden" name="category" id="categoryInput" value="{{ request('category') }}">

                    <div class="col-md-7">
                        <input type="text" name="search" id="searchInput" value="{{ request('search') }}"
                               class="form-control rounded-pill px-3"
                               placeholder="{{ __('messages.search_placeholder') }}" autocomplete="off">
                    </div>

                    <div class="col-md-3">
                        <select name="language" id="languageSelect" class="form-select rounded-pill px-3">
                            <option value="">{{ __('messages.all_languages') }}</option>
                            <option value="Indonesia" {{ request('language') == 'Indonesia' ? 'selected' : '' }}>Indonesia</option>
                            <option value="English" {{ request('language') == 'English' ? 'selected' : '' }}>English</option>
                        </select>
                    </div>

                    <div class="col-md-2 d-flex gap-2">
                        <button type="submit" class="btn btn-marun rounded-pill fw-semibold flex-grow-1">
                            {{ __('messages.search_btn') }}
                        </button>
                        <button type="button" id="resetFilterBtn"
                                class="btn btn-light border rounded-pill px-3 {{ request()->hasAny(['search', 'category', 'language']) ? '' : 'd-none' }}"
                                title="{{ __('messages.reset_filter') }}">
                            &times;
                        </button>
                    </div>
                </form>

                <div class="category-pills mt-3">
                    <button type="button"
                            class="category-pill {{ !request('category') ? 'active' : '' }}"
                            data-category="">
                        {{ __('messages.all_categories_pill') }}
                    </button>
                    @foreach ($categories as $cat)
                        <button type="button"
                                class="category-pill {{ request('category') == $cat->id ? 'active' : '' }}"
                                data-category="{{ $cat->id }}">
                            {{ $cat->name }}
                        </button>
                    @endforeach
                </div>
            </div>

            <div id="filterSpinner" class="text-center small text-muted mb-2 d-none">
                <span class="spinner-border spinner-border-sm me-1" role="status"></span>
                {{ __('messages.loading') }}
            </div>

            <div id="book-results">
                @include('book._grid', ['books' => $books])
            </div>
        </section>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('filterForm');
    const searchInput = document.getElementById('searchInput');
    const languageSelect = document.getElementById('languageSelect');
    const categoryInput = document.getElementById('categoryInput');
    const resetBtn = document.getElementById('resetFilterBtn');
    const resultsBox = document.getElementById('book-results');
    const spinner = document.getElementById('filterSpinner');
    const pills = document.querySelectorAll('.category-pill');
    const catalogSection = document.getElementById('katalog-section');

    let debounceTimer = null;
    let currentController = null;

    function buildUrl(page = null) {
        const url = new URL(form.action);
        const search = searchInput.value.trim();
        const category = categoryInput.value;
        const language = languageSelect.value;

        if (search) url.searchParams.set('search', search);
        if (category) url.searchParams.set('category', category);
        if (language) url.searchParams.set('language', language);
        if (page) url.searchParams.set('page', page);

        return url.toString();
    }

    function updateResetButton() {
        const hasFilter = searchInput.value.trim() !== '' || categoryInput.value !== '' || languageSelect.value !== '';
        resetBtn.classList.toggle('d-none', !hasFilter);
    }

    async function fetchBooks(url, scrollToCatalog = false) {
        if (currentController) currentController.abort();
        currentController = new AbortController();
        resultsBox.classList.add('is-loading');
        spinner.classList.remove('d-none');

        try {
            const response = await fetch(url, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
                signal: currentController.signal,
            });
            if (!response.ok) throw new Error('Network error');

            const html = await response.text();
            resultsBox.innerHTML = html;
            window.history.replaceState(null, '', url);
            updateResetButton();

            if (scrollToCatalog) {
                const top = catalogSection.getBoundingClientRect().top + window.scrollY - 85;
                if (window.scrollY > top) {
                    window.scrollTo({ top: top, behavior: 'smooth' });
                }
            }
        } catch (err) {
            if (err.name !== 'AbortError') {
                window.location.href = url; 
            }
        } finally {
            resultsBox.classList.remove('is-loading');
            spinner.classList.add('d-none');
        }
    }

    form.addEventListener('submit', function (e) {
        e.preventDefault();
        clearTimeout(debounceTimer);
        fetchBooks(buildUrl());
    });

    searchInput.addEventListener('input', function () {
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(function () {
            fetchBooks(buildUrl());
        }, 
        300);
    });

    languageSelect.addEventListener('change', function () {
        fetchBooks(buildUrl());
    });

    pills.forEach(function (pill) {
        pill.addEventListener('click', function () {
            pills.forEach(p => p.classList.remove('active'));
            pill.classList.add('active');
            categoryInput.value = pill.dataset.category;
            fetchBooks(buildUrl());
        });
    });

    resetBtn.addEventListener('click', function () {
        searchInput.value = '';
        languageSelect.value = '';
        categoryInput.value = '';
        pills.forEach(p => p.classList.toggle('active', p.dataset.category === ''));
        fetchBooks(form.action);
    });

    resultsBox.addEventListener('click', function (e) {
        const link = e.target.closest('.ajax-pagination a');
        if (!link) return;
        e.preventDefault();
        fetchBooks(link.href, true);
    });
});
</script>
@endpush