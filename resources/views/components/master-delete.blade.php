@props(['record','resource','blocked'=>false,'reason'=>'Data memiliki relasi yang masih digunakan.'])
@can('delete',$record)
 @if($blocked)
 <p class="text-sm text-slate-500">{{ $reason }}</p>
 @else
 <x-form id="master-delete-form" :action="route('master.'.$resource.'.destroy',$record)" method="DELETE">
  <x-button variant="danger" type="button" data-dialog-open="confirm-delete">Hapus data</x-button>
  <noscript><x-button variant="danger">Hapus data secara permanen</x-button></noscript>
 </x-form>
 <x-modal id="confirm-delete" title="Konfirmasi penghapusan"><p class="mb-5 text-slate-600">Data tanpa relasi yang dilindungi akan dihapus secara permanen. Tindakan ini tidak dapat dibatalkan.</p><div class="flex justify-end gap-3"><x-button type="button" variant="secondary" data-dialog-close>Batal</x-button><x-button variant="danger" form="master-delete-form">Ya, hapus</x-button></div></x-modal>
 @endif
@endcan
