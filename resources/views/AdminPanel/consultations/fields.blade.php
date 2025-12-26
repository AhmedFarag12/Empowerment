@isset($consultation)
    @method('PUT')
    <input type="hidden" value="{{ $consultation->id }}" name="id">
@endisset
@csrf

<div class="card-body border-top p-9">
    <!-- Language Tabs -->
    <ul class="nav nav-light-success nav-pills" id="myTab" role="tablist">
        @foreach (LaravelLocalization::getSupportedLocales() as $name => $value)
            <li class="nav-item" data-bs-toggle="tab">
                <a class="nav-link {{ LaravelLocalization::getCurrentLocale() == $name ? 'active' : '' }}"
                    id="{{ $name }}-tab" data-bs-toggle="tab" href="#{{ $name }}" role="tab"
                    aria-controls="{{ $name }}"
                    aria-selected="{{ LaravelLocalization::getCurrentLocale() == $name ? 'true' : 'false' }}">{{ $value['native'] }}</a>
            </li>
        @endforeach
    </ul>

    <div class="tab-content mt-5" id="myTabContent">
        @foreach (LaravelLocalization::getSupportedLocales() as $name => $value)
            <div class="tab-pane fade {{ LaravelLocalization::getCurrentLocale() == $name ? 'show active' : '' }}"
                id="{{ $name }}" role="tabpanel" aria-labelledby="{{ $name }}-tab">
                <!-- Input Group for Title -->
                <div class="row mb-6">
                    <label class="col-lg-4 col-form-label required fw-semibold fs-6">{{ __('lang.title') }}</label>
                    <div class="col-lg-8">
                        <input type="text" name="{{ $name }}[title]"
                            class="form-control form-control-lg form-control-solid mb-3 mb-lg-0"
                            value="{{ isset($consultation) ? $consultation->getTranslation($name)->title : '' }}"
                            placeholder="{{ __('lang.title') }}">
                        @if ($errors->has("{$name}.title"))
                            <div class="fv-plugins-message-container invalid-feedback">
                                {{ $errors->first("{$name}.title") }}
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Input Group for Description -->
                <div class="row mb-6">
                    <label
                        class="col-lg-4 col-form-label required fw-semibold fs-6">{{ __('lang.description') }}</label>
                    <div class="col-lg-8">
                        <textarea name="{{ $name }}[description]"
                            class="summernote form-control form-control-lg form-control-solid mb-3 mb-lg-0"
                            placeholder="{{ __('lang.description') }}">
                            {{ isset($consultation) ? $consultation->getTranslation($name)->description : '' }}
                        </textarea>
                        @if ($errors->has("{$name}.description"))
                            <div class="fv-plugins-message-container invalid-feedback">
                                {{ $errors->first("{$name}.description") }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach

        <!-- Input Group for Category -->
        <div class="row mb-6">
            <label class="col-lg-4 col-form-label required fw-semibold fs-6">{{ __('lang.category') }}</label>
            <div class="col-lg-8">
                <select class="form-select" name="category_consultation_id" required>
                    @foreach ($categoryConsultation as $category)
                        <option value="{{ $category->id }}"
                            {{ isset($consultation) && $consultation->category_consultation_id == $category->id ? 'selected' : '' }}>
                            {{ $category->title }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <!-- Dates and Times Section -->
        <div class="dates-container">
            <div class="row mb-6">
                <label class="col-lg-4 col-form-label fw-semibold fs-6">{{ __('lang.consultation_dates') }}</label>
                <div class="col-lg-8">
                    <div class="date-time-entries">
                        @if (isset($consultation) && $consultation->dates->count() > 0)
                            @foreach ($consultation->dates as $index => $date)
                                <input type="hidden" name="date_ids[]" value="{{ $date->id }}">
                                <input type="date" name="dates[]"
                                    class="form-control form-control-lg form-control-solid"
                                    value="{{ $date->date->format('Y-m-d') }}" min="{{ date('Y-m-d') }}" required>
                                <div class="time-entries">
                                    @foreach ($date->timeSlots as $timeIndex => $timeSlot)
                                        <input type="hidden" name="time_ids[{{ $index }}][]"
                                            value="{{ $timeSlot->id }}">
                                        <input type="time" name="times[{{ $index }}][]"
                                            value="{{ $timeSlot->time->format('H:i') }}" required>
                                    @endforeach
                                </div>
                            @endforeach
                        @else
                            <div class="date-entry mb-4">
                                <div class="d-flex align-items-center gap-4 mb-3">
                                    <input type="date" name="dates[]"
                                        class="form-control form-control-lg form-control-solid"
                                        min="{{ date('Y-m-d') }}" required>
                                    <button type="button" class="btn btn-sm btn-light-primary add-time">
                                        <i class="ki-duotone ki-plus fs-2"></i> add Time
                                    </button>
                                </div>
                                <div class="time-entries ms-4">
                                    <div class="time-entry d-flex align-items-center gap-2 mb-2">
                                        <input type="time" name="times[0][]" class="form-control form-control-solid"
                                            required>
                                        <button type="button" class="btn btn-sm btn-light-danger remove-time">
                                            <i class="ki-duotone ki-cross fs-2"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                    <button type="button" class="btn btn-light-success add-date mt-3">
                        <i class="ki-duotone ki-plus fs-2"></i> add Another Date
                    </button>
                </div>
            </div>
        </div>

        <!--begin::Input group for price-->
        <div class="row mb-6">
            <label class="col-lg-4 col-form-label fw-semibold fs-6">{{ __('lang.before_price') }}</label>
            <div class="col-lg-8">
                <input type="number" step="0.01" name="before_price"
                    class="form-control form-control-lg form-control-solid" value="{{ $consultation->before_price ?? '' }}">
            </div>
        </div>

        <div class="row mb-6">
            <label class="col-lg-4 col-form-label fw-semibold fs-6">{{ __('lang.after_price') }}</label>
            <div class="col-lg-8">
                <input type="number" step="0.01" name="after_price"
                    class="form-control form-control-lg form-control-solid" value="{{ $consultation->after_price ?? '' }}">
            </div>
        </div>


    <!-- Image Upload Section -->
    <div class="fv-row mb-10 fv-plugins-icon-container">
        <label class="d-block fw-semibold fs-6 mb-5">
            <span class="required">{{ __('lang.photo') }}</span>
        </label>
        <div class="image-input image-input-empty image-input-outline image-input-placeholder"
            data-kt-image-input="true">
            <div class="image-input-wrapper w-125px h-125px"
                @isset($consultation->image) style='background-image:url({{ $consultation->image }})' @endisset>
            </div>
            <label class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow"
                data-kt-image-input-action="change" data-bs-toggle="tooltip" aria-label="Change avatar"
                data-bs-original-title="Change avatar" data-kt-initialized="1">
                <i class="ki-duotone ki-pencil fs-7">
                    <span class="path1"></span>
                    <span class="path2"></span>
                </i>
                <input type="file" name="image" accept=".png, .jpg, .jpeg">
                <input type="hidden" name="avatar_remove">
            </label>
            <span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow"
                data-kt-image-input-action="cancel" data-bs-toggle="tooltip" aria-label="Cancel avatar"
                data-bs-original-title="Cancel avatar" data-kt-initialized="1">
                <i class="ki-duotone ki-cross fs-2">
                    <span class="path1"></span>
                    <span class="path2"></span>
                </i>
            </span>
            <span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow"
                data-kt-image-input-action="remove" data-bs-toggle="tooltip" aria-label="Remove avatar"
                data-bs-original-title="Remove avatar" data-kt-initialized="1">
                <i class="ki-duotone ki-cross fs-2">
                    <span class="path1"></span>
                    <span class="path2"></span>
                </i>
            </span>
        </div>
        <div class="form-text">{{ __('lang.allowedsettingtypes') }}</div>
        @if ($errors->has('image'))
            <div class="fv-plugins-message-container invalid-feedback">
                {{ $errors->first('image') }}
            </div>
        @endif
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const datesContainer = document.querySelector('.dates-container');
        let dateCounter = document.querySelectorAll('.date-entry').length - 1;

        // Add new date entry
        datesContainer.querySelector('.add-date').addEventListener('click', function() {
            dateCounter++;
            const dateEntry = document.createElement('div');
            dateEntry.className = 'date-entry mb-4';
            dateEntry.innerHTML = `
            <div class="d-flex align-items-center gap-4 mb-3">
                <input type="date" name="dates[]" class="form-control form-control-lg form-control-solid"
                       min="${new Date().toISOString().split('T')[0]}" required>
                <button type="button" class="btn btn-sm btn-light-primary add-time">
                    <i class="ki-duotone ki-plus fs-2"></i> Add Time
                </button>
                <button type="button" class="btn btn-sm btn-light-danger remove-date">
                    <i class="ki-duotone ki-cross fs-2"></i>
                </button>
            </div>
            <div class="time-entries ms-4">
                <div class="time-entry d-flex align-items-center gap-2 mb-2">
                    <input type="time" name="times[${dateCounter}][]"
                           class="form-control form-control-solid" required>
                    <button type="button" class="btn btn-sm btn-light-danger remove-time">
                        <i class="ki-duotone ki-cross fs-2"></i>
                    </button>
                </div>
            </div>
        `;
            datesContainer.querySelector('.date-time-entries').appendChild(dateEntry);
            updateTimeInputNames();
        });

        // Add new time entry
        datesContainer.addEventListener('click', function(e) {
            if (e.target.closest('.add-time')) {
                const dateEntry = e.target.closest('.date-entry');
                const dateIndex = Array.from(datesContainer.querySelectorAll('.date-entry')).indexOf(
                    dateEntry);
                const timeEntry = document.createElement('div');
                timeEntry.className = 'time-entry d-flex align-items-center gap-2 mb-2';
                timeEntry.innerHTML = `
                <input type="time" name="times[${dateIndex}][]"
                       class="form-control form-control-solid" required>
                <button type="button" class="btn btn-sm btn-light-danger remove-time">
                    <i class="ki-duotone ki-cross fs-2"></i>
                </button>
            `;
                dateEntry.querySelector('.time-entries').appendChild(timeEntry);
            }
        });

        // Remove time entry
        datesContainer.addEventListener('click', function(e) {
            if (e.target.closest('.remove-time')) {
                const timeEntry = e.target.closest('.time-entry');
                const timeEntries = timeEntry.parentElement;
                if (timeEntries.children.length > 1) {
                    timeEntry.remove();
                }
            }
        });

        // Remove date entry
        datesContainer.addEventListener('click', function(e) {
            if (e.target.closest('.remove-date')) {
                e.target.closest('.date-entry').remove();
                updateTimeInputNames();
            }
        });

        // Function to update time input names after removing a date
        function updateTimeInputNames() {
            const dateEntries = datesContainer.querySelectorAll('.date-entry');
            dateEntries.forEach((dateEntry, dateIndex) => {
                const timeInputs = dateEntry.querySelectorAll('input[type="time"]');
                timeInputs.forEach(input => {
                    input.name = `times[${dateIndex}][]`;
                });
            });
        }
    });
</script>
