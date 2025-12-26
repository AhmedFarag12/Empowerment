@isset($country)
    @method('PUT')
    <input type="hidden" value="{{ $country->id }}" name="id">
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

                <!-- Title Input Group -->
                <div class="row mb-3">
                    <label class="col-lg-4 col-form-label required fw-semibold fs-6">{{ __('lang.title') }}</label>
                    <div class="col-lg-8">
                        <div class="row">
                            <div class="col-lg-12 fv-row fv-plugins-icon-container">
                                <input type="text" name="{{ $name }}[title]"
                                    class="form-control form-control-lg form-control-solid mb-3 mb-lg-0"
                                    placeholder="{{ __('lang.title') }}"
                                    value="{{ old($name . '.title', isset($country) ? $country->getTranslation($name)->title : '') }}"
                                    >
                                <div
                                    class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach


    <div class="row mb-6">
        <label class="col-lg-4 col-form-label fw-semibold fs-6">{{ __('lang.code') }}</label>
        <div class="col-lg-8">
            <input type="string" name="code" class="form-control"
                   value="{{ isset($country) ? $country->code : '' }}">
            @if ($errors->has('code'))
                <div class="fv-plugins-message-container invalid-feedback">
                    {{ $errors->first('code') }}
                </div>
            @endif
        </div>
    </div>
    </div>

</div>
