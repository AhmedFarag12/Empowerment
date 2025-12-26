@isset($offer)
    @method('PUT')
    <input type="hidden" value="{{ $offer->id }}" name="id">
@endisset
@csrf
<div class="card-body border-top p-9">
    <div class="tab-content mt-5" id="myTabContent">

        <!-- Input group for offer type -->
        <div class="row mb-6">
            <label class="col-lg-4 col-form-label required fw-semibold fs-6">{{ __('lang.offer_type') }}</label>
            <div class="col-lg-8">
                <select id="offer-type" name="type" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0">
                    {{-- <option value="">{{ __('lang.offer_type') }}</option> --}}
                    <option value="course" @if(isset($offer) && $offer->type == 'course') selected @endif>{{ __('lang.course') }}</option>
                    <option value="package" @if(isset($offer) && $offer->type == 'package') selected @endif>{{ __('lang.package') }}</option>
                    <option value="research" @if(isset($offer) && $offer->type == 'research') selected @endif>{{ __('lang.research') }}</option>

                </select>
                @if($errors->has('type'))
                    <div class="fv-plugins-message-container invalid-feedback">
                        {{ $errors->first('type') }}
                    </div>
                @endif
            </div>
        </div>

        <!-- Dynamic item list based on type -->
        <div class="row mb-6">
            <label class="col-lg-4 col-form-label required fw-semibold fs-6" id="dynamic-label">
                @if(isset($offer))
                @if($offer->type == 'course')
                    {{ __('lang.courses') }}
                @elseif($offer->type == 'package')
                    {{ __('lang.packages') }}
                @elseif($offer->type == 'research')
                    {{ __('lang.research') }}
                @endif
                @else
                    {{ __('lang.courses') }}
                @endif
            </label>
            <div class="col-lg-8">
                <select id="dynamic-select" name="{{ isset($offer) ? $offer->type . '_id' : 'course_id' }}" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0">
                    <option value="">{{ __('lang.select_item') }}</option>
                    <!-- Items will be filled here via Ajax -->
                    @if(isset($items))
                        @foreach($items as $item)
                            <option value="{{ $item->id }}" @if(isset($offer) && $offer->{"{$offer->type}_id"} == $item->id) selected @endif>{{ $item->title }}</option>
                        @endforeach
                    @endif
                </select>

            </div>
        </div>

        <!-- Input group for price -->
        <div class="row mb-6">
            <label class="col-lg-4 col-form-label required fw-semibold fs-6">{{ __('lang.price') }}</label>
            <div class="col-lg-8">
                <div class="row">
                    <div class="col-lg-12 fv-row fv-plugins-icon-container">
                        <input type="number" name="new_price"
                            class="form-control form-control-lg form-control-solid mb-3 mb-lg-0"
                            placeholder="{{ __('lang.new_price') }}" value="{{ old('new_price', $offer->new_price ?? '') }}">
                        @if($errors->has('new_price'))
                            <div class="fv-plugins-message-container invalid-feedback">
                                {{ $errors->first('new_price') }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Input group for expire date -->
        <div class="row mb-6">
            <label class="col-lg-4 col-form-label required fw-semibold fs-6">{{ __('lang.expire_date') }}</label>
            <div class="col-lg-8">
                <div class="row">
                    <div class="col-lg-12 fv-row fv-plugins-icon-container">
                        <input type="date" name="expire_date"
                            class="form-control form-control-lg form-control-solid mb-3 mb-lg-0"
                            placeholder="{{ __('lang.expire_date') }}" value="{{ old('expire_date', $offer->expire_date ?? '') }}">
                        @if($errors->has('expire_date'))
                            <div class="fv-plugins-message-container invalid-feedback">
                                {{ $errors->first('expire_date') }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- JavaScript for Ajax -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    let typeElement = document.getElementById('offer-type');
    let select = document.getElementById('dynamic-select');
    let label = document.getElementById('dynamic-label');

    const initialType = typeElement.value;

    // Initial fetch if editing an existing offer
    if (initialType) {
        fetchItems(initialType);
    }

    typeElement.addEventListener('change', function() {
        let type = this.value;
        select.name = type + '_id';
        fetchItems(type);
    });

    function fetchItems(type) {
        // Update label based on the selected type
       if (type === 'course') {
            label.textContent = '{{ __('lang.courses') }}';
        } else if (type === 'package') {
            label.textContent = '{{ __('lang.packages') }}';
        } else if (type === 'research') {
            label.textContent = '{{ __('lang.research') }}';
        }

        // Fetch appropriate items based on the selected type
        fetch(`/admin/offers/items/${type}`)
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.json();
            })
            .then(data => {
                select.innerHTML = '<option value="">{{ __('lang.select_item') }}</option>';
                @isset($offer)
                    data.forEach(item => {
                        select.innerHTML += `<option value="${item.id}" ${(item.id == {{ $offer->{"{$offer->type}_id"} ?? 'null' }}) ? 'selected' : ''}>${item.title}</option>`;
                    });
                @else
                    data.forEach(item => {
                        select.innerHTML += `<option value="${item.id}">${item.title}</option>`;
                    });
                @endisset
            })
            .catch(error => console.error('Error:', error));
    }
});
</script>
