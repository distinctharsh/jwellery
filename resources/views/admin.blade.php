<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1" />
    <title>Admin Panel | Jewellery</title>
    <base href="{{ asset('/') }}">

    <!-- Fonts & Icons -->
    <link rel="stylesheet" href="{{ asset('fonts/fonts.css') }}" />
    <link rel="stylesheet" href="{{ asset('icon/icomoon/style.css') }}" />

    <!-- Core Styles -->
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/animate.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/swiper-bundle.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}" />

    <style>
        :root {
            --admin-bg: #f4f5f7;
            --admin-card: #ffffff;
            --admin-accent: #d4a95f;
            --admin-text: #1f1f1f;
            --admin-muted: #8f8f8f;
            --admin-border: rgba(0, 0, 0, 0.08);
        }

        body {
            background: var(--admin-bg);
            color: var(--admin-text);
            font-family: "Inter", "Poppins", "Roboto", sans-serif;
        }

        .admin-wrapper {
            min-height: 100vh;
            display: flex;
            background: var(--admin-bg);
        }

        .admin-sidebar {
            width: 260px;
            background: #0f0f0f;
            color: #fff;
            padding: 32px 24px;
            display: flex;
            flex-direction: column;
        }

        .admin-sidebar .logo {
            font-size: 22px;
            font-weight: 700;
            letter-spacing: 0.05em;
            margin-bottom: 40px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .admin-sidebar nav ul {
            list-style: none;
            padding: 0;
            margin: 0;
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .admin-sidebar nav a {
            color: rgba(255, 255, 255, 0.84);
            text-decoration: none;
            padding: 12px 14px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            gap: 12px;
            font-weight: 500;
            transition: background 0.2s ease;
        }

        .admin-sidebar nav a.active,
        .admin-sidebar nav a:hover {
            background: rgba(255, 255, 255, 0.12);
        }

        .sidebar-footer {
            margin-top: auto;
            font-size: 13px;
            color: rgba(255, 255, 255, 0.65);
        }

        .admin-content {
            flex: 1;
            padding: 32px;
        }

        .admin-topbar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 16px;
            justify-content: space-between;
            margin-bottom: 28px;
        }

        .admin-topbar .greeting h2 {
            font-size: 26px;
            margin-bottom: 4px;
        }

        .admin-topbar .actions {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        .admin-topbar .actions .btn {
            border-radius: 50px;
            font-weight: 600;
            letter-spacing: 0.02em;
            padding: 10px 20px;
        }

        .admin-card {
            background: var(--admin-card);
            border-radius: 18px;
            border: 1px solid var(--admin-border);
            padding: 20px;
            box-shadow: 0 10px 30px rgba(15, 15, 15, 0.04);
        }

        .metrics-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
            margin-bottom: 28px;
        }

        .metric-title {
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: var(--admin-muted);
            margin-bottom: 8px;
        }

        .metric-value {
            font-size: 28px;
            font-weight: 700;
        }

        .metric-trend {
            font-size: 13px;
            color: #20a46a;
            font-weight: 600;
        }

        .metric-trend.down {
            color: #c62828;
        }

        .grid-2 {
            display: grid;
            gap: 20px;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            margin-bottom: 28px;
        }

        .sales-sparkline {
            height: 120px;
            width: 100%;
        }

        .progress-label {
            font-size: 13px;
            font-weight: 600;
            color: var(--admin-muted);
        }

        .progress {
            height: 9px;
            border-radius: 20px;
            background: rgba(0, 0, 0, 0.08);
        }

        .progress-bar {
            border-radius: 20px;
            background: var(--admin-accent);
        }

        .sales-breakdown li {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px dashed var(--admin-border);
            font-weight: 500;
        }

        .sales-breakdown li:last-child {
            border-bottom: 0;
        }

        .orders-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .order-filter .btn {
            border-radius: 30px;
            padding: 6px 16px;
        }

        .table {
            margin-bottom: 0;
        }

        .status-pill {
            border-radius: 999px;
            padding: 4px 12px;
            font-size: 12px;
            font-weight: 600;
        }

        .status-pill.pending {
            background: rgba(255, 193, 7, 0.15);
            color: #d39e00;
        }

        .status-pill.shipped {
            background: rgba(23, 162, 184, 0.15);
            color: #117a8b;
        }

        .status-pill.delivered {
            background: rgba(40, 167, 69, 0.15);
            color: #1c7430;
        }

        .status-pill.canceled {
            background: rgba(220, 53, 69, 0.15);
            color: #b21f2d;
        }

        .tasks-list {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .task-item {
            border: 1px solid var(--admin-border);
            padding: 14px 16px;
            border-radius: 16px;
        }

        .task-item small {
            color: var(--admin-muted);
            font-weight: 600;
        }

        .team-card {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 0;
            border-bottom: 1px dashed var(--admin-border);
        }

        .team-card:last-child {
            border-bottom: none;
            padding-bottom: 0;
        }

        .avatar {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            background: #f7e8d6;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            color: var(--admin-accent);
        }

        .inventory-list .alert-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 14px;
            border-radius: 14px;
            border: 1px solid var(--admin-border);
        }

        .inventory-list .alert-item span {
            font-weight: 600;
        }

        .inventory-list .alert-item small {
            color: var(--admin-muted);
        }

        .message-card {
            border-left: 4px solid var(--admin-accent);
            padding-left: 16px;
        }

        .homepage-manager {
            margin-bottom: 28px;
        }

        .form-section-title {
            font-size: 14px;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: var(--admin-muted);
            margin-bottom: 12px;
        }

        .category-row,
        .best-seller-row {
            border: 1px solid var(--admin-border);
            border-radius: 16px;
            padding: 16px;
        }

        .json-preview {
            background: #111;
            color: #9ef7c4;
            border-radius: 16px;
            padding: 16px;
            font-size: 13px;
            max-height: 360px;
            overflow: auto;
        }

        .copy-feedback {
            font-size: 13px;
            color: #20a46a;
            display: none;
        }

        @media (max-width: 991px) {
            .admin-sidebar {
                display: none;
            }

            .admin-content {
                padding: 24px 16px 60px;
            }

            .admin-topbar {
                flex-direction: column;
                align-items: flex-start;
            }
        }
    </style>
</head>

<body>
    <div class="admin-wrapper">
        <!-- Sidebar -->
        <aside class="admin-sidebar">
            <div class="logo">
                <span class="icon icon-diamond"></span>
                Admin
            </div>
            <nav>
                <ul>
                    <li><a href="admin.html" class="active"><span class="icon icon-layout"></span>Dashboard</a></li>
                    <li><a href="#"><span class="icon icon-box"></span>Products</a></li>
                    <li><a href="#"><span class="icon icon-shop-cart"></span>Orders</a></li>
                    <li><a href="#"><span class="icon icon-user"></span>Customers</a></li>
                    <li><a href="#"><span class="icon icon-pie-chart"></span>Analytics</a></li>
                    <li><a href="#"><span class="icon icon-settings"></span>Settings</a></li>
                </ul>
            </nav>
            <div class="sidebar-footer mt-4">
                <p class="mb-1">Need help?</p>
                <a href="mailto:support@harshjewels.com" class="text-white fw-semibold">support@harshjewels.com</a>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="admin-content">
            @if (session('status'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('status') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger" role="alert">
                    <p class="mb-1 fw-semibold">Please fix the following:</p>
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <div class="admin-topbar">
                <div class="greeting">
                    <p class="text-uppercase text-muted mb-1">Admin Control</p>
                    <h2>Welcome back!</h2>
                    <p class="text-muted mb-0">Track sales, manage products, and respond to customers in one place.</p>
                </div>
                <div class="actions">
                    <button class="btn btn-outline-dark">
                        <span class="icon icon-export me-2"></span>Download Report
                    </button>
                    <button class="btn btn-dark">
                        <span class="icon icon-plus me-2"></span>New Product
                    </button>
                </div>
            </div>

            <!-- Homepage Manager -->
            <section class="homepage-manager">
                <article class="admin-card mb-4">
                    <div class="d-flex justify-content-between flex-wrap gap-2">
                        <div>
                            <h5 class="mb-1">Hero Banner (index.html ▸ .tf-slideshow)</h5>
                            <p class="text-muted mb-0">Sync these fields to the main slider headline, copy, and CTAs.</p>
                        </div>
                        <span class="badge bg-dark">Maps to section lines 415-455</span>
                    </div>
                    <form id="hero-form" class="row g-3 mt-3" method="POST" action="{{ route('admin.hero.update') }}">
                        @csrf
                        <div class="col-md-4">
                            <label class="form-label">Hero Title</label>
                            <input type="text" class="form-control" id="hero-title" name="title"
                                value="{{ old('title', optional($hero)->title) }}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Hero Eyebrow</label>
                            <input type="text" class="form-control" id="hero-eyebrow" name="eyebrow"
                                value="{{ old('eyebrow', optional($hero)->eyebrow) }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Supporting Image</label>
                            <input type="text" class="form-control" id="hero-image" name="supporting_image"
                                value="{{ old('supporting_image', optional($hero)->supporting_image) }}">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Hero Description</label>
                            <textarea class="form-control" rows="3" id="hero-description" name="description">{{ old('description', optional($hero)->description) }}</textarea>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Primary CTA Text</label>
                            <input type="text" class="form-control" id="hero-cta-text" name="primary_cta_text"
                                value="{{ old('primary_cta_text', optional($hero)->primary_cta_text) }}">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Primary CTA Link</label>
                            <input type="text" class="form-control" id="hero-cta-link" name="primary_cta_url"
                                value="{{ old('primary_cta_url', optional($hero)->primary_cta_url) }}">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Secondary CTA Text</label>
                            <input type="text" class="form-control" id="hero-secondary-text" name="secondary_cta_text"
                                value="{{ old('secondary_cta_text', optional($hero)->secondary_cta_text) }}">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Secondary CTA Link</label>
                            <input type="text" class="form-control" id="hero-secondary-link" name="secondary_cta_url"
                                value="{{ old('secondary_cta_url', optional($hero)->secondary_cta_url) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Banner Background (desktop)</label>
                            <input type="text" class="form-control" id="hero-background" name="background_image"
                                value="{{ old('background_image', optional($hero)->background_image) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Video / Story URL (optional)</label>
                            <input type="url" class="form-control" id="hero-video" name="video_url"
                                value="{{ old('video_url', optional($hero)->video_url) }}" placeholder="https://">
                        </div>
                        <div class="col-12 text-end">
                            <button type="submit" class="btn btn-dark px-4">Save Hero Section</button>
                        </div>
                    </form>
                </article>

                <div class="grid-2">
                    <article class="admin-card">
                        <div class="d-flex justify-content-between flex-wrap gap-2 mb-3">
                            <div>
                                <h5 class="mb-1">Category Strip (index.html ▸ .cat-strip swiper)</h5>
                                <p class="text-muted mb-0">Control the circular category chips under the header.</p>
                            </div>
                            <span class="badge bg-secondary">10 items live</span>
                        </div>
                        <div id="category-list" class="d-flex flex-column gap-3">
                            @forelse ($categories as $category)
                                <div class="category-row">
                                    <form method="POST"
                                        action="{{ route('admin.categories.update', $category) }}"
                                        class="row g-2 align-items-end">
                                        @csrf
                                        @method('PUT')
                                        <div class="col-md-3">
                                            <label class="form-label">Label</label>
                                            <input type="text" class="form-control" name="label"
                                                value="{{ old('label', $category->label) }}" required>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">Image Path</label>
                                            <input type="text" class="form-control" name="image_path"
                                                value="{{ old('image_path', $category->image_path) }}" required>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">Link URL</label>
                                            <input type="text" class="form-control" name="link_url"
                                                value="{{ old('link_url', $category->link_url) }}">
                                        </div>
                                        <div class="col-md-1">
                                            <label class="form-label">Sort</label>
                                            <input type="number" class="form-control" name="sort_order" min="0"
                                                value="{{ old('sort_order', $category->sort_order) }}">
                                        </div>
                                        <div class="col-md-2">
                                            <label class="form-label">Active</label>
                                            <div class="form-check form-switch">
                                                <input class="form-check-input" type="checkbox" name="is_active" value="1"
                                                    {{ $category->is_active ? 'checked' : '' }}>
                                            </div>
                                        </div>
                                        <div class="col-12 d-flex gap-2 justify-content-end">
                                            <button type="submit" class="btn btn-dark btn-sm px-4">Save</button>
                                            <button type="submit" form="delete-category-{{ $category->id }}"
                                                class="btn btn-outline-danger btn-sm">Delete</button>
                                        </div>
                                    </form>
                                    <form id="delete-category-{{ $category->id }}" method="POST"
                                        action="{{ route('admin.categories.destroy', $category) }}">
                                        @csrf
                                        @method('DELETE')
                                    </form>
                                </div>
                            @empty
                                <p class="text-muted">No categories yet.</p>
                            @endforelse
                        </div>
                        <form method="POST" action="{{ route('admin.categories.store') }}"
                            class="category-row row g-2 mt-3">
                            @csrf
                            <div class="col-md-3">
                                <label class="form-label">Label</label>
                                <input type="text" class="form-control" name="label" required>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Image Path</label>
                                <input type="text" class="form-control" name="image_path" required>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Link URL</label>
                                <input type="text" class="form-control" name="link_url">
                            </div>
                            <div class="col-md-1">
                                <label class="form-label">Sort</label>
                                <input type="number" class="form-control" name="sort_order" min="0" value="0">
                            </div>
                            <div class="col-md-2">
                                <label class="form-label">Active</label>
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" name="is_active" value="1" checked>
                                </div>
                            </div>
                            <div class="col-12 text-end">
                                <button type="submit" class="btn btn-outline-dark btn-sm">
                                    <span class="icon icon-plus me-1"></span>Add Category
                                </button>
                            </div>
                        </form>
                        <p class="text-muted small mt-3">Tip: keep names under 16 characters for best mobile fit.</p>
                    </article>

                    <article class="admin-card">
                        <div class="d-flex justify-content-between flex-wrap gap-2 mb-3">
                            <div>
                                <h5 class="mb-1">Best Seller Carousel (index.html ▸ #ring tab)</h5>
                                <p class="text-muted mb-0">Populate the highlighted products in the first tab.</p>
                            </div>
                            <span class="badge bg-secondary">4+ recommended</span>
                        </div>
                        <p class="text-muted small">Categories: 
                            @foreach($bestSellerCategories as $key => $label)
                                <span class="badge bg-light text-dark me-1">{{ $label }} ({{ $key }})</span>
                            @endforeach
                        </p>
                        <div id="best-seller-list" class="d-flex flex-column gap-3">
                            @forelse ($bestSellers as $seller)
                                <div class="best-seller-row category-row">
                                    <form method="POST"
                                        action="{{ route('admin.best-sellers.update', $seller) }}"
                                        class="row g-2 align-items-end">
                                        @csrf
                                        @method('PUT')
                                        <div class="col-lg-3">
                                            <label class="form-label">Title</label>
                                            <input type="text" class="form-control" name="title"
                                                value="{{ old('title', $seller->title) }}" required>
                                        </div>
                                        <div class="col-lg-2">
                                            <label class="form-label">Price (₹)</label>
                                            <input type="number" step="0.01" min="0" class="form-control" name="price_inr"
                                                value="{{ old('price_inr', $seller->price_inr) }}">
                                        </div>
                                        <div class="col-lg-2">
                                            <label class="form-label">Badge</label>
                                            <input type="text" class="form-control" name="badge"
                                                value="{{ old('badge', $seller->badge) }}">
                                        </div>
                                        <div class="col-lg-2">
                                            <label class="form-label">Category</label>
                                            <select class="form-select" name="category" required>
                                                @foreach($bestSellerCategories as $key => $label)
                                                    <option value="{{ $key }}" {{ $seller->category === $key ? 'selected' : '' }}>{{ $label }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-lg-3">
                                            <label class="form-label">Image Path</label>
                                            <input type="text" class="form-control" name="image_path"
                                                value="{{ old('image_path', $seller->image_path) }}" required>
                                        </div>
                                        <div class="col-lg-2">
                                            <label class="form-label">Product URL</label>
                                            <input type="text" class="form-control" name="product_url"
                                                value="{{ old('product_url', $seller->product_url) }}">
                                        </div>
                                        <div class="col-lg-2">
                                            <label class="form-label">Sort</label>
                                            <input type="number" class="form-control" name="sort_order" min="0"
                                                value="{{ old('sort_order', $seller->sort_order) }}">
                                        </div>
                                        <div class="col-lg-2">
                                            <label class="form-label">Active</label>
                                            <div class="form-check form-switch">
                                                <input class="form-check-input" type="checkbox" name="is_active" value="1"
                                                    {{ $seller->is_active ? 'checked' : '' }}>
                                            </div>
                                        </div>
                                        <div class="col-12 d-flex gap-2 justify-content-end">
                                            <button type="submit" class="btn btn-dark btn-sm px-4">Save</button>
                                            <button type="submit" form="delete-seller-{{ $seller->id }}"
                                                class="btn btn-outline-danger btn-sm">Delete</button>
                                        </div>
                                    </form>
                                    <form id="delete-seller-{{ $seller->id }}" method="POST"
                                        action="{{ route('admin.best-sellers.destroy', $seller) }}">
                                        @csrf
                                        @method('DELETE')
                                    </form>
                                </div>
                            @empty
                                <p class="text-muted">No best sellers yet.</p>
                            @endforelse
                        </div>
                        <form method="POST" action="{{ route('admin.best-sellers.store') }}"
                            class="category-row row g-2 mt-3">
                            @csrf
                            <div class="col-lg-3">
                                <label class="form-label">Title</label>
                                <input type="text" class="form-control" name="title" required>
                            </div>
                            <div class="col-lg-2">
                                <label class="form-label">Price (₹)</label>
                                <input type="number" step="0.01" min="0" class="form-control" name="price_inr">
                            </div>
                            <div class="col-lg-2">
                                <label class="form-label">Badge</label>
                                <input type="text" class="form-control" name="badge">
                            </div>
                            <div class="col-lg-2">
                                <label class="form-label">Category</label>
                                <select class="form-select" name="category" required>
                                    @foreach($bestSellerCategories as $key => $label)
                                        <option value="{{ $key }}">{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-lg-3">
                                <label class="form-label">Image Path</label>
                                <input type="text" class="form-control" name="image_path" required>
                            </div>
                            <div class="col-lg-2">
                                <label class="form-label">Product URL</label>
                                <input type="text" class="form-control" name="product_url">
                            </div>
                            <div class="col-lg-2">
                                <label class="form-label">Sort</label>
                                <input type="number" class="form-control" name="sort_order" min="0" value="0">
                            </div>
                            <div class="col-lg-2">
                                <label class="form-label">Active</label>
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" name="is_active" value="1" checked>
                                </div>
                            </div>
                            <div class="col-12 text-end">
                                <button type="submit" class="btn btn-outline-dark btn-sm">
                                    <span class="icon icon-plus me-1"></span>Add Best Seller
                                </button>
                            </div>
                        </form>
                        <p class="text-muted small mt-3">Use square images (1:1) to match existing layout.</p>
                    </article>
                </div>

                <article class="admin-card mt-4">
                    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
                        <div>
                            <h5 class="mb-1">Generated Payload</h5>
                            <p class="text-muted mb-0">Send this JSON to your backend / MySQL writer to update index.html.</p>
                        </div>
                        <div>
                            <button type="button" class="btn btn-dark btn-sm" id="copy-json">
                                <span class="icon icon-copy me-2"></span>Copy JSON
                            </button>
                        </div>
                    </div>
                    <pre class="json-preview" id="homepage-json">{{ json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) }}</pre>
                    <p class="copy-feedback" id="copy-feedback">Payload copied to clipboard.</p>
                </article>
            </section>

            <section class="grid-2 mb-4">
                <article class="admin-card">
                    <h5 class="mb-3">MySQL Schema Blueprint</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><strong>hero_slides</strong> – id, eyebrow, title, description, primary_cta_text, primary_cta_url, secondary_cta_text, secondary_cta_url, background_image, supporting_image, video_url, updated_at.</li>
                        <li class="mb-2"><strong>homepage_categories</strong> – id, label, image_path, link_url, sort_order, is_active.</li>
                        <li class="mb-2"><strong>best_sellers</strong> – id, title, price_inr DECIMAL(10,2), badge, image_path, product_url, sort_order, is_active.</li>
                    </ul>
                    <pre class="bg-light p-3 rounded small">CREATE TABLE hero_slides (
  id INT PRIMARY KEY AUTO_INCREMENT,
  eyebrow VARCHAR(60),
  title VARCHAR(120) NOT NULL,
  description TEXT,
  primary_cta_text VARCHAR(40),
  primary_cta_url VARCHAR(255),
  secondary_cta_text VARCHAR(40),
  secondary_cta_url VARCHAR(255),
  background_image VARCHAR(255),
  supporting_image VARCHAR(255),
  video_url VARCHAR(255),
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);</pre>
                </article>
                <article class="admin-card">
                    <h5 class="mb-3">Sync / API Expectations</h5>
                    <ol class="mb-3">
                        <li>POST JSON payload above to <code>/api/admin/homepage</code> (Node, PHP, etc.).</li>
                        <li>Server validates + writes to the MySQL tables, then regenerates static JSON cached for the storefront.</li>
                        <li>Frontend (index.html) should fetch rendered JSON (or embed via template engine) to loop through hero, categories, and best sellers.</li>
                    </ol>
                    <p class="text-muted mb-2">Suggested cron: invalidate CDN cache after successful write to push changes live instantly.</p>
                    <p class="text-muted mb-0">Authentication: protect endpoint with JWT/session + role based permissions (admin only).</p>
                </article>
            </section>

            <!-- Metrics -->
            <section class="metrics-grid">
                <article class="admin-card">
                    <p class="metric-title">Revenue (MTD)</p>
                    <div class="d-flex align-items-center justify-content-between">
                        <p class="metric-value">₹12,48,200</p>
                        <span class="badge bg-light text-dark">INR</span>
                    </div>
                    <p class="metric-trend">▲ +18.4% vs last month</p>
                </article>
                <article class="admin-card">
                    <p class="metric-title">Orders</p>
                    <p class="metric-value">1,182</p>
                    <p class="metric-trend">▲ +9.2% new customers</p>
                </article>
                <article class="admin-card">
                    <p class="metric-title">Conversion Rate</p>
                    <p class="metric-value">3.92%</p>
                    <p class="metric-trend">▲ +0.6 pp week over week</p>
                </article>
                    <article class="admin-card">
                    <p class="metric-title">Pending Shipments</p>
                    <p class="metric-value">42</p>
                    <p class="metric-trend down">▼ -6 delayed orders</p>
                </article>
            </section>

            <!-- Sales Overview & Breakdown -->
            <section class="grid-2">
                <article class="admin-card">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <h5 class="mb-1">Sales Overview</h5>
                            <p class="text-muted mb-0">Last 7 days</p>
                        </div>
                        <span class="status-pill delivered">Live</span>
                    </div>
                    <svg class="sales-sparkline" viewBox="0 0 500 120" preserveAspectRatio="none">
                        <defs>
                            <linearGradient id="salesGradient" x1="0" x2="0" y1="0" y2="1">
                                <stop offset="0%" stop-color="#d4a95f" stop-opacity="0.9" />
                                <stop offset="100%" stop-color="#d4a95f" stop-opacity="0.05" />
                            </linearGradient>
                        </defs>
                        <path d="M0,80 L60,50 L120,60 L180,30 L240,38 L300,20 L360,42 L420,24 L480,18" fill="none" stroke="#d4a95f" stroke-width="6" stroke-linecap="round" />
                        <path d="M0,120 L0,80 L60,50 L120,60 L180,30 L240,38 L300,20 L360,42 L420,24 L480,18 L480,120 Z" fill="url(#salesGradient)" />
                    </svg>
                    <div class="d-flex justify-content-between mt-3">
                        <div>
                            <p class="text-muted mb-1">Avg. Order Value</p>
                            <h5 class="mb-0">₹10,560</h5>
                        </div>
                        <div>
                            <p class="text-muted mb-1">Repeat Customers</p>
                            <h5 class="mb-0">36%</h5>
                        </div>
                        <div>
                            <p class="text-muted mb-1">Refund Rate</p>
                            <h5 class="mb-0">1.4%</h5>
                        </div>
                    </div>
                </article>

                <article class="admin-card">
                    <h5 class="mb-3">Channel Performance</h5>
                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-1">
                            <span class="progress-label">Website</span>
                            <span class="fw-bold">₹8.2L</span>
                        </div>
                        <div class="progress">
                            <div class="progress-bar" style="width: 78%"></div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-1">
                            <span class="progress-label">Instagram</span>
                            <span class="fw-bold">₹2.3L</span>
                        </div>
                        <div class="progress">
                            <div class="progress-bar bg-dark" style="width: 48%"></div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-1">
                            <span class="progress-label">Marketplaces</span>
                            <span class="fw-bold">₹1.1L</span>
                        </div>
                        <div class="progress">
                            <div class="progress-bar bg-secondary" style="width: 22%"></div>
                        </div>
                    </div>
                    <ul class="sales-breakdown list-unstyled mt-4">
                        <li><span>Diamond Collection</span><span>₹4.7L</span></li>
                        <li><span>Wedding Sets</span><span>₹3.2L</span></li>
                        <li><span>Daily Wear</span><span>₹2.1L</span></li>
                        <li><span>Custom Orders</span><span>₹1.2L</span></li>
                    </ul>
                </article>
            </section>

            <!-- Orders & Tasks -->
            <section class="grid-2">
                <article class="admin-card">
                    <div class="orders-header mb-3">
                        <div>
                            <h5 class="mb-1">Recent Orders</h5>
                            <p class="text-muted mb-0">Track status and fulfilment queue</p>
                        </div>
                        <div class="btn-group order-filter" role="group" aria-label="Order filter">
                            <button type="button" class="btn btn-sm btn-outline-dark active" data-status="all">All</button>
                            <button type="button" class="btn btn-sm btn-outline-dark" data-status="pending">Pending</button>
                            <button type="button" class="btn btn-sm btn-outline-dark" data-status="shipped">Shipped</button>
                            <button type="button" class="btn btn-sm btn-outline-dark" data-status="delivered">Delivered</button>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead>
                                <tr>
                                    <th>Order #</th>
                                    <th>Customer</th>
                                    <th>Items</th>
                                    <th>Value</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody id="orders-table">
                                <tr data-status="delivered">
                                    <td>#98214</td>
                                    <td>Tanvi Sharma</td>
                                    <td>3</td>
                                    <td>₹45,600</td>
                                    <td><span class="status-pill delivered">Delivered</span></td>
                                </tr>
                                <tr data-status="pending">
                                    <td>#98213</td>
                                    <td>Rahul Verma</td>
                                    <td>1</td>
                                    <td>₹12,800</td>
                                    <td><span class="status-pill pending">Pending</span></td>
                                </tr>
                                <tr data-status="shipped">
                                    <td>#98212</td>
                                    <td>Shreya Patel</td>
                                    <td>2</td>
                                    <td>₹23,450</td>
                                    <td><span class="status-pill shipped">Shipped</span></td>
                                </tr>
                                <tr data-status="pending">
                                    <td>#98211</td>
                                    <td>Amit Gupta</td>
                                    <td>5</td>
                                    <td>₹78,990</td>
                                    <td><span class="status-pill pending">Pending</span></td>
                                </tr>
                                <tr data-status="delivered">
                                    <td>#98210</td>
                                    <td>Priya Desai</td>
                                    <td>1</td>
                                    <td>₹15,499</td>
                                    <td><span class="status-pill delivered">Delivered</span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </article>

                <article class="admin-card">
                    <h5 class="mb-3">Today's Tasks</h5>
                    <div class="tasks-list mb-4">
                        <div class="task-item">
                            <div class="d-flex justify-content-between">
                                <p class="fw-semibold mb-1">Approve 8 custom ring designs</p>
                                <span class="badge bg-warning text-dark">High</span>
                            </div>
                            <small>Due 2:00 PM</small>
                        </div>
                        <div class="task-item">
                            <div class="d-flex justify-content-between">
                                <p class="fw-semibold mb-1">Confirm supplier shipment (emerald stones)</p>
                                <span class="badge bg-info text-dark">Medium</span>
                            </div>
                            <small>Due 5:30 PM</small>
                        </div>
                        <div class="task-item">
                            <div class="d-flex justify-content-between">
                                <p class="fw-semibold mb-1">Reply to influencer collaboration brief</p>
                                <span class="badge bg-success">Low</span>
                            </div>
                            <small>Due 7:00 PM</small>
                        </div>
                    </div>

                    <h5 class="mb-3">Team Pulse</h5>
                    <div class="team-card">
                        <div class="avatar">AK</div>
                        <div>
                            <p class="fw-semibold mb-0">Anaya K.</p>
                            <small>Production Lead · 92% capacity</small>
                        </div>
                    </div>
                    <div class="team-card">
                        <div class="avatar">SV</div>
                        <div>
                            <p class="fw-semibold mb-0">Samar V.</p>
                            <small>Logistics · 6 delayed shipments</small>
                        </div>
                    </div>
                    <div class="team-card">
                        <div class="avatar">DL</div>
                        <div>
                            <p class="fw-semibold mb-0">Dia L.</p>
                            <small>Customer Care · 12 tickets open</small>
                        </div>
                    </div>
                </article>
            </section>

            <!-- Inventory & Inbox -->
            <section class="grid-2 mb-4">
                <article class="admin-card">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="mb-0">Inventory Alerts</h5>
                        <a href="#" class="text-decoration-none fw-semibold">View All</a>
                    </div>
                    <div class="inventory-list d-flex flex-column gap-3">
                        <div class="alert-item">
                            <div>
                                <span>Rose Gold Bangles · SKU RBG-102</span>
                                <small class="d-block">Only 14 pieces left</small>
                            </div>
                            <span class="badge bg-danger">Restock Soon</span>
                        </div>
                        <div class="alert-item">
                            <div>
                                <span>Men's Platinum Bands · SKU MPB-221</span>
                                <small class="d-block">Projected to sell out in 4 days</small>
                            </div>
                            <span class="badge bg-warning text-dark">Monitor</span>
                        </div>
                        <div class="alert-item">
                            <div>
                                <span>Everyday Drops · SKU EDD-412</span>
                                <small class="d-block">Inbound shipment - ETA Friday</small>
                            </div>
                            <span class="badge bg-success">On Track</span>
                        </div>
                    </div>
                </article>

                <article class="admin-card">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="mb-0">Inbox</h5>
                        <a href="#" class="text-decoration-none fw-semibold">See Messages</a>
                    </div>
                    <div class="message-card mb-3">
                        <p class="fw-semibold mb-1">Ananta Jewels • Wholesale inquiry</p>
                        <small class="text-muted">"Need updated catalogue & MOQ details for festive season."</small>
                    </div>
                    <div class="message-card mb-3">
                        <p class="fw-semibold mb-1">Aisha Rahman • Custom order</p>
                        <small class="text-muted">"Please confirm engraving on order #98201."</small>
                    </div>
                    <div class="message-card">
                        <p class="fw-semibold mb-1">Instagram DM • Collab</p>
                        <small class="text-muted">"Lifestyle creator @goldenhour would like to feature your stackable rings."</small>
                    </div>
                </article>
            </section>
        </main>
    </div>

    <!-- Scripts -->
    <script src="{{ asset('js/jquery.min.js') }}"></script>
    <script src="{{ asset('js/bootstrap.min.js') }}"></script>
    <script>
        window.assetUrl = "{{ asset('') }}";
    </script>
    <script>
        $(function () {
            const $filterButtons = $(".order-filter .btn");
            const $rows = $("#orders-table tr");

            $filterButtons.on("click", function () {
                const status = $(this).data("status");

                $filterButtons.removeClass("active");
                $(this).addClass("active");

                if (status === "all") {
                    $rows.show();
                    return;
                }

                $rows.each(function () {
                    const rowStatus = $(this).data("status");
                    rowStatus === status ? $(this).show() : $(this).hide();
                });
            });

            const heroState = {
                eyebrow: $("#hero-eyebrow").val(),
                title: $("#hero-title").val(),
                description: $("#hero-description").val(),
                primary_cta: {
                    label: $("#hero-cta-text").val(),
                    href: $("#hero-cta-link").val(),
                },
                secondary_cta: {
                    label: $("#hero-secondary-text").val(),
                    href: $("#hero-secondary-link").val(),
                },
                background: $("#hero-background").val(),
                support_image: $("#hero-image").val(),
                video: $("#hero-video").val(),
            };

            let categories = [
                { id: 1, label: "New Arrivals", image: window.assetUrl + "images/products/product-20.jpg", link: "#" },
                { id: 2, label: "Best Sellers", image: window.assetUrl + "images/products/product-28.jpg", link: "#" },
                { id: 3, label: "Earrings", image: window.assetUrl + "images/products/product-41.jpg", link: "#" },
                { id: 4, label: "Jewelry Sets", image: window.assetUrl + "images/products/product-29.jpg", link: "#" },
                { id: 5, label: "Wristwear", image: window.assetUrl + "images/products/product-21.jpg", link: "#" },
            ];

            let bestSellers = [
                {
                    id: 1,
                    title: "Emerald-cut Halo Engagement Ring",
                    price: 3370,
                    badge: "NEW IN",
                    image: window.assetUrl + "images/products/product-39.jpg",
                    hover_image: window.assetUrl + "images/products/product-40.jpg",
                    url: "#",
                },
                {
                    id: 2,
                    title: "Small Earrings In Gold with Diamond",
                    price: 3370,
                    badge: "30% OFF",
                    image: window.assetUrl + "images/products/product-41.jpg",
                    hover_image: window.assetUrl + "images/products/product-42.jpg",
                    url: "#",
                },
            ];

            const $categoryList = $("#category-list");
            const $bestSellerList = $("#best-seller-list");
            const $payload = $("#homepage-json");
            const $copyFeedback = $("#copy-feedback");

            function renderCategories() {
                $categoryList.empty();
                categories.forEach((item) => {
                    const row = $(`
                        <div class="category-row">
                            <div class="d-flex flex-wrap gap-3 align-items-center">
                                <img src="${item.image}" alt="${item.label}" class="rounded" width="70" height="70" style="object-fit:cover;">
                                <div class="flex-grow-1">
                                    <label class="form-label form-section-title mb-1">Label</label>
                                    <input type="text" class="form-control mb-2" value="${item.label}">
                                    <div class="row g-2">
                                        <div class="col-md-6">
                                            <label class="form-label">Image</label>
                                            <input type="text" class="form-control" value="${item.image}">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Link</label>
                                            <input type="text" class="form-control" value="${item.link}">
                                        </div>
                                    </div>
                                </div>
                                <button class="btn btn-outline-danger btn-sm ms-auto" data-remove="${item.id}">
                                    <span class="icon icon-trash"></span>
                                </button>
                            </div>
                        </div>`);

                    row.find("input").eq(0).on("input", (e) => {
                        item.label = e.target.value;
                        updatePayload();
                    });
                    row.find("input").eq(1).on("input", (e) => {
                        item.image = e.target.value;
                        updatePayload();
                    });
                    row.find("input").eq(2).on("input", (e) => {
                        item.link = e.target.value;
                        updatePayload();
                    });
                    row.find("[data-remove]").on("click", () => {
                        categories = categories.filter((c) => c.id !== item.id);
                        renderCategories();
                        updatePayload();
                    });
                    $categoryList.append(row);
                });
            }

            function renderBestSellers() {
                $bestSellerList.empty();
                bestSellers.forEach((product) => {
                    const row = $(`
                        <div class="best-seller-row">
                            <div class="d-flex flex-column gap-3">
                                <div class="d-flex align-items-center gap-3">
                                    <img src="${product.image}" alt="${product.title}" width="80" height="80" class="rounded" style="object-fit:cover;">
                                    <div class="flex-grow-1">
                                        <label class="form-label form-section-title mb-1">Title</label>
                                        <input type="text" class="form-control" value="${product.title}">
                                    </div>
                                    <button class="btn btn-outline-danger btn-sm" data-remove="${product.id}">
                                        <span class="icon icon-trash"></span>
                                    </button>
                                </div>
                                <div class="row g-2">
                                    <div class="col-md-4">
                                        <label class="form-label">Primary Image</label>
                                        <input type="text" class="form-control" value="${product.image}">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">Hover Image</label>
                                        <input type="text" class="form-control" value="${product.hover_image}">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">Product Link</label>
                                        <input type="text" class="form-control" value="${product.url}">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">Price (₹)</label>
                                        <input type="number" class="form-control" value="${product.price}">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">Badge</label>
                                        <input type="text" class="form-control" value="${product.badge}">
                                    </div>
                                </div>
                            </div>
                        </div>`);

                    row.find("input").eq(0).on("input", (e) => {
                        product.title = e.target.value;
                        updatePayload();
                    });
                    row.find("input").eq(1).on("input", (e) => {
                        product.image = e.target.value;
                        updatePayload();
                    });
                    row.find("input").eq(2).on("input", (e) => {
                        product.hover_image = e.target.value;
                        updatePayload();
                    });
                    row.find("input").eq(3).on("input", (e) => {
                        product.url = e.target.value;
                        updatePayload();
                    });
                    row.find("input").eq(4).on("input", (e) => {
                        product.price = Number(e.target.value);
                        updatePayload();
                    });
                    row.find("input").eq(5).on("input", (e) => {
                        product.badge = e.target.value;
                        updatePayload();
                    });
                    row.find("[data-remove]").on("click", () => {
                        bestSellers = bestSellers.filter((p) => p.id !== product.id);
                        renderBestSellers();
                        updatePayload();
                    });
                    $bestSellerList.append(row);
                });
            }

            function bindHeroForm() {
                $("#hero-form input, #hero-form textarea").on("input", function () {
                    const field = this.id.replace("hero-", "");
                    switch (field) {
                        case "cta-text":
                            heroState.primary_cta.label = this.value;
                            break;
                        case "cta-link":
                            heroState.primary_cta.href = this.value;
                            break;
                        case "secondary-text":
                            heroState.secondary_cta.label = this.value;
                            break;
                        case "secondary-link":
                            heroState.secondary_cta.href = this.value;
                            break;
                        case "title":
                            heroState.title = this.value;
                            break;
                        case "eyebrow":
                            heroState.eyebrow = this.value;
                            break;
                        case "description":
                            heroState.description = this.value;
                            break;
                        case "background":
                            heroState.background = this.value;
                            break;
                        case "image":
                            heroState.support_image = this.value;
                            break;
                        case "video":
                            heroState.video = this.value;
                            break;
                        default:
                            break;
                    }
                    updatePayload();
                });
            }

            function updatePayload() {
                const payload = {
                    hero: heroState,
                    categories,
                    best_sellers: bestSellers,
                    generated_at: new Date().toISOString(),
                };
                $payload.text(JSON.stringify(payload, null, 2));
            }

            $("#add-category").on("click", () => {
                const nextId = categories.length ? Math.max(...categories.map((c) => c.id)) + 1 : 1;
                categories.push({ id: nextId, label: "New Category", image: window.assetUrl + "images/collections/promo-1.jpg", link: "#" });
                renderCategories();
                updatePayload();
            });

            $("#add-best-seller").on("click", () => {
                const nextId = bestSellers.length ? Math.max(...bestSellers.map((p) => p.id)) + 1 : 1;
                bestSellers.push({
                    id: nextId,
                    title: "New Product",
                    price: 0,
                    badge: "NEW",
                    image: window.assetUrl + "images/products/product-20.jpg",
                    hover_image: window.assetUrl + "images/products/product-21.jpg",
                    url: "#",
                });
                renderBestSellers();
                updatePayload();
            });

            $("#copy-json").on("click", () => {
                navigator.clipboard.writeText($payload.text()).then(() => {
                    $copyFeedback.fadeIn(200, () => {
                        setTimeout(() => $copyFeedback.fadeOut(200), 1500);
                    });
                });
            });

            renderCategories();
            renderBestSellers();
            bindHeroForm();
            updatePayload();
        });
    </script>
</body>

</html>
