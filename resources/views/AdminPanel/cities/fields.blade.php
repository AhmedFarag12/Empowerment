@isset($city)
    @method('PUT')
    <input type="hidden" value="{{ $city->id }}" name="id">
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
                        <div class="fv-row">
                            <input type="text" name="{{ $name }}[title]"
                                class="form-control form-control-lg form-control-solid mb-3 mb-lg-0"
                                placeholder="{{ __('lang.title') }}"
                                value="{{ old($name . '.title', isset($city) && $city->getTranslation($name) ? $city->getTranslation($name)->title : '') }}">
                            <div class="invalid-feedback"></div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Country Dropdown -->
    <div class="row mb-3">
        <label for="country" class="col-lg-4 col-form-label fw-semibold fs-6">
            {{ __('lang.country') }}
        </label>
        <div class="col-lg-8">
            <select name="country_id" id="country" class="form-select select2">
                @foreach ($countries as $country)
                    <option value="{{ $country->id }}"
                        {{ isset($city) && $city->country_id == $country->id ? 'selected' : '' }}>
                        {{ $country->title }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>
</div>
