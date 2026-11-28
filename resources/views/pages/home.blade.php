@extends('layouts.app')

@section('title', 'Apexium Specialty Vet')
@section('meta_description', 'Referral imaging, soft-tissue surgery, and internal medicine for Austin pets — case notes and discharge plans written for the GP clinic that sent you.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Apexium<br>Specialty Vet</h1>
        <p>Referral imaging, soft-tissue surgery, and internal medicine for Austin pets — case notes and discharge plans written for the GP clinic that sent you.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Request a referral slot</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View specialty services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Apexium offers referral internal medicine, soft-tissue surgery, advanced imaging, oncology consults, cardiology workups, and post-op rehab coordination across Central Texas.</p>
        <div class="grid-3">
            @foreach([
                ['internal-medicine','Internal Medicine','Staged workups with clear GP handoffs.','https://images.unsplash.com/photo-1628009363072-b4428ed2f1f8?auto=format&fit=crop&w=1600&q=80'],
                ['soft-tissue-surgery','Soft-Tissue Surgery','OR blocks with discharge kits ready.','https://images.unsplash.com/photo-1576201836106-db1758fd1c97?auto=format&fit=crop&w=1600&q=80'],
                ['advanced-imaging','Advanced Imaging','Ultrasound and CT paths tied to clinical questions.','https://images.unsplash.com/photo-1450778869180-41d0601e046e?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$blurb,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad">
                        <h3>{{ $title }}</h3>
                        <p>{{ $blurb }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Why GPs refer to Apexium</h2>
        <p class="lede">Specialty care that closes the loop — imaging, procedures, and discharge notes that referring clinics can actually use.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Referral-first intake</h3>
                <p>We capture GP notes and priorities before the consult so workups are not reinvented.</p>
            </div>
            <div class="panel">
                <h3>Shared case timeline</h3>
                <p>Diagnostics, surgery, and callbacks stay on one record for owners and referring vets.</p>
            </div>
            <div class="panel">
                <h3>ERP-run specialty ops</h3>
                <p>Inventory, OR blocks, and invoices stay visible for managers without sticky notes.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Apexium ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>22</strong> Active cases</div>
                    <div class="metric"><strong>$310k</strong> Pipeline</div>
                    <div class="metric"><strong>16</strong> OR blocks</div>
                </div>
                <div class="bars">
                    <span style="height:45%"></span><span style="height:70%"></span><span style="height:55%"></span>
                    <span style="height:85%"></span><span style="height:60%"></span><span style="height:92%"></span>
                    <span style="height:68%"></span>
                </div>
            </div>
            <div>
                <h3 style="font-family:var(--font-display);margin-top:0">Live modules</h3>
                <ul style="line-height:1.9;padding-left:1.1rem;color:rgba(255,255,255,.86)">
                    <li>Customers & jobs</li>
                    <li>Inventory / products</li>
                    <li>Invoices & payments</li>
                    <li>Appointments</li>
                    <li>AI Studio & chatbot logs</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>From the journal</h2>
        <p class="lede">Practical notes for customers and crews.</p>
        <div class="grid-3">
            @foreach($posts as $post)
                <a class="panel" href="{{ route('blog.show', $post->slug) }}">
                    <h3>{{ $post->title }}</h3>
                    <p>{{ $post->excerpt }}</p>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
