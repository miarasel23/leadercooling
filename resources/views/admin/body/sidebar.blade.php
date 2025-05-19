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

        <li>
            <a href="javascript:;" class="has-arrow">
                <div class="parent-icon"><i class="bx bx-category"></i>
                </div>
                <div class="menu-title">Slider Section</div>
            </a>
            <ul>
                <li> <a href="{{route('add.slider')}}"><i class='bx bx-radio-circle'></i>New Add Slider</a>
                </li>
                <li> <a href="{{route('all.slider')}}"><i class='bx bx-radio-circle'></i>All Slider</a>
                </li>
            </ul>
        </li>

        <li>
            <a href="javascript:;" class="has-arrow">
                <div class="parent-icon"><i class="bx bx-category"></i>
                </div>
                <div class="menu-title">Office Address Setup</div>
            </a>
            <ul>
                <li> <a href="{{route('add.office.address')}}"><i class='bx bx-radio-circle'></i>New Address</a>
                </li>
                <li> <a href="{{route('all.office.address')}}"><i class='bx bx-radio-circle'></i>All Address</a>
                </li>
            </ul>
        </li>

        <li>
            <a href="javascript:;" class="has-arrow">
                <div class="parent-icon"><i class="bx bx-category"></i>
                </div>
                <div class="menu-title">Product</div>
            </a>
            <ul>
                <li> <a href="{{route('add.product')}}"><i class='bx bx-radio-circle'></i>Add New Product </a>
                </li>
                <li> <a href="{{route('all.product')}}"><i class='bx bx-radio-circle'></i>All Product </a>
                </li>
            </ul>
        </li>

        <li>
            <a href="javascript:;" class="has-arrow">
                <div class="parent-icon"><i class="bx bx-category"></i>
                </div>
                <div class="menu-title">Service Section</div>
            </a>
            <ul>
                <li> <a href="{{route('add.service')}}"><i class='bx bx-radio-circle'></i>Add New Service</a>
                </li>
                <li> <a href="{{route('all.service')}}"><i class='bx bx-radio-circle'></i>All Service</a>
                </li>
                <li> <a href="{{route('add.offer')}}"><i class='bx bx-radio-circle'></i>Add New Offer</a>
                </li>
                <li> <a href="{{route('all.offer')}}"><i class='bx bx-radio-circle'></i>All Offer</a>
                </li>
            </ul>
        </li>

        <li>
            <a href="javascript:;" class="has-arrow">
                <div class="parent-icon"><i class="bx bx-category"></i>
                </div>
                <div class="menu-title">Client Section</div>
            </a>
            <ul>
                <li> <a href="{{route('add.client')}}"><i class='bx bx-radio-circle'></i>Add New Client</a>
                </li>
                <li> <a href="{{route('all.client')}}"><i class='bx bx-radio-circle'></i>All Client</a>
                </li>
            </ul>
        </li>

        <li>
            <a href="javascript:;" class="has-arrow">
                <div class="parent-icon"><i class="bx bx-category"></i>
                </div>
                <div class="menu-title">About Us</div>
            </a>
            <ul>
                <li> <a href="{{route('add.about')}}"><i class='bx bx-radio-circle'></i>Add New About</a>
                </li>
                <li> <a href="{{route('all.about')}}"><i class='bx bx-radio-circle'></i>All About</a>
                </li>
            </ul>
        </li>

        <li>
            <a href="javascript:;" class="has-arrow">
                <div class="parent-icon"><i class="bx bx-category"></i>
                </div>
                <div class="menu-title">Our Advantages</div>
            </a>
            <ul>
                <li> <a href="{{route('add.our.advantages')}}"><i class='bx bx-radio-circle'></i>Add New Advantages</a>
                </li>
                <li> <a href="{{route('all.our.advantages')}}"><i class='bx bx-radio-circle'></i>All Advantages</a>
                </li>
            </ul>
        </li>

        <li>
            <a href="javascript:;" class="has-arrow">
                <div class="parent-icon"><i class="bx bx-category"></i>
                </div>
                <div class="menu-title">LECSL Service</div>
            </a>
            <ul>
                <li> <a href="{{route('add.lecsl')}}"><i class='bx bx-radio-circle'></i>Add New Service</a>
                </li>
                <li> <a href="{{route('all.lecsl')}}"><i class='bx bx-radio-circle'></i>All Service</a>
                </li>
            </ul>
        </li>

        <li>
            <a href="javascript:;" class="has-arrow">
                <div class="parent-icon"><i class="bx bx-category"></i>
                </div>
                <div class="menu-title">Mission & Vision</div>
            </a>
            <ul>
                <li> <a href="{{route('add.mission.vision')}}"><i class='bx bx-radio-circle'></i>Add New MV</a>
                </li>
                <li> <a href="{{route('all.mission.vision')}}"><i class='bx bx-radio-circle'></i>All MV</a>
                </li>
            </ul>
        </li>

        <li>
            <a href="javascript:;" class="has-arrow">
                <div class="parent-icon"><i class="bx bx-category"></i>
                </div>
                <div class="menu-title">Choose Setup</div>
            </a>
            <ul>
                <li> <a href="{{route('add.category')}}"><i class='bx bx-radio-circle'></i>Add Category</a>
                </li>
                <li> <a href="{{route('all.category')}}"><i class='bx bx-radio-circle'></i>All Category</a>
                </li>
                <li> <a href="{{route('add.choose.setup')}}"><i class='bx bx-radio-circle'></i>Add Choose</a>
                </li>
                <li> <a href="{{route('all.choose.setup')}}"><i class='bx bx-radio-circle'></i>All Choose</a>
                </li>
            </ul>
        </li>

        <li>
            <a href="javascript:;" class="has-arrow">
                <div class="parent-icon"><i class="bx bx-category"></i>
                </div>
                <div class="menu-title">Contact Us</div>
            </a>
            <ul>
                <li> <a href="{{route('add.contact.us')}}"><i class='bx bx-radio-circle'></i>Add Contact</a>
                </li>
                <li> <a href="{{route('all.contact.us')}}"><i class='bx bx-radio-circle'></i>All Contact</a>
                </li>
            </ul>
        </li>

        <li>
            <a href="javascript:;" class="has-arrow">
                <div class="parent-icon"><i class="bx bx-category"></i>
                </div>
                <div class="menu-title">Social Media</div>
            </a>
            <ul>
                <li> <a href="{{route('add.social.media')}}"><i class='bx bx-radio-circle'></i>Add Social Media</a>
                </li>
                <li> <a href="{{route('all.social.media')}}"><i class='bx bx-radio-circle'></i>All Social Media</a>
                </li>
            </ul>
        </li>

        <li>
            <a href="{{route('update.settings')}}">
                <div class="parent-icon"><i class="bx bx-category"></i>
                </div>
                <div class="menu-title">Settings</div>
            </a>
        </li>

    </ul>
    <!--end navigation-->
</div>
