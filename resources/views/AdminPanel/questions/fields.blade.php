@isset($question)
    @method('PUT')
    <input type="hidden" value="{{ $question->id }}" name="id">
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
                <!--begin::Input group for title-->
                <div class="row mb-6">
                    <label class="col-lg-4 col-form-label required fw-semibold fs-6">{{ __('lang.title') }}</label>
                    <div class="col-lg-8">
                        <input type="text" name="{{ $name }}[title]"
                            class="form-control form-control-lg form-control-solid mb-3 mb-lg-0"
                            value="{{ isset($question) ? $question->getTranslation($name)->title : '' }}"
                            placeholder="{{ __('lang.title') }}">
                        @if ($errors->has("{$name}.name"))
                            <div class="fv-plugins-message-container invalid-feedback">
                                {{ $errors->first("{$name}.name") }}
                            </div>
                        @endif
                    </div>
                </div>
                <!--end::Input group-->

                <!--begin::Input group for description-->
                <div class="row mb-6">
                    <label
                        class="col-lg-4 col-form-label required fw-semibold fs-6">{{ __('lang.description') }}</label>
                    <div class="col-lg-8">
                        <textarea name="{{ $name }}[description]"
                            class="summernote form-control form-control-lg form-control-solid mb-3 mb-lg-0"
                            placeholder="{{ __('lang.description') }}">
                            {{ isset($question) ? $question->getTranslation($name)->description : '' }}
                        </textarea>
                        @if ($errors->has("{$name}.description"))
                            <div class="fv-plugins-message-container invalid-feedback">
                                {{ $errors->first("{$name}.description") }}
                            </div>
                        @endif
                    </div>
                </div>
                <!--end::Input group-->
            </div>
        @endforeach


</div>
</div>

