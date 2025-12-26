@extends('AdminPanel.app')

@section('content')
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h3 class="mb-0">{{ __('lang.client_subscriptions_report') }}</h3>
            <form action="{{ route('reports.export') }}" method="GET">
                <input type="hidden" name="subscription_type" value="{{ request('subscription_type') }}">
                <button type="submit" class="btn btn-light">
                    <i class="fas fa-file-excel me-2"></i> {{ __('lang.export_to_excel') }}
                </button>
            </form>
        </div>

        <div class="card-body">
            <!-- Filter Form -->
            <form action="{{ route('reports.index') }}" method="GET" class="mb-4">
                <div class="row g-3 align-items-end">
                    <div class="col-md-4">
                        <label class="form-label fw-bold">{{ __('lang.subscription_type') }}</label>
                        <select name="subscription_type" class="form-select" onchange="this.form.submit()">
                            <option value="">{{ __('lang.all_subscriptions') }}</option>
                            <option value="courses" {{ request('subscription_type') == 'courses' ? 'selected' : '' }}>
                                {{ __('lang.courses') }}
                            </option>
                            <option value="consultations" {{ request('subscription_type') == 'consultations' ? 'selected' : '' }}>
                                {{ __('lang.consultations') }}
                            </option>
                            <option value="researches" {{ request('subscription_type') == 'researches' ? 'selected' : '' }}>
                                {{ __('lang.researches') }}
                            </option>
                        </select>
                    </div>
                </div>
            </form>

            <!-- Table -->
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>{{ __('lang.client_name') }}</th>
                            <th>{{ __('lang.email') }}</th>
                            <th>{{ __('lang.phone') }}</th>
                            <th>{{ __('lang.courses') }}</th>
                            <th>{{ __('lang.consultations') }}</th>
                            <th>{{ __('lang.researches') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($clients as $client)
                            <tr>
                                <td class="fw-semibold">{{ $client->name }}</td>
                                <td>{{ $client->email }}</td>
                                <td>{{ $client->phone }}</td>
                                <td>
                                    @if($client->courses->isEmpty())
                                        <span class="text-muted">{{ __('lang.no_data') }}</span>
                                    @else
                                        @foreach($client->courses as $course)
                                            <div class="d-flex align-items-center gap-2">
                                                <span class="badge bg-success">{{ $course->title }}</span>
                                                <small class="text-muted">{{ $course->pivot->created_at->format('Y-m-d H:i') }}</small>
                                            </div>
                                        @endforeach
                                    @endif
                                </td>
                                <td>
                                    @if($client->consultations->isEmpty())
                                        <span class="text-muted">{{ __('lang.no_data') }}</span>
                                    @else
                                        @foreach($client->consultations as $consultation)
                                            <div class="d-flex align-items-center gap-2">
                                                <span class="badge bg-info">{{ $consultation->title }}</span>
                                                <small class="text-muted">{{ $consultation->pivot->created_at->format('Y-m-d H:i') }}</small>
                                            </div>
                                        @endforeach
                                    @endif
                                </td>
                                <td>
                                    @if($client->researches->isEmpty())
                                        <span class="text-muted">{{ __('lang.no_data') }}</span>
                                    @else
                                        @foreach($client->researches as $research)
                                            <div class="d-flex align-items-center gap-2">
                                                <span class="badge bg-warning text-dark">{{ $research->title }}</span>
                                                <small class="text-muted">{{ $research->pivot->created_at->format('Y-m-d H:i') }}</small>
                                            </div>
                                        @endforeach
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted">{{ __('lang.no_data_found') }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-end mt-3">
                {{ $clients->withQueryString()->links() }}
            </div>
        </div>
    </div>
@endsection
