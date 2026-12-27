<div id="deleteConfirmModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/65 backdrop-blur-sm p-4">
  <div id="deleteConfirmCard" class="w-full max-w-md bg-white/95 dark:bg-slate-900/95 backdrop-blur-xl rounded-3xl border border-slate-200/80 dark:border-slate-800 shadow-2xl p-6 space-y-4 transition-all duration-200 scale-95 opacity-0">
    <div class="flex items-center justify-between">
      <h3 class="text-base font-extrabold text-rose-600 dark:text-rose-400">تأكيد الحذف</h3>
      <button id="closeDeleteConfirmBtn" type="button" class="p-1.5 rounded-lg text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800">✕</button>
    </div>
    <p id="deleteConfirmMessage" class="text-sm text-slate-600 dark:text-slate-300 leading-relaxed">
      هل أنت متأكد من حذف هذا العنصر؟
    </p>
    <div class="flex items-center justify-end gap-2 pt-2">
      <button id="cancelDeleteConfirmBtn" type="button" class="px-4 py-2 rounded-xl border border-slate-200 dark:border-slate-700 text-xs font-bold">إلغاء</button>
      <button id="confirmDeleteActionBtn" type="button" class="px-4 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-extrabold">نعم، احذف</button>
    </div>
  </div>
</div>