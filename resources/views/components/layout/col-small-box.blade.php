<!--begin::Col-->
<div class="col-sm-6 col-xl-2 mb-xl-10">
    <!--begin::Card widget 2-->
    <div class="card h-lg-100">
        <!--begin::Body-->
        <div class="card-body d-flex justify-content-between align-items-start flex-column">
            <!--begin::Icon-->
            <div class="m-0">
                <i class="{{ $icon }}"></i>
            </div>
            <!--end::Icon-->
            <!--begin::Section-->
            <div class="d-flex flex-column my-7">
                <!--begin::Number-->
                <span class="fw-semibold fs-3x text-gray-800 lh-1 ls-n2" id="{{ $id }}"></span>
                <!--end::Number-->
                <!--begin::Follower-->
                <div class="m-0">
                    <span class="fw-semibold fs-3 text-gray-500">{{ $name }}</span>
                </div>
                <!--end::Follower-->
            </div>
            <!--end::Section-->
            <!--begin::Badge-->
            <a class="btn btn-sm btn-info me-2" href="{{ $link }}">
                <i class="ki-outline ki-arrow-right"></i>
                {{ __('global.click-detail') }}
            </a>
            <!--end::Badge-->
        </div>
        <!--end::Body-->
    </div>
    <!--end::Card widget 2-->
</div>
<!--end::Col-->
