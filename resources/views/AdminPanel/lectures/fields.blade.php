@isset($lecture)
    @method('PUT')
    <input type="hidden" value="{{ $lecture->id }}" name="id">
@endisset
@csrf
<div class="card-body border-top p-9">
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

            <!-- حقل العنوان مع الترجمة -->
            <div class="row mb-6">
                <label class="col-lg-4 col-form-label required fw-semibold fs-6">{{ __('lang.title') }}</label>
                <div class="col-lg-8">
                    <div class="row">
                        <div class="col-lg-12 fv-row fv-plugins-icon-container">
                            <input type="text" name="{{ $name }}[title]"
                                class="form-control form-control-lg form-control-solid mb-3 mb-lg-0"
                                value="{{ isset($lecture) ? $lecture->getTranslation($name)->title : '' }}"
                                placeholder="{{ __('lang.title') }}">
                            <div
                                class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
        @endforeach
    </div>

    <!-- الحقول الثابتة -->
    <div class="row mb-6">
        <label class="col-lg-4 col-form-label required fw-semibold fs-6">{{ __('lang.course') }}</label>
        <div class="col-lg-8">
            <div class="row">
                <div class="col-lg-12 fv-row fv-plugins-icon-container">
                    <select name="course_id" id="course_id"
                        class="form-control form-control-lg form-control-solid mb-3 mb-lg-0">
                        @foreach ($courses as $course)
                            <option value="{{ $course->id }}"
                                {{ isset($lecture) && $lecture->course_id == $course->id ? 'selected' : '' }}>
                                {{ $course->title }}
                            </option>
                        @endforeach
                    </select>
                    @if ($errors->has('course_id'))
                        <div class="fv-plugins-message-container invalid-feedback">
                            {{ $errors->first('course_id') }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="row mb-6">
        <label class="col-lg-4 col-form-label required fw-semibold fs-6">{{ __('lang.lesson') }}</label>
        <div class="col-lg-8">
            <div class="row">
                <div class="col-lg-12 fv-row fv-plugins-icon-container">
                    <select name="lesson_id" id="lesson_id"
                        class="form-control form-control-lg form-control-solid mb-3 mb-lg-0">
                        @foreach ($lessons as $lesson)
                            <option value="{{ $lesson->id }}"
                                {{ isset($lecture) && $lecture->lesson_id == $lesson->id ? 'selected' : '' }}>
                                {{ $lesson->title }}
                            </option>
                        @endforeach
                    </select>
                    @if ($errors->has('lesson_id'))
                        <div class="fv-plugins-message-container invalid-feedback">
                            {{ $errors->first('lesson_id') }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>



    <div class="row mb-6">
        <label class="col-lg-4 col-form-label required fw-semibold fs-6">{{ __('lang.type') }}</label>
        <div class="col-lg-8">
            <select name="type" id="type" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0">

                <option value="" disabled selected>{{ __('lang.select_type') }}</option>
                <option value="zoom" {{ isset($lecture) && $lecture->type == 'zoom' ? 'selected' : '' }}>{{ __('lang.zoom') }}</option>
                <option value="video" {{ isset($lecture) && $lecture->type == 'video' ? 'selected' : '' }}>{{ __('lang.video') }}</option>
                <option value="offline" {{ isset($lecture) && $lecture->type == 'offline' ? 'selected' : '' }}>{{ __('lang.ofline') }}</option>
            </select>
            @if ($errors->has('type'))
                <div class="fv-plugins-message-container invalid-feedback">
                    {{ $errors->first('type') }}
                </div>
            @endif
        </div>
    </div>

    <!-- Password Field -->
    <div class="row mb-6" id="password_field" style="display: none;">
        <label class="col-lg-4 col-form-label required fw-semibold fs-6">{{ __('lang.password') }}</label>
        <div class="col-lg-8">
            <input type="password" name="password" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0"
                   value="{{ isset($lecture) ? $lecture->password : '' }}" placeholder="{{ __('lang.password') }}">
            @if ($errors->has('password'))
                <div class="fv-plugins-message-container invalid-feedback">
                    {{ $errors->first('password') }}
                </div>
            @endif
        </div>
    </div>


    <div class="row mb-6">
        <label class="col-lg-4 col-form-label required fw-semibold fs-6">{{ __('lang.duration') }}</label>
        <div class="col-lg-8">
            <input type="number" name="duration" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0"
                   value="{{ isset($lecture) ? $lecture->duration : '' }}" placeholder="{{ __('lang.duration') }}">
            @if ($errors->has('duration'))
                <div class="fv-plugins-message-container invalid-feedback">
                    {{ $errors->first('duration') }}
                </div>
            @endif
        </div>
    </div>
    <!-- File Upload -->
    <div class="row mb-6">
        <label class="col-lg-4 col-form-label fw-semibold fs-6">{{ __('lang.file') }}</label>
        <div class="col-lg-8">
            <div class="mb-3">
                @isset($lecture->file)
                    <iframe src="{{ asset($lecture->file) }}" width="70%" height="200" style="border: 1px solid #ddd;"></iframe>
                @endisset
                <input type="file" name="file" class="form-control form-control-lg form-control-solid" accept=".pdf, .doc, .docx" >
            </div>
        </div>
    </div>


    <div class="row mb-6">
        <label class="col-lg-4 col-form-label fw-semibold fs-6">{{ __('lang.start_time') }}</label>
        <div class="col-lg-8">
            <input type="datetime-local" name="start_time" class="form-control"
                   value="{{ isset($lecture) ? $lecture->start_time : '' }}">
            @if ($errors->has('start_time'))
                <div class="fv-plugins-message-container invalid-feedback">
                    {{ $errors->first('start_time') }}
                </div>
            @endif
        </div>
    </div>

     <!-- Input group for video -->
     <div class="fv-row mb-10 fv-plugins-icon-container">
        <label class="d-block fw-semibold fs-6 mb-5">
            <span class="required">{{ __('lang.video') }}</span>
        </label>
        <style>
            .image-input-placeholder {
                background-image: url({{ asset('assets/media/svg/files/blank-image.svg') }})
            }

            [data-bs-theme="dark"] .image-input-placeholder {
                background-image: url({{ asset('assets/media/svg/files/blank-image-dark.svg') }});
            }
        </style>
        <div class="image-input image-input-empty image-input-outline image-input-placeholder"
            data-kt-image-input="true">
            <div class="image-input-wrapper w-125px h-125px"
                @isset($course->video) style='background-image:url({{ $course->video }})' @endisset>
            </div>
            <label class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow"
                data-kt-image-input-action="change" data-bs-toggle="tooltip" aria-label="Change avatar"
                data-bs-original-title="Change avatar" data-kt-initialized="1">
                <i class="ki-duotone ki-pencil fs-7">
                    <span class="path1"></span>
                    <span class="path2"></span>
                </i>
                <input type="file" name="video" accept=".mp4">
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

        <small class="form-text text-muted">Allowed file formats: .mp4</small>
        @if ($errors->has('video'))
            <div class="fv-plugins-message-container invalid-feedback">
                {{ $errors->first('video') }}
            </div>
        @endif
    </div>
</div>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const videoTypeSelect = document.getElementById('type');
        const passwordField = document.getElementById('password_field');
         const courseSelect = document.getElementById('course_id');
        const lessonSelect = document.getElementById('lesson_id');


        function togglePasswordField() {
            if (videoTypeSelect.value === 'zoom') {
                passwordField.style.display = 'block';
            } else {
                passwordField.style.display = 'none';
            }
        }

        // Initialize the visibility based on the current value
        togglePasswordField();

        // Add event listener to handle changes
        videoTypeSelect.addEventListener('change', togglePasswordField);
    });

    $(document).ready(function () {
    // عند تغيير الكورس
    $('#course_id').change(function () {
        var courseId = $(this).val(); // ID الكورس المختار
        $('#lesson_id').empty(); // تفريغ القائمة الحالية
        // $('#lesson_id').append('<option value="">{{ __("lang.select_lesson") }}</option>'); // إعادة تعيين الخيار الافتراضي

        if (courseId) {
            // إذا تم اختيار كورس، جلب الدروس باستخدام AJAX
            $.ajax({
                url: '{{ url("/get-lessons") }}/' + courseId,
                type: 'GET',
                dataType: 'json',
                success: function (data) {
                    $.each(data, function (key, value) {
                        $('#lesson_id').append('<option value="' + value.id + '">' + value.title + '</option>');
                    });
                },
                error: function () {
                    alert('Error fetching lessons');
                }
            });
        }
    });

    });


</script>
