<x-app-layout>
    <div class="min-h-screen bg-[#1A1A1A]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <!-- Desktop Header with Search and Actions -->
            <div class="hidden sm:flex items-center justify-between mb-6 space-x-4">
                <!-- Search Bar -->
                <div class="flex-1">
                    <input type="text" id="searchInputDesktop" placeholder="Search wines..." 
                        class="w-full bg-[#3D3D3D] text-white rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-gray-500">
                </div>
                
                <!-- Action Buttons -->
                <div class="flex items-center space-x-4">
                    <!-- Add Wine Button -->
                    <a href="{{ route('wines.create') }}" 
                        class="px-4 py-2 bg-[#722F37] text-white rounded-lg hover:bg-[#8B3A44] transition-colors duration-200 flex items-center space-x-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                        <span>Add Wine</span>
                    </a>
                </div>
            </div>

            <!-- Desktop Layout -->
            <div class="hidden sm:flex space-x-6">
                <!-- Filters Sidebar -->
                <div class="w-80 flex-shrink-0">
                    <div class="bg-[#2D2D2D] rounded-lg p-6 sticky top-24">
                        <div class="flex justify-between items-center mb-6">
                            <h3 class="text-xl font-semibold text-white">Filters</h3>
                            <button onclick="resetFilters()" class="text-gray-400 hover:text-white text-sm">
                                Clear Filters
                            </button>
                        </div>

                        <form id="filterForm" action="{{ route('wines.index') }}" method="GET" class="space-y-6">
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
                        </form>
                    </div>
                </div>

                <!-- Wine List -->
                <div class="flex-1">
                    <div class="space-y-6" id="wineList">
                        @foreach($wines as $wine)
                            <div class="wine-item bg-[#2D2D2D] rounded-lg shadow-lg p-6 transform transition-all duration-300 hover:scale-[1.02] hover:shadow-xl"
                                data-year="{{ $wine->Year }}"
                                data-kind="{{ $wine->Kind }}"
                                data-type="{{ $wine->Type }}"
                                data-winery="{{ $wine->Winery }}"
                                data-grape="{{ $wine->Grape }}"
                                data-region="{{ $wine->Region }}"
                                data-country="{{ $wine->Country }}"
                                data-storage="{{ $wine->Storage }}"
                                data-price="{{ $wine->Price }}">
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
                </div>
            </div>

            <!-- Mobile Layout -->
            <div class="sm:hidden">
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

            <!-- Filter Panel - Mobile Only -->
            <div id="filterModal" class="fixed inset-x-0 bottom-0 transform translate-y-full transition-transform duration-300 ease-in-out z-50 sm:hidden">
                <!-- Handle Bar -->
                <div class="bg-[#3D3D3D] h-8 rounded-t-2xl flex items-center justify-center cursor-grab active:cursor-grabbing" id="filterHandle">
                    <div class="w-12 h-1 bg-gray-500 rounded-full"></div>
                </div>
                <div class="bg-[#2D2D2D] p-6 max-h-[90vh] overflow-y-auto">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-xl font-semibold text-white">Filter Wines</h3>
                        <button onclick="resetFilters()" class="text-gray-400 hover:text-white text-sm">
                            Clear Filters
                        </button>
                    </div>

                    <form id="mobileFilterForm" action="{{ route('wines.index') }}" method="GET" class="space-y-6">
                        <!-- Basic Filters -->
                        <div>
                            <label for="mobile_year" class="block text-sm font-medium text-gray-300">Year</label>
                            <input type="number" name="year" id="mobile_year" value="{{ request('year') }}" min="1900" max="{{ date('Y') + 1 }}"
                                class="mt-1 block w-full bg-[#3D3D3D] text-white rounded-md border-gray-600 focus:border-gray-500 focus:ring-gray-500">
                        </div>

                        <div>
                            <label for="mobile_kind" class="block text-sm font-medium text-gray-300">Kind</label>
                            <select name="kind" id="mobile_kind"
                                class="mt-1 block w-full bg-[#3D3D3D] text-white rounded-md border-gray-600 focus:border-gray-500 focus:ring-gray-500">
                                <option value="">All Kinds</option>
                                <option value="Red" {{ request('kind') == 'Red' ? 'selected' : '' }}>Red</option>
                                <option value="White" {{ request('kind') == 'White' ? 'selected' : '' }}>White</option>
                                <option value="Rose" {{ request('kind') == 'Rose' ? 'selected' : '' }}>Rose</option>
                            </select>
                        </div>

                        <div>
                            <label for="mobile_type" class="block text-sm font-medium text-gray-300">Type</label>
                            <select name="type" id="mobile_type"
                                class="mt-1 block w-full bg-[#3D3D3D] text-white rounded-md border-gray-600 focus:border-gray-500 focus:ring-gray-500">
                                <option value="">All Types</option>
                                <option value="Standard" {{ request('type') == 'Standard' ? 'selected' : '' }}>Standard</option>
                                <option value="Dessert" {{ request('type') == 'Dessert' ? 'selected' : '' }}>Dessert</option>
                                <option value="Sparkling" {{ request('type') == 'Sparkling' ? 'selected' : '' }}>Sparkling</option>
                            </select>
                        </div>

                        <!-- Additional Filters -->
                        <div>
                            <label for="mobile_winery" class="block text-sm font-medium text-gray-300">Winery</label>
                            <input type="text" name="winery" id="mobile_winery" value="{{ request('winery') }}"
                                class="mt-1 block w-full bg-[#3D3D3D] text-white rounded-md border-gray-600 focus:border-gray-500 focus:ring-gray-500">
                        </div>

                        <div>
                            <label for="mobile_grape" class="block text-sm font-medium text-gray-300">Grape</label>
                            <input type="text" name="grape" id="mobile_grape" value="{{ request('grape') }}"
                                class="mt-1 block w-full bg-[#3D3D3D] text-white rounded-md border-gray-600 focus:border-gray-500 focus:ring-gray-500">
                        </div>

                        <div>
                            <label for="mobile_region" class="block text-sm font-medium text-gray-300">Region</label>
                            <input type="text" name="region" id="mobile_region" value="{{ request('region') }}"
                                class="mt-1 block w-full bg-[#3D3D3D] text-white rounded-md border-gray-600 focus:border-gray-500 focus:ring-gray-500">
                        </div>

                        <div>
                            <label for="mobile_country" class="block text-sm font-medium text-gray-300">Country</label>
                            <input type="text" name="country" id="mobile_country" value="{{ request('country') }}"
                                class="mt-1 block w-full bg-[#3D3D3D] text-white rounded-md border-gray-600 focus:border-gray-500 focus:ring-gray-500">
                        </div>

                        <div>
                            <label for="mobile_storage" class="block text-sm font-medium text-gray-300">Storage</label>
                            <select name="storage" id="mobile_storage"
                                class="mt-1 block w-full bg-[#3D3D3D] text-white rounded-md border-gray-600 focus:border-gray-500 focus:ring-gray-500">
                                <option value="">All Storage Types</option>
                                <option value="Standard" {{ request('storage') == 'Standard' ? 'selected' : '' }}>Standard</option>
                                <option value="Preserve" {{ request('storage') == 'Preserve' ? 'selected' : '' }}>Preserve</option>
                                <option value="Archive" {{ request('storage') == 'Archive' ? 'selected' : '' }}>Archive</option>
                            </select>
                        </div>

                        <div>
                            <label for="mobile_price_min" class="block text-sm font-medium text-gray-300">Min Price</label>
                            <input type="number" name="price_min" id="mobile_price_min" value="{{ request('price_min') }}" step="0.01" min="0"
                                class="mt-1 block w-full bg-[#3D3D3D] text-white rounded-md border-gray-600 focus:border-gray-500 focus:ring-gray-500">
                        </div>

                        <div>
                            <label for="mobile_price_max" class="block text-sm font-medium text-gray-300">Max Price</label>
                            <input type="number" name="price_max" id="mobile_price_max" value="{{ request('price_max') }}" step="0.01" min="0"
                                class="mt-1 block w-full bg-[#3D3D3D] text-white rounded-md border-gray-600 focus:border-gray-500 focus:ring-gray-500">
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

        // Search and Filter functionality
        const searchInputDesktop = document.getElementById('searchInputDesktop');
        const searchInputMobile = document.getElementById('searchInput');
        const wineList = document.getElementById('wineList');
        const wineItems = document.querySelectorAll('.wine-item');

        function handleFilter() {
            const filters = {
                year: document.getElementById('year')?.value || '',
                kind: document.getElementById('kind')?.value || '',
                type: document.getElementById('type')?.value || '',
                winery: document.getElementById('winery')?.value || '',
                grape: document.getElementById('grape')?.value || '',
                region: document.getElementById('region')?.value || '',
                country: document.getElementById('country')?.value || '',
                storage: document.getElementById('storage')?.value || '',
                price_min: document.getElementById('price_min')?.value || '',
                price_max: document.getElementById('price_max')?.value || '',
                search: searchInputDesktop?.value || searchInputMobile?.value || ''
            };
            
            wineItems.forEach(item => {
                const wineName = item.querySelector('h2').textContent.toLowerCase();
                const searchTerm = filters.search.toLowerCase();
                
                // Check if wine matches search term
                const matchesSearch = filters.search === '' || 
                    wineName.includes(searchTerm) || 
                    item.dataset.year?.toLowerCase().includes(searchTerm) || 
                    item.dataset.kind?.toLowerCase().includes(searchTerm) ||
                    item.dataset.winery?.toLowerCase().includes(searchTerm) ||
                    item.dataset.grape?.toLowerCase().includes(searchTerm) ||
                    item.dataset.region?.toLowerCase().includes(searchTerm) ||
                    item.dataset.country?.toLowerCase().includes(searchTerm);
                
                // Check if wine matches all active filters
                const matchesYear = filters.year === '' || item.dataset.year === filters.year;
                const matchesKind = filters.kind === '' || item.dataset.kind === filters.kind;
                const matchesType = filters.type === '' || item.dataset.type === filters.type;
                const matchesWinery = filters.winery === '' || 
                    item.dataset.winery?.toLowerCase().includes(filters.winery.toLowerCase());
                const matchesGrape = filters.grape === '' || 
                    item.dataset.grape?.toLowerCase().includes(filters.grape.toLowerCase());
                const matchesRegion = filters.region === '' || 
                    item.dataset.region?.toLowerCase().includes(filters.region.toLowerCase());
                const matchesCountry = filters.country === '' || 
                    item.dataset.country?.toLowerCase().includes(filters.country.toLowerCase());
                const matchesStorage = filters.storage === '' || item.dataset.storage === filters.storage;
                
                // Price range check
                const price = parseFloat(item.dataset.price) || 0;
                const priceMin = parseFloat(filters.price_min) || 0;
                const priceMax = parseFloat(filters.price_max) || Infinity;
                const matchesPrice = price >= priceMin && price <= priceMax;
                
                // Show item if it matches all active filters
                if (matchesSearch && 
                    matchesYear && 
                    matchesKind && 
                    matchesType && 
                    matchesWinery && 
                    matchesGrape && 
                    matchesRegion && 
                    matchesCountry && 
                    matchesStorage && 
                    matchesPrice) {
                    item.style.display = '';
                } else {
                    item.style.display = 'none';
                }
            });
        }

        // Add event listeners for all filter inputs
        function addFilterListeners() {
            const filterInputs = document.querySelectorAll('#filterForm input, #filterForm select, #mobileFilterForm input, #mobileFilterForm select');
            filterInputs.forEach(input => {
                input.addEventListener('change', handleFilter);
                input.addEventListener('input', handleFilter);
            });
        }

        if (searchInputDesktop) {
            searchInputDesktop.addEventListener('input', handleFilter);
        }

        if (searchInputMobile) {
            searchInputMobile.addEventListener('input', handleFilter);
        }

        // Initialize filter listeners
        addFilterListeners();

        function resetFilters() {
            // Clear desktop filters
            const form = document.getElementById('filterForm');
            if (form) {
                // Reset all inputs
                form.querySelectorAll('input').forEach(input => {
                    input.value = '';
                });
                // Reset all selects to first option (usually "All")
                form.querySelectorAll('select').forEach(select => {
                    select.selectedIndex = 0;
                });
                handleFilter(); // Update the list immediately
            }

            // Clear mobile filters
            const mobileForm = document.getElementById('mobileFilterForm');
            if (mobileForm) {
                // Reset all inputs
                mobileForm.querySelectorAll('input').forEach(input => {
                    input.value = '';
                });
                // Reset all selects to first option (usually "All")
                mobileForm.querySelectorAll('select').forEach(select => {
                    select.selectedIndex = 0;
                });
                handleFilter(); // Update the list immediately
            }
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
            modal.style.height = 'auto';
            document.addEventListener('click', handleClickOutside);
        }

        function handleClickOutside(e) {
            const modal = document.getElementById('filterModal');
            const handle = document.getElementById('filterHandle');
            const filterButton = document.querySelector('button[onclick="openFilterModal()"]');
            
            // Check if click is outside the modal and not on the filter button or handle
            if (!modal.contains(e.target) && !filterButton.contains(e.target) && !handle.contains(e.target)) {
                modal.classList.add('translate-y-full');
                document.removeEventListener('click', handleClickOutside);
            }
        }
    </script>
    @endpush
</x-app-layout> 