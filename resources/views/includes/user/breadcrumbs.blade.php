<!--begin::Toolbar-->
<div id="kt_app_toolbar" class="app-toolbar d-flex flex-stack pb-4 pb-lg-8">
    <!--begin::Toolbar wrapper-->
    <div class="d-flex flex-grow-1 flex-stack flex-wrap gap-2 mb-n10" id="kt_toolbar">
        <!--begin::Page title-->
        <div class="page-title d-flex flex-column justify-content-center flex-wrap me-3">
            <!--begin::Title-->
            <div id="divBreadcrumbTitle">
                <h1 class="page-heading d-flex text-gray-900 fw-bold fs-3 flex-column justify-content-center my-0">
                    {{ $title }}
                </h1>
            </div>
            <!--end::Title-->
            <!--begin::Breadcrumb-->
            <div id="divBreadcrumb">
                <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
                    <!--begin::Item-->
                    <li class="breadcrumb-item text-muted">
                        <a href="{{ route('home') }}" class="text-muted text-hover-primary">Home</a>
                    </li>
                    <!--end::Item-->
                    <!--begin::Item-->
                    <li class="breadcrumb-item">
                        <span class="bullet bg-gray-500 w-5px h-2px"></span>
                    </li>
                    <!--end::Item-->
                    @foreach ($lists as $k => $l)
                        @if ($l['name'] == $active)
                            <li class="breadcrumb-item text-gray-900">{{ $l['name'] }}</li>
                        @else
                            <li class="breadcrumb-item text-muted"><a href="{{ $l['url'] }}"
                                    class="text-muted text-hover-primary">{{ $l['name'] }}</a></li>
                        @endif
                        @if ($k != count($lists) - 1)
                            <!--begin::Item-->
                            <li class="breadcrumb-item">
                                <span class="bullet bg-gray-500 w-5px h-2px"></span>
                            </li>
                            <!--end::Item-->
                        @endif
                    @endforeach
                </ul>
            </div>
            <!--end::Breadcrumb-->
            @if (isset($action))
                <!--begin::Actions-->
                <div class="d-flex align-items-center pt-4 pb-7 pt-lg-1 pb-lg-2" id="btnAction">
                    @foreach ($action as $a)
                        <!--begin::Button-->
                        <button class="btnAction btn btn-sm {{ $a['btn'] }} p-2 me-2"
                            onclick="{!! $a['onclick'] !!}"><i class="{{ $a['icon'] }} fs-2"></i>
                            {{ $a['name'] }}</button>
                        <!--end::Button-->
                    @endforeach
                </div>
                <!--end::Actions-->
            @endif
            @if (isset($subaction))
                <!--begin::Actions-->
                <div class="d-flex align-items-center pt-4 pb-7 pt-lg-1 pb-lg-2" id="btnSubAction">
                    @foreach ($subaction as $a)
                        <!--begin::Button-->
                        <button class="btnSubAction btn btn-sm {{ $a['btn'] }} p-2 me-2"
                            onclick="{!! $a['onclick'] !!}"><i class="{{ $a['icon'] }} fs-2"></i>
                            {{ $a['name'] }}</button>
                        <!--end::Button-->
                    @endforeach
                </div>
                <!--end::Actions-->
            @endif
        </div>
        @if (isset($center))
            <div id="divCenterBreadcrumb"></div>
        @endif
        <!--end::Page title-->
        @if (isset($filter))
            <div class="fv-row form-group pb-8 pb-lg-0 row" id="filterMe">
                @foreach ($filter as $f)
                    @if ($f['tipe'] == 'select')
                        <x-filter.filter :tipe="'select'" :colom="'col-sm-auto'" :label="$f['label']" :id="$f['id']">
                            <x-slot:option>
                                @foreach ($f['option'] as $d)
                                    @if (is_array($d))
                                        <option value="{{ $d['id'] }}">{{ $d['name'] }}</option>
                                    @else
                                        <option value="{{ $d->id }}">{{ $d->name }}</option>
                                    @endif
                                @endforeach
                            </x-slot:option>
                        </x-filter.filter>
                    @elseif ($f['tipe'] == 'fildate')
                        <x-filter.filter-date />
                    @elseif ($f['tipe'] == 'filyear')
                        <x-filter.filter :colom="'col-sm-auto'" :label="__('global.year')" :id="'tahun'" :tipe="'select'"
                            :all-option="false">
                            <x-slot:option>
                                @for ($x = date('Y'); $x >= 2023; $x--)
                                    <option value="{{ $x }}">{{ $x }}</option>
                                @endfor
                            </x-slot:option>
                        </x-filter.filter>
                    @elseif ($f['tipe'] == 'filmonth')
                        <x-filter.filter :colom="'col-sm-auto'" :label="__('global.month')" :id="'bulan'" :tipe="'select'">
                            <x-slot:option>
                                @for ($mm = 1; $mm <= 12; $mm++)
                                    <option value="{{ $mm }}">
                                        {{ date('F', mktime(0, 0, 0, $mm, 1)) }}</option>;
                                @endfor
                            </x-slot:option>
                        </x-filter.filter>
                    @else
                        <x-filter.filter :tipe="$f['tipe']" :colom="'col-sm-auto ' . (isset($f['class']) ? $f['class'] : '')" :label="$f['label']" :id="$f['id']" />
                    @endif
                @endforeach
                <div class="col-sm-auto">
                    @if (isset($filter_search))
                        <x-layout.button :class="'btn-primary mt-3 mt-md-8'" :id="'cari'" :onclick="$filter_search" :icon="'ki-outline ki-magnifier fs-2'"
                            :name="strtoupper(__('global.search'))" />
                    @else
                        <x-layout.button :class="'btn-primary mt-3 mt-md-8'" :id="'cari'" :onclick="'table.ajax.reload()'" :icon="'ki-outline ki-magnifier fs-2'"
                            :name="strtoupper(__('global.search'))" />
                    @endif
                </div>
            </div>
        @endif
    </div>
    <!--end::Toolbar wrapper-->
    {{-- filter tanpa tombol search --}}
    @if (isset($filterCustom))
        <div class="fv-row form-group pb-8 pb-lg-0" id="filterCustom">

        </div>
    @endif
    {{-- end of filter tanpa tombol search --}}
</div>
<!--end::Toolbar-->
