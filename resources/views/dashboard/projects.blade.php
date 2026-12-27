@extends('dashboard.layouts.app')
@section('title', 'إدارة المشاريع')
@section('page_title', 'إدارة المشاريع')
@section('page_subtitle', 'إضافة وتعديل وحذف والبحث في مشاريع صلاح العمري')

@section('content')
  <div id="projectsContainer" class="space-y-5">
    @include('dashboard.layouts.partials.alerts')
    <div class="bg-white dark:bg-slate-900/80 rounded-2xl p-5 border border-slate-200/80 dark:border-white/10 flex flex-wrap items-center justify-between gap-3">
      <button id="addProjectBtn" type="button" class="px-4 py-2.5 rounded-xl bg-navy text-white text-xs font-extrabold">+ إضافة مشروع</button>
      <form id="projectFilterForm" action="{{ route('dashboard.projects.index') }}" method="GET" class="flex flex-wrap gap-2">
        <select name="category_id" class="px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-xs font-bold">
          <option value="">كل التصنيفات</option>
          @foreach ($categories as $cat)
            <option value="{{ $cat->id }}" @selected((string)$categoryId === (string)$cat->id)>{{ $cat->name }}</option>
          @endforeach
        </select>
        <input id="projectSearchInput" type="text" name="search" value="{{ $search }}" placeholder="بحث..." class="px-4 py-2 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-xs" />
        <button type="submit" class="px-4 py-2 rounded-xl bg-sky-900 text-white text-xs font-bold">بحث</button>
      </form>
    </div>

    <div class="bg-white dark:bg-slate-900/80 rounded-2xl border border-slate-200/80 dark:border-white/10 overflow-x-auto">
      <table class="w-full text-right text-xs sm:text-sm">
        <thead class="bg-slate-50 dark:bg-white/5 text-xs font-extrabold">
          <tr>
            <th class="p-3.5">#</th>
            <th class="p-3.5">المشروع</th>
            <th class="p-3.5">التصنيف</th>
            <th class="p-3.5">التقنيات</th>
            <th class="p-3.5 text-center">الإجراءات</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-200/70 dark:divide-white/10">
          @forelse ($projects as $project)
            <tr>
              <td class="p-3.5">{{ $project->id }}</td>
              <td class="p-3.5 font-extrabold">{{ $project->title }}</td>
              <td class="p-3.5">{{ $project->category?->name ?? '—' }}</td>
              <td class="p-3.5 text-xs">{{ implode(', ', $project->technologies ?? []) }}</td>
              <td class="p-3.5 text-center space-x-2 space-x-reverse">
                <button type="button" class="edit-project-btn px-3 py-1.5 rounded-lg border text-xs font-bold"
                  data-title="{{ $project->title }}"
                  data-category-id="{{ $project->category_id }}"
                  data-summary="{{ $project->summary }}"
                  data-description="{{ $project->description }}"
                  data-technologies="{{ implode(', ', $project->technologies ?? []) }}"
                  data-demo-url="{{ $project->demo_url }}"
                  data-repo-url="{{ $project->repo_url }}"
                  data-is-featured="{{ $project->is_featured ? '1' : '0' }}"
                  data-sort-order="{{ $project->sort_order }}"
                  data-update-url="{{ route('dashboard.projects.update', $project) }}">تعديل</button>
                <form class="delete-project-form inline" data-title="{{ $project->title }}" action="{{ route('dashboard.projects.destroy', $project) }}" method="POST">
                  @csrf @method('DELETE')
                  <button type="submit" class="px-3 py-1.5 rounded-lg bg-rose-600/10 text-rose-600 text-xs font-bold">حذف</button>
                </form>
              </td>
            </tr>
          @empty
            <tr><td colspan="5" class="p-8 text-center text-slate-500">لا توجد مشاريع.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
  @include('dashboard.layouts.partials.add-modal')
  @include('dashboard.layouts.partials.confirm-delete-modal')
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
  const categories = @json($categories->map(fn($c) => ['id' => $c->id, 'name' => $c->name]));
  const storeUrl = @json(route('dashboard.projects.store'));
  const indexUrl = @json(route('dashboard.projects.index'));
  const modal = document.getElementById('addModal');
  const card = document.getElementById('addModalCard');
  const form = document.getElementById('modalAddForm');
  const methodEl = document.getElementById('modalFormMethod');
  const fields = document.getElementById('modalDynamicFields');
  let pendingDelete = null;

  const csrf = () => document.querySelector('meta[name="csrf-token"]')?.content || '';

  const renderFields = (v = {}) => {
    const opts = ['<option value="">بدون تصنيف</option>'].concat(
      categories.map(c => `<option value="${c.id}" ${String(v.category_id||'')===String(c.id)?'selected':''}>${c.name}</option>`)
    ).join('');
    fields.innerHTML = `
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
        <input name="title" type="text" required placeholder="عنوان المشروع" value="${v.title||''}" class="px-4 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-800 border text-sm" />
        <select name="category_id" class="px-4 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-800 border text-sm">${opts}</select>
      </div>
      <input name="summary" type="text" placeholder="ملخص قصير" value="${v.summary||''}" class="w-full px-4 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-800 border text-sm" />
      <input name="technologies" type="text" placeholder="Laravel, MySQL, Flutter" value="${v.technologies||''}" class="w-full px-4 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-800 border text-sm" />
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
        <input name="demo_url" type="url" placeholder="رابط المعاينة" value="${v.demo_url||''}" class="px-4 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-800 border text-sm" />
        <input name="repo_url" type="url" placeholder="رابط المستودع" value="${v.repo_url||''}" class="px-4 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-800 border text-sm" />
      </div>
      <input name="image" type="file" accept="image/*" class="w-full text-xs" />
      <textarea name="description" rows="3" placeholder="الوصف التفصيلي" class="w-full px-4 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-800 border text-sm">${v.description||''}</textarea>
    `;
  };

  const openModal = (isEdit, btn = null) => {
    document.getElementById('addModalTitle').textContent = isEdit ? 'تعديل مشروع' : 'إضافة مشروع';
    form.action = isEdit ? btn.dataset.updateUrl : storeUrl;
    methodEl.disabled = !isEdit;
    methodEl.value = 'PUT';
    renderFields(isEdit ? btn.dataset : {});
    modal.classList.remove('hidden'); modal.classList.add('flex');
    requestAnimationFrame(() => card.classList.remove('scale-95','opacity-0'));
  };

  const closeModal = () => {
    card.classList.add('scale-95','opacity-0');
    setTimeout(() => { modal.classList.add('hidden'); modal.classList.remove('flex'); }, 160);
  };

  document.getElementById('addProjectBtn')?.addEventListener('click', () => openModal(false));
  document.getElementById('closeAddModalBtn')?.addEventListener('click', closeModal);
  document.getElementById('cancelAddModalBtn')?.addEventListener('click', closeModal);

  document.addEventListener('click', (e) => {
    const btn = e.target.closest('.edit-project-btn');
    if (btn) openModal(true, btn);
  });

  const refresh = async () => {
    const url = new URL(indexUrl, location.origin);
    url.searchParams.set('partial', '1');
    const res = await fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' } });
    const data = await res.json().catch(() => ({}));
    if (!data.html) return location.reload();
    const doc = new DOMParser().parseFromString(data.html, 'text/html');
    document.getElementById('projectsContainer').innerHTML = doc.getElementById('projectsContainer').innerHTML;
  };

  form?.addEventListener('submit', async (e) => {
    e.preventDefault();
    const res = await fetch(form.action, {
      method: 'POST',
      headers: { 'X-Requested-With': 'XMLHttpRequest', 'X-CSRF-TOKEN': csrf(), 'Accept': 'application/json' },
      body: new FormData(form),
    });
    const data = await res.json().catch(() => ({}));
    if (!res.ok) return window.showToast(data.message || 'تعذر الحفظ', 'error');
    closeModal();
    window.showToast(data.message || 'تم الحفظ', 'success');
    await refresh();
  });

  const delModal = document.getElementById('deleteConfirmModal');
  const delCard = document.getElementById('deleteConfirmCard');
  document.addEventListener('submit', (e) => {
    const f = e.target.closest('.delete-project-form');
    if (!f) return;
    e.preventDefault();
    pendingDelete = f;
    document.getElementById('deleteConfirmMessage').textContent = `حذف المشروع «${f.dataset.title}»؟`;
    delModal.classList.remove('hidden'); delModal.classList.add('flex');
    requestAnimationFrame(() => delCard.classList.remove('scale-95','opacity-0'));
  });

  const closeDel = () => {
    pendingDelete = null;
    delCard.classList.add('scale-95','opacity-0');
    setTimeout(() => { delModal.classList.add('hidden'); delModal.classList.remove('flex'); }, 160);
  };
  document.getElementById('cancelDeleteConfirmBtn')?.addEventListener('click', closeDel);
  document.getElementById('closeDeleteConfirmBtn')?.addEventListener('click', closeDel);
  document.getElementById('confirmDeleteActionBtn')?.addEventListener('click', async () => {
    if (!pendingDelete) return;
    const f = pendingDelete;
    closeDel();
    const res = await fetch(f.action, {
      method: 'POST',
      headers: { 'X-Requested-With': 'XMLHttpRequest', 'X-CSRF-TOKEN': csrf(), 'Accept': 'application/json' },
      body: new FormData(f),
    });
    const data = await res.json().catch(() => ({}));
    if (!res.ok) return window.showToast(data.message || 'تعذر الحذف', 'error');
    window.showToast(data.message || 'تم الحذف', 'success');
    await refresh();
  });
});
</script>
@endpush