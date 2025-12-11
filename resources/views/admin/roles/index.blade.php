@extends('layouts.app')

@section('title', 'Roles & Permissions')
@section('page-title', 'Roles & Permissions Management')

@section('breadcrumbs')
    <li class="breadcrumb-item active" aria-current="page" style="color: var(--body-text);">Roles & Permissions</li>
@endsection

@section('content')
<div class="container-fluid">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row">
        <!-- Roles List -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header border-bottom d-flex justify-content-between align-items-center" style="background-color: var(--card-bg);">
                    <h5 class="mb-0">Roles</h5>
                    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#createRoleModal">
                        <i class="bi bi-plus-circle me-1"></i>Add Role
                    </button>
                </div>
                <div class="card-body">
                    <div class="list-group">
                        @foreach($roles as $role)
                            <a href="{{ route('admin.roles.edit', $role->id) }}" 
                               class="list-group-item list-group-item-action {{ request()->route('id') == $role->id ? 'active' : '' }}">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="mb-1">{{ $role->name }}</h6>
                                        <small class="text-muted">{{ $role->description }}</small>
                                    </div>
                                    <span class="badge bg-primary">{{ $role->permissions->count() }} Permissions</span>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <!-- Permissions Assignment -->
        <div class="col-lg-8">
            @if(request()->route('id'))
                @php
                    $selectedRole = $roles->firstWhere('id', request()->route('id'));
                @endphp
                @if($selectedRole)
                    <div class="card border-0 shadow-sm">
                        <div class="card-header border-bottom" style="background-color: var(--card-bg);">
                            <h5 class="mb-0">Assign Permissions to: <strong>{{ $selectedRole->name }}</strong></h5>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('admin.roles.permissions.update', $selectedRole->id) }}" method="POST">
                                @csrf
                                @method('PUT')

                                @foreach($permissions as $category => $categoryPermissions)
                                    <div class="mb-4">
                                        <h6 class="mb-3 text-capitalize" style="color: var(--body-text); border-bottom: 2px solid var(--sidebar-border); padding-bottom: 0.5rem;">
                                            {{ str_replace('-', ' ', $category) }} Permissions
                                        </h6>
                                        <div class="row g-2">
                                            @foreach($categoryPermissions as $permission)
                                                <div class="col-md-6">
                                                    <div class="form-check">
                                                        <input class="form-check-input" 
                                                               type="checkbox" 
                                                               name="permissions[]" 
                                                               value="{{ $permission->id }}" 
                                                               id="permission_{{ $permission->id }}"
                                                               {{ $selectedRole->permissions->contains($permission->id) ? 'checked' : '' }}>
                                                        <label class="form-check-label" for="permission_{{ $permission->id }}">
                                                            <strong>{{ $permission->name }}</strong>
                                                            @if($permission->description)
                                                                <br><small class="text-muted">{{ $permission->description }}</small>
                                                            @endif
                                                        </label>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endforeach

                                <div class="mt-4">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="bi bi-save me-2"></i>Update Permissions
                                    </button>
                                    <a href="{{ route('admin.roles.index') }}" class="btn btn-secondary">Cancel</a>
                                </div>
                            </form>
                        </div>
                    </div>
                @else
                    <div class="card border-0 shadow-sm">
                        <div class="card-body text-center py-5">
                            <p class="text-muted">Please select a role to assign permissions.</p>
                        </div>
                    </div>
                @endif
            @else
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center py-5">
                        <i class="bi bi-shield-check fs-1 text-muted mb-3"></i>
                        <p class="text-muted">Select a role from the list to manage its permissions.</p>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Create Role Modal -->
<div class="modal fade" id="createRoleModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content" style="background-color: var(--card-bg); color: var(--card-text);">
            <div class="modal-header border-bottom" style="border-color: var(--card-border);">
                <h5 class="modal-title">Create New Role</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.roles.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="name" class="form-label">Role Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="name" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label for="slug" class="form-label">Slug <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="slug" name="slug" required placeholder="e.g., supervisor">
                        <small class="text-muted">Lowercase, no spaces (e.g., supervisor, team-lead)</small>
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer border-top" style="border-color: var(--card-border);">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Create Role</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

