@extends('layouts.app')

@section('title', 'Slabforge Countertops')
@section('meta_description', 'Austin fabrication for quartz, granite, and sintered stone — digital templates, seam maps, and ERP-tracked slabs from saw to sink cutout.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Slabforge<br>Countertops</h1>
        <p>Austin fabrication for quartz, granite, and sintered stone — digital templates, seam maps, and ERP-tracked slabs from saw to sink cutout.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book a template visit</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View fabrication services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Slabforge fabricates and installs quartz, granite, marble, and sintered stone with templating, edge profiles, sink cutouts, and backsplash coordination across Central Texas.</p>
        <div class="grid-3">
            @foreach([
                ['quartz-fabrication','Quartz Fabrication','Lot-tracked quartz with approved edges.','https://images.unsplash.com/photo-1556912173-46c336c7fd55?auto=format&fit=crop&w=1600&q=80'],
                ['template-measure','Template Visit','Digital templates before the saw.','https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1600&q=80'],
                ['install-seam-set','Install & Seam Set','Field seams with punch photos.','https://images.unsplash.com/photo-1556909114-f6e7ad7d3136?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Austin kitchens pick Slabforge</h2>
        <p class="lede">Fabricators who treat seam placement and sink cutouts as craft — not a Friday rush before install day.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Template-first</h3>
                <p>Laser or digital templates with photos so cabinets and edges match before the saw.</p>
            </div>
            <div class="panel">
                <h3>Seam maps</h3>
                <p>Every seam sketched and approved so island spans are intentional.</p>
            </div>
            <div class="panel">
                <h3>ERP-run slabs</h3>
                <p>Material lots, polish notes, and install windows live on one job record.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Slabforge ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>14</strong> Active slabs</div>
                    <div class="metric"><strong>$198k</strong> Pipeline</div>
                    <div class="metric"><strong>36</strong> Sheet lots</div>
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
