<div id="addModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/65 backdrop-blur-sm p-4">
  <div id="addModalCard" class="w-full max-w-xl bg-white/95 dark:bg-slate-900/95 backdrop-blur-xl rounded-3xl border border-slate-200/80 dark:border-slate-800 shadow-2xl p-6 space-y-4 transition-all duration-200 scale-95 opacity-0">
    <div class="flex items-center justify-between border-b border-slate-200/80 dark:border-slate-800 pb-3">
      <div>
        <span id="addModalTableTag" class="inline-block text-[11px] font-mono px-2.5 py-0.5 rounded-full bg-sky-900/10 text-sky-900 dark:text-sky-300 font-bold mb-1">dashboard</span>
        <h3 id="addModalTitle" class="text-base font-extrabold text-slate-900 dark:text-white">إضافة عنصر</h3>
      </div>
      <button id="closeAddModalBtn" type="button" class="p-2 rounded-xl text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800">✕</button>
    </div>

    <form id="modalAddForm" method="POST" enctype="multipart/form-data" class="space-y-4">
      @csrf
      <input id="modalFormMethod" type="hidden" name="_method" value="PUT" disabled />
      <div id="modalDynamicFields" class="space-y-3.5"></div>
      <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-200/80 dark:border-slate-800">
        <button id="cancelAddModalBtn" type="button" class="px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 text-xs font-bold">إلغاء</button>
        <button id="modalSubmitBtn" type="submit" class="px-5 py-2.5 rounded-xl bg-sky-900 hover:bg-sky-800 text-white text-xs font-extrabold shadow-lg transition-all">حفظ</button>
      </div>
    </form>
  </div>
</div>