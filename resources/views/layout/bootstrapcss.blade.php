<link rel="stylesheet" href="{{ asset('bootstrap-5.3.8-dist/css/bootstrap.min.css') }}">
<style>
    html {
        scroll-behavior: smooth;
    }

    body {
        background-color: #FAF6F0;
        color: #2C221E;
        -webkit-font-smoothing: antialiased;
    }

    .navbar-lk {
        background-color: rgba(255, 255, 255, 0.92);
        backdrop-filter: blur(8px);
        -webkit-backdrop-filter: blur(8px);
        border-bottom: 1px solid rgba(44, 34, 30, 0.08);
    }

    .nav-lk-link {
        border-radius: 999px;
        padding: 0.45rem 0.95rem !important;
        transition: background-color 0.2s ease, color 0.2s ease;
    }

    .nav-lk-link:hover {
        background-color: #F4EAE4;
        color: #6B1D1D !important;
    }

    .nav-lk-link.active-nav {
        background-color: #F4EAE4;
        color: #6B1D1D !important;
        font-weight: 700;
    }

    .btn {
        transition: all 0.2s ease;
    }

    .btn-marun {
        background-color: #6B1D1D;
        border-color: #6B1D1D;
        color: #FFFFFF;
    }

    .btn-marun:hover,
    
    .btn-marun:focus {
        background-color: #521414;
        border-color: #521414;
        color: #FFFFFF;
        transform: translateY(-1px);
    }

    .btn-outline-marun {
        border-color: #6B1D1D;
        color: #6B1D1D;
    }

    .btn-outline-marun:hover {
        background-color: #6B1D1D;
        color: #FFFFFF;
        transform: translateY(-1px);
    }

    .card-soft {
        border: 1px solid rgba(44, 34, 30, 0.06);
        box-shadow: 0 4px 18px rgba(44, 34, 30, 0.04);
    }

    .card-buku {
        border-radius: 16px;
        border: 1px solid rgba(44, 34, 30, 0.06);
        box-shadow: 0 4px 16px rgba(44, 34, 30, 0.04);
        transition: transform 0.25s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.25s ease;
    }

    .card-buku:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 28px rgba(44, 34, 30, 0.09);
    }

    .card-buku .book-thumb {
        transition: transform 0.35s ease;
    }

    .card-buku:hover .book-thumb {
        transform: scale(1.03);
    }

    .category-pills {
        display: flex;
        gap: 0.5rem;
        overflow-x: auto;
        padding-bottom: 4px;
        scrollbar-width: none;
    }

    .category-pills::-webkit-scrollbar {
        display: none;
    }

    .category-pill {
        white-space: nowrap;
        border: 1px solid rgba(44, 34, 30, 0.12);
        background-color: #FFFFFF;
        color: #4A3D37;
        border-radius: 999px;
        padding: 0.38rem 0.95rem;
        font-size: 0.875rem;
        font-weight: 500;
        transition: all 0.2s ease;
        cursor: pointer;
    }

    .category-pill:hover {
        border-color: #6B1D1D;
        color: #6B1D1D;
    }

    .category-pill.active {
        background-color: #6B1D1D;
        border-color: #6B1D1D;
        color: #FFFFFF;
        box-shadow: 0 4px 12px rgba(107, 29, 29, 0.18);
    }

    #book-results {
        transition: opacity 0.22s ease, transform 0.22s ease;
    }

    #book-results.is-loading {
        opacity: 0.45;
        transform: translateY(4px);
        pointer-events: none;
    }

    @keyframes fadeUp {
        from {
            opacity: 0;
            transform: translateY(10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .page-fade {
        animation: fadeUp 0.32s cubic-bezier(0.22, 1, 0.36, 1) backwards;
    }

    .card-enter {
        animation: fadeUp 0.3s ease both;
    }

    .pagination .page-link {
        color: #6B1D1D;
        border-radius: 999px;
        margin: 0 3px;
        border: 1px solid rgba(44, 34, 30, 0.1);
    }

    .pagination .page-item.active .page-link {
        background-color: #6B1D1D;
        border-color: #6B1D1D;
        color: #FFFFFF;
    }

    .form-control:focus,

    .form-select:focus {
        border-color: #9E4747;
        box-shadow: 0 0 0 0.2rem rgba(107, 29, 29, 0.12);
    }

    @media (prefers-reduced-motion: reduce) {
        *, *::before, *::after {
            animation-duration: 0.01ms !important;
            transition-duration: 0.01ms !important;
            scroll-behavior: auto !important;
        }
    }
</style>