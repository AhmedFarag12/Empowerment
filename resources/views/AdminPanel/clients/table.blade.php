<!--begin::Table-->
<table id="kt_datatable_dom_positioning" class="table table-striped table-row-bordered gy-5 gs-7 border rounded">
    <!--begin::Thead-->
    <thead>
        <tr class="fw-6 fw-semibold text-gray-600">
            <th class="min-w-250px">{{ __('lang.name') }}</th>
            <th class="min-w-100px">{{ __('lang.email') }}</th>
            <th class="min-w-100px">{{ __('lang.status') }}</th>
            <th class="min-w-150px">{{ __('lang.actions') }}</th>
            {{-- <th class="min-w-100px">{{ __('lang.role') }}</th> --}}
        </tr>
    </thead>
    <!--end::Thead-->
    <!--begin::Tbody-->
    <tbody>
        @foreach ($clients as $client)
            <tr>
                <td>
                    <span class="badge badge-light-success fs-7 fw-bold cursor-pointer symbol symbol-35px">
                        <img onerror="this.onerror=null;this.src='{{ asset('assets/media/svg/files/blank-image.svg') }}'"
                            src="{{ $client->image }}" class="rounded-3">
                    </span>
                    <span class="badge badge-light-success fs-7 fw-bold">{{ $client->name }}</span>
                </td>
                <td>
                    {{ $client->email }}
                </td>

                <td>
                    <span
                        class="badge badge-{{ $client->status ? 'light-success' : 'light-danger' }} fs-7 fw-bold">{{ $client->status_string }}</span>
                </td>

                <td>
                    <a href="{{ route('clients.edit', $client->id) }}" class="btn btn-sm btn-light me-2">
                        <i class="bi bi-pencil-square"></i>
                    </a>

                    @if (auth()->user()->can('delete clients'))
                        <form action="{{ route('clients.destroy', $client->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="btn btn-sm {{ $client->status ? 'btn-danger' : 'btn-success' }} me-2">
                                <i class="bi bi-{{ $client->status ? 'file-x-fill' : 'check ' }}"></i>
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
