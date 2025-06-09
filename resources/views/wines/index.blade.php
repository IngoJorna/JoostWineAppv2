<x-app-layout>
    <div class="min-h-screen bg-[#1A1A1A]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <!-- Search Bar - Desktop Only -->
            <div class="hidden sm:block mb-6">
                <input type="text" id="searchInputDesktop" placeholder="Search wines..." 
                    class="w-full bg-[#3D3D3D] text-white rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-gray-500">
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
                                    <div class="w-px h-4 bg-gray-600"></div>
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

            <!-- Fixed Action Buttons -->
            <div class="fixed bottom-6 left-6 right-6 flex justify-between items-center z-40 md:hidden">
                <!-- Filter Button -->
                <button onclick="openFilterModal()" 
                    class="w-14 h-14 bg-[#722F37] text-white rounded-full shadow-lg hover:bg-[#8B3A44] transition-colors duration-200 flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                    </svg>
                </button>

                <!-- Add Wine Button -->
                <a href="{{ route('wines.create') }}" 
                    class="w-14 h-14 bg-[#722F37] text-white rounded-full shadow-lg hover:bg-[#8B3A44] transition-colors duration-200 flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                </a>
            </div>

            <!-- Desktop Action Buttons -->
            <div class="hidden md:flex justify-end space-x-4 mb-6">
                <!-- Filter Button -->
                <button onclick="openFilterModal()" class="px-4 py-2 bg-[#722F37] text-white rounded-lg hover:bg-[#8B3A44] transition-colors duration-200 flex items-center space-x-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                    </svg>
                    <span>Filter</span>
                </button>
                <a href="{{ route('wines.create') }}" 
                    class="inline-flex items-center px-4 py-2 bg-[#722F37] text-white rounded-lg hover:bg-[#8B3A44] transition-colors duration-200">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    Add Wine
                </a>
            </div>

            <!-- Filter Panel -->
            <div id="filterModal" class="fixed inset-x-0 bottom-0 transform translate-y-full transition-transform duration-300 ease-in-out z-50">
                <!-- Handle Bar -->
                <div class="bg-[#3D3D3D] h-8 rounded-t-2xl flex items-center justify-center cursor-grab active:cursor-grabbing" id="filterHandle">
                    <div class="w-12 h-1 bg-gray-500 rounded-full"></div>
                </div>
                <div class="bg-[#2D2D2D] p-6 max-h-[90vh] overflow-y-auto">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-xl font-semibold text-white">Filter Wines</h3>
                    </div>

                    <form id="filterForm" action="{{ route('wines.index') }}" method="GET" class="space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Basic Filters -->
                            <div>
                                <label for="year" class="block text-sm font-medium text-gray-300">Year</label>
                                <input type="number" name="year" id="year" value="{{ request('year') }}" min="1900" max="{{ date('Y') + 1 }}"
                                    class="mt-1 block w-full bg-[#3D3D3D] text-white rounded-md border-gray-600 focus:border-gray-500 focus:ring-gray-500">
                            </div>

                            <div>
                                <label for="kind" class="block text-sm font-medium text-gray-300">Kind</label>
                                <select name="kind" id="kind"
                                    class="mt-1 block w-full bg-[#3D3D3D] text-white rounded-md border-gray-600 focus:border-gray-500 focus:ring-gray-500">
                                    <option value="">All Kinds</option>
                                    <option value="Red" {{ request('kind') == 'Red' ? 'selected' : '' }}>Red</option>
                                    <option value="White" {{ request('kind') == 'White' ? 'selected' : '' }}>White</option>
                                    <option value="Rose" {{ request('kind') == 'Rose' ? 'selected' : '' }}>Rose</option>
                                </select>
                            </div>

                            <div>
                                <label for="type" class="block text-sm font-medium text-gray-300">Type</label>
                                <select name="type" id="type"
                                    class="mt-1 block w-full bg-[#3D3D3D] text-white rounded-md border-gray-600 focus:border-gray-500 focus:ring-gray-500">
                                    <option value="">All Types</option>
                                    <option value="Standard" {{ request('type') == 'Standard' ? 'selected' : '' }}>Standard</option>
                                    <option value="Dessert" {{ request('type') == 'Dessert' ? 'selected' : '' }}>Dessert</option>
                                    <option value="Port" {{ request('type') == 'Port' ? 'selected' : '' }}>Port</option>
                                    <option value="Sparkling" {{ request('type') == 'Sparkling' ? 'selected' : '' }}>Sparkling</option>
                                </select>
                            </div>

                            <!-- Additional Filters -->
                            <div>
                                <label for="winery" class="block text-sm font-medium text-gray-300">Winery</label>
                                <input type="text" name="winery" id="winery" value="{{ request('winery') }}"
                                    class="mt-1 block w-full bg-[#3D3D3D] text-white rounded-md border-gray-600 focus:border-gray-500 focus:ring-gray-500">
                            </div>

                            <div>
                                <label for="grape" class="block text-sm font-medium text-gray-300">Grape</label>
                                <input type="text" name="grape" id="grape" value="{{ request('grape') }}"
                                    class="mt-1 block w-full bg-[#3D3D3D] text-white rounded-md border-gray-600 focus:border-gray-500 focus:ring-gray-500">
                            </div>

                            <div>
                                <label for="region" class="block text-sm font-medium text-gray-300">Region</label>
                                <input type="text" name="region" id="region" value="{{ request('region') }}"
                                    class="mt-1 block w-full bg-[#3D3D3D] text-white rounded-md border-gray-600 focus:border-gray-500 focus:ring-gray-500">
                            </div>

                            <div>
                                <label for="country" class="block text-sm font-medium text-gray-300">Country</label>
                                <input type="text" name="country" id="country" value="{{ request('country') }}"
                                    class="mt-1 block w-full bg-[#3D3D3D] text-white rounded-md border-gray-600 focus:border-gray-500 focus:ring-gray-500">
                            </div>

                            <div>
                                <label for="storage" class="block text-sm font-medium text-gray-300">Storage</label>
                                <select name="storage" id="storage"
                                    class="mt-1 block w-full bg-[#3D3D3D] text-white rounded-md border-gray-600 focus:border-gray-500 focus:ring-gray-500">
                                    <option value="">All Storage Types</option>
                                    <option value="Standard" {{ request('storage') == 'Standard' ? 'selected' : '' }}>Standard</option>
                                    <option value="Preserve" {{ request('storage') == 'Preserve' ? 'selected' : '' }}>Preserve</option>
                                    <option value="Archive" {{ request('storage') == 'Archive' ? 'selected' : '' }}>Archive</option>
                                </select>
                            </div>

                            <div>
                                <label for="price_min" class="block text-sm font-medium text-gray-300">Min Price</label>
                                <input type="number" name="price_min" id="price_min" value="{{ request('price_min') }}" step="0.01" min="0"
                                    class="mt-1 block w-full bg-[#3D3D3D] text-white rounded-md border-gray-600 focus:border-gray-500 focus:ring-gray-500">
                            </div>

                            <div>
                                <label for="price_max" class="block text-sm font-medium text-gray-300">Max Price</label>
                                <input type="number" name="price_max" id="price_max" value="{{ request('price_max') }}" step="0.01" min="0"
                                    class="mt-1 block w-full bg-[#3D3D3D] text-white rounded-md border-gray-600 focus:border-gray-500 focus:ring-gray-500">
                            </div>
                        </div>

                        <!-- Filter Actions -->
                        <div class="flex justify-end space-x-4 mt-6">
                            <button type="button" onclick="resetFilters()"
                                class="px-4 py-2 bg-[#3D3D3D] text-white rounded-lg hover:bg-[#4D4D4D] transition-colors duration-200">
                                Reset
                            </button>
                            <button type="submit"
                                class="px-4 py-2 bg-[#4CAF50] text-white rounded-lg hover:bg-[#45a049] transition-colors duration-200">
                                Apply Filters
                            </button>
                        </div>
                    </form>
                </div>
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
        const searchInputDesktop = document.getElementById('searchInputDesktop');
        const searchInputMobile = document.getElementById('searchInput');
        const wineList = document.getElementById('wineList');
        const wineItems = document.querySelectorAll('.wine-item');

        function handleSearch(searchTerm) {
            searchTerm = searchTerm.toLowerCase();
            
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
        }

        if (searchInputDesktop) {
            searchInputDesktop.addEventListener('input', function(e) {
                handleSearch(e.target.value);
            });
        }

        if (searchInputMobile) {
            searchInputMobile.addEventListener('input', function(e) {
                handleSearch(e.target.value);
            });
        }

        // Draggable filter panel functionality
        const filterModal = document.getElementById('filterModal');
        const filterHandle = document.getElementById('filterHandle');
        let startY;
        let startHeight;

        filterHandle.addEventListener('mousedown', initDrag);
        filterHandle.addEventListener('touchstart', initDrag);

        function initDrag(e) {
            e.preventDefault();
            startY = e.type === 'mousedown' ? e.clientY : e.touches[0].clientY;
            startHeight = filterModal.offsetHeight;
            
            document.addEventListener('mousemove', drag);
            document.addEventListener('touchmove', drag);
            document.addEventListener('mouseup', stopDrag);
            document.addEventListener('touchend', stopDrag);
        }

        function drag(e) {
            const currentY = e.type === 'mousemove' ? e.clientY : e.touches[0].clientY;
            const deltaY = startY - currentY;
            const newHeight = startHeight + deltaY;
            
            // Limit the height between 200px and 90vh
            const minHeight = 200;
            const maxHeight = window.innerHeight * 0.9;
            
            if (newHeight >= minHeight && newHeight <= maxHeight) {
                filterModal.style.height = `${newHeight}px`;
            }
        }

        function stopDrag() {
            document.removeEventListener('mousemove', drag);
            document.removeEventListener('touchmove', drag);
            document.removeEventListener('mouseup', stopDrag);
            document.removeEventListener('touchend', stopDrag);
        }

        function openFilterModal() {
            const modal = document.getElementById('filterModal');
            modal.classList.remove('translate-y-full');
            // Reset height when opening
            modal.style.height = 'auto';
            document.addEventListener('click', handleClickOutside);
        }

        function closeFilterModal() {
            const modal = document.getElementById('filterModal');
            modal.classList.add('translate-y-full');
            document.removeEventListener('click', handleClickOutside);
        }

        function handleClickOutside(event) {
            const modal = document.getElementById('filterModal');
            const filterButton = document.querySelector('button[onclick="openFilterModal()"]');
            const handle = document.getElementById('filterHandle');
            
            // Check if click is outside the modal and not on the filter button or handle
            if (!modal.contains(event.target) && !filterButton.contains(event.target) && !handle.contains(event.target)) {
                closeFilterModal();
            }
        }

        function resetFilters() {
            const form = document.getElementById('filterForm');
            form.reset();
        }
    </script>
    @endpush
</x-app-layout> 