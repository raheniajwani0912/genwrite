@extends('frontend.layouts.app')

@section('main-content')
<div class="container py-5">
    <h1 class="mb-22">Choose Your Subscription Plan</h1>
    <div class="row justify-content-center">
        @foreach ($plans as $plan)
        <div class="col-md-2 col-md-8 col-sm-8 mb-4 d-flex justify-content-center">
            <div class="card shadow-lg text-center border-0" style="width: 20rem; border-radius: 15px;">
                <div class="card-body p-4">
                    <h4 class="card-title fw-bold">{{ ucfirst($plan->name) }}</h4>
                    <h5 class="text-primary mb-3">${{ number_format($plan->price) }} / {{ ucfirst($plan->interval) }}</h5>
                    <hr>
                    <a href="{{ route('subscriptions.checkout', $plan->id) }}" class="button button-sm button-pasific hover-ripple-out btn-sm">Subscribe Now</a>
                </div>
            </div>
        </div>

        @endforeach
    </div>
</div>
@endsection
