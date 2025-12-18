@extends('layouts.app')

@section('title', 'Roles & Permissions')
@section('page-title', 'Roles & Permissions')

@section('breadcrumbs')
    <li class="breadcrumb-item active" aria-current="page" style="color: var(--body-text);">Roles & Permissions</li>
@endsection

@push('styles')
<style>
    .roles-container {
        max-width: 1400px;
        margin: 0 auto;
    }

    /* Role Card */
    .role-card {
        background: var(--card-bg);
        border-radius: 16px;
        border: 1px solid var(--card-border);
        padding: 1.5rem;
        margin-bottom: 1rem;
        transition: all 0.2s ease;
        cursor: pointer;
    }

    .role-card:hover {
        border-color: #42a173;
        box-shadow: 0 4px 12px rgba(66, 161, 115, 0.15);
    }

    .role-card.active {
        border-color: #42a173;
        background: linear-gradient(135deg, rgba(66, 161, 115, 0.08) 0%, rgba(45, 117, 85, 0.08) 100%);
    }

    .role-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 0.75rem;
    }

    .role-name {
        font-size: 1.1rem;
        font-weight: 600;
        color: var(--body-text);
        margin: 0;
    }

    .role-badge {
        background: linear-gradient(135deg, #42a173 0%, #2d7555 100%);
        color: #fff;
        padding: 0.3rem 0.75rem;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
    }

    .role-desc {
        font-size: 0.85rem;
        color: #64748b;
        margin: 0;
    }

    /* Permission Section */
    .permission-section {
        background: var(--card-bg);
        border-radius: 16px;
        border: 1px solid var(--card-border);
        overflow: hidden;
    }

    .permission-header {
        padding: 1.25rem 1.5rem;
        border-bottom: 1px solid var(--card-border);
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .permission-title {
        font-size: 1.1rem;
        font-weight: 600;
        color: var(--body-text);
        margin: 0;
    }

    .permission-body {
        padding: 1.5rem;
    }

    /* Permission Category */
    .permission-category {
        margin-bottom: 1.5rem;
    }

    .permission-category:last-child {
        margin-bottom: 0;
    }

    .category-header {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        margin-bottom: 1rem;
        padding-bottom: 0.75rem;
        border-bottom: 1px solid var(--card-border);
    }

    .category-icon {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        background: rgba(66, 161, 115, 0.12);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #42a173;
    }

    .category-title {
        font-size: 0.9rem;
        font-weight: 600;
        color: var(--body-text);
        text-transform: capitalize;
        margin: 0;
    }

    /* Permission Checkbox */
    .permission-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 0.75rem;
    }

    .permission-item {
        display: flex;
        align-items: flex-start;
        gap: 0.75rem;
        padding: 0.75rem;
        background: var(--body-bg);
        border-radius: 10px;
        transition: all 0.2s ease;
    }

    .permission-item:hover {
        background: var(--sidebar-hover);
    }

    .permission-item input[type="checkbox"] {
        width: 18px;
        height: 18px;
        margin-top: 2px;
        accent-color: #42a173;
    }

    .permission-item label {
        cursor: pointer;
        flex: 1;
    }

    .permission-item .perm-name {
        font-size: 0.85rem;
        font-weight: 500;
        color: var(--body-text);
        display: block;
    }

    .permission-item .perm-desc {
        font-size: 0.75rem;
        color: #64748b;
        display: block;
        margin-top: 0.15rem;
    }

    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 3rem;
    }

    .empty-state i {
        font-size: 4rem;
        color: var(--body-text);
        opacity: 0.2;
        margin-bottom: 1rem;
    }

    .empty-state p {
        color: #64748b;
        font-size: 0.95rem;
    }

    /* Action Buttons */
    .action-buttons {
        display: flex;
        gap: 0.75rem;
        padding: 1.25rem 1.5rem;
        border-top: 1px solid var(--card-border);
        background: var(--body-bg);
    }

    .btn-save {
        background: linear-gradient(135deg, #42a173 0%, #2d7555 100%);
        color: #fff;
        border: none;
        padding: 0.75rem 1.5rem;
        border-radius: 10px;
        font-weight: 600;
        transition: all 0.2s ease;
    }

    .btn-save:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(66, 161, 115, 0.3);
        color: #fff;
    }

    /* Add Role Button */
    .add-role-btn {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        padding: 0.875rem;
        background: transparent;
        border: 2px dashed var(--card-border);
        border-radius: 12px;
        color: #64748b;
        font-weight: 500;
        transition: all 0.2s ease;
        cursor: pointer;
        width: 100%;
    }

    .add-role-btn:hover {
        border-color: #42a173;
        color: #42a173;
        background: rgba(66, 161, 115, 0.05);
    }

    /* Responsive */
    @media (max-width: 992px) {
        .permission-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@section('content')
<div class="roles-container">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row">
        <!-- Roles List -->
        <div class="col-lg-4 mb-4">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <h5 class="mb-0" style="color: var(--body-text);">
                    <i class="bi bi-shield-check me-2"></i>Roles
                </h5>
                <span class="badge" style="background: var(--body-bg); color: var(--body-text);">{{ $roles->count() }} Total</span>
            </div>
            
            @foreach($roles as $role)
                <a href="{{ route('admin.roles.edit', $role->id) }}" class="text-decoration-none">
                    <div class="role-card {{ request()->route('id') == $role->id ? 'active' : '' }}">
                        <div class="role-header">
                            <h6 class="role-name">{{ $role->name }}</h6>
                            <span class="role-badge">{{ $role->permissions->count() }} Perms</span>
                        </div>
                        <p class="role-desc">{{ $role->description ?? 'No description provided' }}</p>
                    </div>
                </a>
            @endforeach

            <button class="add-role-btn" data-bs-toggle="modal" data-bs-target="#createRoleModal">
                <i class="bi bi-plus-circle"></i>
                <span>Add New Role</span>
            </button>
        </div>

        <!-- Permissions Assignment -->
        <div class="col-lg-8">
            @if(request()->route('id'))
                @php
                    $selectedRole = $roles->firstWhere('id', request()->route('id'));
                @endphp
                @if($selectedRole)
                    <div class="permission-section">
                        <div class="permission-header">
                            <div>
                                <h5 class="permission-title">
                                    <i class="bi bi-key me-2"></i>Permissions for: {{ $selectedRole->name }}
                                </h5>
                                <small class="text-muted">Select permissions to assign to this role</small>
                            </div>
                            <span class="badge bg-info">{{ $selectedRole->permissions->count() }} Assigned</span>
                        </div>
                        
                        <form action="{{ route('admin.roles.permissions.update', $selectedRole->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            
                            <div class="permission-body">
                                @foreach($permissions as $category => $categoryPermissions)
                                    <div class="permission-category">
                                        <div class="category-header">
                                            <div class="category-icon">
                                                @if(str_contains($category, 'user'))
                                                    <i class="bi bi-people"></i>
                                                @elseif(str_contains($category, 'car'))
                                                    <i class="bi bi-car-front"></i>
                                                @elseif(str_contains($category, 'driver'))
                                                    <i class="bi bi-person-badge"></i>
                                                @elseif(str_contains($category, 'booking'))
                                                    <i class="bi bi-calendar-check"></i>
                                                @elseif(str_contains($category, 'invoice') || str_contains($category, 'payment'))
                                                    <i class="bi bi-receipt"></i>
                                                @elseif(str_contains($category, 'role') || str_contains($category, 'permission'))
                                                    <i class="bi bi-shield-check"></i>
                                                @else
                                                    <i class="bi bi-gear"></i>
                                                @endif
                                            </div>
                                            <h6 class="category-title">{{ str_replace('-', ' ', $category) }}</h6>
                                        </div>
                                        
                                        <div class="permission-grid">
                                            @foreach($categoryPermissions as $permission)
                                                <div class="permission-item">
                                                    <input type="checkbox" 
                                                           name="permissions[]" 
                                                           value="{{ $permission->id }}" 
                                                           id="perm_{{ $permission->id }}"
                                                           {{ $selectedRole->permissions->contains($permission->id) ? 'checked' : '' }}>
                                                    <label for="perm_{{ $permission->id }}">
                                                        <span class="perm-name">{{ $permission->name }}</span>
                                                        @if($permission->description)
                                                            <span class="perm-desc">{{ $permission->description }}</span>
                                                        @endif
                                                    </label>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <div class="action-buttons">
                                <button type="submit" class="btn-save">
                                    <i class="bi bi-check-circle me-2"></i>Save Changes
                                </button>
                                <a href="{{ route('admin.roles.index') }}" class="btn btn-outline-secondary">Cancel</a>
                            </div>
                        </form>
                    </div>
                @endif
            @else
                <div class="permission-section">
                    <div class="empty-state">
                        <i class="bi bi-shield-lock"></i>
                        <h5 style="color: var(--body-text);">Select a Role</h5>
                        <p>Choose a role from the list to manage its permissions</p>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Create Role Modal -->
<div class="modal fade" id="createRoleModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content" style="background-color: var(--card-bg); border-radius: 16px;">
            <div class="modal-header border-bottom" style="border-color: var(--card-border);">
                <h5 class="modal-title">
                    <i class="bi bi-plus-circle me-2"></i>Create New Role
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.roles.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="name" class="form-label">Role Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="name" name="name" required placeholder="e.g., Supervisor">
                    </div>
                    <div class="mb-3">
                        <label for="slug" class="form-label">Slug <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="slug" name="slug" required placeholder="e.g., supervisor">
                        <small class="text-muted">Lowercase, no spaces (e.g., supervisor, team-lead)</small>
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="3" placeholder="Brief description of this role..."></textarea>
                    </div>
                </div>
                <div class="modal-footer border-top" style="border-color: var(--card-border);">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-plus-circle me-1"></i>Create Role
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
