@if(session('status'))<x-alert class="mb-5">{{ session('status') }}</x-alert>@endif
@if($errors->any())<x-alert type="danger" class="mb-5"><ul class="list-disc pl-5">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></x-alert>@endif
