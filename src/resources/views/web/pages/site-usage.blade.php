<x-app-layout>
    @include("pp::web.pages.includes.site-usage-metas")
    @include("pp::web.pages.includes.site-usage-breadcrumbs")

    <div class="container">
        <div class="prose max-w-none">
            {!! $text !!}
        </div>
    </div>
</x-app-layout>
