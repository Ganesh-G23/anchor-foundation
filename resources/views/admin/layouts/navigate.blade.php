@php
$active_tab = $active_tab ?? '';
$sub_active_tab = $sub_active_tab ?? '';
@endphp
<li class="menu-item {{ $active_tab == 'dashboard' ? 'active' : '' }}">
    <a href="{{ url('admin/dashboard') }}" class="menu-link">
        <i class="menu-icon icon-base ti tabler-smart-home"></i>
        <div>Dashboard</div>
    </a>
</li>
<li class="menu-item {{ $active_tab == 'donation' ? 'active' : '' }}">
    <a href="{{ url('admin/donation/list') }}" class="menu-link">
        <i class="menu-icon icon-base ti tabler-receipt"></i>
        <div>Donations</div>
    </a>
</li>
<li class="menu-item {{ $active_tab == 'transaction' ? 'active' : '' }}">
    <a href="{{ url('admin/transaction/list') }}" class="menu-link">
        <i class="menu-icon icon-base ti tabler-currency-dollar"></i>
        <div>Transactions</div>
    </a>
</li>
<li class="menu-item {{ $active_tab == 'causes' ? 'active open' : '' }}">
    <a href="javascript:void(0);" class="menu-link menu-toggle">
        <i class="menu-icon icon-base ti tabler-file-text"></i>
        <div>Causes</div>
    </a>
    <ul class="menu-sub">
        <li class="menu-item {{ $sub_active_tab == 'list' && $active_tab == 'causes' ? 'active' : '' }}">
            <a href="{{ url('admin/cause-application/list') }}" class="menu-link"><div>Causes</div></a>
        </li>
        <li class="menu-item {{ $sub_active_tab == 'category' && $active_tab == 'causes' ? 'active' : '' }}">
            <a href="{{ url('admin/master/cause-category/list') }}" class="menu-link"><div>Category</div></a>
        </li>
    </ul>
</li>
<li class="menu-item {{ $active_tab == 'initiatives' ? 'active' : '' }}">
    <a href="{{ url('admin/initiatives/list') }}" class="menu-link">
        <i class="menu-icon icon-base ti tabler-file-text"></i>
        <div>Initiatives</div>
    </a>
</li>
<li class="menu-item {{ $active_tab == 'projects' ? 'active' : '' }}">
    <a href="{{ url('admin/projects/list') }}" class="menu-link">
        <i class="menu-icon icon-base ti tabler-file-text"></i>
        <div>Projects</div>
    </a>
</li>
<li class="menu-item {{ $active_tab == 'impact' ? 'active' : '' }}">
    <a href="{{ url('admin/impact/list') }}" class="menu-link">
        <i class="menu-icon icon-base ti tabler-chart-pie"></i>
        <div>Impact</div>
    </a>
</li>
{{-- Programs tab hidden
<li class="menu-item {{ $active_tab == 'programs' ? 'active' : '' }}">
    <a href="{{ url('admin/program/list') }}" class="menu-link">
        <i class="menu-icon icon-base ti tabler-book"></i>
        <div>Programs</div>
    </a>
</li>
--}}
<li class="menu-item {{ $active_tab == 'downloads' ? 'active open' : '' }}">
    <a href="javascript:void(0);" class="menu-link menu-toggle">
        <i class="menu-icon icon-base ti tabler-download"></i>
        <div>Downloads</div>
    </a>
    <ul class="menu-sub">
        <li class="menu-item {{ $sub_active_tab == 'list' && $active_tab == 'downloads' ? 'active' : '' }}">
            <a href="{{ url('admin/downloads/list') }}" class="menu-link"><div>Downloads</div></a>
        </li>
        <li class="menu-item {{ $sub_active_tab == 'category' && $active_tab == 'downloads' ? 'active' : '' }}">
            <a href="{{ url('admin/master/download-category/list') }}" class="menu-link"><div>Category</div></a>
        </li>
    </ul>
</li>
<li class="menu-item {{ $active_tab == 'gallery' ? 'active' : '' }}">
    <a href="{{ url('admin/gallery/list') }}" class="menu-link">
        <i class="menu-icon icon-base ti tabler-brand-google-photos"></i>
        <div>Gallery</div>
    </a>
</li>
{{-- Blogs tab hidden
<li class="menu-item {{ $active_tab == 'blogs' ? 'active open' : '' }}">
    <a href="javascript:void(0);" class="menu-link menu-toggle">
        <i class="menu-icon icon-base ti tabler-news"></i>
        <div>Blogs</div>
    </a>
    <ul class="menu-sub">
        <li class="menu-item {{ $sub_active_tab == 'category' && $active_tab == 'blogs' ? 'active' : '' }}">
            <a href="{{ url('admin/blog-category/list') }}" class="menu-link"><div>Category</div></a>
        </li>
        <li class="menu-item {{ $sub_active_tab == 'tag' && $active_tab == 'blogs' ? 'active' : '' }}">
            <a href="{{ url('admin/blog-tag/list') }}" class="menu-link"><div>Tag</div></a>
        </li>
        <li class="menu-item {{ $sub_active_tab == 'list' && $active_tab == 'blogs' ? 'active' : '' }}">
            <a href="{{ url('admin/blog/list') }}" class="menu-link"><div>Blogs</div></a>
        </li>
    </ul>
</li>
--}}
<li class="menu-item {{ $active_tab == 'events' ? 'active open' : '' }}">
    <a href="javascript:void(0);" class="menu-link menu-toggle">
        <i class="menu-icon icon-base ti tabler-calendar-event"></i>
        <div>Events</div>
    </a>
    <ul class="menu-sub">
        <li class="menu-item {{ $sub_active_tab == 'category' && $active_tab == 'events' ? 'active' : '' }}">
            <a href="{{ url('admin/event-category/list') }}" class="menu-link"><div>Category</div></a>
        </li>
        <li class="menu-item {{ $sub_active_tab == 'tag' && $active_tab == 'events' ? 'active' : '' }}">
            <a href="{{ url('admin/event-tag/list') }}" class="menu-link"><div>Tag</div></a>
        </li>
        <li class="menu-item {{ $sub_active_tab == 'list' && $active_tab == 'events' ? 'active' : '' }}">
            <a href="{{ url('admin/events/list') }}" class="menu-link"><div>Events</div></a>
        </li>
    </ul>
