<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'SolTech Shop') — Book Management</title>

    {{-- Editorial Fonts (falls back gracefully to Georgia / Segoe UI if offline) --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lora:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    {{-- Local Bootstrap 5 + Bootstrap Icons + SolTech Shop Custom Theme --}}
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/bootstrap-icons.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/soltech.css') }}" rel="stylesheet">
    @stack('styles')
  </head>
  <body>
    <div class="st-wrapper">

      {{-- Sidebar Navigation (offcanvas drawer on mobile/tablet, fixed rail on desktop) --}}
      <aside class="offcanvas-lg offcanvas-start st-sidebar" tabindex="-1" id="stSidebar" aria-label="Primary Navigation">
        <div class="offcanvas-header d-lg-none border-bottom border-light border-opacity-10">
          <span class="st-brand-title text-white">SolTech Shop</span>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" data-bs-target="#stSidebar" aria-label="Close"></button>
        </div>

        <div class="offcanvas-body flex-column">
          <a href="{{ route('books.index') }}" class="st-brand d-none d-lg-flex">
            <span class="st-brand-mark"><i class="bi bi-book-half"></i></span>
            <div>
              <div class="st-brand-title">SolTech Shop</div>
              <div class="st-brand-sub">Book Inventory</div>
            </div>
          </a>

          <div class="st-nav-label">Catalogue</div>
          <nav class="d-flex flex-column">
            <a href="{{ route('books.index') }}" class="st-nav-link {{ request()->routeIs('books.*') ? 'active' : '' }}">
              <i class="bi bi-journals"></i>
              <span>Books</span>
            </a>
            <a href="{{ route('categories.index') }}" class="st-nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}">
              <i class="bi bi-tags"></i>
              <span>Categories</span>
            </a>
            <a href="{{ route('publishers.index') }}" class="st-nav-link {{ request()->routeIs('publishers.*') ? 'active' : '' }}">
              <i class="bi bi-building"></i>
              <span>Publishers</span>
            </a>
          </nav>

          <div class="st-nav-label">Quick Actions</div>
          <nav class="d-flex flex-column">
            <a href="{{ route('books.create') }}" class="st-nav-link">
              <i class="bi bi-plus-circle"></i>
              <span>Add New Book</span>
            </a>
            <a href="{{ route('categories.create') }}" class="st-nav-link">
              <i class="bi bi-folder-plus"></i>
              <span>New Category</span>
            </a>
            <a href="{{ route('publishers.create') }}" class="st-nav-link">
              <i class="bi bi-building-add"></i>
              <span>New Publisher</span>
            </a>
          </nav>

          <div class="st-sidebar-footer">
            <div class="mb-1">
              <span class="st-status-dot"></span><strong>Store Console</strong>
            </div>
            <div class="opacity-75">Internal inventory mode</div>
          </div>
        </div>
      </aside>

      {{-- Main Content Column --}}
      <div class="st-main">
        <header class="st-topbar">
          <div class="d-flex align-items-center justify-content-between gap-3">
            <div class="d-flex align-items-center gap-3 min-w-0">
              <button class="btn btn-outline-secondary d-lg-none rounded-3" type="button" data-bs-toggle="offcanvas" data-bs-target="#stSidebar" aria-controls="stSidebar" aria-label="Open menu">
                <i class="bi bi-list fs-5"></i>
              </button>
              <div class="min-w-0">
                <h1 class="st-page-title text-truncate">@yield('page-title', 'Books Catalogue')</h1>
                <p class="st-page-subtitle text-truncate">@yield('page-subtitle', 'SolTech Shop inventory & publisher management')</p>
              </div>
            </div>

            <div class="d-flex align-items-center gap-2 flex-shrink-0">
              @yield('topbar-actions')
            </div>
          </div>
        </header>

        <main class="st-content">
          <div class="container-fluid px-0 px-xl-2" style="max-width: 1320px;">
            {{-- Dismissible Flash Messages (shared across Books, Categories & Publishers) --}}
         @if (session('message'))
           <div class="alert alert-success alert-dismissible fade show rounded-3 border-0 shadow-sm d-flex align-items-center gap-2 mb-4" role="alert">
             <i class="bi bi-check-circle-fill fs-5"></i>
             <div>{{ session('message') }}</div>
             <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
           </div>
         @endif

         @if (session('error'))
           <div class="alert alert-danger alert-dismissible fade show rounded-3 border-0 shadow-sm d-flex align-items-center gap-2 mb-4" role="alert">
             <i class="bi bi-exclamation-octagon-fill fs-5"></i>
             <div>{{ session('error') }}</div>
             <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
           </div>
         @endif
            @yield('content')
          </div>
        </main>

        <footer class="st-footer d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2">
          <span><strong>SolTech Shop</strong> &mdash; Book Management Application</span>
          <span>Built with Laravel 10 &amp; Bootstrap 5</span>
        </footer>
      </div>
    </div>

    {{-- Hidden Delete Form (submitted via .btn-delete handler in public/js/app.js) --}}
    <form id="form-delete" method="POST" action="" style="display: none;">
      @csrf
      @method('DELETE')
    </form>

    {{-- Bootstrap 5 Bundle (includes Popper, zero jQuery) + App JS --}}
    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('js/app.js') }}"></script>
    @stack('scripts')
  </body>
</html>