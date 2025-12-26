<!--begin::Table-->
<table id="kt_datatable_dom_positioning" class="table table-striped table-row-bordered gy-5 gs-7 border rounded">
    <!--begin::Thead-->
    <thead>
        <tr class="fw-6 fw-semibold text-gray-600">
            <th class="min-w-250px">{{ __('lang.title') }}</th>
            <th class="min-w-250px">{{ __('lang.price') }}</th>
            <th class="min-w-250px">{{ __('lang.courses') }}</th>
            {{-- <th class="min-w-250px">{{ __('lang.photo') }}</th> --}}
            <th class="min-w-150px">{{ __('lang.status') }}</th>
            <th class="min-w-150px">{{ __('lang.actions') }}</th>
        </tr>
    </thead>
    <!--end::Thead-->
    <!--begin::Tbody-->
    <tbody>
        @foreach ( $packages as $package )
            <tr>
                <td>
                    <span class="badge badge-light-success fs-7 fw-bold">{{ $package->title }}</span>
                </td>
                <td>
                    <span class="badge badge-light-primary fs-7 fw-bold">{{ $package->after_price }}</span>
                </td>
                <td>
                    <ul >
                        @foreach ($package->courses as $course)
                            <li class="badge badge-light-primary fs-7 fw-bold">{{ $course->title }}</li>
                        @endforeach
                    </ul>
                </td>
                <td>
                    <span
                        class="badge badge-{{ $package->status ? 'light-success' : 'light-danger' }} fs-7 fw-bold">{{ $package->status_string }}</span>
                </td>
                {{-- <td>
                    <span class="fs-7 fw-bold d-inline"><img src="{{ $package->image }}"
                    style="width: 50px; height: 50px; border-radius: 50% display: inline"> </span>
                </td> --}}
                <td>
                    <a href="{{ route('packages.edit', $package->id) }}" class="btn btn-sm btn-light me-2">
                        <i class="bi bi-pencil-square"></i>
                    </a>

                    @if (auth()->user()->can('delete packages'))
                        <form action="{{ route('packages.destroy', $package->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="btn btn-sm {{ $package->status ? 'btn-danger' : 'btn-success' }} me-2">
                                <i class="bi bi-{{ $package->status ? 'file-x-fill' : 'check ' }}"></i>
                            </button>
                        </form>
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

