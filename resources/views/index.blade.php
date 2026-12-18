@extends('templates.base::layouts.master')

@section('content')

    <div class="edit" data-layout-container field="content" rel="content">
        <section class="section">
            <div class="container py-5">
                <div class="row align-items-center gy-4">
                    <div class="col-lg-6">
                        <h1 class="mb-3">Dream</h1>
                        <p>A beautiful collection of hand-crafted web components</p>
                        <p>Watch video</p>
                    </div>
                    <div class="col-lg-3"><img loading="lazy" class="img-fluid w-100 rounded" src="{{ template_asset('img/layouts/gallery-1-1.jpg') }}" alt=""/></div>
                    <div class="col-lg-3"><img loading="lazy" class="img-fluid w-100 rounded" src="{{ template_asset('img/layouts/gallery-1-6.jpg') }}" alt=""/></div>
                </div>
            </div>
        </section>
        <section class="section">
            <div class="container py-5">
                <div class="row gy-4">
                    <div class="col-6 col-lg-3"><h2 class="h3 mb-1">16,000+</h2><p>Customers strong</p></div>
                    <div class="col-6 col-lg-3"><h2 class="h3 mb-1">16</h2><p>Passionate team members</p></div>
                    <div class="col-6 col-lg-3"><h2 class="h3 mb-1">82</h2><p>Launched startups</p></div>
                    <div class="col-6 col-lg-3"><h2 class="h3 mb-1">Zero</h2><p>Plaid cardigans</p></div>
                </div>
            </div>
        </section>
        <section class="section">
            <div class="container py-5">
                <div class="row gy-4">
                    <div class="col-md-6"><img loading="lazy" class="img-fluid w-100 rounded mb-3" src="{{ template_asset('img/layouts/gallery-1-2.jpg') }}" alt=""/><h2 class="h4">Interface Design</h2><p>Dream comes packed with flexible content blocks and Microweber CMS &amp; Website Builder - this makes building your perfect layout easier than ever before.</p></div>
                    <div class="col-md-6"><img loading="lazy" class="img-fluid w-100 rounded mb-3" src="{{ template_asset('img/layouts/gallery-1-3.jpg') }}" alt=""/><h2 class="h4">User Interaction</h2><p>Combine multiple purpose-built elements to craft your perfect, conversion focussed landing page - and do it all in the comfort of your browser.</p></div>
                    <div class="col-md-6"><img loading="lazy" class="img-fluid w-100 rounded mb-3" src="{{ template_asset('img/layouts/gallery-1-4.jpg') }}" alt=""/><h2 class="h4">Internet Of Things</h2><p>Clever social integrations such as Mail Chimp, Compaign Monitor and styled Twitter feeds give your site a dynamic edge.</p></div>
                    <div class="col-md-6"><img loading="lazy" class="img-fluid w-100 rounded mb-3" src="{{ template_asset('img/layouts/gallery-1-5.jpg') }}" alt=""/><h2 class="h4">Product Design</h2><p>Flexible data attribute modifiers make customising elements fast and easy. Add overlays, scrims and adjust plugin parameters all from the HTML.</p></div>
                </div>
            </div>
        </section>
        <section class="section">
            <div class="container py-5">
                <h2 class="mb-3">Your Creative Collective</h2>
                <p>Our diverse team comprises talent from a range of design disciplines working together to deliver effective solutions</p>
                <p>I was a blown away by the design quality and sheer level of attention-to-detail, sweet</p>
                <p>Interested in working with Dream</p>
                <p>Lets Talk</p>
                <p>View the blog</p>
            </div>
        </section>
    </div>

@endsection
