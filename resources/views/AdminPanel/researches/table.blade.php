<!--begin::Table-->
<table id="kt_datatable_dom_positioning" class="table table-striped table-row-bordered gy-5 gs-7 border rounded">
    <!--begin::Thead-->
    <thead>
        <tr class="fw-6 fw-semibold text-gray-600">
            <th class="min-w-250px">{{ __('lang.title') }}</th>
            <th class="min-w-150px">{{ __('lang.category') }}</th>
            <th class="min-w-150px">{{ __('lang.description') }}</th>
            <th class="min-w-150px">{{ __('lang.after_price') }}</th>
            <th class="min-w-150px">{{ __('lang.actions') }}</th>
        </tr>
    </thead>
    <!--end::Thead-->
    <!--begin::Tbody-->
    <tbody>
        @foreach ($researches as $research)
            <tr>
                <td>
                    <span class="badge badge-light-success fs-7 fw-bold">{{ $research->title }}</span>
                </td>
                <td>
                    <span class="badge badge-light-primary fs-7 fw-bold">
                        {{ $research->categoryResearch->title }}
                    </span>
                </td>

                <td>
                    <span class="badge badge-light-primary fs-7 fw-bold">{{ $research->description }}</span>
                </td>

                <td>
                    <span class="badge badge-light-primary fs-7 fw-bold">{{ $research->after_price ?? '-' }}</span>
                </td>

                <td>
                    <a href="{{ route('researches.edit', $research->id) }}" class="btn btn-sm btn-light me-2">
                        <i class="bi bi-pencil-square"></i>
                    </a>
                    <form method="POST" action="{{ route('researches.destroy', $research->id) }}"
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
