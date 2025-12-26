@isset($course)
    @method('PUT')
    <input type="hidden" value="{{ $course->id }}" name="id">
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
                <!--begin::Input group-->
                <div class="row mb-6">
                    <!--begin::Label-->
                    <label class="col-lg-4 col-form-label required fw-semibold fs-6">{{ __('lang.title') }}</label>
                    <!--end::Label-->
                    <!--begin::Col-->
                    <div class="col-lg-8">
                        <!--begin::Row-->
                        <div class="row">
                            <!--begin::Col-->
                            <div class="col-lg-12 fv-row fv-plugins-icon-container">
                                <input type="text" name="{{ $name }}[title]"
                                    class="form-control form-control-lg form-control-solid mb-3 mb-lg-0"
                                    value="{{ isset($course) ? $course->getTranslation($name)->title : '' }}"
                                    placeholder="{{ __('lang.title') }}">
                                @if ($errors->has("{$name}.title"))
                                    <div class="fv-plugins-message-container invalid-feedback">
                                        {{ $errors->first("{$name}.title") }}
                                    </div>
                                @endif
                            </div>
                            <!--end::Col-->
                        </div>
                        <!--end::Row-->
                    </div>
                    <!--end::Col-->
                </div>
                <div class="row mb-6">
                    <label class="col-lg-4 col-form-label required fw-semibold fs-6">{{ __('lang.description') }}</label>
                    <div class="col-lg-8">
                        <div class="row">
                            <div class="col-lg-12 fv-row fv-plugins-icon-container">
                                <textarea name="{{ $name }}[description]" class="summernote form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="{{ __('lang.description') }}">
                                    {{ isset($course) ? $course->getTranslation($name)->description : '' }}
                                </textarea>
                                @if($errors->has("{$name}.description"))
                                    <div class="fv-plugins-message-container invalid-feedback">
                                        {{ $errors->first("{$name}.description") }}
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>





                <div class="row mb-6">
                    <label class="col-lg-4 col-form-label required fw-semibold fs-6">{{ __('lang.requirements') }}</label>
                    <div class="col-lg-8">
                        <div class="row">
                            <div class="col-lg-12 fv-row fv-plugins-icon-container">
                                <textarea name="{{ $name }}[requirements]" class="summernote form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="{{ __('lang.requirements') }}">
                                    {{ isset($course) ? $course->getTranslation($name)->requirements : '' }}
                                </textarea>
                                @if($errors->has("{$name}.requirements"))
                                    <div class="fv-plugins-message-container invalid-feedback">
                                        {{ $errors->first("{$name}.requirements") }}
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>



                <div class="row mb-6">
                    <label class="col-lg-4 col-form-label required fw-semibold fs-6">{{ __('lang.will_learn') }}</label>
                    <div class="col-lg-8">
                        <div class="row">
                            <div class="col-lg-12 fv-row fv-plugins-icon-container">
                                <textarea name="{{ $name }}[will_learn]" class="summernote form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="{{ __('lang.will_learn') }}">
                                    {{ isset($course) ? $course->getTranslation($name)->will_learn : '' }}
                                </textarea>
                                @if($errors->has("{$name}.will_learn"))
                                    <div class="fv-plugins-message-container invalid-feedback">
                                        {{ $errors->first("{$name}.will_learn") }}
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>



            </div>
        @endforeach


        <div class="row mb-6">
            <!-- Category selection -->
            <label class="col-lg-4 col-form-label required fw-semibold fs-6">{{ __('lang.category') }}</label>
            <div class="col-lg-8">
                <select name="category_id" id="category_id"
                    class="form-control form-control-lg form-control-solid mb-3 mb-lg-0">
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}"
                            {{ isset($course) && $course->category_id == $category->id ? 'selected' : '' }}>
                            {{ $category->title }}
                        </option>
                    @endforeach
                </select>
                @if ($errors->has('category_id'))
                    <div class="fv-plugins-message-container invalid-feedback">
                        {{ $errors->first('category_id') }}
                    </div>
                @endif
            </div>
        </div>




        <!-- Input group for Date -->
        <div class="row mb-6">
            <label class="col-lg-4 col-form-label fw-semibold fs-6">{{ __('lang.date') }}</label>
            <div class="col-lg-8">
                <input type="date" name="date" class="form-control" value="{{ $course->date ?? '' }}">
                @if ($errors->has('date'))
                    <div class="fv-plugins-message-container invalid-feedback">
                        {{ $errors->first('date') }}
                    </div>
                @endif
            </div>
        </div>



        <!-- Input group for before_price -->
        <div class="row mb-6">
            <label class="col-lg-4 col-form-label required fw-semibold fs-6">{{ __('lang.before_price') }}</label>
            <div class="col-lg-8">
                <div class="row">
                    <div class="col-lg-12 fv-row fv-plugins-icon-container">
                        <input type="number" step="0.01" name="before_price" min="1"
                            class="form-control form-control-lg form-control-solid mb-3 mb-lg-0"
                            placeholder="{{ __('lang.before_price') }}" value="{{ $course->before_price ?? '' }}">
                        @if ($errors->has('before_price'))
                            <div class="fv-plugins-message-container invalid-feedback">
                                {{ $errors->first('before_price') }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Input group for after_price -->
        <div class="row mb-6">
            <label class="col-lg-4 col-form-label required fw-semibold fs-6">{{ __('lang.after_price') }}</label>
            <div class="col-lg-8">
                <div class="row">
                    <div class="col-lg-12 fv-row fv-plugins-icon-container">
                        <input type="number" step="0.01" name="after_price" min="1"
                            class="form-control form-control-lg form-control-solid mb-3 mb-lg-0"
                            placeholder="{{ __('lang.after_price') }}" value="{{ $course->after_price ?? '' }}">
                        @if ($errors->has('after_price'))
                            <div class="fv-plugins-message-container invalid-feedback">
                                {{ $errors->first('after_price') }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="row mb-6">
            <label class="col-lg-4 col-form-label required fw-semibold fs-6">{{ __('lang.hours') }}</label>
            <div class="col-lg-8">
                <div class="row">
                    <div class="col-lg-12 fv-row fv-plugins-icon-container">
                        <input type="number" name="hours" min="1"
                            class="form-control form-control-lg form-control-solid mb-3 mb-lg-0"
                            placeholder="{{ __('lang.hours') }}" value="{{ $course->hours ?? '' }}">
                        @if ($errors->has('hours'))
                            <div class="fv-plugins-message-container invalid-feedback">
                                {{ $errors->first('hours') }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>





        <div class="row mb-6">
            <label class="col-lg-4 col-form-label required fw-semibold fs-6">{{ __('lang.type') }}</label>
            <div class="col-lg-8">
                <div class="form-check form-check-inline" style="margin-right: 100px;">
                    <input class="form-check-input" type="radio" name="type" id="type_online" value="onLine"
                        {{ isset($course) && $course->type == 'onLine' ? 'checked' : '' }}>
                    <label class="form-check-label" for="type_online">{{ __('lang.online') }}</label>
                </div>

                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="type" id="type_ofline" value="ofLine"
                        {{ isset($course) && $course->type == 'ofLine' ? 'checked' : '' }}>
                    <label class="form-check-label" for="type_ofline">{{ __('lang.ofline') }}</label>
                </div>

                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="type" id="type_zoom" value="Zoom"
                        {{ isset($course) && $course->type == 'Zoom' ? 'checked' : '' }}>
                    <label class="form-check-label" for="type_zoom">{{ __('lang.zoom') }}</label>
                </div>
                @if ($errors->has('type'))
                    <div class="fv-plugins-message-container invalid-feedback">
                        {{ $errors->first('type') }}
                    </div>
                @endif
            </div>
        </div>

        <!-- Additional inputs for Address and Place -->
        <div id="ofline-fields" style="display: none;">
            <div class="row mb-6">
                <label class="col-lg-4 col-form-label required fw-semibold fs-6">{{ __('lang.address') }}</label>
                <div class="col-lg-8">
                    <input type="text" name="address"
                        class="form-control form-control-lg form-control-solid mb-3 mb-lg-0"
                        placeholder="{{ __('lang.address') }}" value="{{ $course->address ?? '' }}">
                    @if ($errors->has('address'))
                        <div class="fv-plugins-message-container invalid-feedback">
                            {{ $errors->first('address') }}
                        </div>
                    @endif
                </div>
            </div>
            <div class="row mb-6">
                <label class="col-lg-4 col-form-label required fw-semibold fs-6">{{ __('lang.place') }}</label>
                <div class="col-lg-8">
                    <input type="text" name="place"
                        class="form-control form-control-lg form-control-solid mb-3 mb-lg-0"
                        placeholder="{{ __('lang.place') }}" value="{{ $course->place ?? '' }}">
                    @if ($errors->has('place'))
                        <div class="fv-plugins-message-container invalid-feedback">
                            {{ $errors->first('place') }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
        {{-- End Type --}}





        <!-- Input group for type_lnguage -->
        <div class="row mb-6">
            <label class="col-lg-4 col-form-label required fw-semibold fs-6">{{ __('lang.type_language') }}</label>
            <div class="col-lg-8">
                <select name="type_language" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0">
                    <option value="English"
                        {{ isset($course) && $course->type_language == 'English' ? 'selected' : '' }}>
                        {{ __('lang.English') }}</option>
                    <option value="Arabic"
                        {{ isset($course) && $course->type_language == 'Arabic' ? 'selected' : '' }}>
                        {{ __('lang.Arabic') }}</option>
                </select>
                @if ($errors->has('type_language'))
                    <div class="fv-plugins-message-container invalid-feedback">
                        {{ $errors->first('type_language') }}
                    </div>
                @endif
            </div>
        </div>

        <div class="row mb-6">
            <label class="col-lg-4 col-form-label fw-semibold fs-6">{{ __('lang.expire_date') }}</label>
            <div class="col-lg-8">
                <input type="date" name="expire_date" class="form-control"
                    value="{{ isset($course) ? $course->expire_date : '' }}">
                @if ($errors->has('expire_date'))
                    <div class="fv-plugins-message-container invalid-feedback">
                        {{ $errors->first('expire_date') }}
                    </div>
                @endif
            </div>
        </div>

        <div class="card-body border-top p-9">
            <!-- باقي الحقول -->

            <!-- إدارة الكلمات الرئيسية -->
            <div class="row">
                <div class="col-10 d-flex justify-content-center mt-5 text-center h5">
                    {{ __('lang.keywords') }}
                </div>
                <div class="col-2">
                    <button type="button" class="btn btn-primary" onclick="addKeyword()">
                        <i class="fa fa-plus"></i> {{ __('lang.add_keyword') }}</button>
                </div>
            </div>
            <div class="row" id="keywords">
                @isset($course)
                    @foreach ($course->keywords as $keyword)
                        @include('AdminPanel.courses.keyword', ['keyword' => $keyword, 'counter' => $keyword->id])
                    @endforeach
                @endisset
            </div>
        </div>



        {{--  --}}
        <!-- Input group for image -->
        <div class="fv-row mb-10 fv-plugins-icon-container">
            <label class="d-block fw-semibold fs-6 mb-5">
                <span class="required">{{ __('lang.photo') }}</span>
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
                    @isset($course->image) style='background-image:url({{ $course->image }})' @endisset>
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

        <!-- Input group for video -->
        <div class="fv-row mb-10 fv-plugins-icon-container">
            <label class="d-block fw-semibold fs-6 mb-5">
                <span class="required">{{ __('lang.free_video') }}</span>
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
                    @isset($course->free_video) style='background-image:url({{ $course->free_video }})' @endisset>
                </div>
                <label class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow"
                    data-kt-image-input-action="change" data-bs-toggle="tooltip" aria-label="Change avatar"
                    data-bs-original-title="Change avatar" data-kt-initialized="1">
                    <i class="ki-duotone ki-pencil fs-7">
                        <span class="path1"></span>
                        <span class="path2"></span>
                    </i>
                    <input type="file" name="free_video" accept=".mp4">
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
            @if ($errors->has('free_video'))
                <div class="fv-plugins-message-container invalid-feedback">
                    {{ $errors->first('free_video') }}
                </div>
            @endif
        </div>
    </div>
</div>



<script>
    document.addEventListener('DOMContentLoaded', function() {
        const typeOfline = document.getElementById('type_ofline');
        const typeOnline = document.getElementById('type_online');
        const typeZoom = document.getElementById('type_zoom');
        const oflineFields = document.getElementById('ofline-fields');

        // Function to toggle the visibility of the Address and Place inputs
        function toggleOflineFields() {
            if (typeOfline.checked) {
                oflineFields.style.display = 'block';
            } else {
                oflineFields.style.display = 'none';
            }
        }

        // Attach event listeners
        typeOfline.addEventListener('change', toggleOflineFields);
        typeOnline.addEventListener('change', toggleOflineFields);
        typeZoom.addEventListener('change', toggleOflineFields);

        // Call function on page load
        toggleOflineFields();
    });

        let counter = `{{ isset($course) ? $course->keywords->max('id') + 1 : 0 }}`;
        let container = document.getElementById('keywords');

        function addKeyword() {
            $.ajax({
                url: "{{ url(App::getLocale() . '/add/keyword') }}/" + counter,
                type: 'GET',
                success: function(data) {
                    $(container).append(`${data}`);
                    counter++;
                },
                error: function(error) {
                    console.error(error);
                }
            });
        }

        function deleteKeyword(id) {
            $(`#${id}`).remove();
        }


</script>
