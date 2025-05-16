<div class="sidebar-wrapper" data-simplebar="true">
    <div class="sidebar-header">
        <div>
            <img src="{{ asset('Admin/assets/images/logo-icon.png') }}" class="logo-icon" alt="logo icon">
        </div>
        <div>
            <h4 class="logo-text">Admin</h4>
        </div>
        <div class="toggle-icon ms-auto"><i class='bx bx-arrow-back'></i>
        </div>
    </div>
    <!--navigation-->
    <ul class="metismenu" id="menu">
        <li>
            <a href="{{ route('admin.dashboard') }}">
                <div class="parent-icon"><i class='bx bx-cookie'></i>
                </div>
                <div class="menu-title">Dashboard</div>
            </a>
        </li>

        {{-- @if (Auth::user()->can('brand.menu')) --}}
        {{-- <li>
            <a href="javascript:;" class="has-arrow">
                <div class="parent-icon"><i class='bx bx-home-alt'></i>
                </div>
                <div class="menu-title">Brand</div>
            </a>
            <ul>
                <li> <a href="{{ route('all.brand') }}"><i class='bx bx-radio-circle'></i>All Brand</a>
                </li>
                <li> <a href="{{ route('add.brand') }}"><i class='bx bx-radio-circle'></i>Add Brand</a>
                </li>
            </ul>
        </li> --}}
        {{-- @endif --}}

        {{-- @if (Auth::user()->can('withholding-tax.menu')) --}}
        <li>
            <a href="javascript:;" class="has-arrow">
                <div class="parent-icon"><i class="bx bx-category"></i>
                </div>
                <div class="menu-title">Certificate Services</div>
            </a>
            <ul>
                <li> <a href="{{route('all.certificate.register')}}"><i class='bx bx-radio-circle'></i>Certificate Registration</a>
                </li>
                <li> <a href="{{route('all.user.certificate')}}"><i class='bx bx-radio-circle'></i>Certificate Name</a>
                </li>
                <li> <a href="{{route('all.certificate.name')}}"><i class='bx bx-radio-circle'></i>All Certificate Name</a>
                </li>
            </ul>
        </li>
        {{-- @endif --}}

        {{-- @if (Auth::user()->can('inheritance-certificate.menu')) --}}
        <li>
            <a href="javascript:;" class="has-arrow">
                <div class="parent-icon"><i class="bx bx-category"></i>
                </div>
                <div class="menu-title">Download Certificate</div>
            </a>
            <ul>
                <li> <a href="{{route('download.certificate')}}"><i class='bx bx-radio-circle'></i>Certificate Download</a>
                </li>
            </ul>
        </li>
        {{-- @endif --}}

        {{-- @if (Auth::user()->can('certificate-of-delegation-of-power.menu')) --}}
        <li>
            <a href="javascript:;" class="has-arrow">
                <div class="parent-icon"><i class="bx bx-category"></i>
                </div>
                <div class="menu-title">Dynamic Forms</div>
            </a>
            <ul>
                <li> <a href="#"><i class='bx bx-radio-circle'></i>Add Forms</a>
                </li>
            </ul>
        </li>
        {{-- @endif --}}
    </ul>
    <!--end navigation-->
</div>
