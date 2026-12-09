<div class="p-6 max-w-md mx-auto">
    <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="text-2xl font-bold mb-4">Setup About Page</h2>
        
        @if($status === 'idle')
            <p class="text-gray-600 mb-4">Click the button below to add the welcome_image column to the about_page_settings table.</p>
            <button wire:click="addWelcomeImageColumn" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition">
                Add Column
            </button>
        @elseif($status === 'success')
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-4">
                <p>✓ {{ $message }}</p>
            </div>
            <p class="text-green-600 mb-4">You can now upload welcome images in the <a href="/admin/about-page" class="underline">About Page Settings</a>.</p>
        @elseif($status === 'error')
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-4">
                <p>✗ {{ $message }}</p>
            </div>
            <button wire:click="addWelcomeImageColumn" class="bg-red-600 text-white px-6 py-2 rounded-lg hover:bg-red-700 transition">
                Try Again
            </button>
        @endif
    </div>
</div>
