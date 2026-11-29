@extends('layouts.app')

@section('title', 'Brightspine Children\'s Specialty')
@section('meta_description', 'Austin multi-specialty boards, infusion windows, and sibling scheduling — so every specialty visit has a clear next step for families.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Brightspine<br>Children's Specialty</h1>
        <p>Austin multi-specialty boards, infusion windows, and sibling scheduling — so every specialty visit has a clear next step for families.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book a specialty visit</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse clinic services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Brightspine provides pediatric specialty consults, infusion therapy, diagnostic coordination, allergy/immunology visits, GI specialty clinics, and sibling-friendly scheduling across Greater Austin.</p>
        <div class="grid-3">
            @foreach([
                ['specialty-consult','Specialty Consult','Multi-specialty pediatrics.','https://images.unsplash.com/photo-1583912267550-d82489f0c261?auto=format&fit=crop&w=1600&q=80'],
                ['infusion-therapy','Infusion Therapy','Chair-time with lot checks.','https://images.unsplash.com/photo-1554224154-26032ffc0d08?auto=format&fit=crop&w=1600&q=80'],
                ['sibling-scheduling-block','Sibling Blocks','Same-day multi-child windows.','https://images.unsplash.com/photo-1506929562872-bb421503ef21?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Greater Austin chooses Brightspine</h2>
        <p class="lede">A children\'s specialty clinic that treats infusions, diagnostics, and sibling slots as one board — not three calendars that never sync.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Infusion boards that stick</h3>
                <p>Chair times and drug lots live on the therapy job.</p>
            </div>
            <div class="panel">
                <h3>Sibling slots tracked</h3>
                <p>Family-friendly windows share one file with prep notes.</p>
            </div>
            <div class="panel">
                <h3>ERP-run specialty ops</h3>
                <p>Referrals, inventory, invoices, and diagnostics stay synchronized.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Brightspine ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>48</strong> Specialty visits</div>
                    <div class="metric"><strong>$276k</strong> Pipeline</div>
                    <div class="metric"><strong>19</strong> Infusions</div>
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
