<!-- Sidebar -->
<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

    <!-- Sidebar - Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="{{route('admin.dashboard')}}">
        <div class="sidebar-brand-icon rotate-n-15">
            <i class="fas fa-laugh-wink"></i>
        </div>
        <div class="sidebar-brand-text mx-3">Pen It</div>
    </a>

    <!-- Divider -->
    <hr class="sidebar-divider my-0">

    <!-- Nav Item - Dashboard -->
    <li class="nav-item {{\App\Helpers\RoutingHelper:: isDashboardRoute() ? 'active' : ''}}">
        <a class="nav-link" href="{{route('admin.dashboard')}}">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Dashboard</span></a>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider">

    <!-- Heading -->
    <div class="sidebar-heading">
        Management
    </div>

     <!-- Nav Item - Pages Collapse Menu -->
    @can('viewAny',\App\Models\Management::class)
     <li class="nav-item {{\App\Helpers\RoutingHelper:: isManagementRoute() ? 'active' : ''}}">
         <a class="nav-link {{\App\Helpers\RoutingHelper:: isManagementRoute() ? '' : 'collapsed'}}" href="#" data-toggle="collapse" data-target="#collapseManagement">
             <i class="fas fa-user-tie"></i>
             <span>Role Management</span>
         </a>
         <div id="collapseManagement" class="collapse {{\App\Helpers\RoutingHelper:: isManagementRoute() ? 'show' : ''}}" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
             <div class="bg-white py-2 collapse-inner rounded">
                 <h6 class="collapse-header">Management Operations:</h6>
                 <a class="collapse-item {{\App\Helpers\RoutingHelper::isManagementIndex() ? 'active' : '' }}" href="{{ route('admin.management.index') }}">Manage Admin Authority</a>
             </div>
         </div>
     </li>
    @endcan

    <!-- Divider -->
    <hr class="sidebar-divider">

    <!-- Heading -->
    <div class="sidebar-heading">
        Utlities
    </div>

    <!-- Nav Item - Pages Collapse Menu -->
    @can('viewAny',\App\Models\Category::class)
        <li class="nav-item {{\App\Helpers\RoutingHelper:: isCategoryRoute() ? 'active' : ''}}">
            <a class="nav-link {{\App\Helpers\RoutingHelper:: isCategoryRoute() ? '' : 'collapsed'}}" href="#" data-toggle="collapse" data-target="#collapseCategory">
                <i class="fas fa-fw fa-list"></i>
                <span>category</span>
            </a>
            <div id="collapseCategory" class="collapse {{\App\Helpers\RoutingHelper:: isCategoryRoute() ? 'show' : ''}}" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
                <div class="bg-white py-2 collapse-inner rounded">
                    <h6 class="collapse-header">Category Operations:</h6>
                    <a class="collapse-item {{\App\Helpers\RoutingHelper::isCategoryIndex() ? 'active' : '' }}" href="{{ route('admin.categories.index') }}">Show All</a>
                    <a class="collapse-item {{\App\Helpers\RoutingHelper::isCategoryCreate() ? 'active' : '' }}" href="{{ route('admin.categories.create') }}">Create Category</a>
                </div>
            </div>
        </li>
    @endcan
    <!-- Nav Item - Utilities Collapse Menu -->
    @can('viewAny',\App\Models\Post::class)
    <li class="nav-item {{\App\Helpers\RoutingHelper:: isPostRoute() ? 'active' : ''}}">
        <a class="nav-link {{\App\Helpers\RoutingHelper:: isPostRoute() ? '' : 'collapsed'}}" href="#" data-toggle="collapse" data-target="#collapsePosts">
            <i class="fas fa-fw fa-address-card"></i>
            <span>posts</span>
        </a>
        <div id="collapsePosts" class="collapse {{\App\Helpers\RoutingHelper:: isPostRoute() ? 'show' : ''}}" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <h6 class="collapse-header">Post Operations:</h6>
                <a class="collapse-item {{\App\Helpers\RoutingHelper::isPostIndex() ? 'active' : '' }}" href="{{ route('admin.posts.index') }}">Show All</a>
                <a class="collapse-item {{\App\Helpers\RoutingHelper::isPostCreate() ? 'active' : '' }}" href="{{ route('admin.posts.create') }}">Create Post</a>
            </div>
        </div>
    </li>
    @endcan

    @can('viewAny',\App\Models\Tag::class)
    <li class="nav-item {{\App\Helpers\RoutingHelper:: isTagRoute() ? 'active' : ''}}">
        <a class="nav-link {{\App\Helpers\RoutingHelper:: isTagRoute() ? '' : 'collapsed'}}" href="#" data-toggle="collapse" data-target="#collapseTag">
            <i class="fas fa-fw fa-tags"></i>
            <span>tags</span>
        </a>
        <div id="collapseTag" class="collapse {{\App\Helpers\RoutingHelper:: isTagRoute() ? 'show' : ''}}" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <h6 class="collapse-header">Post Operations:</h6>
                <a class="collapse-item {{\App\Helpers\RoutingHelper::isTagIndex() ? 'active' : '' }}" href="{{ route('admin.tags.index') }}">Show All</a>
                <a class="collapse-item {{\App\Helpers\RoutingHelper::isTagCreate() ? 'active' : '' }}" href="{{ route('admin.tags.create') }}">Create Tags</a>
            </div>
        </div>
    </li>

    @endcan
    {{-- <!-- Divider -->
    <hr class="sidebar-divider">

    <!-- Heading -->
    <div class="sidebar-heading">
        Addons
    </div> --}}

    <!-- Divider -->
    <hr class="sidebar-divider d-none d-md-block">

    <!-- Sidebar Toggler (Sidebar) -->
    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>
</ul>
<!-- End of Sidebar -->