</li>
<li class="menu-item {{ $active_tab == 'cms' ? 'active open' : '' }}">
    <a href="javascript:void(0);" class="menu-link menu-toggle">
        <i class="menu-icon icon-base ti tabler-layout"></i>
        <div>CMS</div>
    </a>
    <ul class="menu-sub">
        <li class="menu-item {{ $sub_active_tab == 'home-settings' ? 'active' : '' }}"><a href="{{ url('admin/cms/home-page-settings') }}" class="menu-link"><div>Home Page Settings</div></a></li>
        <li class="menu-item {{ $sub_active_tab == 'pages' ? 'active' : '' }}"><a href="{{ url('admin/cms/pages/list') }}" class="menu-link"><div>Pages</div></a></li>
        <li class="menu-item {{ $sub_active_tab == 'aboutus' ? 'active' : '' }}"><a href="{{ url('admin/cms/aboutus') }}" class="menu-link"><div>About Us</div></a></li>
        <li class="menu-item {{ $sub_active_tab == 'founder' ? 'active' : '' }}"><a href="{{ url('admin/cms/founder') }}" class="menu-link"><div>Founder</div></a></li>
        <li class="menu-item {{ $sub_active_tab == 'members-list' ? 'active' : '' }}"><a href="{{ url('admin/cms/members/list') }}" class="menu-link"><div>Members</div></a></li>
        <li class="menu-item {{ $sub_active_tab == 'banner' ? 'active' : '' }}"><a href="{{ url('admin/cms/banner/list') }}" class="menu-link"><div>Banners</div></a></li>
        <li class="menu-item {{ $sub_active_tab == 'partner' ? 'active' : '' }}"><a href="{{ url('admin/cms/partner/list') }}" class="menu-link"><div>Partner</div></a></li>
        <li class="menu-item {{ $sub_active_tab == 'testimonial' ? 'active' : '' }}"><a href="{{ url('admin/cms/testimonial/list') }}" class="menu-link"><div>Testimonial</div></a></li>
        <li class="menu-item {{ $sub_active_tab == 'contact' ? 'active' : '' }}"><a href="{{ url('admin/cms/contact-detail/list') }}" class="menu-link"><div>Contact Detail</div></a></li>
        <li class="menu-item {{ $sub_active_tab == 'contact-enquiry' ? 'active' : '' }}"><a href="{{ url('admin/cms/contact-enquiry/list') }}" class="menu-link"><div>Contact Enquiry</div></a></li>
        {{-- Newsletter tab hidden
        <li class="menu-item {{ $sub_active_tab == 'newsletter' ? 'active' : '' }}"><a href="{{ url('admin/newsletter/list') }}" class="menu-link"><div>Newsletter</div></a></li>
        --}}
    </ul>
</li>
{{-- Panel User tab hidden
<li class="menu-item {{ $active_tab == 'users' || $active_tab == 'roles' ? 'active open' : '' }}">
    <a href="javascript:void(0);" class="menu-link menu-toggle">
        <i class="menu-icon icon-base ti tabler-users"></i>
        <div>Panel User</div>
    </a>
    <ul class="menu-sub">
        <li class="menu-item {{ $active_tab == 'users' ? 'active' : '' }}"><a href="{{ url('admin/user/list') }}" class="menu-link"><div>Users</div></a></li>
        <li class="menu-item {{ $active_tab == 'roles' ? 'active' : '' }}"><a href="{{ url('admin/role/list') }}" class="menu-link"><div>Roles</div></a></li>
    </ul>
</li>
--}}
<li class="menu-header small"><span class="menu-header-text">Settings</span></li>
<li class="menu-item {{ $active_tab == 'profile' ? 'active' : '' }}">
    <a href="{{ url('admin/profile') }}" class="menu-link"><i class="menu-icon icon-base ti tabler-user"></i><div>My Profile</div></a>
</li>
<li class="menu-item {{ $active_tab == 'security' ? 'active' : '' }}">
    <a href="{{ url('admin/security') }}" class="menu-link"><i class="menu-icon icon-base ti tabler-lock"></i><div>Security</div></a>
</li>
<li class="menu-item">
    <a href="{{ url('admin/logout') }}" class="menu-link"><i class="menu-icon icon-base ti tabler-logout"></i><div>Logout</div></a>
</li>
