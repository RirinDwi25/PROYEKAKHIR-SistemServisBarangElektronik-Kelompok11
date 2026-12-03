@props(['paginator'])
@if($paginator->hasPages())<div class="mt-5">{{ $paginator->links() }}</div>@endif
