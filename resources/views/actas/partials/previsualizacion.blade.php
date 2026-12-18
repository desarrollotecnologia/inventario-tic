{{-- Diálogo Ver: carga el formato con ?preview=1 y permite imprimir desde el iframe. --}}
<dialog
    id="modal-previsualizar-acta"
    class="h-[min(92vh,56rem)] w-[min(56rem,calc(100%-1.5rem))] rounded-2xl border border-slate-200 bg-white p-0 shadow-xl backdrop:bg-slate-900/50"
>
    <div class="flex h-full flex-col">
        <div class="flex items-center justify-between gap-3 border-b border-slate-200 px-4 py-3">
            <div>
                <h2 class="text-sm font-semibold text-slate-800">Previsualización del acta</h2>
                <p class="text-xs text-slate-500">Así se verá el formato al imprimirlo o guardarlo como PDF.</p>
            </div>
            <div class="flex items-center gap-2">
                <button
                    type="button"
                    data-imprimir-previsualizacion
                    class="rounded-lg bg-brand-green px-3 py-1.5 text-sm font-semibold text-white hover:bg-brand-green-dark"
                >
                    Imprimir / PDF
                </button>
                <button type="button" data-close-dialog class="text-sm font-medium text-slate-500 hover:text-slate-800">Cerrar</button>
            </div>
        </div>
        <iframe
            data-previsualizacion-acta
            title="Previsualización del acta"
            class="h-full w-full flex-1 bg-slate-100"
        ></iframe>
    </div>
</dialog>
