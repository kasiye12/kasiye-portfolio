@extends('layouts.app')

@section('title', 'My Profile')

@section('content')
<section style="padding: 150px 0 60px; background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center">
                <h1 class="display-4 fw-bold text-white">My Profile</h1>
                <p class="lead text-white-50">Manage your account information</p>
            </div>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-4 mb-4">
                <div class="card bg-white rounded-4 shadow-sm p-4 text-center">
                    @if($user->profile_image && Storage::disk('public')->exists($user->profile_image))
                        <img src="{{ asset('storage/' . $user->profile_image) }}" 
                             alt="{{ $user->name }}" 
                             class="rounded-circle mx-auto mb-3" 
                             style="width: 150px; height: 150px; object-fit: cover; border: 4px solid #2563eb;">
                    @else
                        <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=2563eb&color=fff&size=150&rounded=true" 
                             alt="{{ $user->name }}" 
                             class="rounded-circle mx-auto mb-3"
                             style="width: 150px; height: 150px;">
                    @endif
                    <h3>{{ $user->name }}</h3>
                    <p class="text-muted">{{ $user->email }}</p>
                    @if($user->is_admin)
                        <span class="badge bg-primary">Administrator</span>
                    @endif
                    <hr>
                    <p><strong>Member Since:</strong> {{ $user->created_at->format('M Y') }}</p>
                    
                    <!-- CV Download Button -->
                    @if($user->cv_path && Storage::disk('public')->exists($user->cv_path))
                        <a href="{{ asset('storage/' . $user->cv_path) }}" class="btn btn-success w-100 mt-3" download>
                            <i class="fas fa-download me-2"></i>Download CV
                        </a>
                    @else
                        <button class="btn btn-secondary w-100 mt-3" disabled>
                            <i class="fas fa-file me-2"></i>No CV Uploaded
                        </button>
                    @endif
                </div>
            </div>
            
            <div class="col-lg-8">
                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                
                @if($errors->any())
                    <div class="alert alert-danger">
                        @foreach($errors->all() as $error)
                            {{ $error }}<br>
                        @endforeach
                    </div>
                @endif
                
                <div class="card bg-white rounded-4 shadow-sm p-4 mb-4">
                    <h3 class="mb-4">Profile Information</h3>
                    
                    <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Full Name</label>
                                <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Phone</label>
                                <input type="text" name="phone" class="form-control" value="{{ old('phone', $user->phone) }}">
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Profile Image</label>
                                <input type="file" name="profile_image" class="form-control" accept="image/*">
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Upload CV (PDF)</label>
                                <input type="file" name="cv_file" class="form-control" accept=".pdf,.doc,.docx">
                                <small class="text-muted">Max 5MB. PDF, DOC, DOCX</small>
                                @if($user->cv_path)
                                    <div class="mt-2">
                                        <span class="badge bg-success">Current CV: {{ basename($user->cv_path) }}</span>
                                    </div>
                                @endif
                            </div>
                            
                            <div class="col-12 mb-3">
                                <label class="form-label">Address</label>
                                <textarea name="address" class="form-control" rows="2">{{ old('address', $user->address) }}</textarea>
                            </div>
                            
                            <div class="col-12 mb-3">
                                <label class="form-label">Bio</label>
                                <textarea name="bio" class="form-control" rows="3">{{ old('bio', $user->bio) }}</textarea>
                            </div>
                        </div>
                        
                        <button type="submit" class="btn btn-primary">Update Profile</button>
                    </form>
                </div>
                
                <div class="card bg-white rounded-4 shadow-sm p-4">
                    <h3 class="mb-4">Change Password</h3>
                    
                    <form action="{{ route('profile.password') }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="mb-3">
                            <label class="form-label">Current Password</label>
                            <input type="password" name="current_password" class="form-control" required>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">New Password</label>
                                <input type="password" name="password" class="form-control" required>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Confirm Password</label>
                                <input type="password" name="password_confirmation" class="form-control" required>
                            </div>
                        </div>
                        
                        <button type="submit" class="btn btn-warning">Change Password</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection