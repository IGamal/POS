<aside class="main-sidebar">

    <section class="sidebar">

        <div class="user-panel">
            <div class="pull-left image">
                <img src="{{ asset('dashboard_files/img/user2-160x160.jpg') }}" class="img-circle" alt="User Image">
            </div>
            <div class="pull-left info">
                @auth
                    <p>{{Auth::user()->name}}</p>
                @endauth
                <a href="#"><i class="fa fa-circle text-success"></i> Online</a>
            </div>
        </div>

        <ul class="sidebar-menu" data-widget="tree">
            <li><a href="{{ route('dashboard') }}"><i class="fa fa-th"></i><span>@lang('site.dashboard')</span></a></li>

            @can('read_categories')
                <li><a href="{{ route('dashboard.categories.index') }}"><i class="fa fa-book"></i><span>@lang('site.categories')</span></a></li>
            @endcan

            @can('read_products')
                <li><a href="{{ route('dashboard.products.index') }}"><i class="fa fa-th"></i><span>@lang('site.products')</span></a></li>
            @endcan

            @can('read_clients')
                <li><a href="{{ route('dashboard.clients.index') }}"><i class="fa fa-users"></i><span>@lang('site.clients')</span></a></li>
            @endcan

            @can('read_orders')
                <li><a href="{{ route('dashboard.orders.index') }}"><i class="fa fa-th"></i><span>@lang('site.orders')</span></a></li>
            @endcan

            @can('read_users')
                <li><a href="{{ route('dashboard.users.index') }}"><i class="fa fa-users"></i><span>@lang('site.users')</span></a></li>
            @endcan

            @can('read_roles')
                <li><a href="{{ route('dashboard.roles.index') }}"><i class="fa fa-th"></i><span>@lang('site.roles')</span></a></li>
            @endcan
        </ul>

    </section>

</aside>

