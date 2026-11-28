@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Apexium offers referral internal medicine, soft-tissue surgery, advanced imaging, oncology consults, cardiology workups, and post-op rehab coordination across Central Texas.</p>
        <div class="grid-3">
            @foreach([
                ['internal-medicine','Internal Medicine','https://images.unsplash.com/photo-1628009363072-b4428ed2f1f8?auto=format&fit=crop&w=1600&q=80'],
                ['soft-tissue-surgery','Soft-Tissue Surgery','https://images.unsplash.com/photo-1576201836106-db1758fd1c97?auto=format&fit=crop&w=1600&q=80'],
                ['advanced-imaging','Advanced Imaging','https://images.unsplash.com/photo-1450778869180-41d0601e046e?auto=format&fit=crop&w=1600&q=80'],
                ['oncology-consult','Oncology Consult','https://images.unsplash.com/photo-1587300003388-59208cc962cb?auto=format&fit=crop&w=1600&q=80'],
                ['cardiology-workup','Cardiology Workup','https://images.unsplash.com/photo-1548199973-03cce0bbc87b?auto=format&fit=crop&w=1600&q=80'],
                ['post-op-rehab','Post-Op Rehab Plan','https://images.unsplash.com/photo-1601758228041-f3b2795255f1?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad"><h3>{{ $title }}</h3></div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
