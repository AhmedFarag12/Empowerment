<!--begin::Filter-->
<div class="card mb-5 mb-xl-8">
    <div class="card-body">
        <div class="row g-5 g-xl-8">
            <div class="col-md-4">
                <label class="form-label fw-semibold">{{ __('lang.date') }}:</label>
                <input type="date" class="form-control" id="date">
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">{{ __('lang.expire_date') }}:</label>
                <input type="date" class="form-control" id="expire_date">
            </div>
            <div class="col-md-4 d-flex align-items-end">
                <button type="button" id="filter_btn" class="btn btn-primary">
                    <i class="bi bi-funnel-fill me-2 mx-1"></i>{{ __('lang.filter') }}
                </button>
                <button type="button" id="reset_btn" class="btn btn-secondary ms-2">
                    <i class="bi bi-arrow-counterclockwise me-2 mx-1"></i>{{ __('lang.reset') }}
                </button>
            </div>
        </div>
    </div>
</div>
<!--end::Filter-->

<!--begin::Table-->
<table id="kt_datatable_dom_positioning" class="table table-striped table-row-bordered gy-5 gs-7 border rounded">
    <!--begin::Thead-->
    <thead>
        <tr class="fw-6 fw-semibold text-gray-600">
            <th class="min-w-250px">{{ __('lang.title') }}</th>
            <th class="min-w-250px">{{ __('lang.category') }}</th>
            <th class="min-w-250px">{{ __('lang.after_price') }}</th>
            <th class="min-w-250px">{{ __('lang.date') }}</th>
            <th class="min-w-250px">{{ __('lang.expire_date') }}</th>
            <th class="min-w-150px">{{ __('lang.actions') }}</th>
        </tr>
    </thead>
    <!--end::Thead-->
    <!--begin::Tbody-->
    <tbody>
        @foreach ($courses as $course)
            <tr>
                <td>
                    <span class="badge badge-light-success fs-7 fw-bold">{{ $course->title }}</span>
                </td>
                <td>
                    <span class="badge badge-light-primary fs-7 fw-bold">{{ $course->category->title }}</span>
                </td>
                <td>
                    <span class="badge badge-light-primary fs-7 fw-bold">{{ $course->after_price }}</span>
                </td>
                <td>
                    <span class="badge badge-light-info fs-7 fw-bold">{{ $course->date }}</span>
                </td>
                <td>
                    <span class="badge badge-light-warning fs-7 fw-bold">{{ $course->expire_date }}</span>
                </td>
                <td>
                    @if (auth()->user()->can('update courses'))
                        <a href="{{ route('courses.edit', $course->id) }}" class="btn btn-sm btn-light me-2">
                            <i class="bi bi-pencil-square"></i>
                        </a>
                    @endif
                    @if (auth()->user()->can('delete courses'))
                        <button class="btn btn-sm btn-light-danger delete-btn"
                            data-url="{{ route('courses.destroy', $course->id) }}">
                            <i class="bi bi-trash"></i>
                        </button>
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
    // Initialize DataTable with custom date range filter
    var table = $('#kt_datatable_dom_positioning').DataTable({
        searching: true,
        ordering: true,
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

    // Add custom date range filter
    $.fn.dataTable.ext.search.push(function(settings, data, dataIndex) {
        var startDate = $('#date').val();
        var endDate = $('#expire_date').val();
        var courseDate = new Date(data[3]);
        var courseExpireDate = new Date(data[4]);

        if (startDate === '' && endDate === '') {
            return true;
        }

        if (startDate !== '' && endDate !== '') {
            return courseDate >= new Date(startDate) && courseExpireDate <= new Date(endDate);
        }

        if (startDate !== '') {
            return courseDate >= new Date(startDate);
        }

        if (endDate !== '') {
            return courseExpireDate <= new Date(endDate);
        }

        return true;
    });

    // Filter button click handler
    $('#filter_btn').on('click', function() {
        table.draw();
    });

    // Reset button click handler
    $('#reset_btn').on('click', function() {
        $('#date').val('');
        $('#expire_date').val('');
        table.draw();
    });
});
</script>
