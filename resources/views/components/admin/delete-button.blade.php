@props([
    'action',
    'label' => 'data ini',
])

<form
    action="{{ $action }}"
    method="post"
    class="inline"
    onsubmit="return confirm('Yakin ingin menghapus {{ e($label) }}? Tindakan ini tidak dapat dibatalkan.');"
>
    @csrf
    @method('DELETE')
    <button type="submit" class="text-label-md text-light-error hover:underline">
        Hapus
    </button>
</form>
