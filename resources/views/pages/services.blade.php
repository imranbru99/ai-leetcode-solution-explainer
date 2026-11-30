@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">AiRiver Port centers on AI LeetCode Solution Explainer: workspace, batch queue, presets, exports, analytics, and guided support.</p>
        <div class="grid-3">
            @foreach([
                ['ai-leetcode-solution-explainer-workspace','AI LeetCode Solution Explainer Workspace','https://images.unsplash.com/photo-1531482615713-2afd69097998?auto=format&fit=crop&w=1200&q=80'],
                ['ai-leetcode-solution-explainer-batch','Batch Queue','https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=1200&q=80'],
                ['ai-leetcode-solution-explainer-presets','Presets Library','https://images.unsplash.com/photo-1498050100216-a7fbfcfd8c1e?auto=format&fit=crop&w=1200&q=80'],
                ['ai-leetcode-solution-explainer-export','Export Center','https://images.unsplash.com/photo-1531482615713-2afd69097998?auto=format&fit=crop&w=1600&q=80'],
                ['ai-leetcode-solution-explainer-analytics','Usage Analytics','https://images.unsplash.com/photo-1507679799987-c73779587ccf?auto=format&fit=crop&w=1400&q=80'],
                ['ai-leetcode-solution-explainer-support','Guided Support','https://images.unsplash.com/photo-1467232008589-9b284c57e6f8?auto=format&fit=crop&w=1400&q=80'],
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
