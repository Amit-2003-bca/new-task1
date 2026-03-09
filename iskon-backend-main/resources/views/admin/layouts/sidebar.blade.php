<style>
    .menu-item {
        position: relative;
    }

    .submenu {
        display: none;
        position: absolute;
        left: 100%;
        top: 0;
        background: white;
        padding: 10px;
        box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
    }

    .menu-item:hover .submenu {
        display: block;
    }

    .submenu-item {
        padding: 5px 10px;
        color: #333;
        text-decoration: none;
    }

    .submenu-item:hover {
        background-color: #f0f0f0;
    }
</style>
@php
    $adminUser = auth()->guard('admin')->user();
@endphp
<div id="kt_app_sidebar" class="app-sidebar flex-column" data-kt-drawer="true" data-kt-drawer-name="app-sidebar"
    data-kt-drawer-activate="{default: true, lg: false}" data-kt-drawer-overlay="true" data-kt-drawer-width="225px"
    data-kt-drawer-direction="start" data-kt-drawer-toggle="#kt_app_sidebar_mobile_toggle">
    <div class="app-sidebar-logo px-6" id="kt_app_sidebar_logo" style="
    margin-top: 19px;
    justify-content: center;
    padding-bottom: 34px;
">
        <a href="{{ route('admin.dashboard') }}">
            <img alt="Logo" src="{{ url('logo/iskcon_logo.png') }}" class=""
                style="height:65px; width:100px;" />
            <img alt="Logo" src="{{ asset('./sub_logo.png') }}" class="h-20px app-sidebar-logo-minimize" />
        </a>
        {{-- <div id="kt_app_sidebar_toggle"
            class="app-sidebar-toggle btn btn-icon btn-shadow btn-sm btn-color-muted btn-active-color-primary body-bg h-30px w-30px position-absolute top-50 start-100 translate-middle rotate"
            data-kt-toggle="true" data-kt-toggle-states="active" data-kt-toggle-target="body"
            data-kt-toggle-name="app-sidebar-minimize">
            <i class="ki-duotone ki-double-left fs-2 rotate-180">
                <span class="path1"></span>
                <span class="path2"></span>
            </i>
        </div> --}}
    </div>
    <a href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
        <div class="app-sidebar-menu overflow-hidden flex-column-fluid">
            <div id="kt_app_sidebar_menu_wrapper" class="app-sidebar-wrapper hover-scroll-overlay-y my-5"
                data-kt-scroll="true" data-kt-scroll-activate="true" data-kt-scroll-height="auto"
                data-kt-scroll-dependencies="#kt_app_sidebar_logo, #kt_app_sidebar_footer"
                data-kt-scroll-wrappers="#kt_app_sidebar_menu" data-kt-scroll-offset="5px"
                data-kt-scroll-save-states="true">
                <div class="menu menu-column menu-rounded menu-sub-indention" id="#kt_app_sidebar_menu"
                    data-kt-menu="true" data-kt-menu-expand="false">

                    <div data-kt-menu-trigger="click0"
                        class="menu-item pro-hover here show menu-accordion @if (in_array(Route::currentRouteName(), ['admin.dashboard'])) {{ 'is-active' }} @endif">
                        <a href="{{ route('admin.dashboard') }}">
                            <span class="menu-link">
                                <span class="menu-icon">

                                    <i class="fa fa-tachometer"></i>
                                    <span class="path1"></span>
                                    <span class="path2"></span>
                                    <span class="path3"></span>
                                    <span class="path4"></span>
                                    </i>
                                </span>
                                <span class="menu-title">Dashboard</span>
                            </span>
                        </a>
                    </div>



                    @canany(['users-view', 'users-create', 'users-edit', 'users-status-change', 'users-delete'])
                        <div class="menu-item pro-hover @if (in_array(Route::currentRouteName(), ['admin.getNormalUsers'])) {{ 'is-active' }} @endif">
                            <a class="menu-link" href="{{ route('admin.getNormalUsers') }}">
                                <span class="menu-icon">
                                    <i class="fa fa-user"></i>
                                    <span class="path1"></span>
                                    <span class="path2"></span>
                                    <span class="path3"></span>
                                    <span class="path4"></span>
                                    <span class="path5"></span>
                                    <span class="path6"></span>
                                    </i>
                                </span>
                                <span class="menu-title">All Users</span>
                            </a>
                        </div>
                    @endcanany



                    @canany(['pages-view', 'pages-create', 'pages-edit', 'pages-delete', 'footer-view', 'footer-create',
                        'footer-edit', 'footer-delete', 'header-view', 'header-create', 'header-edit', 'header-delete'])
                        <div data-kt-menu-trigger="click"
                            class="menu-item menu-accordion @if (in_array(Route::currentRouteName(), [
                                    'admin.headers.index',
                                    'admin.headers.create',
                                    'admin.headers.edit',
                                    'admin.footers.index',
                                    'admin.footers.create',
                                    'admin.footers.edit',
                                    'admin.navigations.index',
                                    'admin.navigations.create',
                                    'admin.navigations.edit',
                                    'admin.pages.index',
                                    'admin.pages.create',
                                    'admin.pages.edit',
                                    'admin.sliders.index',
                                    'admin.sliders.create',
                                    'admin.sliders.edit',
                                ])) hover show @endif">

                            <span class="menu-link pro-hover @if (in_array(Route::currentRouteName(), [
                                    'admin.headers.index',
                                    'admin.headers.create',
                                    'admin.headers.edit',
                                    'admin.footers.index',
                                    'admin.footers.create',
                                    'admin.footers.edit',
                                    'admin.navigations.index',
                                    'admin.navigations.create',
                                    'admin.navigations.edit',
                                    'admin.pages.index',
                                    'admin.pages.create',
                                    'admin.pages.edit',
                                    'admin.sliders.index',
                                    'admin.sliders.create',
                                    'admin.sliders.edit',
                                ])) is-active @endif">
                                <span class="menu-icon">
                                    <i class="fa fa-file-alt"></i>
                                    <span class="path1"></span>
                                    <span class="path2"></span>
                                    <span class="path3"></span>
                                    </i>
                                </span>
                                <span class="menu-title">Content Management</span>
                                <span class="menu-arrow"></span>
                            </span>
                            @canany(['header-view', 'header-create', 'header-edit', 'header-delete'])
                                {{-- <div class="menu-sub menu-sub-accordion">
                                <div class="menu-item pro-hover @if (in_array(Route::currentRouteName(), ['admin.headers.index', 'admin.headers.create', 'admin.headers.edit'])) is-active @endif">
                                    <a class="menu-link" href="{{ route('admin.headers.index') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Headers</span>
                                    </a>
                                </div>
                            </div> --}}
                            @endcanany

                            @canany(['header-view', 'header-create', 'header-edit', 'header-delete'])
                                <div class="menu-sub menu-sub-accordion">
                                    <div class="menu-item pro-hover @if (in_array(Route::currentRouteName(), [
                                            'admin.navigations.index',
                                            'admin.navigations.create',
                                            'admin.navigations.edit',
                                        ])) is-active @endif">
                                        <a class="menu-link" href="{{ route('admin.navigations.index') }}">
                                            <span class="menu-bullet">
                                                <span class="bullet bullet-dot"></span>
                                            </span>
                                            <span class="menu-title">Header</span>
                                        </a>
                                    </div>
                                </div>
                            @endcanany

                            @canany(['footer-view', 'footer-create', 'footer-edit', 'footer-delete'])
                                <div class="menu-sub menu-sub-accordion">
                                    <div class="menu-item pro-hover @if (in_array(Route::currentRouteName(), ['admin.footers.index', 'admin.footers.create' . 'admin.footers.edit'])) is-active @endif">
                                        <a class="menu-link" href="{{ route('admin.footers.index') }}">
                                            <span class="menu-bullet">
                                                <span class="bullet bullet-dot"></span>
                                            </span>
                                            <span class="menu-title">Footer</span>
                                        </a>
                                    </div>
                                </div>
                            @endcanany

                            {{-- @canany(['pages-view', 'pages-create', 'pages-edit', 'pages-delete'])
                                <div class="menu-sub menu-sub-accordion">
                                    <div class="menu-item pro-hover @if (in_array(Route::currentRouteName(), ['admin.sliders.index', 'admin.sliders.create', 'admin.sliders.edit'])) is-active @endif">
                                        <a class="menu-link" href="{{ route('admin.sliders.index') }}">
                                            <span class="menu-bullet">
                                                <span class="bullet bullet-dot"></span>
                                            </span>
                                            <span class="menu-title">Slider</span>
                                        </a>
                                    </div>
                                </div>
                            @endcanany --}}
                            @canany(['pages-view', 'pages-create', 'pages-edit', 'pages-delete'])
                                <div class="menu-sub menu-sub-accordion">
                                    <div class="menu-item pro-hover @if (in_array(Route::currentRouteName(), ['admin.pages.index', 'admin.pages.create', 'admin.pages.edit'])) is-active @endif">
                                        <a class="menu-link" href="{{ route('admin.pages.index') }}">
                                            <span class="menu-bullet">
                                                <span class="bullet bullet-dot"></span>
                                            </span>
                                            <span class="menu-title">Pages</span>
                                        </a>
                                    </div>
                                </div>
                            @endcanany
                        </div>
                    @endcanany

                    @if ($adminUser->hasRole('Super Admin') || $adminUser->can('donations-view'))
                        <div class="menu-item pro-hover @if (in_array(Route::currentRouteName(), ['admin.donation.index'])) {{ 'is-active' }} @endif">
                            <a class="menu-link" href="{{ route('admin.donation.index') }}">
                                <span class="menu-icon">
                                    <i class="fa fa-donate"></i>
                                    <span class="path1"></span>
                                    <span class="path2"></span>
                                    <span class="path3"></span>
                                    <span class="path4"></span>
                                    <span class="path5"></span>
                                    <span class="path6"></span>
                                    </i>
                                </span>
                                <span class="menu-title">Donations Management</span>
                            </a>
                        </div>
                    @endif
                    {{-- Leadership --}}



                    <div class="menu-item pro-hover @if (in_array(Route::currentRouteName(), ['admin.leadership'])) {{ 'is-active' }} @endif">
                        <a class="menu-link" href="{{ route('admin.leadership') }}">
                            <span class="menu-icon">
                                <i class="fa-solid fa-users"></i>
                            </span>
                            <span class="menu-title">Leadership Management</span>
                        </a>
                    </div>
                    {{-- End --}}
                    <div data-kt-menu-trigger="click"
                        class="menu-item menu-accordion @if (in_array(Route::currentRouteName(), [
                                'admin.locate.center',
                                'admin.facility.index'
                            ])) {{ 'hover show' }} @endif">
                        <span
                            class="menu-link pro-hover @if (in_array(Route::currentRouteName(), [
                                    'admin.locate.center',
                                    'admin.facility.index'
                                ])) {{ 'is-active' }} @endif ">
                            <span class="menu-icon">
                                 <i class="fa-solid fa-map-marker-alt"></i>
                            </span>
                            <span class="menu-title">Locate Centers Management</span>
                            <span class="menu-arrow"></span>
                        </span>

                        <div class="menu-sub menu-sub-accordion">
                            <div
                                class="menu-item pro-hover @if (in_array(Route::currentRouteName(), ['admin.facility.index'])) {{ 'is-active' }} @endif ">
                                <a class="menu-link" href="{{ route('admin.facility.index') }}">
                                    <span class="menu-bullet">
                                        <span class="bullet bullet-dot"></span>
                                    </span>
                                    <span class="menu-title">Facilities</span>
                                </a>
                            </div>
                        </div>

                        <div class="menu-sub menu-sub-accordion">
                            <div
                                class="menu-item pro-hover @if (in_array(Route::currentRouteName(), ['admin.locate.center'])) {{ 'is-active' }} @endif ">
                                <a class="menu-link" href="{{ route('admin.locate.center') }}">
                                    <span class="menu-bullet">
                                        <span class="bullet bullet-dot"></span>
                                    </span>
                                    <span class="menu-title">Locate Centers</span>
                                </a>
                            </div>
                        </div>

                    </div>
                    {{-- <div class="menu-item pro-hover @if (in_array(Route::currentRouteName(), ['admin.locate.center'])) {{ 'is-active' }} @endif">
                        <a class="menu-link" href="{{ route('admin.locate.center') }}">
                            <span class="menu-icon">
                                <i class="fa-solid fa-map-marker-alt"></i>
                            </span>
                            <span class="menu-title">Locate Centers Management</span>
                        </a>
                    </div> --}}
                    @canany(['event-categories-view', 'event-categories-create', 'event-categories-edit',
                        'event-categories-delete', 'event-view', 'event-create', 'event-edit', 'event-delete'])
                        <div data-kt-menu-trigger="click"
                            class="menu-item menu-accordion @if (in_array(Route::currentRouteName(), [
                                    'admin.events.index',
                                    'admin.events.create',
                                    'admin.events.edit',
                                    'admin.events.show',
                                    'admin.event-categories.index',
                                    'admin.event-categories.create',
                                    'admin.event-categories.edit',
                                    'admin.event-categories.show',
                                    'admin.event_history',
                                ])) {{ 'hover show' }} @endif">
                            <span
                                class="menu-link pro-hover @if (in_array(Route::currentRouteName(), [
                                        'admin.events.index',
                                        'admin.events.create',
                                        'admin.events.edit',
                                        'admin.events.show',
                                        'admin.event-categories.index',
                                        'admin.event-categories.create',
                                        'admin.event-categories.edit',
                                        'admin.event-categories.show',
                                        'admin.event_history',
                                    ])) {{ 'is-active' }} @endif ">
                                <span class="menu-icon">
                                    <i class="fa fa-calendar-alt"></i>
                                    <span class="path1"></span>
                                    <span class="path2"></span>
                                    <span class="path3"></span>
                                    </i>
                                </span>
                                <span class="menu-title">Manage Events</span>
                                <span class="menu-arrow"></span>
                            </span>
                            @canany(['event-categories-view', 'event-categories-create', 'event-categories-edit',
                                'event-categories-delete'])
                                <div class="menu-sub menu-sub-accordion ">
                                    <div
                                        class="menu-item pro-hover @if (in_array(Route::currentRouteName(), [
                                                'admin.event-categories.index',
                                                'admin.event-categories.create',
                                                'admin.event-categories.edit',
                                                'admin.event-categories.show',
                                            ])) {{ 'is-active' }} @endif ">
                                        <a class="menu-link" href="{{ route('admin.event-categories.index') }}">
                                            <span class="menu-bullet">
                                                <span class="bullet bullet-dot"></span>
                                            </span>
                                            <span class="menu-title">Categories</span>
                                        </a>
                                    </div>
                                </div>
                            @endcanany
                            @canany(['event-view', 'event-create', 'event-edit', 'event-delete'])
                                <div class="menu-sub menu-sub-accordion">
                                    <div
                                        class="menu-item pro-hover @if (in_array(Route::currentRouteName(), [
                                                'admin.events.index',
                                                'admin.events.create',
                                                'admin.events.edit',
                                                'admin.events.show',
                                            ])) {{ 'is-active' }} @endif ">
                                        <a class="menu-link" href="{{ route('admin.events.index') }}">
                                            <span class="menu-bullet">
                                                <span class="bullet bullet-dot"></span>
                                            </span>
                                            <span class="menu-title">Events</span>
                                        </a>
                                    </div>
                                </div>

                                {{-- <div class="menu-sub menu-sub-accordion">
                                    <div
                                        class="menu-item pro-hover @if (in_array(Route::currentRouteName(), ['admin.event_history'])) {{ 'is-active' }} @endif ">
                                        <a class="menu-link" href="{{ route('admin.event_history') }}">
                                            <span class="menu-bullet">
                                                <span class="bullet bullet-dot"></span>
                                            </span>
                                            <span class="menu-title">Events Purchase History</span>
                                        </a>
                                    </div>
                                </div> --}}
                            </div>
                        @endcanany
                    @endcanany




                    
                        <div data-kt-menu-trigger="click"
                            class="menu-item menu-accordion @if (in_array(Route::currentRouteName(), [
                                    'admin.news.index',
                                    'admin.news.create',
                                    'admin.news.edit',
                                    'admin.news.show',
                                    'admin.news-categories.index',
                                    'admin.news-categories.create',
                                    'admin.news-categories.edit',
                                    'admin.news-categories.show',
                                ])) {{ 'hover show' }} @endif">
                            <span
                                class="menu-link pro-hover @if (in_array(Route::currentRouteName(), [
                                        'admin.news.index',
                                        'admin.news.create',
                                        'admin.news.edit',
                                        'admin.news.show',
                                        'admin.news-categories.index',
                                        'admin.news-categories.create',
                                        'admin.news-categories.edit',
                                        'admin.news-categories.show',
                                    ])) {{ 'is-active' }} @endif ">
                                <span class="menu-icon">
                                    <i class="ki-duotone ki-calendar fs-2">
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                        <span class="path3"></span>
                                    </i>
                                </span>
                                <span class="menu-title">Manage News</span>
                                <span class="menu-arrow"></span>
                            </span>
                            
                                {{-- <div class="menu-sub menu-sub-accordion ">
                                    <div
                                        class="menu-item pro-hover @if (in_array(Route::currentRouteName(), [
                                                'admin.news-categories.index',
                                                'admin.news-categories.create',
                                                'admin.news-categories.edit',
                                                'admin.news-categories.show',
                                            ])) {{ 'is-active' }} @endif ">
                                        <a class="menu-link" href="{{ route('admin.news-categories.index') }}">
                                            <span class="menu-bullet">
                                                <span class="bullet bullet-dot"></span>
                                            </span>
                                            <span class="menu-title">Categories</span>
                                        </a>
                                    </div>
                                </div> --}}
                           
                                <div class="menu-sub menu-sub-accordion">
                                    <div
                                        class="menu-item pro-hover @if (in_array(Route::currentRouteName(), [
                                                'admin.news.index',
                                                'admin.news.create',
                                                'admin.news.edit',
                                                'admin.news.show',
                                            ])) {{ 'is-active' }} @endif ">
                                        <a class="menu-link" href="{{ route('admin.news.index') }}">
                                            <span class="menu-bullet">
                                                <span class="bullet bullet-dot"></span>
                                            </span>
                                            <span class="menu-title">News</span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                      
                    @canany(['vclasses-categories-view', 'vclasses-categories-create', 'vclasses-categories-edit',
                        'vclasses-categories-delete', 'vclasses-view', 'vclasses-create', 'vclasses-edit',
                        'vclasses-delete'])
                        <div data-kt-menu-trigger="click"
                            class="menu-item menu-accordion @if (in_array(Route::currentRouteName(), [
                                    'admin.vclasses.index',
                                    'admin.vclasses.create',
                                    'admin.vclasses.edit',
                                    'admin.vclasses.show',
                                    'admin.vclasses-categories.index',
                                    'admin.vclasses-categories.create',
                                    'admin.vclasses-categories.edit',
                                    'admin.vclasses-categories.show',
                                ])) {{ 'hover show' }} @endif">


                            @canany(['vclasses-categories-view', 'vclasses-categories-create', 'vclasses-categories-edit',
                                'vclasses-categories-delete'])
                                <div class="menu-sub menu-sub-accordion ">
                                    <div
                                        class="menu-item pro-hover @if (in_array(Route::currentRouteName(), [
                                                'admin.vclasses-categories.index',
                                                'admin.vclasses-categories.create',
                                                'admin.vclasses-categories.edit',
                                                'admin.vclasses-categories.show',
                                            ])) {{ 'is-active' }} @endif ">
                                        <a class="menu-link" href="{{ route('admin.vclasses-categories.index') }}">
                                            <span class="menu-bullet">
                                                <span class="bullet bullet-dot"></span>
                                            </span>
                                            <span class="menu-title">Categories</span>
                                        </a>
                                    </div>
                                </div>
                            @endcanany

                        @endcanany





                        @canany(['lodging-categories-view', 'lodging-categories-create', 'lodging-categories-edit',
                            'lodging-categories-delete', 'lodging-view', 'lodging-create', 'lodging-edit',
                            'lodging-delete'])
                            <div data-kt-menu-trigger="click"
                                class="menu-item menu-accordion @if (in_array(Route::currentRouteName(), [
                                        'admin.lodging.index',
                                        'admin.lodging.create',
                                        'admin.lodging.edit',
                                        'admin.lodging.show',
                                        'admin.lodging-categories.index',
                                        'admin.lodging-categories.create',
                                        'admin.lodging-categories.edit',
                                        'admin.lodging-categories.show',
                                        'admin.amenities.index',
                                        'admin.amenities.create',
                                        'admin.amenities.edit',
                                        'admin.amenities.show',
                                        'admin.states.index',
                                        'admin.states.create',
                                        'admin.states.edit',
                                        'admin.states.show',
                                        'admin.features.index',
                                        'admin.features.create',
                                        'admin.features.edit',
                                        'admin.features.show',
                                    ])) {{ 'hover show' }} @endif">

                                @canany(['lodging-categories-view', 'lodging-categories-create', 'lodging-categories-edit',
                                    'lodging-categories-delete'])
                                    <div class="menu-sub menu-sub-accordion ">
                                        <div
                                            class="menu-item pro-hover @if (in_array(Route::currentRouteName(), [
                                                    'admin.lodging-categories.index',
                                                    'admin.lodging-categories.create',
                                                    'admin.lodging-categories.edit',
                                                    'admin.lodging-categories.show',
                                                ])) {{ 'is-active' }} @endif ">
                                            <a class="menu-link" href="{{ route('admin.lodging-categories.index') }}">
                                                <span class="menu-bullet">
                                                    <span class="bullet bullet-dot"></span>
                                                </span>
                                                <span class="menu-title">Categories</span>
                                            </a>
                                        </div>
                                    </div>
                                @endcanany
                                @canany(['amenities-view', 'amenities-create', 'amenities-edit', 'amenities-delete'])
                                    <div class="menu-sub menu-sub-accordion ">
                                        <div
                                            class="menu-item pro-hover @if (in_array(Route::currentRouteName(), [
                                                    'admin.amenities.index',
                                                    'admin.amenities.create',
                                                    'admin.amenities.edit',
                                                    'admin.amenities.show',
                                                ])) {{ 'is-active' }} @endif ">
                                            <a class="menu-link" href="{{ route('admin.amenities.index') }}">
                                                <span class="menu-bullet">
                                                    <span class="bullet bullet-dot"></span>
                                                </span>
                                                <span class="menu-title">Amenities</span>
                                            </a>
                                        </div>
                                    </div>
                                @endcanany
                                @canany(['states-view', 'states-create', 'states-edit', 'states-delete'])
                                    <div class="menu-sub menu-sub-accordion ">
                                        <div
                                            class="menu-item pro-hover @if (in_array(Route::currentRouteName(), [
                                                    'admin.states.index',
                                                    'admin.states.create',
                                                    'admin.states.edit',
                                                    'admin.states.show',
                                                ])) {{ 'is-active' }} @endif ">
                                            <a class="menu-link" href="{{ route('admin.states.index') }}">
                                                <span class="menu-bullet">
                                                    <span class="bullet bullet-dot"></span>
                                                </span>
                                                <span class="menu-title">Locations</span>
                                            </a>
                                        </div>
                                    </div>
                                @endcanany


                            @endcanany




                            {{-- @canany(['user-view', 'user-create', 'user-edit', 'user-status-change', 'user-delete'])
                                <div
                                    class="menu-item pro-hover @if (in_array(Route::currentRouteName(), ['admin.users.index', 'admin.users.create', 'admin.users.edit'])) {{ 'is-active' }} @endif">
                                    <a class="menu-link" href="{{ route('admin.users.index') }}">
                                        <span class="menu-icon">
                                            <i class="ki-duotone ki-user fs-2">
                                                <span class="path1"></span>
                                                <span class="path2"></span>
                                                <span class="path3"></span>
                                                <span class="path4"></span>
                                                <span class="path5"></span>
                                                <span class="path6"></span>
                                            </i>
                                        </span>
                                        <span class="menu-title">Admin Management</span>
                                    </a>
                                </div>
                            @endcanany --}}

                            @canany(['staff-view', 'staff-create', 'staff-edit', 'staff-status-change', 'staff-delete'])
                                <div
                                    class="menu-item pro-hover @if (in_array(Route::currentRouteName(), ['admin.staff.index', 'admin.staff.create', 'admin.staff.edit'])) {{ 'is-active' }} @endif">
                                    <a class="menu-link" href="{{ route('admin.staff.index') }}">
                                        <span class="menu-icon">
                                            <i class="ki-duotone ki-user fs-2">
                                                <span class="path1"></span>
                                                <span class="path2"></span>
                                                <span class="path3"></span>
                                                <span class="path4"></span>
                                                <span class="path5"></span>
                                                <span class="path6"></span>
                                            </i>
                                        </span>
                                        <span class="menu-title">Staff Management</span>
                                    </a>
                                </div>
                            @endcanany
                            {{-- @canany(['role-view', 'role-create', 'role-edit', 'role-delete'])
                    <div class="menu-item pro-hover @if (in_array(Route::currentRouteName(), ['admin.roles.index', 'admin.roles.create', 'admin.roles.edit'])) {{ 'is-active' }} @endif">
                        <a class="menu-link" href="{{ route('admin.roles.index') }}">
                            <span class="menu-icon">
                                <i class="fa-solid fa-users"></i>
                            </span>
                            <span class="menu-title">Role Management</span>
                        </a>
                    </div>
                @endcanany  --}}





                            <!-- eCommerce Management -->
                            @canany(['products-view', 'products-create', 'products-edit', 'products-delete',
                                'categories-view', 'categories-create', 'categories-edit', 'categories-delete',
                                'store-order-view'])
                                <div data-kt-menu-trigger="click"
                                    class="d-none menu-item here menu-accordion @if (in_array(Route::currentRouteName(), [
                                            'admin.getOrderPayment',
                                            'admin.categories.index',
                                            'admin.categories.create',
                                            'admin.categories.edit',
                                            'admin.products.index',
                                            'admin.products.edit',
                                            'admin.products.create',
                                        ])) {{ 'hover show' }} @endif">
                                    <span class="menu-link">
                                        <span class="menu-icon">
                                            <i class="fa fa-shopping-cart"></i>
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                            <span class="path3"></span>
                                            <span class="path4"></span>
                                            <span class="path5"></span>
                                            <span class="path6"></span>
                                            </i>
                                        </span>
                                        <span class="menu-title">eCommerce Management</span>
                                        <span class="menu-arrow"></span>
                                    </span>
                                    <div class="menu-sub menu-sub-accordion ">
                                        @canany(['products-view', 'products-create', 'products-edit', 'products-delete'])
                                            <div
                                                class="menu-item pro-hover @if (in_array(Route::currentRouteName(), ['admin.products.index', 'admin.products.create', 'admin.products.edit'])) {{ 'is-active' }} @endif">
                                                <a class="menu-link" href="{{ route('admin.products.index') }}">
                                                    <span class="menu-bullet"><span class="bullet bullet-dot"></span></span>
                                                    <span class="menu-title">Products</span>
                                                </a>
                                            </div>
                                        @endcanany
                                        @canany(['categories-view', 'categories-create', 'categories-edit',
                                            'categories-delete'])
                                            <div
                                                class="menu-item pro-hover @if (in_array(Route::currentRouteName(), ['admin.categories.index', 'admin.categories.create', 'admin.categories.edit'])) {{ 'is-active' }} @endif">
                                                <a class="menu-link" href="{{ route('admin.categories.index') }}">
                                                    <span class="menu-bullet"><span class="bullet bullet-dot"></span></span>
                                                    <span class="menu-title">Categories</span>
                                                </a>
                                            </div>
                                        @endcanany
                                        {{-- <div class="menu-item">
                            <a class="menu-link" href="{{ route('admin.brands.index') }}">
                                <span class="menu-bullet"><span class="bullet bullet-dot"></span></span>
                                <span class="menu-title">Brands</span>
                            </a>
                        </div> --}}
                                        @canany(['store-order-view'])
                                            <div
                                                class="menu-item @if (in_array(Route::currentRouteName(), ['admin.getOrderPayment'])) {{ 'is-active' }} @endif">
                                                <a class="menu-link" href="{{ route('admin.getOrderPayment') }}">
                                                    <span class="menu-bullet"><span class="bullet bullet-dot"></span></span>
                                                    <span class="menu-title">Orders</span>
                                                </a>
                                            </div>
                                        @endcan

                                    </div>

                                </div>
                            @endcanany
                            <!-- End eCommerce Management -->
                        </div>
                    </div>
                </div>
            </div>
