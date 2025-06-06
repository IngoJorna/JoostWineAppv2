<x-app-layout>
    <div class="min-h-screen bg-[#1A1A1A]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <!-- Add Wine Button -->
            <div class="mb-8 flex justify-end">
                <a href="{{ route('wines.create') }}" 
                   class="inline-flex items-center px-4 py-2 bg-[#2D2D2D] text-white rounded-lg hover:bg-[#3D3D3D] transition-colors duration-200">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    Add Wine
                </a>
            </div>

            <!-- Search Bar -->
            <div class="mb-8">
                <input 
                    type="text" 
                    id="searchInput"
                    placeholder="Search wines..."
                    class="w-full bg-[#2D2D2D] text-white placeholder-gray-400 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-gray-600 transition-all duration-200"
                >
            </div>

            <div class="space-y-6" id="wineList">
                @foreach($wines as $wine)
                    <div class="wine-item bg-[#2D2D2D] rounded-lg shadow-lg p-6 transform transition-all duration-300 hover:scale-[1.02] hover:shadow-xl">
                        <div class="flex justify-between items-center">
                            <div>
                                <h2 class="text-2xl font-semibold text-white">
                                    <a href="{{ route('wines.show', $wine) }}" class="hover:text-gray-300 transition-colors duration-200">
                                        {{ $wine->Name }}
                                    </a>
                                </h2>
                                <div class="flex items-center mt-1 space-x-4">
                                    <p class="text-gray-300">{{ $wine->Year }}</p>
                                    <div class="flex items-center space-x-2">
                                        <button 
                                            onclick="updateQuantity({{ $wine->WineId }}, -1)"
                                            class="text-gray-300 hover:text-white bg-[#3D3D3D] rounded-full w-6 h-6 flex items-center justify-center transition-colors duration-200">
                                            -
                                        </button>
                                        <span id="quantity-{{ $wine->WineId }}" class="text-gray-300 min-w-[2rem] text-center">
                                            {{ $wine->Quantity }}
                                        </span>
                                        <button 
                                            onclick="updateQuantity({{ $wine->WineId }}, 1)"
                                            class="text-gray-300 hover:text-white bg-[#3D3D3D] rounded-full w-6 h-6 flex items-center justify-center transition-colors duration-200">
                                            +
                                        </button>
                                        <span class="text-gray-400 text-sm">bottles</span>
                                    </div>
                                </div>
                            </div>
                            <div class="text-right">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium
                                    @if($wine->Kind === 'Red') bg-red-900/50 text-red-200
                                    @elseif($wine->Kind === 'White') bg-yellow-900/50 text-yellow-200
                                    @else bg-pink-900/50 text-pink-200
                                    @endif">
                                    {{ $wine->Kind }}
                                </span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        function updateQuantity(wineId, change) {
            const quantityElement = document.getElementById(`quantity-${wineId}`);
            const currentQuantity = parseInt(quantityElement.textContent);
            const newQuantity = Math.max(0, currentQuantity + change);

            fetch(`/wines/${wineId}/quantity`, {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({
                    quantity: newQuantity
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    quantityElement.textContent = data.quantity;
                }
            })
            .catch(error => {
                console.error('Error:', error);
            });
        }

        // Search functionality
        const searchInput = document.getElementById('searchInput');
        const wineList = document.getElementById('wineList');
        const wineItems = document.querySelectorAll('.wine-item');

        searchInput.addEventListener('input', function(e) {
            const searchTerm = e.target.value.toLowerCase();
            
            wineItems.forEach(item => {
                const wineName = item.querySelector('h2').textContent.toLowerCase();
                const wineYear = item.querySelector('.text-gray-300').textContent.toLowerCase();
                const wineKind = item.querySelector('.inline-flex').textContent.toLowerCase();
                
                if (searchTerm === '' || 
                    wineName.includes(searchTerm) || 
                    wineYear.includes(searchTerm) || 
                    wineKind.includes(searchTerm)) {
                    item.style.display = '';
                } else {
                    item.style.display = 'none';
                }
            });
        });
    </script>
    @endpush
</x-app-layout> 