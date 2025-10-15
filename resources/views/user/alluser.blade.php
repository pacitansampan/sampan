@extends('layouts.app')

@section('content')
    <div class="header text-center py-4">
        <h1>INSAN MUSIC PACITAN</h1>
    </div>

    <div class="container my-4">
        <div class="row">
            @foreach ($users as $user)
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card border-0 shadow-sm h-100" style="border-radius: 20px;">
                        <div class="card-body">
                            <!-- Header -->
                            <div class="d-flex align-items-center mb-3">
                                <!-- Avatar -->
                                <div class="position-relative me-3">
                                    <img src="{{ asset($user->avatar ? $user->avatar : 'https://ui-avatars.com/api/?name=' . urlencode($user->name)) }}"
                                        alt="Avatar"
                                        style="width:70px; height:70px; border-radius:50%; object-fit:cover; border:3px solid #f0f0f0;">

                                    <!-- Online dot -->
                                    <span
                                        class="position-absolute bottom-0 end-0 p-2 border border-light rounded-circle
                                    {{ $user->is_online ? 'bg-success' : 'bg-secondary' }}">
                                    </span>
                                </div>

                                <!-- User Info -->
                                <div class="flex-grow-1">
                                    <h5 class="mb-1 fw-bold">
                                        {{ $user->name }}
                                    </h5>
                                    <small class="text-muted d-block mb-1">ID. {{ $user->uid }}</small>
                                    <small class="text-muted d-block">{{ $user->email ?? '-' }}</small>
                                </div>

                                <!-- WhatsApp Button -->
                                <div>
                                    <a href="https://wa.me/{{ $user->phone }}" target="_blank"
                                        class="btn btn-light border rounded-circle shadow-sm">
                                        <i class="fa-brands fa-whatsapp text-success fs-5"></i>
                                    </a>
                                </div>
                            </div>

                            <!-- Status -->
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="badge {{ $user->is_online ? 'bg-success' : 'bg-secondary' }}">
                                    {{ $user->is_online ? '● Online' : '● Offline' }}
                                </span>
                                <small class="text-muted">
                                    Last online:
                                    @if ($user->last_activity)
                                        {{ $user->last_activity->diffForHumans() }}
                                    @else
                                        Never
                                    @endif
                                </small>
                            </div>

                            <!-- Job Info -->
                            <div class="bg-light p-2 rounded mb-2">
                                <small class="d-block">
                                    This Day:
                                    @if ($user->schedules->where('broadcast_date', now()->toDateString())->count() > 0)
                                        <span class="text-danger fw-bold">Sold</span>
                                    @else
                                        <span class="text-success fw-bold">Free Job</span>
                                    @endif
                                </small>
                                <small class="d-block">Price : Rp
                                    {{ number_format($user->price, 0, ',', '.') }}</small>
                            </div>

                            <!-- Skill -->
                            @php
                                $skill = ['Vocalist', 'Guitarist', 'Bassist', 'Drummer'];
                                $randomRole = $skill[array_rand($skill)];
                            @endphp
                            <p class="fw-semibold text-primary mb-0">{{ $user->skill ? $user->skill : '-' }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        <!-- Spacer for bottom nav -->
        <div class="pb-5 mb-4"></div>
    </div>




    @include('layouts.navbar')
@endsection
