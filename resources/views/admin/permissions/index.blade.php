@extends('layouts.app')

@section('title', 'Permissions')
@section('page-title', 'Permissions Management')

@section('breadcrumbs')
    <li class="breadcrumb-item active" aria-current="page" style="color: var(--body-text);">Permissions</li>
@endsection

@section('content')
<div class="container-fluid">
    <div class="card border-0 shadow-sm">
        <div class="card-header border-bottom d-flex justify-content-between align-items-center" style="background-color: var(--card-bg);">
            <h5 class="mb-0">All Permissions</h5>
            <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#createPermissionModal">
                <i class="bi bi-plus-circle me-1"></i>Add Permission
            </button>
        </div>
        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @foreach($groupedPermissions as $category => $categoryPermissions)
                <div class="mb-4">
                    <h6 class="mb-3 text-capitalize fw-bold" style="color: var(--body-text); border-bottom: 2px solid var(--sidebar-border); padding-bottom: 0.5rem;">
                        {{ str_replace('-', ' ', $category) }} Permissions
                    </h6>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Slug</th>
                                    <th>Description</th>
                                    <th>Roles</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($categoryPermissions as $permission)
                                    <tr>
                                        <td><strong>{{ $permission->name }}</strong></td>
                                        <td><code>{{ $permission->slug }}</code></td>
                                        <td>{{ $permission->description ?? '-' }}</td>
                                        <td>
                                            @if($permission->roles->count() > 0)
                                                @foreach($permission->roles as $role)
                                                    <span class="badge bg-primary me-1">{{ $role->name }}</span>
                                                @endforeach
                                            @else
                                                <span class="text-muted">No roles assigned</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <button class="btn btn-outline-primary" 
                                                        data-bs-toggle="modal" 
                                                        data-bs-target="#editPermissionModal{{ $permission->id }}">
                                                    <i class="bi bi-pencil"></i>
                                                </button>
                                                <form action="{{ route('admin.permissions.destroy', $permission->id) }}" 
                                                      method="POST" 
                                                      class="d-inline"
                                                      onsubmit="return confirm('Are you sure you want to delete this permission?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-outline-danger">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>

                                    <!-- Edit Permission Modal -->
                                    <div class="modal fade" id="editPermissionModal{{ $permission->id }}" tabindex="-1">
                                        <div class="modal-dialog">
                                            <div class="modal-content" style="background-color: var(--card-bg); color: var(--card-text);">
                                                <div class="modal-header border-bottom" style="border-color: var(--card-border);">
                                                    <h5 class="modal-title">Edit Permission</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <form action="{{ route('admin.permissions.update', $permission->id) }}" method="POST">
                                                    @csrf
                                                    @method('PUT')
                                                    <div class="modal-body">
                                                        <div class="mb-3">
                                                            <label for="name_{{ $permission->id }}" class="form-label">Name <span class="text-danger">*</span></label>
                                                            <input type="text" class="form-control" id="name_{{ $permission->id }}" name="name" value="{{ $permission->name }}" required>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label for="slug_{{ $permission->id }}" class="form-label">Slug <span class="text-danger">*</span></label>
                                                            <input type="text" class="form-control" id="slug_{{ $permission->id }}" name="slug" value="{{ $permission->slug }}" required>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label for="description_{{ $permission->id }}" class="form-label">Description</label>
                                                            <textarea class="form-control" id="description_{{ $permission->id }}" name="description" rows="3">{{ $permission->description }}</textarea>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer border-top" style="border-color: var(--card-border);">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                        <button type="submit" class="btn btn-primary">Update Permission</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>

<!-- Create Permission Modal -->
<div class="modal fade" id="createPermissionModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content" style="background-color: var(--card-bg); color: var(--card-text);">
            <div class="modal-header border-bottom" style="border-color: var(--card-border);">
                <h5 class="modal-title">Create New Permission</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.permissions.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="name" class="form-label">Permission Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="name" name="name" required placeholder="e.g., View Dashboard">
                    </div>
                    <div class="mb-3">
                        <label for="slug" class="form-label">Slug <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="slug" name="slug" required placeholder="e.g., view-dashboard">
                        <small class="text-muted">Lowercase, use hyphens (e.g., view-dashboard, edit-profile)</small>
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="3" placeholder="What this permission allows..."></textarea>
                    </div>
                </div>
                <div class="modal-footer border-top" style="border-color: var(--card-border);">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Create Permission</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

