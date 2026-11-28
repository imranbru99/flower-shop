@extends('layouts.app')

@section('title', 'Bloomwright Florist')
@section('meta_description', 'Charleston wedding florals, daily bouquets, and subscription blooms with cooler counts and delivery windows that live in one ops stack — not a fridge sticky note.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Bloomwright<br>Florist</h1>
        <p>Charleston wedding florals, daily bouquets, and subscription blooms with cooler counts and delivery windows that live in one ops stack — not a fridge sticky note.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book a floral consult</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View floral services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Bloomwright designs wedding installations, daily arrangements, corporate subscriptions, funeral tributes, event rentals, and same-day delivery across the Lowcountry.</p>
        <div class="grid-3">
            @foreach([
                ['wedding-florals','Wedding Florals','Stem budgets and install windows on every job.','https://images.unsplash.com/photo-1490750967868-88aa4486c946?auto=format&fit=crop&w=1600&q=80'],
                ['bloom-subscriptions','Bloom Subscriptions','Weekly deliveries with pause rules in writing.','https://images.unsplash.com/photo-1487530811176-3780da1762ab?auto=format&fit=crop&w=1600&q=80'],
                ['same-day-delivery','Same-Day Delivery','Routes with photo confirmation on drop-off.','https://images.unsplash.com/photo-1563241527-3004b7be0ffd?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Charleston orders Bloomwright</h2>
        <p class="lede">Designers who publish stem budgets, install times, and cooler pulls before the first van leaves King Street.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Stem budgets first</h3>
                <p>Proposals list stem counts and substitutions before deposit day.</p>
            </div>
            <div class="panel">
                <h3>Cooler honesty</h3>
                <p>Daily inventory and wedding pulls share one stock view.</p>
            </div>
            <div class="panel">
                <h3>ERP-run studio</h3>
                <p>Events, subscriptions, drivers, and invoices live in Filament.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Bloomwright ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>42</strong> Open events</div>
                    <div class="metric"><strong>$128k</strong> Pipeline</div>
                    <div class="metric"><strong>16</strong> Driver runs</div>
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
