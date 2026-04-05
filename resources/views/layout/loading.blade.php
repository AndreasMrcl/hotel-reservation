{{-- Loading Overlay --}}
<div id="loadingOverlay" class="fixed inset-0 bg-black/40 backdrop-blur-sm z-[9999] hidden items-center justify-center">
    <div class="bg-white rounded-2xl p-8 flex flex-col items-center gap-4 shadow-2xl">
        <div class="w-12 h-12 border-4 border-amber-200 border-t-amber-600 rounded-full animate-spin"></div>
        <p class="text-sm font-medium text-gray-600">Memproses data...</p>
    </div>
</div>

<script>
function showLoading() {
    const el = document.getElementById('loadingOverlay');
    el.classList.remove('hidden');
    el.classList.add('flex');
}
function hideLoading() {
    const el = document.getElementById('loadingOverlay');
    el.classList.add('hidden');
    el.classList.remove('flex');
}
</script>
