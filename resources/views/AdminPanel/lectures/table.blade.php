<!--begin::Table-->
<table id="kt_datatable_dom_positioning" class="table table-striped table-row-bordered gy-5 gs-7 border rounded">
    <!--begin::Thead-->
    <thead>
        <tr class="fw-6 fw-semibold text-gray-600">
            <th class="min-w-250px">{{ __('lang.title') }}</th>
            <th class="min-w-250px">{{ __('lang.course') }}</th>
            <th class="min-w-250px">{{ __('lang.lesson') }}</th>
            <th class="min-w-150px">{{ __('lang.actions') }}</th>
        </tr>
    </thead>
    <!--end::Thead-->
    <!--begin::Tbody-->
    <tbody>
        @foreach ( $lectures as $lecture )
            <tr>
                <td>
                    <span class="badge badge-light-success fs-7 fw-bold">{{ $lecture->title }}</span>
                </td>
                <td>
                    <span class="badge badge-light-primary fs-7 fw-bold">{{ $lecture->course->title }}</span>
                </td>

                <td>
                    <span class="badge badge-light-primary fs-7 fw-bold">{{ $lecture->lesson->title }}</span>
                </td>
                <td>
                    @if (auth()->user()->can('update lectures'))
                        <a href="{{ route('lectures.edit', $lecture->id) }}" class="btn btn-sm btn-light me-2">
                            <i class="bi bi-pencil-square"></i>
                        </a>
                    @endif
                    @if (auth()->user()->can('delete lectures'))
                        <button class="btn btn-sm btn-light-danger delete-btn"
                            data-url="{{ route('lectures.destroy', $lecture->id) }}">
                            <i class="bi bi-trash"></i>
                        </button>
                    @endif

                    @if ($lecture->type === 'zoom' && !empty($lecture->admin_link))
                    <div class="mt-2">
                        <a href="{{ $lecture->admin_link }}" target="_blank" class="btn btn-sm btn-primary">
                            <i class="bi bi-camera-video mx-1"></i> {{ __('lang.Zoom Admin Link') }}
                        </a>
                    </div>
                @endif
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
