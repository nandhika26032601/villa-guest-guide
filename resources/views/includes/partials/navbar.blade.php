 @can('MenuDashboard')
     <x-layout.navbar :mode="'single'" :name="__('global.dashboard')" :here="$page == 'dashboard' ? 'active' : ''" :route="route('dashboard', ['locale' => app()->getLocale()])" />
 @endcan
 @if (session('mode') == 'user')
     @can('MenuLabel')
         <x-layout.navbar :mode="'single'" :name="__('global.label')" :here="$page == 'label' ? 'active' : ''" :route="route('label.index', ['locale' => app()->getLocale()])" />
     @endcan
 @endif
 @if (session('mode') == 'admin')
     @can(['MenuDataMaster'])
         <x-layout.navbar :mode="'dropdown'" :name="__('global.master')" :ukuran="'w-lg-200px'" :here="str_contains($page, 'admin_master_') ? 'active' : ''">
             <x-slot:sub>
                 <div class="d-flex w-100 overflow-auto">
                     @canany(['MenuMasterPemasok', 'MenuMasterPelanggan', 'MenuMasterCategory'])
                         <x-layout.navbar :mode="'multi-head-tab'" :name="'Global'">
                             <x-slot:tab>

                                 @can('MenuMasterPemasok')
                                     <x-layout.navbar :mode="'single'" :name="__('global.supplier')" :here="$page == 'admin_master_supplier' ? 'active' : ''" :route="route('supplier.index', ['locale' => app()->getLocale()])" />
                                 @endcan
                                 @can('MenuMasterPelanggan')
                                     <x-layout.navbar :mode="'single'" :name="__('global.customer')" :here="$page == 'admin_master_customer' ? 'active' : ''" :route="route('customer.index', ['locale' => app()->getLocale()])" />
                                 @endcan
                                 @can('MenuMasterBarang')
                                     <x-layout.navbar :mode="'single'" :name="__('global.item')" :here="$page == 'admin_master_item' ? 'active' : ''" :route="route('item.index', ['locale' => app()->getLocale()])" />
                                 @endcan
                                 @can('MenuMasterBom')
                                     <x-layout.navbar :mode="'single'" :name="__('global.bom')" :here="$page == 'admin_master_bom' ? 'active' : ''" :route="route('bom.index', ['locale' => app()->getLocale()])" />
                                 @endcan

                             </x-slot:tab>
                         </x-layout.navbar>
                     @endcanany
                     @canany(['MenuMasterDifficultyLevel', 'MenuMasterDurationUnit', 'MenuMasterProjectRequestStatus',
                         'MenuMasterRequirementStatus', 'MenuMasterRequirementStatus'])
                         <x-layout.navbar :mode="'multi-head-tab'" :name="'Status'">
                             <x-slot:tab>

                                 @can('MenuMasterDifficultyLevel')
                                     <x-layout.navbar :mode="'single'" :name="__('global.difficulty-level')" :here="$page == 'admin_master_difficulty_level' ? 'active' : ''" :route="route('master.difficulty-level.index', [
                                         'locale' => app()->getLocale(),
                                     ])" />
                                 @endcan
                                 @can('MenuMasterDurationUnit')
                                     <x-layout.navbar :mode="'single'" :name="__('global.duration-unit')" :here="$page == 'admin_master_duration_unit' ? 'active' : ''" :route="route('master.duration-unit.index', ['locale' => app()->getLocale()])" />
                                 @endcan
                                 {{-- @can('MenuMasterProjectRequestStatus')
                                     <x-layout.navbar :mode="'single'" :name="__('global.project-request-status')" :here="$page == 'admin_master_project_request_status' ? 'active' : ''" :route="route('master.project-request-status.index', [
                                         'locale' => app()->getLocale(),
                                     ])" />
                                 @endcan
                                 @can('MenuMasterRequirementStatus')
                                     <x-layout.navbar :mode="'single'" :name="__('global.requirement-status')" :here="$page == 'admin_master_requirement_status' ? 'active' : ''" :route="route('master.requirement-status.index', [
                                         'locale' => app()->getLocale(),
                                     ])" />
                                 @endcan --}}

                             </x-slot:tab>
                         </x-layout.navbar>
                     @endcanany
                 </div>
             </x-slot:sub>
         </x-layout.navbar>
     @endcan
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
