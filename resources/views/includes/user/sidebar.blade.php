<!--begin::Sidebar-->
<div id="kt_app_sidebar" class="app-sidebar align-self-start my-0" data-kt-drawer="true" data-kt-drawer-name="app-sidebar"
    data-kt-drawer-activate="{default: true, lg: false}" data-kt-drawer-overlay="true"
    data-kt-drawer-width="{default:'200px', '300px': '250px'}" data-kt-drawer-direction="end"
    data-kt-drawer-toggle="#kt_app_sidebar_mobile_toggle" data-kt-sticky="true" data-kt-sticky-name="sidebar-sticky">
    <!--begin::sidebar-->
    <div id="kt_app_sidebar_menu" class="app-sidebar-menu card w-100">
        <!--begin::sidebar wrapper-->
        <div class="hover-scroll-overlay-y mx-3 my-4" id="kt_app_sidebar_menu_wrapper" data-kt-scroll="true"
            data-kt-scroll-activate="{default: false, lg: true}" data-kt-scroll-max-height="auto"
            data-kt-scroll-dependencies="#kt_app_header, #kt_app_toolbar"
            data-kt-scroll-wrappers="#kt_app_sidebar, #kt_app_sidebar_menu, #kt_app_content"
            data-kt-scroll-offset="5px">
            <!--begin::Menu-->
            <div class="menu menu-column menu-rounded menu-sub-indention menu-active-bg menu-title-gray-800 menu-state-primary menu-arrow-gray-500 fw-semibold"
                id="#kt_sidebar_menu" data-kt-menu="true">
                @if ($page == 'user_report_expense')
                    <x-layout.sidebar :mode="'single'" :name="__('global.car')" :here="'user_report_expense'" :id="'expense_car'"
                        :onclick="'setSidebar(\'expense_car\')'" />
                    <x-layout.sidebar :mode="'single'" :name="__('global.driver')" :here="'user_report_expense'" :id="'expense_driver'"
                        :onclick="'setSidebar(\'expense_driver\')'" />
                @endif

                @if ($page == 'user_tax_service')
                    <x-layout.sidebar :mode="'single'" :name="__('global.car')" :here="'user_report_expense'" :id="'expense_car'"
                        :onclick="'setSidebar(\'expense_car\')'" />
                @endif

                {{-- finance saldo --}}
                @if ($page == 'user_saldo')
                    <x-layout.sidebar :mode="'single'" :name="__('global.balance')" :here="'user_saldo'" :id="'expense_saldo'"
                        :onclick="'setSidebar(\'expense_saldo\')'" />
                @endif
            </div>
            <!--end::Menu-->
        </div>
        <!--end::sidebar wrapper-->
    </div>
    <!--end::sidebar-->
</div>
<!--end::Sidebar-->
