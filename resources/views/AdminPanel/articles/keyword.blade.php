<div class="row border border-dashed border-gray-300 my-2 py-2" id="keyword-{{ $counter }}">
    <input type="hidden" value="{{ $counter }}" name="keywords[{{ $counter }}][id]">

    @foreach (LaravelLocalization::getSupportedLocales() as $locale => $language)
        <div class="col-md-5">
            <label class="d-block fw-semibold fs-6 mb-5">{{ __('lang.keyword') }} ({{ $language['native'] }})</label>
            <input type="text" name="keywords[{{ $counter }}][{{ $locale }}]"
                   value="{{ old('keywords.' . $counter . '.' . $locale, isset($keyword) ? $keyword->translateOrNew($locale)->keyword : '') }}"
                   class="form-control form-control-lg form-control-solid mb-3 mb-lg-0"
                   placeholder="{{ __('lang.keyword') }} ({{ $language['native'] }})" required>
        </div>
    @endforeach

    <div class="col-md-2 d-flex align-items-end">
        <button type="button" class="btn btn-danger" onclick="deleteKeyword('keyword-{{ $counter }}')">
            <i class="fas fa-trash"></i> {{ __('lang.delete') }}
        </button>
    </div>
</div>
