<?php /* Modal konfirmasi hapus. Dibuka oleh public/assets/app.js dari link ber-atribut data-delete. */ ?>
<dialog id="delete-dialog" aria-labelledby="delete-title" class="m-auto w-[calc(100%-2rem)] max-w-md rounded-xl bg-white p-6 text-slate-900 backdrop:bg-slate-900/50">
    <h2 id="delete-title" class="text-lg font-semibold">Hapus barang?</h2>
    <p class="mt-2 text-sm text-slate-600">
        <strong data-delete-name class="break-words text-slate-900"></strong> akan dihapus permanen dan tidak bisa dikembalikan.
    </p>
    <form method="post" class="mt-6 flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
        <?= csrf_field() ?>
        <button type="button" data-delete-cancel class="btn btn-secondary">Batal</button>
        <button type="submit" class="btn btn-danger">Hapus barang</button>
    </form>
</dialog>
