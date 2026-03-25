<button wire:click="logout" class="text-error w-full text-left flex items-center gap-2 px-3 py-2 text-sm rounded-lg hover:bg-error/10 transition-colors shrink-0">
    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
    <span wire:loading.remove>Sign Out</span>
    <span wire:loading>Signing out...</span>
</button>
