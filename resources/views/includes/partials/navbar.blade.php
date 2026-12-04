 @can('MenuDashboard')
     <x-layout.navbar :mode="'single'" :name="__('global.dashboard')" :here="$page == 'dashboard' ? 'active' : ''" :route="route('dashboard', ['locale' => app()->getLocale()])" />
 @endcan
 @if (session('mode') == 'user')
     @can('MenuVillaManager')
         <x-layout.navbar :mode="'dropdown'" :name="__('global.villas')" :here="in_array($page, [
             'villa-manager',
             'villa-wifis',
             'villa-meal',
             'villa-beverage',
             'villa-emergency-number',
             'nearest-hospital',
         ])
             ? 'active'
             : ''">
             <x-slot:sub>
                 <x-layout.navbar :mode="'single'" :name="__('global.villa-manager')" :here="$page == 'villa-manager' ? 'active' : ''" :route="route('villa-manager.index', ['locale' => app()->getLocale()])" />
                 <x-layout.navbar :mode="'single'" :name="__('global.villa-wifis')" :here="$page == 'villa-wifis' ? 'active' : ''" :route="route('villa-wifis.index', ['locale' => app()->getLocale()])" />
                 <x-layout.navbar :mode="'sub'" :name="__('global.food-and-beverage')" :here="in_array($page, ['villa-meal', 'villa-beverage']) ? 'active' : ''">
                     <x-slot:sub>
                         <x-layout.navbar :mode="'single'" :name="__('global.villa-meal')" :here="$page == 'villa-meal' ? 'active' : ''" :route="route('meal.index', ['locale' => app()->getLocale()])" />
                         <x-layout.navbar :mode="'single'" :name="__('global.villa-beverage')" :here="$page == 'villa-beverage' ? 'active' : ''" :route="route('beverage.index', ['locale' => app()->getLocale()])" />
                     </x-slot:sub>
                 </x-layout.navbar>
                 <x-layout.navbar :mode="'single'" :name="__('global.emergency-number')" :here="$page == 'villa-emergency-number' ? 'active' : ''" :route="route('emergency-number.index', ['locale' => app()->getLocale()])" />
                 <x-layout.navbar :mode="'single'" :name="__('global.nearest-hospital')" :here="$page == 'nearest-hospital' ? 'active' : ''" :route="route('nearest-hospital.index', ['locale' => app()->getLocale()])" />
             </x-slot:sub>
         </x-layout.navbar>
     @endcan
 @endif
 @if (session('mode') == 'admin')
     @can(['MenuUserManagement'])
         <x-layout.navbar :mode="'dropdown'" :name="__('global.tools')" :here="in_array($page, ['admin_tools_user', 'admin_tools_role', 'admin_tools_permission']) ? 'active' : ''">
             <x-slot:sub>

                 <x-layout.navbar :mode="'single'" :name="__('global.data-user')" :here="$page == 'admin_tools_user' ? 'active' : ''" :route="route('admin.tools.user', ['locale' => app()->getLocale()])" />

                 <x-layout.navbar :mode="'single'" :name="__('global.role')" :here="$page == 'admin_tools_role' ? 'active' : ''" :route="route('admin.tools.role', ['locale' => app()->getLocale()])" />

                 <x-layout.navbar :mode="'single'" :name="__('global.permission')" :here="$page == 'admin_tools_permission' ? 'active' : ''" :route="route('admin.tools.permission', [
                     'locale' => app()->getLocale(),
                 ])" />
             </x-slot:sub>
         </x-layout.navbar>
     @endcan
 @endif
