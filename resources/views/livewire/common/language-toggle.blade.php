<div class="flex items-center gap-2">
    <button wire:click="switchLanguage('en')"
        class="px-3 py-1 rounded text-sm font-medium transition-colors {{ $currentLang === 'en' ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }}">
        English
    </button>
    <button wire:click="switchLanguage('ar')"
        class="px-3 py-1 rounded text-sm font-medium transition-colors {{ $currentLang === 'ar' ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }}">
        العربية
    </button>
</div>

<script>
    document.addEventListener('livewire:init', () => {
        Livewire.on('language-changed', (event) => {
            // Reload page to apply RTL/LTR changes
            window.location.reload();
        });
    });
</script>
