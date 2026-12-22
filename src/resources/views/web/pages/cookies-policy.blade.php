<x-app-layout>
    @include("pp::web.pages.includes.cookies-policy-metas")
    @include("pp::web.pages.includes.cookies-policy-breadcrumbs")

    <div class="container">
        <div class="prose max-w-none">
            {!! $text !!}
        </div>
    </div>
</x-app-layout>
