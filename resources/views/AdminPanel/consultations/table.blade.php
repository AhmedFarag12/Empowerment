<!--begin::Table-->
<table id="kt_datatable_dom_positioning" class="table table-striped table-row-bordered gy-5 gs-7 border rounded">
    <!--begin::Thead-->
    <thead>
        <tr class="fw-6 fw-semibold text-gray-600">
            <th class="min-w-250px">{{ __('lang.title') }}</th>
            <th class="min-w-150px">{{ __('lang.category') }}</th>
            <th class="min-w-150px">{{ __('lang.description') }}</th>
            {{-- <th class="min-w-150px">{{ __('lang.price') }}</th> --}}
            <th class="min-w-150px">{{ __('lang.photo') }}</th>
            <th class="min-w-150px">{{ __('lang.actions') }}</th>
        </tr>
    </thead>
    <!--end::Thead-->
    <!--begin::Tbody-->
    <tbody>
        @foreach ( $consultations as $consultation )
            <tr>
                <td>
                <span class="badge badge-light-success fs-7 fw-bold">{{ $consultation->title }}</span>
                </td>
                <td>
                    <span class="badge badge-light-primary fs-7 fw-bold">
                        {{ $consultation->categoryConsultation->title }}
                    </span>
                </td>

                <td>
                    <span class="badge badge-light-primary fs-7 fw-bold">{{ $consultation->description }}</span>
                </td>

                {{-- <td>
                    <span class="badge badge-light-primary fs-7 fw-bold">{{ $consultation->price }}</span>
                </td> --}}

                <td>
                    <span class="fs-7 fw-bold d-inline"><img src="{{ $consultation->image }}"
                    style="width: 50px; height: 50px; border-radius: 50% display: inline"> </span>
                </td>

                <td>
                    <a href="{{ route('consultations.edit', $consultation->id) }}" class="btn btn-sm btn-light me-2">
                        <i class="bi bi-pencil-square"></i>
                    </a>
                    <form method="POST" action="{{ route('consultations.destroy', $consultation->id) }}"
                        style="display: inline">
                        @csrf
                        @method('delete')
                        <button type="submit" class="btn btn-sm btn-danger me-2">
                            <i class="bi bi-file-x-fill"></i>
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
