<!-- Tombol Aksesibilitas -->
<button 
    id="accessibility-btn"
    class="fixed bottom-6 right-6 bg-yellow-400 hover:bg-yellow-500 text-blue-900 font-semibold rounded-full p-4 shadow-lg focus:outline-none focus:ring-4 focus:ring-yellow-300 transition-all z-[9999]"
    aria-label="Buka menu aksesibilitas">
    <i class="fa-solid fa-universal-access text-2xl"></i>
</button>

<!-- Panel Aksesibilitas -->
<div 
    id="accessibility-panel"
    class="hidden fixed bottom-20 right-6 bg-white text-gray-900 rounded-xl shadow-2xl w-64 p-4 z-[9999] border border-gray-200">
    
    <h3 class="text-lg font-bold mb-3">Aksesibilitas</h3>

    <button class="access-btn" id="increase-font">🔎 Perbesar Teks</button>
    <button class="access-btn" id="decrease-font">🔍 Perkecil Teks</button>
    <button class="access-btn" id="high-contrast">🌗 Mode Kontras Tinggi</button>
</div>

@push('styles')
<style>
/* Efek animasi muncul */
#accessibility-panel {
    animation: fadeInUp 0.3s ease;
}
@keyframes fadeInUp {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}

/* Tombol dalam panel */
.access-btn {
    display: flex;
    align-items: center;
    gap: 8px;
    width: 100%;
    text-align: left;
    padding: 10px 12px;
    border-radius: 8px;
    margin-bottom: 6px;
    font-size: 14px;
    background: #f9fafb;
    transition: background 0.2s;
}
.access-btn:hover {
    background: #f1f1f1;
}

/* Mode Kontras Tinggi */
.high-contrast {
    background: #000 !important;
    c
