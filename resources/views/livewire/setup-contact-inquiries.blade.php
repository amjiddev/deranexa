<div class="p-6 max-w-md mx-auto">
    <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="text-2xl font-bold mb-4">Setup Contact Inquiries</h2>
        
        @if($status === 'idle')
            <p class="text-gray-600 mb-4">Click the button below to add the email_subscribed column to the contact_inquiries table.</p>
            <button wire:click="addEmailSubscribedColumn" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition">
                Add Column
            </button>
        @elseif($status === 'success')
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-4">
                <p>✓ {{ $message }}</p>
            </div>
            <p class="text-green-600 mb-4">Email subscription tracking is now enabled. Users can subscribe via the contact form and you can view their subscription status in the <a href="/admin/inquiries/contact" class="underline">Contact Inquiries panel</a>.</p>
        @elseif($status === 'error')
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-4">
                <p>✗ {{ $message }}</p>
            </div>
            <button wire:click="addEmailSubscribedColumn" class="bg-red-600 text-white px-6 py-2 rounded-lg hover:bg-red-700 transition">
                Try Again
            </button>
        @endif
    </div>
</div>
