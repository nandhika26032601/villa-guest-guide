@if ($mode == 'single')
    <!--begin:Menu item-->
    <div data-kt-menu-trigger="{default: 'click', lg: 'hover'}" data-kt-menu-placement="bottom-start"
        class="menu-item menu-lg-down-accordion me-0 me-lg-2 my-0 p-0">
        <!--begin:Menu link-->
        <a href="{{ $route }}" class="menu-link {{ $here }}">
            <span class="menu-title">{{ $name }}</span>
        </a>
        <!--end:Menu link-->
    </div>
    <!--end:Menu item-->
@elseif ($mode == 'dropdown')
    <!--begin:Menu item-->
    <div data-kt-menu-trigger="{default: 'click', lg: 'hover'}" data-kt-menu-placement="bottom-start"
        class="menu-item menu-lg-down-accordion menu-sub-lg-down-indention me-0 me-lg-2">
        <!--begin:Menu link-->
        <span class="menu-link py-3 {{ $here }}">
            <span class="menu-title">{{ $name }}</span>
            <span class="menu-arrow d-lg-none"></span>
        </span>
        <!--end:Menu link-->
        <!--begin:Menu sub-->
        <div
            class="menu-sub menu-sub-lg-down-accordion menu-sub-lg-dropdown px-lg-2 py-lg-4 {{ $ukuran == '' ? 'w-lg-200px' : $ukuran }}">
            @if (isset($sub))
                {{ $sub }}
            @endif
        </div>
        <!--end:Menu sub-->
    </div>
    <!--end:Menu item-->
@elseif ($mode == 'multi')
    <!--begin:Menu item-->
    <div data-kt-menu-trigger="{default: 'click', lg: 'hover'}" data-kt-menu-placement="bottom-start"
        data-kt-menu-offset="0" class="menu-item menu-lg-down-accordion me-0 me-lg-2">
        <!--begin:Menu link-->
        <span class="menu-link py-3 {{ $here }}">
            <span class="menu-title">{{ $name }}</span>
            <span class="menu-arrow d-lg-none"></span>
        </span>
        <!--end:Menu link-->
        <!--begin:Menu sub-->
        <div class="menu-sub menu-sub-lg-down-accordion menu-sub-lg-dropdown p-0">
            <!--begin:Pages menu-->
            <div class="menu-active-bg px-4 px-lg-0">
                <!--begin:Tabs nav-->
                <div class="d-flex w-100 overflow-auto">
                    <ul class="nav nav-stretch nav-line-tabs fw-bold fs-6 p-0 p-lg-10 flex-nowrap flex-grow-1">
                        @if (isset($nav))
                            {{ $nav }}
                        @endif
                    </ul>
                </div>
                <!--end:Tabs nav-->
                <!--begin:Tab content-->
                <div class="tab-content py-4 py-lg-8 px-lg-7">
                    @if (isset($navtab))
                        {{ $navtab }}
                    @endif
                </div>
                <!--end:Tab content-->
            </div>
            <!--end:Pages menu-->
        </div>
        <!--end:Menu sub-->
    </div>
    <!--end:Menu item-->
@elseif ($mode == 'multi-nav')
    <!--begin:Nav item-->
    <li class="nav-item mx-lg-1">
        <a class="nav-link py-3 py-lg-6 {{ $here }} text-active-primary" href="#" data-bs-toggle="tab"
            data-bs-target="#{{ $route }}">{{ $name }}</a>
    </li>
    <!--end:Nav item-->
@elseif ($mode == 'multi-nav-tab')
    <!--begin:Tab pane-->
    <div class="tab-pane w-lg-600px {{ $here }}" id="{{ $route }}">
        <!--begin:Row-->
        <div class="row">
            <!--begin:Col-->
            <div class="col-lg-12">
                <!--begin:Row-->
                <div class="row">
                    @if (isset($headtab))
                        {{ $headtab }}
                    @endif
                </div>
                <!--end:Row-->
            </div>
            <!--end:Col-->
        </div>
        <!--end:Row-->
    </div>
    <!--end:Tab pane-->
@elseif ($mode == 'multi-head-tab')
    <!--begin:Col-->
    <div class="col-lg-3 mb-6 mb-lg-0">
        <!--begin:Menu heading-->
        <h4 class="fs-6 fs-lg-4 fw-bold mb-0 ms-4">
            {{ $name }}
        </h4>
        <!--end:Menu heading-->
        @if (isset($tab))
            {{ $tab }}
        @endif
    </div>
    <!--end:Col-->
@elseif ($mode == 'multi-tab')
    <!--begin:Menu item-->
    <div class="menu-item p-0 m-0">
        <!--begin:Menu link-->
        <a href="{{ $route }}" class="menu-link py-1 {{ $here }}">
            <span class="menu-title">{{ $name }}</span>
        </a>
        <!--end:Menu link-->
    </div>
    <!--end:Menu item-->
@elseif ($mode == 'sub')
    <!--begin:Menu item-->
    <div data-kt-menu-trigger="{default: 'click', lg: 'hover'}" data-kt-menu-placement="right-start"
        class="menu-item menu-lg-down-accordion">
        <!--begin:Menu link-->
        <span class="menu-link py-3 {{ $here }}">
            <span class="menu-title">{{ $name }}</span>
            <span class="menu-arrow"></span>
        </span>
        <!--end:Menu link-->
        <!--begin:Menu sub-->
        <div class="menu-sub menu-sub-lg-down-accordion menu-sub-lg-dropdown menu-active-bg px-lg-2 py-lg-4 w-lg-225px">
            @if (isset($sub))
                {{ $sub }}
            @endif
        </div>
        <!--end:Menu sub-->
    </div>
    <!--end:Menu item-->

@endif
