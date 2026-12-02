@extends('layouts.app')

@section('title', 'Referrallog')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Kampala</p>
        <h1>Referrallog</h1>
        <p>Referrallog names who referred, who arrived, and whether you thanked them.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Referrals</a>
        </div>
        <ul><li><strong>Referrer</strong> — stored on each Referral Tracker record.</li><li><strong>Arrived</strong> — stored on each Referral Tracker record.</li><li><strong>Date</strong> — stored on each Referral Tracker record.</li><li><strong>Thanked</strong> — stored on each Referral Tracker record.</li></ul>
    </div>
</section>
@endsection
