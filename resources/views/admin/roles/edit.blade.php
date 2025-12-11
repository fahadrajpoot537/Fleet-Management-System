@extends('layouts.app')

@section('title', 'Edit Role Permissions')
@section('page-title', 'Edit Role: ' . $role->name)

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('admin.roles.index') }}" style="color: var(--body-text); opacity: 0.7; text-decoration: none;">Roles & Permissions</a>
    </li>
    <li class="breadcrumb-item active" aria-current="page" style="color: var(--body-text);">Edit Role</li>
@endsection

@section('content')
<div class="container-fluid">
    <div class="card border-0 shadow-sm">
        <div class="card-header border-bottom d-flex justify-content-between align-items-center" style="background-color: var(--card-bg);">
            <h5 class="mb-0">Assign Permissions to: <strong>{{ $role->name }}</strong></h5>
            <a href="{{ route('admin.roles.index') }}" class="btn btn-secondary btn-sm">
                <i class="bi bi-arrow-left me-1"></i>Back to Roles
            </a>
        </div>
        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <form action="{{ route('admin.roles.permissions.update', $role->id) }}" method="POST">
                @csrf
                @method('PUT')

                @foreach($permissions as $category => $categoryPermissions)
                    <div class="mb-4">
                        <h6 class="mb-3 text-capitalize fw-bold" style="color: var(--body-text); border-bottom: 2px solid var(--sidebar-border); padding-bottom: 0.5rem;">
                            <i class="bi bi-folder me-2"></i>{{ str_replace('-', ' ', $category) }} Permissions
                        </h6>
                        <div class="row g-3">
                            @foreach($categoryPermissions as $permission)
                                <div class="col-md-6 col-lg-4">
                                    <div class="card border" style="border-color: var(--card-border); background-color: var(--card-bg);">
                                        <div class="card-body p-3">
                                            <div class="form-check">
                                                <input class="form-check-input" 
                                                       type="checkbox" 
                                                       name="permissions[]" 
                                                       value="{{ $permission->id }}" 
                                                       id="permission_{{ $permission->id }}"
                                                       {{ $role->permissions->contains($permission->id) ? 'checked' : '' }}>
                                                <label class="form-check-label w-100" for="permission_{{ $permission->id }}">
                                                    <strong>{{ $permission->name }}</strong>
                                                    @if($permission->description)
                                                        <br><small class="text-muted">{{ $permission->description }}</small>
                                                    @endif
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach

                <div class="mt-4 pt-3 border-top" style="border-color: var(--card-border);">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-2"></i>Update Permissions
                    </button>
                    <a href="{{ route('admin.roles.index') }}" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

