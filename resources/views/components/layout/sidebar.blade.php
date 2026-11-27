@if ($mode == 'single')
    <!--begin:Menu item-->
    <div class="menu-item">
        <!--begin:Menu link-->
        <a class="menu-link {{ $here }}" @if ($route != '') href="{{ $route }}" @endif
            id="{{ $id }}" onclick="{{ $onclick }}">
            @if ($icon != '')
                <span class="menu-icon"><i class="{{ $icon }} fs-2"></i></span>
            @else
                <span class="menu-bullet">
                    <span class="bullet bullet-dot"></span>
                </span>
            @endif
            <span class="menu-title">{{ $name }}</span>
        </a>
        <!--end:Menu link-->
    </div>
    <!--end:Menu item-->
@elseif ($mode == 'dropdown')
    <!--begin:Menu item-->
    <div data-kt-menu-trigger="click" class="menu-item menu-accordion {{ $here }}">
        <!--begin:Menu link-->
        <span class="menu-link">
            <span class="menu-icon">
                <i class="{{ $icon }} fs-2"></i>
            </span>
            <span class="menu-title">{{ $name }}</span>
            <span class="menu-arrow"></span>
        </span>
        <!--end:Menu link-->
        <!--begin:Menu sub-->
        <div class="menu-sub menu-sub-accordion">
            @if (isset($sub))
                {{ $sub }}
            @endif
        </div>
        <!--end:Menu sub-->
    </div>
    <!--end:Menu item-->
@endif
