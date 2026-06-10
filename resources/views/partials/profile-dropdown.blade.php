@php
    $user = auth()->user()?->loadMissing('umkm');
@endphp

@if ($user)
    <div class="user-profile" id="profileDropdownTrigger">
        <div class="user-info">
            <span class="user-name">{{ $user->display_name }}</span>
            <span class="user-role">{{ $user->role_label }}</span>
        </div>
        <img src="https://ui-avatars.com/api/?name={{ $user->avatar_name }}&background=random" alt="User Avatar" class="avatar">

        <div class="profile-dropdown" id="profileDropdown">
            <div class="dropdown-header">
                <div class="header-info">
                    <h3>{{ $user->display_name }}</h3>
                    <span class="role">{{ $user->role_label }}</span>
                </div>
                <img src="https://ui-avatars.com/api/?name={{ $user->avatar_name }}&background=random" alt="User" class="dropdown-avatar">
            </div>
            <div class="dropdown-body">
                <div class="info-item">
                    <span class="label">Gender :</span>
                    <span class="value">{{ $user->gender_label }}</span>
                </div>
                <div class="info-item">
                    <span class="label">Age :</span>
                    <span class="value">{{ $user->age ?? '-' }} yrs</span>
                </div>
                <div class="info-item">
                    <span class="label">Business Type :</span>
                    <span class="value">{{ $user->business_type_label }}</span>
                </div>
                <div class="info-item">
                    <span class="label">Company Age :</span>
                    <span class="value">{{ $user->company_age_label ?? '-' }} yrs</span>
                </div>
                @if ($user->umkm)
                    <div class="info-item">
                        <span class="label">UMKM :</span>
                        <span class="value">{{ $user->umkm->nama_umkm }}</span>
                    </div>
                @endif
            </div>
            <div class="dropdown-footer">
                <form method="POST" action="{{ route('logout') }}" style="margin:0;">
                    @csrf
                    <button type="submit" class="logout-link" style="background:none;border:none;width:100%;cursor:pointer;">
                        <i class="ph ph-sign-out"></i>
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
@endif
