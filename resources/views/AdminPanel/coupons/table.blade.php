<!--begin::Table-->
<table id="kt_datatable_dom_positioning" class="table table-striped table-hover text-center border rounded">
    <!--begin::Thead-->
    <thead class="bg-light">
        <tr class="fw-semibold text-gray-700">
            <th class="min-w-250px">{{ __('lang.title') }}</th>
            <th class="min-w-250px">{{ __('lang.code') }}</th>
            <th class="min-w-250px">{{ __('lang.number_of_use') }}</th>
            <th class="min-w-250px">{{ __('lang.remaining') }}</th>
            <th class="min-w-250px">{{ __('lang.expire_date') }}</th>
            <th class="min-w-250px">{{ __('lang.status') }}</th>
            <th class="min-w-150px">{{ __('lang.actions') }}</th>
        </tr>
    </thead>
    <!--end::Thead-->

    <!--begin::Tbody-->
    <tbody>
        @foreach ($coupons as $coupon)
            <tr>
                <td>
                    <span class="badge badge-light-success fs-7 fw-bold">{{ $coupon->title }}</span>
                </td>
                <td>
                    <span class="badge badge-light-primary fs-7 fw-bold">{{ $coupon->code }}</span>
                </td>
                <td>
                    <span class="badge badge-light-primary fs-7 fw-bold">{{ $coupon->number_of_use }}</span>
                </td>
                <td>
                    <span class="badge badge-light-primary fs-7 fw-bold">{{ $coupon->remaining }}</span>
                </td>
                <td>
                    <span class="badge badge-light-primary fs-7 fw-bold">{{ $coupon->expire_date }}</span>
                </td>
                <td>
                    <span class="badge {{ $coupon->status ? 'bg-success' : 'bg-danger' }} fs-7 fw-bold">
                        {{ $coupon->status_text }}
                    </span>
                </td>
                <td>
                    <a href="{{ route('coupons.edit', $coupon->id) }}" class="btn btn-sm btn-light me-2">
                        <i class="bi bi-pencil-square"></i>
                    </a>
                    <form method="POST" action="{{ route('coupons.destroy', $coupon->id) }}" style="display: inline" onsubmit="return confirm('{{ __('lang.confirm_delete') }}');">
                        @csrf
                        @method('delete')
                        <button type="submit" class="btn btn-sm btn-danger">
                            <i class="bi bi-trash-fill"></i>
                        </button>
                    </form>
                </td>
            </tr>
        @endforeach
    </tbody>
    <!--end::Tbody-->
</table>
<!--end::Table-->

<script>
    $(document).ready(function() {
        $('#kt_datatable_dom_positioning').dataTable({
            "searching": true,
            "ordering": true,
            responsive: true,
            language: {
            search: "{{ __('lang.search') }}:",
            lengthMenu: "{{ __('lang.show') }} _MENU_ {{ __('lang.entries') }}",
            info: "{{ __('lang.showing') }} _START_ {{ __('lang.to') }} _END_ {{ __('lang.of') }} _TOTAL_ {{ __('lang.entries') }}",
            paginate: {
                first: "{{ __('lang.first') }}",
                last: "{{ __('lang.last') }}",
                next: "{{ __('lang.next') }}",
                previous: "{{ __('lang.previous') }}"
            }
        }
        });
    });
</script>
