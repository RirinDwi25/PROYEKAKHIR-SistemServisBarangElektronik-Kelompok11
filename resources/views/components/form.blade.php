@props(['action','method'=>'POST'])
<form action="{{ $action }}" method="{{ strtoupper($method)==='GET'?'GET':'POST' }}" {{ $attributes }}>
@if(strtoupper($method)!=='GET') @csrf @if(strtoupper($method)!=='POST') @method($method) @endif @endif
{{ $slot }}
</form>
