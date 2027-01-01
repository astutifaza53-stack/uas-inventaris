<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title) ?> - <?= e($appName) ?></title>
<script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
<style type="text/tailwindcss">
    @layer components {
        .btn {
            @apply inline-flex min-h-11 cursor-pointer items-center justify-center rounded-lg px-4 text-sm font-semibold whitespace-nowrap focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-teal-700;
        }
        .btn-primary { @apply bg-teal-700 text-white hover:bg-teal-800; }
        .btn-secondary { @apply border border-slate-300 bg-white text-slate-700 hover:bg-slate-100; }
        .btn-danger { @apply bg-red-700 text-white hover:bg-red-800; }
        .field {
            @apply block min-h-11 w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-base text-slate-900 focus:border-teal-700 focus:outline-2 focus:outline-teal-700/30 sm:text-sm;
        }
        .field[aria-invalid="true"] { @apply border-red-600; }
        .label { @apply mb-1 block text-sm font-medium text-slate-700; }
        .card { @apply rounded-xl border border-slate-200 bg-white; }
        .link { @apply font-medium text-teal-800 underline-offset-2 hover:underline; }
    }
</style>
