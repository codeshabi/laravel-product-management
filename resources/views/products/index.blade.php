<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Product Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #6366f1;
            --primary-dark: #4f46e5;
            --secondary-color: #f1f5f9;
            --success-color: #10b981;
            --warning-color: #f59e0b;
            --danger-color: #ef4444;
            --dark-color: #1e293b;
            --light-color: #f8fafc;
            --border-color: #e2e8f0;
            --text-muted: #64748b;
            --shadow-sm: 0 1px 2px 0 rgb(0 0 0 / 0.05);
            --shadow-md: 0 4px 6px -1px rgb(0 0 0 / 0.1), 0 2px 4px -2px rgb(0 0 0 / 0.1);
            --shadow-lg: 0 10px 15px -3px rgb(0 0 0 / 0.1), 0 4px 6px -4px rgb(0 0 0 / 0.1);
        }

        * {
            font-family: 'Inter', sans-serif;
        }

        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 0;
            margin: 0;
        }

        .main-container {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            box-shadow: var(--shadow-lg);
            margin: 2rem;
            padding: 2rem;
            min-height: calc(100vh - 4rem);
        }

        .page-header {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
            color: white;
            padding: 2rem;
            border-radius: 15px;
            margin-bottom: 2rem;
            box-shadow: var(--shadow-md);
        }

        .page-header h1 {
            font-weight: 700;
            font-size: 2.5rem;
            margin: 0;
            text-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .page-header p {
            margin: 0.5rem 0 0 0;
            opacity: 0.9;
            font-size: 1.1rem;
        }

        .search-filters {
            background: white;
            padding: 1.5rem;
            border-radius: 15px;
            margin-bottom: 1.5rem;
            box-shadow: var(--shadow-sm);
            border: 1px solid var(--border-color);
        }

        .form-control, .form-select {
            border: 2px solid var(--border-color);
            border-radius: 10px;
            padding: 0.75rem 1rem;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.2rem rgba(99, 102, 241, 0.25);
        }

        .btn {
            border-radius: 10px;
            padding: 0.75rem 1.5rem;
            font-weight: 600;
            transition: all 0.3s ease;
            border: none;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
            box-shadow: var(--shadow-sm);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }

        .btn-outline-secondary {
            border: 2px solid var(--border-color);
            color: var(--text-muted);
        }

        .btn-outline-primary {
            border: 2px solid var(--primary-color);
            color: var(--primary-color);
        }

        .btn-outline-danger {
            border: 2px solid var(--danger-color);
            color: var(--danger-color);
        }

        .btn-sm {
            padding: 0.5rem 0.75rem;
            font-size: 0.875rem;
        }

        .table-container {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: var(--shadow-sm);
            border: 1px solid var(--border-color);
        }

        .table {
            margin: 0;
        }

        .table thead th {
            background: linear-gradient(135deg, var(--dark-color) 0%, #334155 100%);
            color: white;
            border: none;
            padding: 1rem;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.875rem;
            letter-spacing: 0.5px;
        }

        .table tbody tr {
            transition: all 0.3s ease;
        }

        .table tbody tr:hover {
            background-color: var(--light-color);
            transform: scale(1.01);
        }

        .table tbody td {
            padding: 1rem;
            vertical-align: middle;
            border-color: var(--border-color);
        }

        .badge {
            padding: 0.5rem 1rem;
            border-radius: 50px;
            font-weight: 600;
            font-size: 0.75rem;
        }

        .badge.bg-success {
            background: linear-gradient(135deg, var(--success-color) 0%, #059669 100%) !important;
        }

        .badge.bg-warning {
            background: linear-gradient(135deg, var(--warning-color) 0%, #d97706 100%) !important;
        }

        .badge.bg-secondary {
            background: linear-gradient(135deg, #6b7280 0%, #4b5563 100%) !important;
        }

        .loading {
            display: none;
        }

        .table-actions {
            width: 120px;
        }

        .price-column {
            text-align: right;
            font-weight: 600;
            color: var(--success-color);
        }

        .stock-column {
            text-align: center;
        }

        .status-badge {
            font-size: 0.8rem;
        }

        .modal-content {
            border-radius: 15px;
            border: none;
            box-shadow: var(--shadow-lg);
        }

        .modal-header {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
            color: white;
            border-radius: 15px 15px 0 0;
            border: none;
        }

        .modal-title {
            font-weight: 700;
        }

        .btn-close {
            filter: invert(1);
        }

        .pagination {
            margin-top: 2rem;
        }

        .page-link {
            border: 2px solid var(--border-color);
            color: var(--primary-color);
            border-radius: 8px;
            margin: 0 2px;
            font-weight: 600;
        }

        .page-item.active .page-link {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
            border-color: var(--primary-color);
        }

        .stats-card {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            box-shadow: var(--shadow-sm);
            border: 1px solid var(--border-color);
            margin-bottom: 1rem;
        }

        .stats-number {
            font-size: 2rem;
            font-weight: 700;
            color: var(--primary-color);
        }

        .stats-label {
            color: var(--text-muted);
            font-weight: 500;
            text-transform: uppercase;
            font-size: 0.875rem;
            letter-spacing: 0.5px;
        }

        .empty-state {
            text-align: center;
            padding: 3rem;
            color: var(--text-muted);
        }

        .empty-state i {
            font-size: 4rem;
            margin-bottom: 1rem;
            opacity: 0.5;
        }

        .spinner-border {
            color: var(--primary-color);
        }

        .toast {
            border-radius: 10px;
            border: none;
            box-shadow: var(--shadow-md);
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .fade-in-up {
            animation: fadeInUp 0.6s ease-out;
        }

        .product-name {
            font-weight: 600;
            color: var(--dark-color);
        }

        .product-description {
            color: var(--text-muted);
            font-size: 0.9rem;
        }

        .action-buttons {
            display: flex;
            gap: 0.5rem;
        }

        .form-floating > label {
            color: var(--text-muted);
            font-weight: 500;
        }

        .form-floating > .form-control:focus ~ label,
        .form-floating > .form-control:not(:placeholder-shown) ~ label {
            color: var(--primary-color);
        }

        .input-group-text {
            border: 2px solid var(--border-color);
            font-weight: 600;
        }

        .form-check-input:checked {
            background-color: var(--success-color);
            border-color: var(--success-color);
        }

        .form-switch .form-check-input {
            width: 3rem;
            height: 1.5rem;
        }

        .alert {
            border-radius: 10px;
            border: none;
        }

        .modal-dialog-centered {
            min-height: calc(100% - 1rem);
        }

        .modal-footer {
            border-top: 1px solid var(--border-color);
        }

        .btn:hover {
            transform: translateY(-1px);
        }

        .btn:active {
            transform: translateY(0);
        }

        @media (max-width: 768px) {
            .main-container {
                margin: 1rem;
                padding: 1rem;
            }
            
            .page-header h1 {
                font-size: 2rem;
            }
            
            .table-responsive {
                font-size: 0.875rem;
            }
            
            .stats-card {
                margin-bottom: 1rem;
            }
            
            .action-buttons {
                flex-direction: column;
                gap: 0.25rem;
            }
        }
    </style>
</head>
<body>
    <div class="main-container fade-in-up">
        <!-- Page Header -->
        <div class="page-header">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <h1>
                        <i class="fas fa-cube me-3"></i>Product Management
                    </h1>
                    <p class="mb-0">Manage your product inventory with ease</p>
                </div>
                <div class="d-none d-md-block">
                    <i class="fas fa-chart-line fa-3x opacity-50"></i>
                </div>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="row mb-4">
            <div class="col-md-3 col-sm-6">
                <div class="stats-card">
                    <div class="stats-number" id="totalProductsCount">0</div>
                    <div class="stats-label">Total Products</div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="stats-card">
                    <div class="stats-number text-success" id="activeProductsCount">0</div>
                    <div class="stats-label">Active Products</div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="stats-card">
                    <div class="stats-number text-warning" id="lowStockCount">0</div>
                    <div class="stats-label">Low Stock</div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="stats-card">
                    <div class="stats-number text-info" id="categoriesCount">0</div>
                    <div class="stats-label">Categories</div>
                </div>
            </div>
        </div>

        <!-- Search and Filters -->
        <div class="search-filters">
            <div class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Search Products</label>
                    <div class="position-relative">
                        <input type="text" id="searchInput" class="form-control ps-5" placeholder="Search by name, description, or category...">
                        <i class="fas fa-search position-absolute top-50 start-0 translate-middle-y ms-3 text-muted"></i>
                    </div>
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-semibold">Category</label>
                    <select id="categoryFilter" class="form-select">
                        <option value="">All Categories</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-semibold">Status</label>
                    <select id="statusFilter" class="form-select">
                        <option value="">All Status</option>
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button id="clearFilters" class="btn btn-outline-secondary w-100">
                        <i class="fas fa-refresh me-2"></i>Reset
                    </button>
                </div>
                <div class="col-md-2">
                    <button class="btn btn-primary w-100" data-bs-toggle="modal" data-bs-target="#productModal" onclick="openAddModal()">
                        <i class="fas fa-plus me-2"></i>Add Product
                    </button>
                </div>
            </div>
        </div>



                <!-- Loading Spinner -->
                <div id="loadingSpinner" class="text-center loading">
                    <div class="spinner-border" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                </div>

        <!-- Products Table -->
        <div class="table-container">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th onclick="sortTable('id')" style="cursor: pointer;">
                                <i class="fas fa-hashtag me-2"></i>ID <i class="fas fa-sort ms-2"></i>
                            </th>
                            <th onclick="sortTable('name')" style="cursor: pointer;">
                                <i class="fas fa-tag me-2"></i>Product <i class="fas fa-sort ms-2"></i>
                            </th>
                            <th onclick="sortTable('price')" style="cursor: pointer;" class="price-column">
                                <i class="fas fa-dollar-sign me-2"></i>Price <i class="fas fa-sort ms-2"></i>
                            </th>
                            <th onclick="sortTable('stock')" style="cursor: pointer;" class="stock-column">
                                <i class="fas fa-boxes me-2"></i>Stock <i class="fas fa-sort ms-2"></i>
                            </th>
                            <th onclick="sortTable('category')" style="cursor: pointer;">
                                <i class="fas fa-folder me-2"></i>Category <i class="fas fa-sort ms-2"></i>
                            </th>
                            <th>
                                <i class="fas fa-toggle-on me-2"></i>Status
                            </th>
                            <th onclick="sortTable('created_at')" style="cursor: pointer;">
                                <i class="fas fa-calendar me-2"></i>Created <i class="fas fa-sort ms-2"></i>
                            </th>
                            <th class="table-actions">
                                <i class="fas fa-cogs me-2"></i>Actions
                            </th>
                        </tr>
                    </thead>
                    <tbody id="productsTableBody">
                        <!-- Products will be loaded here -->
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Pagination -->
        <nav aria-label="Products pagination">
            <ul class="pagination justify-content-center" id="paginationLinks">
                <!-- Pagination links will be loaded here -->
            </ul>
        </nav>
    </div>

    <!-- Product Modal -->
    <div class="modal fade" id="productModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title d-flex align-items-center" id="modalTitle">
                        <i class="fas fa-plus-circle me-2"></i>Add New Product
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <form id="productForm" novalidate>
                        <div class="row g-4">
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text" class="form-control" id="name" name="name" placeholder="Product Name" required>
                                    <label for="name"><i class="fas fa-tag me-2"></i>Product Name *</label>
                                    <div class="invalid-feedback"></div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text" class="form-control" id="category" name="category" placeholder="Category">
                                    <label for="category"><i class="fas fa-folder me-2"></i>Category</label>
                                    <div class="invalid-feedback"></div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mt-4">
                            <div class="form-floating">
                                <textarea class="form-control" id="description" name="description" placeholder="Description" style="height: 100px"></textarea>
                                <label for="description"><i class="fas fa-align-left me-2"></i>Description</label>
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>

                        <div class="row g-4 mt-2">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold"><i class="fas fa-dollar-sign me-2"></i>Price *</label>
                                <div class="input-group input-group-lg">
                                    <span class="input-group-text bg-primary text-white">$</span>
                                    <input type="number" class="form-control" id="price" name="price" step="0.01" min="0" placeholder="0.00" required>
                                </div>
                                <div class="invalid-feedback"></div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold"><i class="fas fa-boxes me-2"></i>Stock Quantity *</label>
                                <input type="number" class="form-control form-control-lg" id="stock" name="stock" min="0" placeholder="0" required>
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>

                        <div class="mt-4">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="is_active" name="is_active" checked>
                                <label class="form-check-label fw-semibold" for="is_active">
                                    <i class="fas fa-toggle-on me-2"></i>Active Product
                                </label>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-2"></i>Cancel
                    </button>
                    <button type="button" class="btn btn-primary btn-lg" id="saveProductBtn">
                        <span class="spinner-border spinner-border-sm me-2 d-none" id="saveSpinner"></span>
                        <i class="fas fa-save me-2" id="saveIcon"></i>
                        <span id="saveButtonText">Save Product</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title">
                        <i class="fas fa-exclamation-triangle me-2"></i>Confirm Delete
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-center p-4">
                    <i class="fas fa-trash-alt fa-3x text-danger mb-3"></i>
                    <h5>Are you sure you want to delete this product?</h5>
                    <p class="text-muted">This action cannot be undone.</p>
                    <div class="alert alert-light border" id="deleteProductName"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-2"></i>Cancel
                    </button>
                    <button type="button" class="btn btn-danger" id="confirmDeleteBtn">
                        <i class="fas fa-trash-alt me-2"></i>Delete Product
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Toast Container -->
    <div class="toast-container position-fixed top-0 end-0 p-3" id="toastContainer"></div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Global variables
        let currentPage = 1;
        let currentSort = { field: 'created_at', order: 'desc' };
        let editingProductId = null;
        const API_BASE = '/api/products';

        // Initialize the application
        document.addEventListener('DOMContentLoaded', function() {
            loadProducts();
            loadCategories();
            setupEventListeners();
        });

        // Setup event listeners
        function setupEventListeners() {
            // Search input
            let searchTimeout;
            document.getElementById('searchInput').addEventListener('input', function() {
                clearTimeout(searchTimeout);
                searchTimeout = setTimeout(() => {
                    currentPage = 1;
                    loadProducts();
                }, 500);
            });

            // Filter dropdowns
            document.getElementById('categoryFilter').addEventListener('change', function() {
                currentPage = 1;
                loadProducts();
            });

            document.getElementById('statusFilter').addEventListener('change', function() {
                currentPage = 1;
                loadProducts();
            });

            // Clear filters
            document.getElementById('clearFilters').addEventListener('click', function() {
                document.getElementById('searchInput').value = '';
                document.getElementById('categoryFilter').value = '';
                document.getElementById('statusFilter').value = '';
                currentPage = 1;
                loadProducts();
            });

            // Save product button
            document.getElementById('saveProductBtn').addEventListener('click', saveProduct);

            // Form submission
            document.getElementById('productForm').addEventListener('submit', function(e) {
                e.preventDefault();
                saveProduct();
            });
        }

        // Load products with filters and pagination
        async function loadProducts() {
            showLoading(true);
            
            try {
                const params = new URLSearchParams({
                    page: currentPage,
                    per_page: 10,
                    sort_by: currentSort.field,
                    sort_order: currentSort.order
                });

                // Add filters
                const search = document.getElementById('searchInput').value.trim();
                if (search) params.append('search', search);

                const category = document.getElementById('categoryFilter').value;
                if (category) params.append('category', category);

                const status = document.getElementById('statusFilter').value;
                if (status) params.append('status', status);

                const response = await fetch(`${API_BASE}?${params}`);
                const data = await response.json();

                if (response.ok) {
                    renderProductsTable(data.data);
                    renderPagination(data.meta || data);
                    updateTotalCount(data.meta?.total || data.total || 0);
                    updateStatsCards(data.data, data.meta?.total || data.total || 0);
                } else {
                    showToast('Error loading products', 'error');
                }
            } catch (error) {
                console.error('Error loading products:', error);
                showToast('Error loading products', 'error');
            } finally {
                showLoading(false);
            }
        }

        // Load categories for filter dropdown
        async function loadCategories() {
            try {
                const response = await fetch(`${API_BASE}/categories`);
                const result = await response.json();
                
                if (response.ok) {
                    const select = document.getElementById('categoryFilter');
                    const currentValue = select.value;
                    
                    // Clear existing options except "All Categories"
                    select.innerHTML = '<option value="">All Categories</option>';
                    
                    result.data.forEach(category => {
                        const option = document.createElement('option');
                        option.value = category;
                        option.textContent = category;
                        select.appendChild(option);
                    });
                    
                    // Restore previous selection
                    select.value = currentValue;
                    
                    // Update categories count in stats
                    document.getElementById('categoriesCount').textContent = result.data.length;
                }
            } catch (error) {
                console.error('Error loading categories:', error);
            }
        }

        // Render products table
        function renderProductsTable(products) {
            const tbody = document.getElementById('productsTableBody');
            
            if (products.length === 0) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="8" class="p-0">
                            <div class="empty-state">
                                <i class="fas fa-box-open"></i>
                                <h4 class="mt-3 mb-2">No Products Found</h4>
                                <p class="mb-3">Start by adding your first product to the inventory</p>
                                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#productModal" onclick="openAddModal()">
                                    <i class="fas fa-plus me-2"></i>Add Your First Product
                                </button>
                            </div>
                        </td>
                    </tr>
                `;
                return;
            }

            tbody.innerHTML = products.map(product => `
                <tr>
                    <td>
                        <span class="badge bg-light text-dark">#${product.id}</span>
                    </td>
                    <td>
                        <div>
                            <div class="product-name">${escapeHtml(product.name)}</div>
                            ${product.description ? `<div class="product-description">${escapeHtml(product.description.substring(0, 60))}${product.description.length > 60 ? '...' : ''}</div>` : ''}
                        </div>
                    </td>
                    <td class="price-column">
                        <span class="fw-bold fs-5">${product.price}</span>
                    </td>
                    <td class="stock-column">
                        <span class="badge ${product.stock > 10 ? 'bg-success' : product.stock > 0 ? 'bg-warning' : 'bg-danger'}">
                            <i class="fas fa-box me-1"></i>${product.stock}
                        </span>
                    </td>
                    <td>
                        ${product.category ? `<span class="badge bg-info">${product.category}</span>` : '<span class="text-muted">-</span>'}
                    </td>
                    <td>
                        <span class="badge ${product.is_active ? 'bg-success' : 'bg-secondary'}">
                            <i class="fas fa-${product.is_active ? 'check-circle' : 'times-circle'} me-1"></i>
                            ${product.status}
                        </span>
                    </td>
                    <td>
                        <small class="text-muted">
                            <i class="fas fa-calendar-alt me-1"></i>
                            ${formatDate(product.created_at)}
                        </small>
                    </td>
                    <td class="table-actions">
                        <div class="action-buttons">
                            <button class="btn btn-sm btn-outline-primary" onclick="editProduct(${product.id})" title="Edit Product">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn btn-sm btn-outline-danger" onclick="deleteProduct(${product.id}, '${escapeHtml(product.name)}')" title="Delete Product">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </div>
                    </td>
                </tr>
            `).join('');
        }

        // Render pagination
        function renderPagination(meta) {
            const pagination = document.getElementById('paginationLinks');
            
            if (!meta || meta.last_page <= 1) {
                pagination.innerHTML = '';
                return;
            }

            let html = '';

            // Previous button
            if (meta.current_page > 1) {
                html += `<li class="page-item">
                    <button class="page-link" onclick="goToPage(${meta.current_page - 1})">Previous</button>
                </li>`;
            }

            // Page numbers
            const startPage = Math.max(1, meta.current_page - 2);
            const endPage = Math.min(meta.last_page, meta.current_page + 2);

            if (startPage > 1) {
                html += `<li class="page-item"><button class="page-link" onclick="goToPage(1)">1</button></li>`;
                if (startPage > 2) {
                    html += `<li class="page-item disabled"><span class="page-link">...</span></li>`;
                }
            }

            for (let i = startPage; i <= endPage; i++) {
                html += `<li class="page-item ${i === meta.current_page ? 'active' : ''}">
                    <button class="page-link" onclick="goToPage(${i})">${i}</button>
                </li>`;
            }

            if (endPage < meta.last_page) {
                if (endPage < meta.last_page - 1) {
                    html += `<li class="page-item disabled"><span class="page-link">...</span></li>`;
                }
                html += `<li class="page-item"><button class="page-link" onclick="goToPage(${meta.last_page})">${meta.last_page}</button></li>`;
            }

            // Next button
            if (meta.current_page < meta.last_page) {
                html += `<li class="page-item">
                    <button class="page-link" onclick="goToPage(${meta.current_page + 1})">Next</button>
                </li>`;
            }

            pagination.innerHTML = html;
        }

        // Go to specific page
        function goToPage(page) {
            currentPage = page;
            loadProducts();
        }

        // Sort table
        function sortTable(field) {
            if (currentSort.field === field) {
                currentSort.order = currentSort.order === 'asc' ? 'desc' : 'asc';
            } else {
                currentSort.field = field;
                currentSort.order = 'asc';
            }
            currentPage = 1;
            loadProducts();
        }

        // Open add modal
        function openAddModal() {
            editingProductId = null;
            document.getElementById('modalTitle').innerHTML = '<i class="fas fa-plus-circle me-2"></i>Add New Product';
            document.getElementById('saveButtonText').textContent = 'Save Product';
            document.getElementById('productForm').reset();
            document.getElementById('is_active').checked = true;
            clearFormErrors();
        }

        // Edit product
        async function editProduct(id) {
            try {
                const response = await fetch(`${API_BASE}/${id}`);
                const result = await response.json();

                if (response.ok) {
                    const product = result.data;
                    editingProductId = id;
                    
                    document.getElementById('modalTitle').innerHTML = '<i class="fas fa-edit me-2"></i>Edit Product';
                    document.getElementById('saveButtonText').textContent = 'Update Product';
                    
                    // Populate form
                    document.getElementById('name').value = product.name;
                    document.getElementById('description').value = product.description || '';
                    document.getElementById('price').value = product.price_raw;
                    document.getElementById('stock').value = product.stock;
                    document.getElementById('category').value = product.category || '';
                    document.getElementById('is_active').checked = product.is_active;
                    
                    clearFormErrors();
                    
                    // Show modal
                    const modal = new bootstrap.Modal(document.getElementById('productModal'));
                    modal.show();
                } else {
                    showToast('Error loading product details', 'error');
                }
            } catch (error) {
                console.error('Error loading product:', error);
                showToast('Error loading product details', 'error');
            }
        }

        // Save product (create or update)
        async function saveProduct() {
            const form = document.getElementById('productForm');
            const formData = new FormData(form);
            
            // Convert FormData to regular object
            const data = {};
            for (let [key, value] of formData.entries()) {
                if (key === 'is_active') {
                    data[key] = true; // Checkbox is checked if present in FormData
                } else {
                    data[key] = value;
                }
            }
            
            // If checkbox is not in FormData, it means it's unchecked
            if (!formData.has('is_active')) {
                data.is_active = false;
            }

            // Show loading state
            const saveBtn = document.getElementById('saveProductBtn');
            const saveSpinner = document.getElementById('saveSpinner');
            const saveButtonText = document.getElementById('saveButtonText');
            const saveIcon = document.getElementById('saveIcon');
            
            saveBtn.disabled = true;
            saveSpinner.classList.remove('d-none');
            saveIcon.classList.add('d-none');
            saveButtonText.textContent = editingProductId ? 'Updating...' : 'Saving...';

            try {
                const url = editingProductId ? `${API_BASE}/${editingProductId}` : API_BASE;
                const method = editingProductId ? 'PUT' : 'POST';
                
                const response = await fetch(url, {
                    method: method,
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify(data)
                });

                const result = await response.json();

                if (response.ok) {
                    showToast(result.message, 'success');
                    
                    // Close modal
                    const modal = bootstrap.Modal.getInstance(document.getElementById('productModal'));
                    modal.hide();
                    
                    // Reload products and categories
                    loadProducts();
                    loadCategories();
                } else {
                    // Handle validation errors
                    if (result.errors) {
                        displayFormErrors(result.errors);
                    } else {
                        showToast(result.message || 'Error saving product', 'error');
                    }
                }
            } catch (error) {
                console.error('Error saving product:', error);
                showToast('Error saving product', 'error');
            } finally {
                // Reset loading state
                saveBtn.disabled = false;
                saveSpinner.classList.add('d-none');
                saveIcon.classList.remove('d-none');
                saveButtonText.textContent = editingProductId ? 'Update Product' : 'Save Product';
            }
        }

        // Delete product
        function deleteProduct(id, name) {
            document.getElementById('deleteProductName').textContent = name;
            
            const deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
            deleteModal.show();
            
            // Setup confirm delete button
            document.getElementById('confirmDeleteBtn').onclick = async function() {
                try {
                    const response = await fetch(`${API_BASE}/${id}`, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        }
                    });

                    const result = await response.json();

                    if (response.ok) {
                        showToast(result.message, 'success');
                        deleteModal.hide();
                        loadProducts();
                    } else {
                        showToast(result.message || 'Error deleting product', 'error');
                    }
                } catch (error) {
                    console.error('Error deleting product:', error);
                    showToast('Error deleting product', 'error');
                }
            };
        }

        // Display form validation errors
        function displayFormErrors(errors) {
            clearFormErrors();
            
            for (let field in errors) {
                const input = document.getElementById(field);
                if (input) {
                    input.classList.add('is-invalid');
                    const feedback = input.parentNode.querySelector('.invalid-feedback');
                    if (feedback) {
                        feedback.textContent = errors[field][0];
                    }
                }
            }
        }

        // Clear form validation errors
        function clearFormErrors() {
            const inputs = document.querySelectorAll('.form-control, .form-check-input');
            inputs.forEach(input => {
                input.classList.remove('is-invalid');
            });
            
            const feedbacks = document.querySelectorAll('.invalid-feedback');
            feedbacks.forEach(feedback => {
                feedback.textContent = '';
            });
        }

        // Show loading state
        function showLoading(show) {
            const spinner = document.getElementById('loadingSpinner');
            const table = document.querySelector('.table-responsive');
            
            if (show) {
                spinner.classList.remove('d-none');
                spinner.style.display = 'block';
                table.style.opacity = '0.5';
            } else {
                spinner.style.display = 'none';
                spinner.classList.add('d-none');
                table.style.opacity = '1';
            }
        }

        // Update total count
        function updateTotalCount(total) {
            // This function is kept for compatibility but stats are now handled by updateStatsCards
        }

        // Update stats cards
        function updateStatsCards(products, total) {
            const activeProducts = products.filter(p => p.is_active).length;
            const lowStockProducts = products.filter(p => p.stock <= 10).length;
            
            // Get unique categories from current page products (this is a simplified version)
            const categories = [...new Set(products.map(p => p.category).filter(Boolean))];
            
            // Animate numbers
            animateNumber('totalProductsCount', total);
            animateNumber('activeProductsCount', activeProducts);
            animateNumber('lowStockCount', lowStockProducts);
            animateNumber('categoriesCount', categories.length);
        }

        // Animate number counting
        function animateNumber(elementId, targetNumber) {
            const element = document.getElementById(elementId);
            const startNumber = parseInt(element.textContent) || 0;
            const duration = 1000;
            const startTime = performance.now();
            
            function updateNumber(currentTime) {
                const elapsed = currentTime - startTime;
                const progress = Math.min(elapsed / duration, 1);
                const currentNumber = Math.floor(startNumber + (targetNumber - startNumber) * progress);
                
                element.textContent = currentNumber;
                
                if (progress < 1) {
                    requestAnimationFrame(updateNumber);
                }
            }
            
            requestAnimationFrame(updateNumber);
        }

        // Show toast notification
        function showToast(message, type = 'info') {
            const toastContainer = document.getElementById('toastContainer');
            const toastId = 'toast-' + Date.now();
            
            const bgClass = type === 'success' ? 'bg-success' : type === 'error' ? 'bg-danger' : 'bg-info';
            
            const toastHtml = `
                <div id="${toastId}" class="toast ${bgClass} text-white" role="alert">
                    <div class="d-flex">
                        <div class="toast-body">${message}</div>
                        <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
                    </div>
                </div>
            `;
            
            toastContainer.insertAdjacentHTML('beforeend', toastHtml);
            
            const toastElement = document.getElementById(toastId);
            const toast = new bootstrap.Toast(toastElement, { delay: 3000 });
            toast.show();
            
            // Remove toast element after it's hidden
            toastElement.addEventListener('hidden.bs.toast', function() {
                toastElement.remove();
            });
        }

        // Utility functions
        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        function formatDate(dateString) {
            const date = new Date(dateString);
            return date.toLocaleDateString() + ' ' + date.toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'});
        }
    </script>
</body>
</html>