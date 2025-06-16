<x-app-layout>
    <div class="min-h-screen bg-[#1A1A1A]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
            <!-- Desktop Header with Search and Actions -->
            <div class="hidden sm:flex items-center justify-between mb-6 space-x-4">
                <!-- Search Bar -->
                <div class="flex-1">
                    <input type="text" id="searchInputDesktop" placeholder="Search wines..." 
                        class="w-full bg-[#3D3D3D] text-white rounded-lg px-4 py-2 border border-gray-600 focus:outline-none focus:ring-[#722F37] focus:border-[#722F37]">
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
                    <div class="bg-[#2D2D2D] rounded-lg shadow-lg p-6 sticky top-24">
                        <div class="flex justify-between items-center mb-6">
                            <h3 class="text-xl font-semibold text-white">Filters</h3>
                            <button onclick="resetFilters()" class="text-gray-400 hover:text-white text-sm">
                                Clear Filters
                            </button>
                        </div>

                        <form id="filterForm" action="{{ route('wines.index') }}" method="GET" class="space-y-6">
                            <!-- Sorting Controls -->
                            <div class="border-b border-gray-600 pb-4 mb-6">
                                <h4 class="text-lg font-medium text-gray-200 mb-4">Sort By</h4>
                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <label for="sort_by" class="block text-sm font-medium text-gray-300">Category</label>
                                        <select name="sort_by" id="sort_by" onchange="updateSortDirectionOptions()"
                                            class="mt-1 block w-full bg-[#3D3D3D] text-white rounded-md border-gray-600 focus:border-gray-500 focus:ring-gray-500">
                                            <option value="">None</option>
                                            <option value="Name" {{ request('sort_by') == 'Name' ? 'selected' : '' }}>Name</option>
                                            <option value="Year" {{ request('sort_by') == 'Year' ? 'selected' : '' }}>Year</option>
                                            <option value="Winery" {{ request('sort_by') == 'Winery' ? 'selected' : '' }}>Winery</option>
                                            <option value="Grape" {{ request('sort_by') == 'Grape' ? 'selected' : '' }}>Grape</option>
                                            <option value="Region" {{ request('sort_by') == 'Region' ? 'selected' : '' }}>Region</option>
                                            <option value="Country" {{ request('sort_by') == 'Country' ? 'selected' : '' }}>Country</option>
                                            <option value="Price" {{ request('sort_by') == 'Price' ? 'selected' : '' }}>Price</option>
                                            <option value="Quantity" {{ request('sort_by') == 'Quantity' ? 'selected' : '' }}>Quantity</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label for="sort_direction" class="block text-sm font-medium text-gray-300">Direction</label>
                                        <select name="sort_direction" id="sort_direction"
                                            class="mt-1 block w-full bg-[#3D3D3D] text-white rounded-md border-gray-600 focus:border-gray-500 focus:ring-gray-500">
                                            <option value="">None</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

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
                    <!-- Active Filters Tags -->
                    <div class="flex items-center gap-2 mb-4">
                        <div id="activeFiltersList" class="flex flex-wrap gap-2">
                        </div>
                        <button onclick="resetFilters()" class="text-gray-400 hover:text-white text-sm whitespace-nowrap hidden" id="clearFiltersButton">
                            Clear Filters
                        </button>
                    </div>

                    <div class="space-y-6" id="wineList">
                        @foreach($wines as $wine)
                            <div class="wine-item bg-transparent rounded-lg transform transition-all duration-300 hover:scale-[1.02] hover:shadow-xl"
                                data-wine-id="{{ $wine->WineId }}"
                                data-year="{{ $wine->Year }}"
                                data-kind="{{ $wine->Kind }}"
                                data-type="{{ $wine->Type }}"
                                data-winery="{{ $wine->Winery }}"
                                data-grape="{{ $wine->Grape }}"
                                data-region="{{ $wine->Region }}"
                                data-country="{{ $wine->Country }}"
                                data-storage="{{ $wine->Storage }}"
                                data-price="{{ $wine->Price }}">
                                <div class="flex justify-between items-center cursor-pointer" onclick="toggleWineDetails(this)">
                                    <div>
                                        <h2 class="text-2xl font-semibold text-white">
                                            {{ $wine->Name }}
                                        </h2>
                                        <div class="flex items-center mt-1 space-x-4">
                                            <p class="text-gray-300">{{ $wine->Year }}</p>
                                            <div class="w-px h-4 bg-gray-600"></div>
                                            <div class="flex items-center space-x-2">
                                                <button 
                                                    onclick="event.stopPropagation(); updateQuantity({{ $wine->WineId }}, -1)"
                                                    class="text-gray-300 hover:text-white bg-[#3D3D3D] rounded-full w-6 h-6 flex items-center justify-center transition-colors duration-200">
                                                    -
                                                </button>
                                                <span id="quantity-{{ $wine->WineId }}" class="text-gray-300 min-w-[2rem] text-center">
                                                    {{ $wine->Quantity }}
                                                </span>
                                                <button 
                                                    onclick="event.stopPropagation(); updateQuantity({{ $wine->WineId }}, 1)"
                                                    class="text-gray-300 hover:text-white bg-[#3D3D3D] rounded-full w-6 h-6 flex items-center justify-center transition-colors duration-200">
                                                    +
                                                </button>
                                                <span class="text-gray-400 text-sm">bottles</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="flex items-center space-x-4">
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium
                                            @if($wine->Storage === 'Preserve') bg-gray-900/50 text-gray-200
                                            @elseif($wine->Storage === 'Archive') bg-blue-900/50 text-blue-200
                                            @elseif($wine->Kind === 'Red') bg-red-900/50 text-red-200
                                            @elseif($wine->Kind === 'White') bg-yellow-900/50 text-yellow-200
                                            @else bg-pink-900/50 text-pink-200
                                            @endif">
                                            @if($wine->Storage === 'Preserve' || $wine->Storage === 'Archive')
                                                {{ $wine->Storage }}
                                            @else
                                                {{ $wine->Kind }}
                                            @endif
                                        </span>
                                        <svg class="w-5 h-5 text-gray-400 transform transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                        </svg>
                                    </div>
                                </div>
                                <div class="wine-details hidden mt-4 pt-4 border-t border-gray-700 overflow-hidden ease-in-out" style="max-height: 0; opacity: 0; transform: translateY(-10px); transition: all 0.3s ease-in-out, max-height 0.4s ease-in-out;">
                                    <form class="wine-edit-form" data-wine-id="{{ $wine->WineId }}" onsubmit="return handleWineUpdate(event)">
                                        <div class="edit-mode hidden">
                                            <div class="grid grid-cols-2 gap-6 text-sm">
                                                <!-- Name - full length -->
                                                <div class="col-span-2 p-4 bg-[#3D3D3D]/50 rounded-lg border border-gray-600/50 hover:bg-[#3D3D3D]/70 transition-colors duration-200">
                                                    <span class="block font-medium text-gray-200 mb-1.5">Name</span>
                                                    <input type="text" name="Name" value="{{ $wine->Name }}" required class="w-full bg-[#2D2D2D] text-white rounded-md border-gray-600 focus:border-gray-500 focus:ring-gray-500">
                                                </div>
                                                
                                                <!-- Year, Quantity -->
                                                <div class="p-4 bg-[#3D3D3D]/50 rounded-lg border border-gray-600/50 hover:bg-[#3D3D3D]/70 transition-colors duration-200">
                                                    <span class="block font-medium text-gray-200 mb-1.5">Year</span>
                                                    <input type="number" name="Year" value="{{ $wine->Year }}" required min="1900" max="{{ date('Y') + 1 }}" class="w-full bg-[#2D2D2D] text-white rounded-md border-gray-600 focus:border-gray-500 focus:ring-gray-500">
                                                </div>
                                                
                                                <div class="p-4 bg-[#3D3D3D]/50 rounded-lg border border-gray-600/50 hover:bg-[#3D3D3D]/70 transition-colors duration-200">
                                                    <span class="block font-medium text-gray-200 mb-1.5">Quantity</span>
                                                    <input type="number" name="Quantity" value="{{ $wine->Quantity }}" required min="0" class="w-full bg-[#2D2D2D] text-white rounded-md border-gray-600 focus:border-gray-500 focus:ring-gray-500">
                                                </div>
                                                
                                                <!-- Kind, Price -->
                                                <div class="p-4 bg-[#3D3D3D]/50 rounded-lg border border-gray-600/50 hover:bg-[#3D3D3D]/70 transition-colors duration-200">
                                                    <span class="block font-medium text-gray-200 mb-1.5">Kind</span>
                                                    <select name="Kind" required class="w-full bg-[#2D2D2D] text-white rounded-md border-gray-600 focus:border-gray-500 focus:ring-gray-500">
                                                        <option value="">Select Kind</option>
                                                        <option value="Red" {{ $wine->Kind == 'Red' ? 'selected' : '' }}>Red</option>
                                                        <option value="White" {{ $wine->Kind == 'White' ? 'selected' : '' }}>White</option>
                                                        <option value="Rose" {{ $wine->Kind == 'Rose' ? 'selected' : '' }}>Rose</option>
                                                    </select>
                                                </div>
                                                
                                                <div class="p-4 bg-[#3D3D3D]/50 rounded-lg border border-gray-600/50 hover:bg-[#3D3D3D]/70 transition-colors duration-200">
                                                    <span class="block font-medium text-gray-200 mb-1.5">Price</span>
                                                    <input type="number" step="0.01" name="Price" value="{{ $wine->Price }}" class="w-full bg-[#2D2D2D] text-white rounded-md border-gray-600 focus:border-gray-500 focus:ring-gray-500">
                                                </div>
                                                
                                                <!-- Winery - full length -->
                                                <div class="col-span-2 p-4 bg-[#3D3D3D]/50 rounded-lg border border-gray-600/50 hover:bg-[#3D3D3D]/70 transition-colors duration-200">
                                                    <span class="block font-medium text-gray-200 mb-1.5">Winery</span>
                                                    <input type="text" name="Winery" value="{{ $wine->Winery }}" class="w-full bg-[#2D2D2D] text-white rounded-md border-gray-600 focus:border-gray-500 focus:ring-gray-500">
                                                </div>
                                                
                                                <!-- Grape - full length -->
                                                <div class="col-span-2 p-4 bg-[#3D3D3D]/50 rounded-lg border border-gray-600/50 hover:bg-[#3D3D3D]/70 transition-colors duration-200">
                                                    <span class="block font-medium text-gray-200 mb-1.5">Grape</span>
                                                    <input type="text" name="Grape" value="{{ $wine->Grape }}" class="w-full bg-[#2D2D2D] text-white rounded-md border-gray-600 focus:border-gray-500 focus:ring-gray-500">
                                                </div>
                                                
                                                <!-- Type, Storage -->
                                                <div class="p-4 bg-[#3D3D3D]/50 rounded-lg border border-gray-600/50 hover:bg-[#3D3D3D]/70 transition-colors duration-200">
                                                    <span class="block font-medium text-gray-200 mb-1.5">Type</span>
                                                    <select name="Type" class="w-full bg-[#2D2D2D] text-white rounded-md border-gray-600 focus:border-gray-500 focus:ring-gray-500">
                                                        <option value="">Select Type</option>
                                                        <option value="Standard" {{ $wine->Type == 'Standard' ? 'selected' : '' }}>Standard</option>
                                                        <option value="Dessert" {{ $wine->Type == 'Dessert' ? 'selected' : '' }}>Dessert</option>
                                                        <option value="Sparkling" {{ $wine->Type == 'Sparkling' ? 'selected' : '' }}>Sparkling</option>
                                                    </select>
                                                </div>
                                                
                                                <div class="p-4 bg-[#3D3D3D]/50 rounded-lg border border-gray-600/50 hover:bg-[#3D3D3D]/70 transition-colors duration-200">
                                                    <span class="block font-medium text-gray-200 mb-1.5">Storage</span>
                                                    <select name="Storage" class="w-full bg-[#2D2D2D] text-white rounded-md border-gray-600 focus:border-gray-500 focus:ring-gray-500">
                                                        <option value="Standard" {{ $wine->Storage == 'Standard' ? 'selected' : '' }}>Standard</option>
                                                        <option value="Preserve" {{ $wine->Storage == 'Preserve' ? 'selected' : '' }}>Preserve</option>
                                                        <option value="Archive" {{ $wine->Storage == 'Archive' ? 'selected' : '' }}>Archive</option>
                                                    </select>
                                                </div>
                                                
                                                <!-- Region, Country -->
                                                <div class="p-4 bg-[#3D3D3D]/50 rounded-lg border border-gray-600/50 hover:bg-[#3D3D3D]/70 transition-colors duration-200">
                                                    <span class="block font-medium text-gray-200 mb-1.5">Region</span>
                                                    <input type="text" name="Region" value="{{ $wine->Region }}" class="w-full bg-[#2D2D2D] text-white rounded-md border-gray-600 focus:border-gray-500 focus:ring-gray-500">
                                                </div>
                                                
                                                <div class="p-4 bg-[#3D3D3D]/50 rounded-lg border border-gray-600/50 hover:bg-[#3D3D3D]/70 transition-colors duration-200">
                                                    <span class="block font-medium text-gray-200 mb-1.5">Country</span>
                                                    <input type="text" name="Country" value="{{ $wine->Country }}" class="w-full bg-[#2D2D2D] text-white rounded-md border-gray-600 focus:border-gray-500 focus:ring-gray-500">
                                                </div>
                                                
                                                <!-- Comment - full length -->
                                                <div class="col-span-2 p-4 bg-[#3D3D3D]/50 rounded-lg border border-gray-600/50 hover:bg-[#3D3D3D]/70 transition-colors duration-200">
                                                    <span class="block font-medium text-gray-200 mb-1.5">Comment</span>
                                                    <textarea name="Comment" rows="3" class="w-full bg-[#2D2D2D] text-white rounded-md border-gray-600 focus:border-gray-500 focus:ring-gray-500">{{ $wine->Comment }}</textarea>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="view-mode grid grid-cols-2 gap-6 text-sm">
                                            <!-- Grape field spans 2 columns -->
                                            <div class="col-span-2 p-4 bg-[#3D3D3D]/50 rounded-lg border border-gray-600/50 hover:bg-[#3D3D3D]/70 transition-colors duration-200">
                                                <span class="block font-medium text-gray-200 mb-1.5">Grape</span>
                                                <span class="text-gray-300">{{ $wine->Grape ?: '-' }}</span>
                                            </div>

                                            <!-- Regular single-column fields -->
                                            <div class="p-4 bg-[#3D3D3D]/50 rounded-lg border border-gray-600/50 hover:bg-[#3D3D3D]/70 transition-colors duration-200">
                                                <span class="block font-medium text-gray-200 mb-1.5">Type</span>
                                                <span class="text-gray-300">{{ $wine->Type ?: '-' }}</span>
                                            </div>

                                            <div class="p-4 bg-[#3D3D3D]/50 rounded-lg border border-gray-600/50 hover:bg-[#3D3D3D]/70 transition-colors duration-200">
                                                <span class="block font-medium text-gray-200 mb-1.5">Storage</span>
                                                <span class="text-gray-300">{{ $wine->Storage ?: '-' }}</span>
                                            </div>

                                            <div class="p-4 bg-[#3D3D3D]/50 rounded-lg border border-gray-600/50 hover:bg-[#3D3D3D]/70 transition-colors duration-200">
                                                <span class="block font-medium text-gray-200 mb-1.5">Price</span>
                                                <span class="text-gray-300">{{ $wine->Price ? '€' . number_format($wine->Price, 2) : '-' }}</span>
                                            </div>

                                            <div class="p-4 bg-[#3D3D3D]/50 rounded-lg border border-gray-600/50 hover:bg-[#3D3D3D]/70 transition-colors duration-200">
                                                <span class="block font-medium text-gray-200 mb-1.5">Winery</span>
                                                <span class="text-gray-300">{{ $wine->Winery ?: '-' }}</span>
                                            </div>

                                            <div class="p-4 bg-[#3D3D3D]/50 rounded-lg border border-gray-600/50 hover:bg-[#3D3D3D]/70 transition-colors duration-200">
                                                <span class="block font-medium text-gray-200 mb-1.5">Region</span>
                                                <span class="text-gray-300">{{ $wine->Region ?: '-' }}</span>
                                            </div>

                                            <div class="p-4 bg-[#3D3D3D]/50 rounded-lg border border-gray-600/50 hover:bg-[#3D3D3D]/70 transition-colors duration-200">
                                                <span class="block font-medium text-gray-200 mb-1.5">Country</span>
                                                <span class="text-gray-300">{{ $wine->Country ?: '-' }}</span>
                                            </div>

                                            <!-- Comment field spans 2 columns -->
                                            <div class="col-span-2 p-4 bg-[#3D3D3D]/50 rounded-lg border border-gray-600/50 hover:bg-[#3D3D3D]/70 transition-colors duration-200">
                                                <span class="block font-medium text-gray-200 mb-1.5">Comment</span>
                                                <span class="text-gray-300">{{ $wine->Comment ?: '-' }}</span>
                                            </div>
                                        </div>
                                        <div class="mt-4 flex justify-end space-x-4 hidden md:flex">
                                            <button type="button" onclick="toggleEditMode(this.closest('.wine-edit-form'))" class="edit-button px-4 py-2 bg-[#722F37] text-white rounded-lg hover:bg-[#8B3A44] transition-colors duration-200 flex items-center space-x-2">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                </svg>
                                                <span>Edit Wine</span>
                                            </button>
                                            <div class="edit-mode-buttons hidden space-x-4">
                                                <button type="submit" class="save-button px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors duration-200 flex items-center space-x-2">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                                    </svg>
                                                    <span>Save</span>
                                                </button>
                                                <button type="button" onclick="cancelEdit(this.closest('.wine-edit-form'))" class="cancel-button px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition-colors duration-200 flex items-center space-x-2">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                                    </svg>
                                                    <span>Cancel</span>
                                                </button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Mobile Layout -->
            <div class="sm:hidden">


                <!-- Active Filters Tags -->
                <div class="flex items-center gap-2 mb-4">
                    <div id="mobileActiveFiltersList" class="flex flex-wrap gap-2">
                    </div>
                    <button onclick="resetFilters()" class="text-gray-400 hover:text-white text-sm whitespace-nowrap hidden" id="mobileClearFiltersButton">
                        Clear Filters
                    </button>
                </div>

                <div class="space-y-6" id="mobileWineList">
                    @foreach($wines as $wine)
                        <div class="wine-item bg-transparent rounded-lg transform transition-all duration-300 hover:scale-[1.02] hover:shadow-xl opacity-0 translate-y-4 animate-fade-in-up"
                            data-wine-id="{{ $wine->WineId }}"
                            data-year="{{ $wine->Year }}"
                            data-kind="{{ $wine->Kind }}"
                            data-type="{{ $wine->Type }}"
                            data-winery="{{ $wine->Winery }}"
                            data-grape="{{ $wine->Grape }}"
                            data-region="{{ $wine->Region }}"
                            data-country="{{ $wine->Country }}"
                            data-storage="{{ $wine->Storage }}"
                            data-price="{{ $wine->Price }}">
                            <div class="flex justify-between items-center cursor-pointer" onclick="toggleWineDetails(this)">
                                <div>
                                    <h2 class="text-2xl font-semibold text-white">
                                        {{ $wine->Name }}
                                    </h2>
                                    <div class="flex items-center mt-1 space-x-4">
                                        <p class="text-gray-300">{{ $wine->Year }}</p>
                                        <div class="w-px h-4 bg-gray-600"></div>
                                        <div class="flex items-center space-x-2">
                                            <button 
                                                onclick="event.stopPropagation(); updateQuantity({{ $wine->WineId }}, -1)"
                                                class="text-gray-300 hover:text-white bg-[#3D3D3D] rounded-full w-6 h-6 flex items-center justify-center transition-colors duration-200">
                                                -
                                            </button>
                                            <span id="quantity-{{ $wine->WineId }}" class="text-gray-300 min-w-[2rem] text-center">
                                                {{ $wine->Quantity }}
                                            </span>
                                            <button 
                                                onclick="event.stopPropagation(); updateQuantity({{ $wine->WineId }}, 1)"
                                                class="text-gray-300 hover:text-white bg-[#3D3D3D] rounded-full w-6 h-6 flex items-center justify-center transition-colors duration-200">
                                                +
                                            </button>
                                            <span class="text-gray-400 text-sm">bottles</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="flex items-center space-x-4">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium
                                        @if($wine->Storage === 'Preserve') bg-gray-900/50 text-gray-200
                                        @elseif($wine->Storage === 'Archive') bg-blue-900/50 text-blue-200
                                        @elseif($wine->Kind === 'Red') bg-red-900/50 text-red-200
                                        @elseif($wine->Kind === 'White') bg-yellow-900/50 text-yellow-200
                                        @else bg-pink-900/50 text-pink-200
                                        @endif">
                                        @if($wine->Storage === 'Preserve' || $wine->Storage === 'Archive')
                                            {{ $wine->Storage }}
                                        @else
                                            {{ $wine->Kind }}
                                        @endif
                                    </span>
                                    <svg class="w-5 h-5 text-gray-400 transform transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                    </svg>
                                </div>
                            </div>
                            <div class="wine-details hidden mt-4 pt-4 border-t border-gray-700 overflow-hidden ease-in-out" style="max-height: 0; opacity: 0; transform: translateY(-10px); transition: all 0.3s ease-in-out, max-height 0.4s ease-in-out;">
                                <form class="wine-edit-form" data-wine-id="{{ $wine->WineId }}" onsubmit="return handleWineUpdate(event)">
                                    <div class="edit-mode hidden">
                                        <div class="grid grid-cols-2 gap-6 text-sm">
                                            <!-- Name - full length -->
                                            <div class="col-span-2 p-4 bg-[#3D3D3D]/50 rounded-lg border border-gray-600/50 hover:bg-[#3D3D3D]/70 transition-colors duration-200">
                                                <span class="block font-medium text-gray-200 mb-1.5">Name</span>
                                                <input type="text" name="Name" value="{{ $wine->Name }}" required class="w-full bg-[#2D2D2D] text-white rounded-md border-gray-600 focus:border-gray-500 focus:ring-gray-500">
                                            </div>
                                            
                                            <!-- Year, Quantity -->
                                            <div class="p-4 bg-[#3D3D3D]/50 rounded-lg border border-gray-600/50 hover:bg-[#3D3D3D]/70 transition-colors duration-200">
                                                <span class="block font-medium text-gray-200 mb-1.5">Year</span>
                                                <input type="number" name="Year" value="{{ $wine->Year }}" required min="1900" max="{{ date('Y') + 1 }}" class="w-full bg-[#2D2D2D] text-white rounded-md border-gray-600 focus:border-gray-500 focus:ring-gray-500">
                                            </div>
                                            
                                            <div class="p-4 bg-[#3D3D3D]/50 rounded-lg border border-gray-600/50 hover:bg-[#3D3D3D]/70 transition-colors duration-200">
                                                <span class="block font-medium text-gray-200 mb-1.5">Quantity</span>
                                                <input type="number" name="Quantity" value="{{ $wine->Quantity }}" required min="0" class="w-full bg-[#2D2D2D] text-white rounded-md border-gray-600 focus:border-gray-500 focus:ring-gray-500">
                                            </div>
                                            
                                            <!-- Kind, Price -->
                                            <div class="p-4 bg-[#3D3D3D]/50 rounded-lg border border-gray-600/50 hover:bg-[#3D3D3D]/70 transition-colors duration-200">
                                                <span class="block font-medium text-gray-200 mb-1.5">Kind</span>
                                                <select name="Kind" required class="w-full bg-[#2D2D2D] text-white rounded-md border-gray-600 focus:border-gray-500 focus:ring-gray-500">
                                                    <option value="">Select Kind</option>
                                                    <option value="Red" {{ $wine->Kind == 'Red' ? 'selected' : '' }}>Red</option>
                                                    <option value="White" {{ $wine->Kind == 'White' ? 'selected' : '' }}>White</option>
                                                    <option value="Rose" {{ $wine->Kind == 'Rose' ? 'selected' : '' }}>Rose</option>
                                                </select>
                                            </div>
                                            
                                            <div class="p-4 bg-[#3D3D3D]/50 rounded-lg border border-gray-600/50 hover:bg-[#3D3D3D]/70 transition-colors duration-200">
                                                <span class="block font-medium text-gray-200 mb-1.5">Price</span>
                                                <input type="number" step="0.01" name="Price" value="{{ $wine->Price }}" class="w-full bg-[#2D2D2D] text-white rounded-md border-gray-600 focus:border-gray-500 focus:ring-gray-500">
                                            </div>
                                            
                                            <!-- Winery - full length -->
                                            <div class="col-span-2 p-4 bg-[#3D3D3D]/50 rounded-lg border border-gray-600/50 hover:bg-[#3D3D3D]/70 transition-colors duration-200">
                                                <span class="block font-medium text-gray-200 mb-1.5">Winery</span>
                                                <input type="text" name="Winery" value="{{ $wine->Winery }}" class="w-full bg-[#2D2D2D] text-white rounded-md border-gray-600 focus:border-gray-500 focus:ring-gray-500">
                                            </div>
                                            
                                            <!-- Grape - full length -->
                                            <div class="col-span-2 p-4 bg-[#3D3D3D]/50 rounded-lg border border-gray-600/50 hover:bg-[#3D3D3D]/70 transition-colors duration-200">
                                                <span class="block font-medium text-gray-200 mb-1.5">Grape</span>
                                                <input type="text" name="Grape" value="{{ $wine->Grape }}" class="w-full bg-[#2D2D2D] text-white rounded-md border-gray-600 focus:border-gray-500 focus:ring-gray-500">
                                            </div>
                                            
                                            <!-- Type, Storage -->
                                            <div class="p-4 bg-[#3D3D3D]/50 rounded-lg border border-gray-600/50 hover:bg-[#3D3D3D]/70 transition-colors duration-200">
                                                <span class="block font-medium text-gray-200 mb-1.5">Type</span>
                                                <select name="Type" class="w-full bg-[#2D2D2D] text-white rounded-md border-gray-600 focus:border-gray-500 focus:ring-gray-500">
                                                    <option value="">Select Type</option>
                                                    <option value="Standard" {{ $wine->Type == 'Standard' ? 'selected' : '' }}>Standard</option>
                                                    <option value="Dessert" {{ $wine->Type == 'Dessert' ? 'selected' : '' }}>Dessert</option>
                                                    <option value="Sparkling" {{ $wine->Type == 'Sparkling' ? 'selected' : '' }}>Sparkling</option>
                                                </select>
                                            </div>
                                            
                                            <div class="p-4 bg-[#3D3D3D]/50 rounded-lg border border-gray-600/50 hover:bg-[#3D3D3D]/70 transition-colors duration-200">
                                                <span class="block font-medium text-gray-200 mb-1.5">Storage</span>
                                                <select name="Storage" class="w-full bg-[#2D2D2D] text-white rounded-md border-gray-600 focus:border-gray-500 focus:ring-gray-500">
                                                    <option value="Standard" {{ $wine->Storage == 'Standard' ? 'selected' : '' }}>Standard</option>
                                                    <option value="Preserve" {{ $wine->Storage == 'Preserve' ? 'selected' : '' }}>Preserve</option>
                                                    <option value="Archive" {{ $wine->Storage == 'Archive' ? 'selected' : '' }}>Archive</option>
                                                </select>
                                            </div>
                                            
                                            <!-- Region, Country -->
                                            <div class="p-4 bg-[#3D3D3D]/50 rounded-lg border border-gray-600/50 hover:bg-[#3D3D3D]/70 transition-colors duration-200">
                                                <span class="block font-medium text-gray-200 mb-1.5">Region</span>
                                                <input type="text" name="Region" value="{{ $wine->Region }}" class="w-full bg-[#2D2D2D] text-white rounded-md border-gray-600 focus:border-gray-500 focus:ring-gray-500">
                                            </div>
                                            
                                            <div class="p-4 bg-[#3D3D3D]/50 rounded-lg border border-gray-600/50 hover:bg-[#3D3D3D]/70 transition-colors duration-200">
                                                <span class="block font-medium text-gray-200 mb-1.5">Country</span>
                                                <input type="text" name="Country" value="{{ $wine->Country }}" class="w-full bg-[#2D2D2D] text-white rounded-md border-gray-600 focus:border-gray-500 focus:ring-gray-500">
                                            </div>
                                            
                                            <!-- Comment - full length -->
                                            <div class="col-span-2 p-4 bg-[#3D3D3D]/50 rounded-lg border border-gray-600/50 hover:bg-[#3D3D3D]/70 transition-colors duration-200">
                                                <span class="block font-medium text-gray-200 mb-1.5">Comment</span>
                                                <textarea name="Comment" rows="3" class="w-full bg-[#2D2D2D] text-white rounded-md border-gray-600 focus:border-gray-500 focus:ring-gray-500">{{ $wine->Comment }}</textarea>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="view-mode grid grid-cols-2 gap-6 text-sm">
                                        <!-- Grape field spans 2 columns -->
                                        <div class="col-span-2 p-4 bg-[#3D3D3D]/50 rounded-lg border border-gray-600/50 hover:bg-[#3D3D3D]/70 transition-colors duration-200">
                                            <span class="block font-medium text-gray-200 mb-1.5">Grape</span>
                                            <span class="text-gray-300">{{ $wine->Grape ?: '-' }}</span>
                                        </div>

                                        <!-- Regular single-column fields -->
                                        <div class="p-4 bg-[#3D3D3D]/50 rounded-lg border border-gray-600/50 hover:bg-[#3D3D3D]/70 transition-colors duration-200">
                                            <span class="block font-medium text-gray-200 mb-1.5">Type</span>
                                            <span class="text-gray-300">{{ $wine->Type ?: '-' }}</span>
                                        </div>

                                        <div class="p-4 bg-[#3D3D3D]/50 rounded-lg border border-gray-600/50 hover:bg-[#3D3D3D]/70 transition-colors duration-200">
                                            <span class="block font-medium text-gray-200 mb-1.5">Storage</span>
                                            <span class="text-gray-300">{{ $wine->Storage ?: '-' }}</span>
                                        </div>

                                        <div class="p-4 bg-[#3D3D3D]/50 rounded-lg border border-gray-600/50 hover:bg-[#3D3D3D]/70 transition-colors duration-200">
                                            <span class="block font-medium text-gray-200 mb-1.5">Price</span>
                                            <span class="text-gray-300">{{ $wine->Price ? '€' . number_format($wine->Price, 2) : '-' }}</span>
                                        </div>

                                        <div class="p-4 bg-[#3D3D3D]/50 rounded-lg border border-gray-600/50 hover:bg-[#3D3D3D]/70 transition-colors duration-200">
                                            <span class="block font-medium text-gray-200 mb-1.5">Winery</span>
                                            <span class="text-gray-300">{{ $wine->Winery ?: '-' }}</span>
                                        </div>

                                        <div class="p-4 bg-[#3D3D3D]/50 rounded-lg border border-gray-600/50 hover:bg-[#3D3D3D]/70 transition-colors duration-200">
                                            <span class="block font-medium text-gray-200 mb-1.5">Region</span>
                                            <span class="text-gray-300">{{ $wine->Region ?: '-' }}</span>
                                        </div>

                                        <div class="p-4 bg-[#3D3D3D]/50 rounded-lg border border-gray-600/50 hover:bg-[#3D3D3D]/70 transition-colors duration-200">
                                            <span class="block font-medium text-gray-200 mb-1.5">Country</span>
                                            <span class="text-gray-300">{{ $wine->Country ?: '-' }}</span>
                                        </div>

                                        <!-- Comment field spans 2 columns -->
                                        <div class="col-span-2 p-4 bg-[#3D3D3D]/50 rounded-lg border border-gray-600/50 hover:bg-[#3D3D3D]/70 transition-colors duration-200">
                                            <span class="block font-medium text-gray-200 mb-1.5">Comment</span>
                                            <span class="text-gray-300">{{ $wine->Comment ?: '-' }}</span>
                                        </div>
                                    </div>
                                    <!-- Only show edit buttons on desktop -->
                                    <div class="mt-4 flex justify-end space-x-4 hidden md:flex">
                                        <button type="button" onclick="toggleEditMode(this.closest('.wine-edit-form'))" class="edit-button px-4 py-2 bg-[#722F37] text-white rounded-lg hover:bg-[#8B3A44] transition-colors duration-200 flex items-center space-x-2">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                            <span>Edit Wine</span>
                                        </button>
                                        <div class="edit-mode-buttons hidden space-x-4">
                                            <button type="submit" class="save-button px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors duration-200 flex items-center space-x-2">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                                </svg>
                                                <span>Save</span>
                                            </button>
                                            <button type="button" onclick="cancelEdit(this.closest('.wine-edit-form'))" class="cancel-button px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition-colors duration-200 flex items-center space-x-2">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                                </svg>
                                                <span>Cancel</span>
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Filter Panel - Mobile Only -->
            <div id="filterModal" class="fixed bottom-6 left-6 transform scale-0 opacity-0 transition-all duration-400 ease-out z-50 sm:hidden origin-bottom-left">
                <div id="filterPanel" class="bg-[#722F37] p-4 w-[calc(100vw-3rem)] rounded-2xl shadow-2xl touch-none backdrop-blur-sm border border-[#8B3A44]/30">

                    <div class="flex justify-between items-center mb-4">
                        <div class="flex items-center space-x-2">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                            </svg>
                            <span class="text-white font-semibold">Filters</span>
                        </div>
                        <div class="flex items-center space-x-4">
                            <button id="collapseButton" onclick="toggleFilterCollapse()" class="text-gray-200 hover:text-white transition-transform duration-300">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </button>
                            <button onclick="closeFilterModal()" class="text-gray-200 hover:text-white">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <div id="filterContent" class="transition-all duration-300 ease-in-out">
                        <form id="mobileFilterForm" action="{{ route('wines.index') }}" method="GET" class="space-y-4">
                            <!-- Sorting Controls -->
                            <div class="border-b border-[#8B3A44] pb-4 mb-4">
                                <h4 class="text-lg font-medium text-gray-200 mb-3">Sort By</h4>
                                <div class="grid grid-cols-2 gap-3">
                                    <div class="filter-input opacity-0 translate-y-4 transition-all duration-300 ease-out">
                                        <label for="mobile_sort_by" class="block text-sm font-medium text-gray-300">Category</label>
                                        <select name="sort_by" id="mobile_sort_by" onchange="updateMobileSortDirectionOptions()"
                                            class="mt-1 block w-full bg-[#8B3A44] text-white rounded-md border-[#722F37] focus:border-[#722F37] focus:ring-[#722F37] transition-all duration-200 ease-in-out focus:scale-105"
                                            <option value="">None</option>
                                            <option value="Name" {{ request('sort_by') == 'Name' ? 'selected' : '' }}>Name</option>
                                            <option value="Year" {{ request('sort_by') == 'Year' ? 'selected' : '' }}>Year</option>
                                            <option value="Winery" {{ request('sort_by') == 'Winery' ? 'selected' : '' }}>Winery</option>
                                            <option value="Grape" {{ request('sort_by') == 'Grape' ? 'selected' : '' }}>Grape</option>
                                            <option value="Region" {{ request('sort_by') == 'Region' ? 'selected' : '' }}>Region</option>
                                            <option value="Country" {{ request('sort_by') == 'Country' ? 'selected' : '' }}>Country</option>
                                            <option value="Price" {{ request('sort_by') == 'Price' ? 'selected' : '' }}>Price</option>
                                            <option value="Quantity" {{ request('sort_by') == 'Quantity' ? 'selected' : '' }}>Quantity</option>
                                        </select>
                                    </div>
                                    <div class="filter-input opacity-0 translate-y-4 transition-all duration-200">
                                        <label for="mobile_sort_direction" class="block text-sm font-medium text-gray-300">Direction</label>
                                        <select name="sort_direction" id="mobile_sort_direction"
                                            class="mt-1 block w-full bg-[#8B3A44] text-white rounded-md border-[#722F37] focus:border-[#722F37] focus:ring-[#722F37]">
                                            <option value="">None</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <!-- Grid Layout for Filters -->
                            <div class="grid grid-cols-2 gap-3">
                                <!-- Year -->
                                <div class="filter-input opacity-0 translate-y-4 transition-all duration-200">
                                    <label for="mobile_year" class="block text-sm font-medium text-gray-300">Year</label>
                                    <input type="number" name="year" id="mobile_year" value="{{ request('year') }}" min="1900" max="{{ date('Y') + 1 }}"
                                        class="mt-1 block w-full bg-[#8B3A44] text-white rounded-md border-[#722F37] focus:border-[#722F37] focus:ring-[#722F37] placeholder-gray-400">
                                </div>

                                <!-- Kind -->
                                <div class="filter-input opacity-0 translate-y-4 transition-all duration-200">
                                    <label for="mobile_kind" class="block text-sm font-medium text-gray-300">Kind</label>
                                    <select name="kind" id="mobile_kind"
                                        class="mt-1 block w-full bg-[#8B3A44] text-white rounded-md border-[#722F37] focus:border-[#722F37] focus:ring-[#722F37]">
                                        <option value="">All Kinds</option>
                                        <option value="Red" {{ request('kind') == 'Red' ? 'selected' : '' }}>Red</option>
                                        <option value="White" {{ request('kind') == 'White' ? 'selected' : '' }}>White</option>
                                        <option value="Rose" {{ request('kind') == 'Rose' ? 'selected' : '' }}>Rose</option>
                                    </select>
                                </div>

                                <!-- Type -->
                                <div class="filter-input opacity-0 translate-y-4 transition-all duration-200">
                                    <label for="mobile_type" class="block text-sm font-medium text-gray-300">Type</label>
                                    <select name="type" id="mobile_type"
                                        class="mt-1 block w-full bg-[#8B3A44] text-white rounded-md border-[#722F37] focus:border-[#722F37] focus:ring-[#722F37]">
                                        <option value="">All Types</option>
                                        <option value="Standard" {{ request('type') == 'Standard' ? 'selected' : '' }}>Standard</option>
                                        <option value="Dessert" {{ request('type') == 'Dessert' ? 'selected' : '' }}>Dessert</option>
                                        <option value="Sparkling" {{ request('type') == 'Sparkling' ? 'selected' : '' }}>Sparkling</option>
                                    </select>
                                </div>

                                <!-- Storage -->
                                <div class="filter-input opacity-0 translate-y-4 transition-all duration-200">
                                    <label for="mobile_storage" class="block text-sm font-medium text-gray-300">Storage</label>
                                    <select name="storage" id="mobile_storage"
                                        class="mt-1 block w-full bg-[#8B3A44] text-white rounded-md border-[#722F37] focus:border-[#722F37] focus:ring-[#722F37]">
                                        <option value="">All Storage</option>
                                        <option value="Standard" {{ request('storage') == 'Standard' ? 'selected' : '' }}>Standard</option>
                                        <option value="Preserve" {{ request('storage') == 'Preserve' ? 'selected' : '' }}>Preserve</option>
                                        <option value="Archive" {{ request('storage') == 'Archive' ? 'selected' : '' }}>Archive</option>
                                    </select>
                                </div>

                                <!-- Winery -->
                                <div class="filter-input opacity-0 translate-y-4 transition-all duration-200">
                                    <label for="mobile_winery" class="block text-sm font-medium text-gray-300">Winery</label>
                                    <input type="text" name="winery" id="mobile_winery" value="{{ request('winery') }}"
                                        class="mt-1 block w-full bg-[#8B3A44] text-white rounded-md border-[#722F37] focus:border-[#722F37] focus:ring-[#722F37] placeholder-gray-400">
                                </div>

                                <!-- Grape -->
                                <div class="filter-input opacity-0 translate-y-4 transition-all duration-200">
                                    <label for="mobile_grape" class="block text-sm font-medium text-gray-300">Grape</label>
                                    <input type="text" name="grape" id="mobile_grape" value="{{ request('grape') }}"
                                        class="mt-1 block w-full bg-[#8B3A44] text-white rounded-md border-[#722F37] focus:border-[#722F37] focus:ring-[#722F37] placeholder-gray-400">
                                </div>

                                <!-- Region -->
                                <div class="filter-input opacity-0 translate-y-4 transition-all duration-200">
                                    <label for="mobile_region" class="block text-sm font-medium text-gray-300">Region</label>
                                    <input type="text" name="region" id="mobile_region" value="{{ request('region') }}"
                                        class="mt-1 block w-full bg-[#8B3A44] text-white rounded-md border-[#722F37] focus:border-[#722F37] focus:ring-[#722F37] placeholder-gray-400">
                                </div>

                                <!-- Country -->
                                <div class="filter-input opacity-0 translate-y-4 transition-all duration-200">
                                    <label for="mobile_country" class="block text-sm font-medium text-gray-300">Country</label>
                                    <input type="text" name="country" id="mobile_country" value="{{ request('country') }}"
                                        class="mt-1 block w-full bg-[#8B3A44] text-white rounded-md border-[#722F37] focus:border-[#722F37] focus:ring-[#722F37] placeholder-gray-400">
                                </div>

                                <!-- Price Range -->
                                <div class="col-span-2 grid grid-cols-2 gap-3">
                                    <div class="filter-input opacity-0 translate-y-4 transition-all duration-200">
                                        <label for="mobile_price_min" class="block text-sm font-medium text-gray-300">Min Price</label>
                                        <input type="number" name="price_min" id="mobile_price_min" value="{{ request('price_min') }}" step="0.01" min="0"
                                            class="mt-1 block w-full bg-[#8B3A44] text-white rounded-md border-[#722F37] focus:border-[#722F37] focus:ring-[#722F37] placeholder-gray-400">
                                    </div>
                                    <div class="filter-input opacity-0 translate-y-4 transition-all duration-200">
                                        <label for="mobile_price_max" class="block text-sm font-medium text-gray-300">Max Price</label>
                                        <input type="number" name="price_max" id="mobile_price_max" value="{{ request('price_max') }}" step="0.01" min="0"
                                            class="mt-1 block w-full bg-[#8B3A44] text-white rounded-md border-[#722F37] focus:border-[#722F37] focus:ring-[#722F37] placeholder-gray-400">
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Create Panel - Mobile Only -->
            <div id="createModal" class="fixed bottom-6 right-6 transform scale-0 opacity-0 transition-all duration-400 ease-out z-50 sm:hidden origin-bottom-right">
                <div id="createPanel" class="bg-[#722F37] p-4 w-[calc(100vw-3rem)] rounded-2xl shadow-2xl touch-none backdrop-blur-sm border border-[#8B3A44]/30">
                    <div class="flex justify-between items-center mb-4">
                        <div class="flex items-center space-x-2">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                            </svg>
                            <span class="text-white font-semibold">Create Wine</span>
                        </div>
                        <button onclick="closeCreateModal()" class="text-gray-200 hover:text-white">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>

                    <div id="createContent" class="transition-all duration-300 ease-in-out">
                        <form id="createWineForm" action="{{ route('wines.store') }}" method="POST" class="space-y-4">
                            @csrf
                            <!-- Grid Layout for Form Fields -->
                            <div class="grid grid-cols-2 gap-3">
                                <!-- Name -->
                                <div class="col-span-2 create-input opacity-0 translate-y-4 transition-all duration-200">
                                    <label for="Name" class="block text-sm font-medium text-gray-300">Name *</label>
                                    <input type="text" name="Name" id="Name" required
                                        class="mt-1 block w-full bg-[#8B3A44] text-white rounded-md border-[#722F37] focus:border-[#722F37] focus:ring-[#722F37] placeholder-gray-400">
                                </div>

                                <!-- Year -->
                                <div class="create-input opacity-0 translate-y-4 transition-all duration-200">
                                    <label for="Year" class="block text-sm font-medium text-gray-300">Year *</label>
                                    <input type="number" name="Year" id="Year" required min="1900" max="{{ date('Y') + 1 }}"
                                        class="mt-1 block w-full bg-[#8B3A44] text-white rounded-md border-[#722F37] focus:border-[#722F37] focus:ring-[#722F37] placeholder-gray-400">
                                </div>

                                <!-- Kind -->
                                <div class="create-input opacity-0 translate-y-4 transition-all duration-200">
                                    <label for="Kind" class="block text-sm font-medium text-gray-300">Kind *</label>
                                    <select name="Kind" id="Kind" required
                                        class="mt-1 block w-full bg-[#8B3A44] text-white rounded-md border-[#722F37] focus:border-[#722F37] focus:ring-[#722F37]">
                                        <option value="">Select Kind</option>
                                        <option value="Red">Red</option>
                                        <option value="White">White</option>
                                        <option value="Rose">Rose</option>
                                    </select>
                                </div>

                                <!-- Price -->
                                <div class="create-input opacity-0 translate-y-4 transition-all duration-200">
                                    <label for="Price" class="block text-sm font-medium text-gray-300">Price</label>
                                    <input type="number" name="Price" id="Price" step="0.01" min="0"
                                        class="mt-1 block w-full bg-[#8B3A44] text-white rounded-md border-[#722F37] focus:border-[#722F37] focus:ring-[#722F37] placeholder-gray-400">
                                </div>

                                <!-- Quantity -->
                                <div class="create-input opacity-0 translate-y-4 transition-all duration-200">
                                    <label for="Quantity" class="block text-sm font-medium text-gray-300">Quantity *</label>
                                    <input type="number" name="Quantity" id="Quantity" required min="0"
                                        class="mt-1 block w-full bg-[#8B3A44] text-white rounded-md border-[#722F37] focus:border-[#722F37] focus:ring-[#722F37] placeholder-gray-400">
                                </div>

                                <!-- Type -->
                                <div class="create-input opacity-0 translate-y-4 transition-all duration-200">
                                    <label for="Type" class="block text-sm font-medium text-gray-300">Type</label>
                                    <select name="Type" id="Type"
                                        class="mt-1 block w-full bg-[#8B3A44] text-white rounded-md border-[#722F37] focus:border-[#722F37] focus:ring-[#722F37]">
                                        <option value="">Select Type</option>
                                        <option value="Standard">Standard</option>
                                        <option value="Dessert">Dessert</option>
                                        <option value="Sparkling">Sparkling</option>
                                    </select>
                                </div>

                                <!-- Storage -->
                                <div class="create-input opacity-0 translate-y-4 transition-all duration-200">
                                    <label for="Storage" class="block text-sm font-medium text-gray-300">Storage</label>
                                    <select name="Storage" id="Storage"
                                        class="mt-1 block w-full bg-[#8B3A44] text-white rounded-md border-[#722F37] focus:border-[#722F37] focus:ring-[#722F37]">
                                        <option value="">Select Storage</option>
                                        <option value="Standard">Standard</option>
                                        <option value="Preserve">Preserve</option>
                                        <option value="Archive">Archive</option>
                                    </select>
                                </div>

                                <!-- Winery -->
                                <div class="create-input opacity-0 translate-y-4 transition-all duration-200">
                                    <label for="Winery" class="block text-sm font-medium text-gray-300">Winery</label>
                                    <input type="text" name="Winery" id="Winery"
                                        class="mt-1 block w-full bg-[#8B3A44] text-white rounded-md border-[#722F37] focus:border-[#722F37] focus:ring-[#722F37] placeholder-gray-400">
                                </div>

                                <!-- Grape -->
                                <div class="create-input opacity-0 translate-y-4 transition-all duration-200">
                                    <label for="Grape" class="block text-sm font-medium text-gray-300">Grape</label>
                                    <input type="text" name="Grape" id="Grape"
                                        class="mt-1 block w-full bg-[#8B3A44] text-white rounded-md border-[#722F37] focus:border-[#722F37] focus:ring-[#722F37] placeholder-gray-400">
                                </div>

                                <!-- Country -->
                                <div class="create-input opacity-0 translate-y-4 transition-all duration-200">
                                    <label for="Country" class="block text-sm font-medium text-gray-300">Country</label>
                                    <input type="text" name="Country" id="Country"
                                        class="mt-1 block w-full bg-[#8B3A44] text-white rounded-md border-[#722F37] focus:border-[#722F37] focus:ring-[#722F37] placeholder-gray-400">
                                </div>

                                <!-- Region -->
                                <div class="create-input opacity-0 translate-y-4 transition-all duration-200">
                                    <label for="Region" class="block text-sm font-medium text-gray-300">Region</label>
                                    <input type="text" name="Region" id="Region"
                                        class="mt-1 block w-full bg-[#8B3A44] text-white rounded-md border-[#722F37] focus:border-[#722F37] focus:ring-[#722F37] placeholder-gray-400">
                                </div>

                                <!-- Comment -->
                                <div class="col-span-2 create-input opacity-0 translate-y-4 transition-all duration-200">
                                    <label for="Comment" class="block text-sm font-medium text-gray-300">Comment</label>
                                    <textarea name="Comment" id="Comment" rows="3"
                                        class="mt-1 block w-full bg-[#8B3A44] text-white rounded-md border-[#722F37] focus:border-[#722F37] focus:ring-[#722F37] placeholder-gray-400"></textarea>
                                </div>
                            </div>

                            <!-- Submit Button -->
                            <div class="mt-6">
                                <button type="submit" class="w-full bg-white text-[#722F37] py-2 px-4 rounded-lg hover:bg-gray-100 transition-colors duration-200">
                                    Create Wine
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Fixed Action Buttons -->
            <div class="fixed bottom-6 left-6 right-6 flex justify-between items-center z-40 md:hidden">
                <!-- Filter/Edit Button -->
                <button id="filterButton" onclick="openFilterModal()" 
                    class="w-14 h-14 bg-[#722F37] text-white rounded-full hover:bg-[#8B3A44] transition-all duration-300 ease-out flex items-center justify-center animate-bounce-in relative overflow-hidden">
                    <svg id="filterIcon" class="w-6 h-6 transition-all duration-300 ease-in-out" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                    </svg>
                    <svg id="editIcon" class="w-6 h-6 hidden transition-all duration-300 ease-in-out" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg>
                    <div class="absolute inset-0 rounded-full bg-white opacity-0 transition-opacity duration-300"></div>
                </button>

                <!-- Add Wine Button -->
                <button id="addWineButton" onclick="openCreateModal()" 
                    class="w-14 h-14 bg-[#722F37] text-white rounded-full hover:bg-[#8B3A44] transition-all duration-300 ease-out flex items-center justify-center animate-bounce-in relative overflow-hidden"
                    style="animation-delay: 0.2s;">
                    <svg class="w-6 h-6 transition-all duration-300 ease-in-out" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    <div class="absolute inset-0 rounded-full bg-white opacity-0 transition-opacity duration-300"></div>
                </button>
            </div>
        </div>
        
        <!-- Version Number -->
        <div class="text-center py-8">
            <p class="text-gray-500 text-sm">Joost Wine App V2</p>
        </div>
    </div>

    @push('scripts')
    <style>
        /* Mobile Interactive Animations */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        @keyframes fadeInScale {
            from {
                opacity: 0;
                transform: scale(0.9) translateY(20px);
            }
            to {
                opacity: 1;
                transform: scale(1) translateY(0);
            }
        }
        
        @keyframes slideInLeft {
            from {
                opacity: 0;
                transform: translateX(-30px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }
        
        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(30px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }
        
        @keyframes bounceIn {
            0% {
                opacity: 0;
                transform: scale(0.3);
            }
            50% {
                opacity: 1;
                transform: scale(1.05);
            }
            70% {
                transform: scale(0.9);
            }
            100% {
                opacity: 1;
                transform: scale(1);
            }
        }
        
        @keyframes pulse {
            0%, 100% {
                transform: scale(1);
            }
            50% {
                transform: scale(1.05);
            }
        }
        
        @keyframes ripple {
            0% {
                transform: scale(0);
                opacity: 1;
            }
            100% {
                transform: scale(4);
                opacity: 0;
            }
        }
        
        .animate-fade-in-up {
            animation: fadeInUp 0.6s ease-out forwards;
        }
        
        .animate-fade-in-scale {
            animation: fadeInScale 0.5s ease-out forwards;
        }
        
        .animate-slide-in-left {
            animation: slideInLeft 0.4s ease-out forwards;
        }
        
        .animate-slide-in-right {
            animation: slideInRight 0.4s ease-out forwards;
        }
        
        .animate-bounce-in {
            animation: bounceIn 0.6s ease-out forwards;
        }
        
        .animate-pulse-gentle {
            animation: pulse 2s ease-in-out infinite;
        }
        
        /* Mobile-specific touch feedback and interactions */
        @media (max-width: 768px) {
            /* Enhanced wine item interactions */
            .wine-item {
                transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
                transform-origin: center;
            }
            
            .wine-item:active {
                transform: scale(0.98);
                transition: transform 0.1s ease-in-out;
            }
            
            /* Quantity button animations */
            .wine-item button {
                transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
                position: relative;
                overflow: hidden;
            }
            
            .wine-item button:active {
                transform: scale(0.9);
                background-color: rgba(114, 47, 55, 0.8);
            }
            
            /* Ripple effect for buttons */
            .wine-item button::before {
                content: '';
                position: absolute;
                top: 50%;
                left: 50%;
                width: 0;
                height: 0;
                border-radius: 50%;
                background: rgba(255, 255, 255, 0.3);
                transform: translate(-50%, -50%);
                transition: width 0.3s, height 0.3s;
            }
            
            .wine-item button:active::before {
                width: 100px;
                height: 100px;
            }
            
            /* Enhanced floating action buttons */
            .fixed button {
                transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            }
            
            .fixed button:active {
                transform: scale(0.95);
            }
            
            /* Modal panel animations */
            #filterModal, #createModal {
                transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            }
            
            #filterPanel, #createPanel {
                transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
                transform-origin: bottom;
            }
            
            /* Input field focus animations */
            input:focus, select:focus, textarea:focus {
                transform: scale(1.02);
                transition: all 0.2s ease-in-out;
                box-shadow: 0 0 0 3px rgba(114, 47, 55, 0.2);
            }
            
            /* Wine details expansion animation */
            .wine-details {
                transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            }
            
            .wine-details.expanding {
                transform: translateY(0);
                opacity: 1;
            }
            
            /* Badge animations */
            .inline-flex {
                transition: all 0.2s ease-in-out;
            }
            
            .wine-item:hover .inline-flex {
                transform: scale(1.05);
            }
            
            /* Arrow rotation animation */
            .wine-item svg {
                transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            }
            
            /* Filter tag animations */
            .flex.flex-wrap.gap-2 > div {
                transition: all 0.2s ease-in-out;
                transform: scale(1);
            }
            
            .flex.flex-wrap.gap-2 > div:active {
                transform: scale(0.95);
            }
            
            /* Staggered animation delays for wine items */
            .wine-item:nth-child(1) { animation-delay: 0.1s; }
            .wine-item:nth-child(2) { animation-delay: 0.2s; }
            .wine-item:nth-child(3) { animation-delay: 0.3s; }
            .wine-item:nth-child(4) { animation-delay: 0.4s; }
            .wine-item:nth-child(5) { animation-delay: 0.5s; }
            .wine-item:nth-child(6) { animation-delay: 0.6s; }
            .wine-item:nth-child(7) { animation-delay: 0.7s; }
            .wine-item:nth-child(8) { animation-delay: 0.8s; }
            .wine-item:nth-child(9) { animation-delay: 0.9s; }
            .wine-item:nth-child(10) { animation-delay: 1.0s; }
            
            /* Loading state animations */
            .loading-shimmer {
                background: linear-gradient(90deg, 
                    rgba(45, 45, 45, 0.5) 25%, 
                    rgba(61, 61, 61, 0.5) 50%, 
                    rgba(45, 45, 45, 0.5) 75%);
                background-size: 200% 100%;
                animation: shimmer 1.5s infinite;
            }
            
            @keyframes shimmer {
                0% { background-position: -200% 0; }
                100% { background-position: 200% 0; }
            }
            
            /* Smooth scrolling with momentum */
            * {
                -webkit-overflow-scrolling: touch;
            }
            
            /* Enhanced modal backdrop */
            .fixed.inset-0 {
                backdrop-filter: blur(4px);
                transition: backdrop-filter 0.3s ease-in-out;
            }
        }
        
        /* Touch-specific optimizations */
        @media (hover: none) and (pointer: coarse) {
            .hover\:scale-\[1\.02\]:hover {
                transform: scale(1.01);
            }
            
            .hover\:shadow-xl:hover {
                box-shadow: 0 10px 25px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            }
            
            /* Reduce hover effects on touch devices */
            .wine-item:hover {
                transform: none;
            }
            
            /* But keep active states for touch feedback */
            .wine-item:active {
                transform: scale(0.98);
            }
        }
        
        /* OnePlus 13 Specific Optimizations */
        @media screen and (max-width: 430px) and (min-height: 900px) and (max-height: 1000px) {
            /* OnePlus 13 Portrait Mode - 6.82" display with 19.8:9 aspect ratio */
            
            /* Optimize header spacing for tall screen */
            .min-h-screen {
                min-height: 100vh;
            }
            
            /* Adjust wine item spacing for better content density */
            .space-y-6 > * + * {
                margin-top: 1rem;
            }
            
            /* Optimize filter modal for OnePlus 13's tall screen */
            #filterModal .bg-\[#722F37\] {
                max-height: 85vh;
                overflow-y: auto;
            }
            
            /* Better touch targets for OnePlus 13 */
            .wine-item {
                min-height: 120px;
                padding: 1.25rem;
            }
            
            /* Optimize quantity controls for easier thumb reach */
            .wine-item .flex.items-center.space-x-2 button {
                width: 2rem;
                height: 2rem;
                font-size: 1.125rem;
            }
            
            /* Adjust modal positioning for OnePlus 13's tall screen */
            .fixed.inset-0.flex.items-center.justify-center {
                padding: 1rem 0.75rem;
            }
            
            /* Optimize preset filters modal for tall screen */
            #presetFiltersModal .max-w-4xl {
                max-height: 90vh;
                overflow-y: auto;
            }
            
            /* Better spacing for filter tags */
            .flex.flex-wrap.gap-2 {
                gap: 0.375rem;
            }
            
            /* Optimize create/filter panels for OnePlus 13 */
            #filterPanel, #createPanel {
                max-height: 80vh;
                overflow-y: auto;
            }
            
            /* Adjust grid layouts for better content flow */
            .grid.grid-cols-2.gap-3 {
                gap: 0.75rem;
            }
            
            /* Optimize text sizes for OnePlus 13's high DPI */
            .text-2xl {
                font-size: 1.375rem;
                line-height: 1.75rem;
            }
            
            .text-xl {
                font-size: 1.125rem;
                line-height: 1.5rem;
            }
            
            /* Better button sizing for OnePlus 13 touch experience */
            .px-4.py-2 {
                padding: 0.625rem 1rem;
            }
            
            /* Optimize wine details layout for tall screen */
            .wine-details .grid.grid-cols-2.gap-6 {
                gap: 1rem;
            }
            
            /* Adjust floating action buttons position */
            .fixed.bottom-6 {
                bottom: 1.5rem;
            }
            
            /* Optimize search bar for OnePlus 13 */
            input[type="text"], input[type="number"], select, textarea {
                min-height: 2.75rem;
                font-size: 1rem;
            }
        }
        
        /* OnePlus 13 Landscape Mode Optimizations */
        @media screen and (max-width: 1000px) and (min-width: 900px) and (max-height: 430px) {
            /* OnePlus 13 Landscape Mode */
            
            /* Adjust layout for landscape orientation */
            .sm\:hidden {
                display: block !important;
            }
            
            .hidden.sm\:flex {
                display: none !important;
            }
            
            /* Optimize wine list for landscape */
            .space-y-6 > * + * {
                margin-top: 0.75rem;
            }
            
            /* Compact wine items for landscape */
            .wine-item {
                padding: 1rem;
            }
            
            /* Adjust modal sizing for landscape */
            .fixed.inset-0.flex.items-center.justify-center {
                padding: 0.5rem;
            }
            
            /* Optimize filter panel for landscape */
            #filterPanel, #createPanel {
                max-height: 70vh;
                width: calc(100vw - 2rem);
            }
            
            /* Better grid layout for landscape */
            .grid.grid-cols-2 {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }
            
            /* Adjust floating buttons for landscape */
            .fixed.bottom-6.left-6.right-6 {
                bottom: 1rem;
                left: 1rem;
                right: 1rem;
            }
        }
        
        /* High DPI optimizations for OnePlus 13's 510 PPI display */
        @media screen and (-webkit-min-device-pixel-ratio: 3), 
               screen and (min-resolution: 3dppx) {
            /* Sharper borders and shadows for high DPI */
            .border {
                border-width: 0.5px;
            }
            
            .shadow-lg {
                box-shadow: 0 5px 15px -3px rgba(0, 0, 0, 0.1), 0 2px 6px -2px rgba(0, 0, 0, 0.05);
            }
            
            .shadow-2xl {
                box-shadow: 0 12px 50px -12px rgba(0, 0, 0, 0.25);
            }
            
            /* Optimize text rendering for high DPI */
            body {
                -webkit-font-smoothing: antialiased;
                -moz-osx-font-smoothing: grayscale;
                text-rendering: optimizeLegibility;
            }
        }
        
        /* OnePlus 13 specific viewport optimizations */
        @media screen and (device-width: 430px) and (device-height: 932px) {
            /* Exact OnePlus 13 dimensions optimization */
            
            /* Optimize for the exact screen real estate */
            .max-w-7xl {
                max-width: 100%;
                padding-left: 0.75rem;
                padding-right: 0.75rem;
            }
            
            /* Better use of screen width */
            .mx-2.sm\:mx-4 {
                margin-left: 0.5rem;
                margin-right: 0.5rem;
            }
            
            /* Optimize wine item layout for exact screen width */
            .wine-item .flex.justify-between.items-center {
                flex-wrap: nowrap;
                gap: 0.5rem;
            }
            
            /* Better modal sizing for exact dimensions */
            .max-w-md {
                max-width: calc(100vw - 2rem);
            }
            
            /* Optimize filter grid for OnePlus 13 width */
            .grid.grid-cols-2.gap-3 {
                grid-template-columns: 1fr 1fr;
                gap: 0.5rem;
            }
        }
        
                    /* OnePlus 13 safe area optimizations for notch/camera cutout */
        @supports (padding: max(0px)) {
            @media screen and (max-width: 430px) {
                .fixed.bottom-6 {
                    bottom: max(1.5rem, env(safe-area-inset-bottom));
                    padding-bottom: env(safe-area-inset-bottom);
                }
                
                .py-4 {
                    padding-top: max(1rem, env(safe-area-inset-top));
                    padding-bottom: 1rem;
                }
                
                /* Ensure modals respect safe areas */
                .fixed.inset-0 {
                    top: env(safe-area-inset-top);
                    bottom: env(safe-area-inset-bottom);
                    left: env(safe-area-inset-left);
                    right: env(safe-area-inset-right);
                }
            }
        }

        /* Swipe to Archive Styles */
        .swipe-wrapper {
            border-radius: 0.5rem;
            position: relative;
            background: transparent;
        }
        
        .wine-content {
            border-radius: 0.5rem;
            will-change: transform;
            transform-origin: left center;
            width: 100%;
        }
        
        .archive-action {
            border-radius: 0.5rem;
            backdrop-filter: blur(4px);
            box-shadow: 0 4px 15px rgba(37, 99, 235, 0.3);
            user-select: none;
            pointer-events: none;
            transition: background-color 0.2s ease-out, box-shadow 0.2s ease-out;
        }
        
        .archive-action.ready-to-archive {
            box-shadow: 0 4px 15px rgba(5, 150, 105, 0.4);
        }
        
        .archive-action svg {
            filter: drop-shadow(0 1px 2px rgba(0, 0, 0, 0.3));
        }
        
        /* Prevent text selection during swipe */
        .wine-item[data-swipe-initialized] {
            -webkit-user-select: none;
            -moz-user-select: none;
            -ms-user-select: none;
            user-select: none;
            -webkit-touch-callout: none;
        }
        
        /* Smooth performance optimizations */
        .wine-content,
        .archive-action {
            transform-style: preserve-3d;
            backface-visibility: hidden;
            -webkit-backface-visibility: hidden;
        }
        
        /* Archive action gradient effect */
        .archive-action::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(90deg, 
                rgba(255, 255, 255, 0.1) 0%, 
                rgba(255, 255, 255, 0.05) 50%, 
                transparent 100%);
            pointer-events: none;
        }
        
        /* Mobile-specific swipe optimizations */
        @media (max-width: 768px) {
            .swipe-wrapper {
                -webkit-overflow-scrolling: touch;
                scroll-behavior: smooth;
                overflow: hidden;
            }
            
            .wine-content {
                touch-action: pan-y pinch-zoom;
                box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            }
            
            /* Enhanced visual feedback on mobile */
            .archive-action {
                background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
            }
            
            .archive-action.ready-to-archive {
                background: linear-gradient(135deg, #059669 0%, #047857 100%);
            }
        }
        
        /* Desktop mouse interaction styles */
        @media (min-width: 769px) {
            .wine-content:hover {
                cursor: grab;
            }
            
            .wine-content:active {
                cursor: grabbing;
            }
        }


    </style>
    <script>
        // Swipe to Archive functionality
        let touchStartX = 0;
        let touchStartY = 0;
        let touchCurrentX = 0;
        let currentSwipeItem = null;
        let isSwipeActive = false;
        let swipeThreshold = 120; // pixels to trigger archive
        let maxSwipeDistance = 200; // maximum swipe distance

        function initializeSwipeToArchive() {
            const wineItems = document.querySelectorAll('.wine-item');
            wineItems.forEach(item => {
                // Skip if already initialized or already archived
                if (item.hasAttribute('data-swipe-initialized') || item.dataset.storage === 'Archive') return;
                item.setAttribute('data-swipe-initialized', 'true');
                
                // Create swipe container wrapper that holds both the wine content and archive action
                const swipeWrapper = document.createElement('div');
                swipeWrapper.className = 'swipe-wrapper relative overflow-hidden rounded-lg';
                
                // Create archive action background (full size, positioned behind)
                const archiveAction = document.createElement('div');
                archiveAction.className = 'archive-action absolute inset-0 bg-blue-600 flex items-center justify-end text-white font-medium rounded-lg';
                archiveAction.innerHTML = `
                    <div class="flex items-center space-x-2 px-6 mr-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8l6 6V8l6-6M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8"/>
                        </svg>
                        <span class="archive-text font-semibold">Archive</span>
                    </div>
                `;
                
                // Wrap the wine item content (this will slide over the archive action)
                const wineContent = item.innerHTML;
                item.innerHTML = '';
                
                const contentDiv = document.createElement('div');
                contentDiv.className = 'wine-content bg-[#2D2D2D] relative z-10 transition-transform duration-300 ease-out rounded-lg shadow-lg p-6';
                contentDiv.innerHTML = wineContent;
                
                swipeWrapper.appendChild(archiveAction);
                swipeWrapper.appendChild(contentDiv);
                item.appendChild(swipeWrapper);
                
                // Add touch event listeners
                contentDiv.addEventListener('touchstart', handleSwipeStart, { passive: false });
                contentDiv.addEventListener('touchmove', handleSwipeMove, { passive: false });
                contentDiv.addEventListener('touchend', handleSwipeEnd, { passive: false });
                
                // Add mouse event listeners for desktop testing
                contentDiv.addEventListener('mousedown', handleSwipeStart);
                contentDiv.addEventListener('mousemove', handleSwipeMove);
                contentDiv.addEventListener('mouseup', handleSwipeEnd);
                contentDiv.addEventListener('mouseleave', handleSwipeEnd);
            });
        }

        function handleSwipeStart(e) {
            // Don't interfere with detail toggling
            if (e.target.closest('.wine-details') || e.target.closest('button') || e.target.closest('input') || e.target.closest('select')) {
                return;
            }
            
            touchStartX = e.type === 'touchstart' ? e.touches[0].clientX : e.clientX;
            touchStartY = e.type === 'touchstart' ? e.touches[0].clientY : e.clientY;
            currentSwipeItem = e.currentTarget;
            isSwipeActive = false;
            
            // Add active class for better visual feedback
            currentSwipeItem.style.transition = 'none';
        }

        function handleSwipeMove(e) {
            if (!currentSwipeItem) return;
            
            touchCurrentX = e.type === 'touchmove' ? e.touches[0].clientX : e.clientX;
            const touchCurrentY = e.type === 'touchmove' ? e.touches[0].clientY : e.clientY;
            
            const deltaX = touchStartX - touchCurrentX;
            const deltaY = Math.abs(touchStartY - touchCurrentY);
            
            // Only activate swipe if horizontal movement is greater than vertical
            if (Math.abs(deltaX) > 10 && Math.abs(deltaX) > deltaY) {
                isSwipeActive = true;
                e.preventDefault();
                
                // Only allow left swipe (positive deltaX)
                if (deltaX > 0) {
                    const swipeDistance = Math.min(deltaX, maxSwipeDistance);
                    const swipeWrapper = currentSwipeItem.closest('.wine-item').querySelector('.swipe-wrapper');
                    const archiveAction = swipeWrapper.querySelector('.archive-action');
                    
                    // Move the entire wine content to the left, revealing the archive action behind it
                    currentSwipeItem.style.transform = `translateX(-${swipeDistance}px)`;
                    
                    // Change color when threshold is reached
                    if (swipeDistance >= swipeThreshold) {
                        archiveAction.style.backgroundColor = '#059669'; // green-600
                        archiveAction.classList.add('ready-to-archive');
                        
                        // Add haptic feedback
                        if (navigator.vibrate && window.innerWidth < 768) {
                            navigator.vibrate(50);
                        }
                    } else {
                        archiveAction.style.backgroundColor = '#2563eb'; // blue-600
                        archiveAction.classList.remove('ready-to-archive');
                    }
                } else {
                    // Reset if swiping right
                    resetSwipePosition();
                }
            }
        }

        function handleSwipeEnd(e) {
            if (!currentSwipeItem || !isSwipeActive) {
                resetSwipePosition();
                return;
            }
            
            const deltaX = touchStartX - touchCurrentX;
            
            // Check if swipe threshold was reached
            if (deltaX >= swipeThreshold) {
                // Trigger archive action
                const wineItem = currentSwipeItem.closest('.wine-item');
                const wineId = wineItem.dataset.wineId;
                archiveWine(wineId, wineItem);
            } else {
                // Reset position with animation
                resetSwipePosition(true);
            }
            
            currentSwipeItem = null;
            isSwipeActive = false;
        }

        function resetSwipePosition(animate = false) {
            if (!currentSwipeItem) return;
            
            if (animate) {
                currentSwipeItem.style.transition = 'transform 0.2s ease-out';
            }
            
            currentSwipeItem.style.transform = 'translateX(0)';
            
            const swipeWrapper = currentSwipeItem.closest('.wine-item')?.querySelector('.swipe-wrapper');
            if (swipeWrapper) {
                const archiveAction = swipeWrapper.querySelector('.archive-action');
                
                if (archiveAction) {
                    archiveAction.style.backgroundColor = '#2563eb';
                    archiveAction.classList.remove('ready-to-archive');
                }
            }
            
            // Remove transition after animation completes - faster timing
            if (animate) {
                setTimeout(() => {
                    if (currentSwipeItem) {
                        currentSwipeItem.style.transition = 'none';
                    }
                }, 200);
            }
        }

        async function archiveWine(wineId, wineItem) {
            try {
                // Show loading state
                const swipeWrapper = wineItem.querySelector('.swipe-wrapper');
                const archiveAction = swipeWrapper.querySelector('.archive-action');
                const archiveText = archiveAction.querySelector('.archive-text');
                
                archiveText.innerHTML = `
                    <div class="flex items-center space-x-2">
                        <div class="animate-spin rounded-full h-4 w-4 border-2 border-white border-t-transparent"></div>
                        <span>Archiving...</span>
                    </div>
                `;
                
                // Get current wine data from the DOM to send all required fields
                const wineName = wineItem.querySelector('h2').textContent.trim();
                const wineYear = parseInt(wineItem.dataset.year);
                const wineQuantity = parseInt(wineItem.querySelector(`#quantity-${wineId}`).textContent);
                const wineKind = wineItem.dataset.kind;
                const wineWinery = wineItem.dataset.winery || null;
                const wineGrape = wineItem.dataset.grape || null;
                const winePrice = wineItem.dataset.price ? parseFloat(wineItem.dataset.price) : null;
                const wineType = wineItem.dataset.type || 'Standard';
                const wineRegion = wineItem.dataset.region || null;
                const wineCountry = wineItem.dataset.country || null;
                
                // Validate required fields
                if (!wineName || !wineYear || isNaN(wineQuantity) || !wineKind) {
                    throw new Error(`Missing required fields: Name=${wineName}, Year=${wineYear}, Quantity=${wineQuantity}, Kind=${wineKind}`);
                }
                
                // Get comment from view mode if available
                let wineComment = null;
                const viewModeContainer = wineItem.querySelector('.view-mode');
                if (viewModeContainer) {
                    const commentDiv = Array.from(viewModeContainer.querySelectorAll('div')).find(div => {
                        const label = div.querySelector('span.font-medium');
                        return label && label.textContent.trim() === 'Comment';
                    });
                    if (commentDiv) {
                        const commentSpan = commentDiv.querySelector('span.text-gray-300');
                        if (commentSpan && commentSpan.textContent !== '-') {
                            wineComment = commentSpan.textContent;
                        }
                    }
                }
                
                // Map Type values to valid options before sending
                let validType = wineType || 'Standard';
                // Map Champagne to Sparkling since they're the same category
                if (validType === 'Champagne') {
                    validType = 'Sparkling';
                }
                
                // Prepare the data to send
                const wineData = {
                    Name: wineName,
                    Year: wineYear,
                    Quantity: wineQuantity,
                    Kind: wineKind,
                    Winery: wineWinery || '',
                    Grape: wineGrape || '',
                    Price: winePrice,
                    Type: validType,
                    Region: wineRegion || '',
                    Country: wineCountry || '',
                    Storage: 'Archive',
                    Comment: wineComment || ''
                };
                
                const response = await fetch(`/wines/${wineId}`, {
                    method: 'PUT',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json',
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(wineData)
                });

                if (!response.ok) {
                    const errorText = await response.text();
                    console.error('Server response:', response.status, errorText);
                    throw new Error(`Failed to archive wine: ${response.status} - ${errorText}`);
                }

                const updatedWine = await response.json();
                
                // Update all DOM elements quickly in parallel
                wineItem.dataset.storage = 'Archive';
                
                // Update the kind badge
                const kindBadge = wineItem.querySelector('.inline-flex');
                if (kindBadge) {
                    kindBadge.textContent = 'Archive';
                    kindBadge.className = 'inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-900/50 text-blue-200';
                }
                
                // Update storage in view mode
                const storageSpan = wineItem.querySelector('.view-mode span.font-medium + span.text-gray-300');
                const storageViewField = Array.from(wineItem.querySelectorAll('.view-mode div')).find(div => {
                    const label = div.querySelector('span.font-medium');
                    return label && label.textContent.trim() === 'Storage';
                });
                if (storageViewField) {
                    const valueSpan = storageViewField.querySelector('span.text-gray-300');
                    if (valueSpan) valueSpan.textContent = 'Archive';
                }
                
                // Update storage select in edit mode
                const storageSelect = wineItem.querySelector('.edit-mode select[name="Storage"]');
                if (storageSelect) storageSelect.value = 'Archive';
                
                // Show success animation and immediately reset for faster UX
                archiveAction.style.backgroundColor = '#059669';
                archiveText.innerHTML = `
                    <div class="flex items-center space-x-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        <span>Archived!</span>
                    </div>
                `;
                
                // Add haptic feedback for success
                if (navigator.vibrate && window.innerWidth < 768) {
                    navigator.vibrate([50, 50, 50]);
                }
                
                // Reset quickly for smoother experience
                setTimeout(() => {
                    resetSwipePosition(true);
                    
                    // Re-run any active filters to potentially hide archived items
                    if (typeof handleDesktopFilter === 'function') handleDesktopFilter();
                    if (typeof handleFilter === 'function') handleFilter();
                }, 600);
                
            } catch (error) {
                console.error('Error archiving wine:', error);
                
                // Show error state
                const swipeWrapper = wineItem.querySelector('.swipe-wrapper');
                const archiveAction = swipeWrapper.querySelector('.archive-action');
                const archiveText = archiveAction.querySelector('.archive-text');
                
                archiveAction.style.backgroundColor = '#dc2626'; // red-600
                archiveText.innerHTML = `
                    <div class="flex items-center space-x-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                        <span>Error</span>
                    </div>
                `;
                
                // Reset quickly after error too
                setTimeout(() => {
                    resetSwipePosition(true);
                }, 800);
            }
        }

        // Add this at the beginning of your script section
        function toggleWineDetails(element) {
            const details = element.nextElementSibling;
            const arrow = element.querySelector('svg');
            const filterButton = document.getElementById('filterButton');
            const filterIcon = document.getElementById('filterIcon');
            const editIcon = document.getElementById('editIcon');
            const addWineButton = document.getElementById('addWineButton');
            
            // Add haptic feedback for mobile
            if (navigator.vibrate && window.innerWidth < 768) {
                navigator.vibrate(50);
            }
            
            // Close any other open wine items first
            const allWineItems = document.querySelectorAll('.wine-item');
            allWineItems.forEach(item => {
                if (item !== element.closest('.wine-item')) {
                    const otherDetails = item.querySelector('.wine-details');
                    const otherArrow = item.querySelector('.arrow-icon');
                    const otherForm = otherDetails?.querySelector('.wine-edit-form');
                    
                    if (otherDetails && !otherDetails.classList.contains('hidden')) {
                        // If the other item is in edit mode, cancel it
                        if (otherForm && otherForm.classList.contains('editing')) {
                            cancelEdit(otherForm);
                        }
                        
                        // Hide the details
                        otherDetails.style.maxHeight = '0';
                        otherDetails.style.opacity = '0';
                        otherDetails.style.transform = 'translateY(-10px)';
                        if (otherArrow) otherArrow.style.transform = 'rotate(0deg)';
                        
                        // Reset mobile buttons if needed
                        if (window.innerWidth < 768) {
                            filterButton.onclick = openFilterModal;
                            addWineButton.onclick = openCreateModal;
                            
                            // Reset icons
                            filterIcon.classList.remove('hidden');
                            editIcon.classList.add('hidden');
                            filterButton.classList.remove('bg-[#8B3A44]');
                            
                            // Reset add wine button icon
                            const addWineIcon = addWineButton.querySelector('svg');
                            addWineIcon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>';
                        }
                        
                        // Wait for the animation to complete before hiding
                        setTimeout(() => {
                            otherDetails.classList.add('hidden');
                        }, 300);
                    }
                }
            });
            
            if (details.classList.contains('hidden')) {
                // Show details with enhanced animation
                details.classList.remove('hidden');
                details.classList.add('expanding');
                
                // Animate expansion with spring effect
                setTimeout(() => {
                    details.style.maxHeight = (details.scrollHeight + 200) + 'px';
                    details.style.opacity = '1';
                    details.style.transform = 'translateY(0) scale(1)';
                }, 10);
                
                if (arrow) {
                    arrow.style.transform = 'rotate(180deg) scale(1.1)';
                    setTimeout(() => {
                        arrow.style.transform = 'rotate(180deg) scale(1)';
                    }, 200);
                }
                
                // Set up mobile buttons
                if (window.innerWidth < 768) { // Only on mobile
                    const wineId = element.closest('.wine-item').dataset.wineId;
                    const wineForm = details.querySelector('.wine-edit-form');
                    
                    // Set up edit button
                    filterButton.onclick = function() {
                        if (wineForm.classList.contains('editing')) {
                            cancelEdit(wineForm);
                        } else {
                            toggleEditMode(wineForm);
                        }
                    };
                    
                    // Update icons
                    filterIcon.classList.add('hidden');
                    editIcon.classList.remove('hidden');
                    filterButton.classList.add('bg-[#8B3A44]');
                }
            } else {
                // Hide details with smooth animation
                details.classList.remove('expanding');
                details.style.maxHeight = '0';
                details.style.opacity = '0';
                details.style.transform = 'translateY(-10px) scale(0.95)';
                details.style.paddingTop = '0';
                details.style.paddingBottom = '0';
                details.style.marginTop = '0';
                
                if (arrow) {
                    arrow.style.transform = 'rotate(0deg) scale(1.1)';
                    setTimeout(() => {
                        arrow.style.transform = 'rotate(0deg) scale(1)';
                    }, 200);
                }
                
                // Reset buttons
                if (window.innerWidth < 768) {
                    filterButton.onclick = openFilterModal;
                    addWineButton.onclick = openCreateModal;
                    
                    // Reset icons
                    filterIcon.classList.remove('hidden');
                    editIcon.classList.add('hidden');
                    filterButton.classList.remove('bg-[#8B3A44]');
                    
                    // Reset add wine button icon
                    const addWineIcon = addWineButton.querySelector('svg');
                    addWineIcon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>';
                    
                    // Reset form state
                    const wineForm = details.querySelector('.wine-edit-form');
                    if (wineForm) {
                        wineForm.classList.remove('editing');
                        cancelEdit(wineForm);
                    }
                }
                
                // Wait for the animation to complete before hiding
                setTimeout(() => {
                    details.classList.add('hidden');
                    // Reset padding and margin for next opening
                    details.style.paddingTop = '';
                    details.style.paddingBottom = '';
                    details.style.marginTop = '';
                }, 300);
            }
        }

        // Intersection Observer for scroll animations
        const observerOptions = {
            root: null,
            rootMargin: '0px',
            threshold: 0.1
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('opacity-100', 'translate-y-0');
                    observer.unobserve(entry.target);
                }
            });
        }, observerOptions);

        // Function to initialize animations
        function initializeAnimations() {
            const wineItems = document.querySelectorAll('#mobileWineList .wine-item');
            wineItems.forEach(item => {
                observer.observe(item);
            });
        }

        // Initialize animations when DOM is loaded
        document.addEventListener('DOMContentLoaded', function() {
            initializeAnimations();
            addFilterListeners();
            updateActiveFiltersSummary();
            
            // Initialize swipe to archive functionality
            initializeSwipeToArchive();
            
            // Initialize sort direction options based on current values
            updateSortDirectionOptions();
            updateMobileSortDirectionOptions();
            
            // Set initial values if they exist from server
            const currentSortBy = '{{ request("sort_by") }}';
            const currentSortDirection = '{{ request("sort_direction") }}';
            
            if (currentSortBy) {
                const desktopSortBy = document.getElementById('sort_by');
                const mobileSortBy = document.getElementById('mobile_sort_by');
                if (desktopSortBy) desktopSortBy.value = currentSortBy;
                if (mobileSortBy) mobileSortBy.value = currentSortBy;
                
                // Update direction options first
                updateSortDirectionOptions();
                updateMobileSortDirectionOptions();
                
                // Then set direction value
                if (currentSortDirection) {
                    const desktopSortDirection = document.getElementById('sort_direction');
                    const mobileSortDirection = document.getElementById('mobile_sort_direction');
                    if (desktopSortDirection) desktopSortDirection.value = currentSortDirection;
                    if (mobileSortDirection) mobileSortDirection.value = currentSortDirection;
                }
            } else {
                // Load default preset if no URL parameters are present
                const hasUrlParams = window.location.search.includes('year=') || 
                                   window.location.search.includes('kind=') || 
                                   window.location.search.includes('sort_by=');
                
                if (!hasUrlParams) {
                    loadDefaultPreset();
                }
            }
        });

        // Modify the handleFilter function to reinitialize animations after new content is loaded
        function handleFilter() {
            const form = document.getElementById('mobileFilterForm');
            if (!form) return;
            
            const formData = new FormData(form);
            const queryString = new URLSearchParams(formData).toString();
            
            // Show enhanced loading state
            const wineList = document.getElementById('mobileWineList');
            if (!wineList) return;
            
            wineList.innerHTML = `
                <div class="text-center py-8">
                    <div class="relative">
                        <div class="animate-spin rounded-full h-12 w-12 border-4 border-[#722F37]/20 border-t-[#722F37] mx-auto"></div>
                        <div class="absolute inset-0 animate-pulse">
                            <div class="rounded-full h-12 w-12 bg-[#722F37]/10 mx-auto"></div>
                        </div>
                    </div>
                    <p class="text-gray-400 mt-4 animate-pulse">Filtering wines...</p>
                </div>
            `;
            
            // For client-side filtering and sorting (mobile)
            const mobileWineItems = Array.from(document.querySelectorAll('#mobileWineList .wine-item'));
            const filters = {
                year: document.getElementById('mobile_year')?.value || '',
                kind: document.getElementById('mobile_kind')?.value || '',
                type: document.getElementById('mobile_type')?.value || '',
                winery: document.getElementById('mobile_winery')?.value || '',
                grape: document.getElementById('mobile_grape')?.value || '',
                region: document.getElementById('mobile_region')?.value || '',
                country: document.getElementById('mobile_country')?.value || '',
                storage: document.getElementById('mobile_storage')?.value || '',
                price_min: document.getElementById('mobile_price_min')?.value || '',
                price_max: document.getElementById('mobile_price_max')?.value || '',
                sort_by: document.getElementById('mobile_sort_by')?.value || '',
                sort_direction: document.getElementById('mobile_sort_direction')?.value || ''
            };
            
            // If we have server-side data, use it; otherwise use client-side filtering
            if (queryString.includes('year=') || queryString.includes('kind=') || queryString.includes('type=') || 
                queryString.includes('winery=') || queryString.includes('grape=') || queryString.includes('region=') || 
                queryString.includes('country=') || queryString.includes('storage=') || queryString.includes('price_min=') || 
                queryString.includes('price_max=') || queryString.includes('sort_by=')) {
                
                // Fetch filtered results from server
                fetch(`/wines?${queryString}`, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(response => response.text())
                .then(html => {
                    // Create a temporary div to parse the HTML
                    const tempDiv = document.createElement('div');
                    tempDiv.innerHTML = html;
                    
                    // Extract only the wine list content
                    const wineListContent = tempDiv.querySelector('#mobileWineList');
                    if (wineListContent) {
                        wineList.innerHTML = wineListContent.innerHTML;
                        // Reinitialize animations for new content
                        initializeAnimations();
                        // Reinitialize swipe functionality for new content
                        initializeSwipeToArchive();
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    wineList.innerHTML = '<div class="text-center py-8 text-red-500">Error loading wines</div>';
                });
            } else {
                // Use client-side filtering for empty filters
                wineList.innerHTML = ''; // Clear loading state
                handleMobileClientSideFilter();
            }
        }

        function handleMobileClientSideFilter() {
            const mobileWineItems = Array.from(document.querySelectorAll('#mobileWineList .wine-item'));
            const filters = {
                sort_by: document.getElementById('mobile_sort_by')?.value || '',
                sort_direction: document.getElementById('mobile_sort_direction')?.value || ''
            };
            
            // Filter and sort visible wines
            const visibleWines = mobileWineItems.filter(item => item.style.display !== 'none');
            
            // Sort if sorting is enabled, or apply default Preserve-at-bottom sorting
            if (filters.sort_by && filters.sort_direction && visibleWines.length > 0) {
                sortMobileWines(visibleWines, filters.sort_by, filters.sort_direction);
            } else if (visibleWines.length > 0) {
                // Default sorting: Preserve wines at bottom, then by Name
                sortMobileWines(visibleWines, 'Name', 'asc');
            }
        }

        function sortMobileWines(wines, sortBy, direction) {
            const wineContainer = document.getElementById('mobileWineList');
            if (!wineContainer) return;
            
            // Sort the wines array
            wines.sort((a, b) => {
                // First priority: Always put Preserve wines at the bottom
                const storageA = a.dataset.storage || '';
                const storageB = b.dataset.storage || '';
                
                if (storageA === 'Preserve' && storageB !== 'Preserve') {
                    return 1; // A goes after B (A is Preserve, B is not)
                }
                if (storageB === 'Preserve' && storageA !== 'Preserve') {
                    return -1; // B goes after A (B is Preserve, A is not)
                }
                
                // If both are Preserve or both are not Preserve, sort by the selected criteria
                let valueA, valueB;
                
                switch(sortBy) {
                    case 'Name':
                        valueA = a.querySelector('h2').textContent.toLowerCase();
                        valueB = b.querySelector('h2').textContent.toLowerCase();
                        break;
                    case 'Year':
                        valueA = parseInt(a.dataset.year) || 0;
                        valueB = parseInt(b.dataset.year) || 0;
                        break;
                    case 'Price':
                        valueA = parseFloat(a.dataset.price) || 0;
                        valueB = parseFloat(b.dataset.price) || 0;
                        break;
                    case 'Quantity':
                        valueA = parseInt(a.querySelector(`#quantity-${a.dataset.wineId}`).textContent) || 0;
                        valueB = parseInt(b.querySelector(`#quantity-${b.dataset.wineId}`).textContent) || 0;
                        break;
                    default:
                        valueA = (a.dataset[sortBy.toLowerCase()] || '').toLowerCase();
                        valueB = (b.dataset[sortBy.toLowerCase()] || '').toLowerCase();
                }
                
                if (typeof valueA === 'string' && typeof valueB === 'string') {
                    return direction === 'asc' ? valueA.localeCompare(valueB) : valueB.localeCompare(valueA);
                } else {
                    return direction === 'asc' ? valueA - valueB : valueB - valueA;
                }
            });
            
            // Reorder DOM elements
            wines.forEach(wine => {
                wineContainer.appendChild(wine);
            });
        }

        // Modal for zero-quantity warning
        let pendingWineId = null;
        let pendingNewQuantity = null;
        function showZeroQuantityModal(wineId, newQuantity) {
            pendingWineId = wineId;
            pendingNewQuantity = newQuantity;
            document.getElementById('zeroQuantityModal').classList.remove('hidden');
        }
        function hideZeroQuantityModal() {
            document.getElementById('zeroQuantityModal').classList.add('hidden');
            pendingWineId = null;
            pendingNewQuantity = null;
        }
        function confirmZeroQuantity() {
            if (pendingWineId !== null && pendingNewQuantity !== null) {
                actuallyUpdateQuantity(pendingWineId, pendingNewQuantity);
            }
            hideZeroQuantityModal();
        }

        function updateQuantity(wineId, change) {
            const desktopQuantityElement = document.getElementById(`quantity-${wineId}`);
            const mobileQuantityElement = document.querySelector(`#mobileWineList #quantity-${wineId}`);
            const currentQuantity = parseInt(desktopQuantityElement.textContent);
            const newQuantity = Math.max(0, currentQuantity + change);
            
            // Add haptic feedback for mobile
            if (navigator.vibrate && window.innerWidth < 768) {
                navigator.vibrate(30);
            }
            
            // Add visual feedback animation
            const quantityElements = [desktopQuantityElement, mobileQuantityElement].filter(el => el);
            quantityElements.forEach(el => {
                el.style.transform = 'scale(1.2)';
                el.style.color = change > 0 ? '#10B981' : '#EF4444';
                setTimeout(() => {
                    el.style.transform = 'scale(1)';
                    el.style.color = '';
                }, 200);
            });
            
            if (newQuantity === 0) {
                showZeroQuantityModal(wineId, newQuantity);
                return;
            }
            actuallyUpdateQuantity(wineId, newQuantity);
        }

        function actuallyUpdateQuantity(wineId, newQuantity) {
            const desktopQuantityElement = document.getElementById(`quantity-${wineId}`);
            const mobileQuantityElement = document.querySelector(`#mobileWineList #quantity-${wineId}`);
            
            fetch(`/wines/${wineId}/quantity`, {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({
                    quantity: newQuantity
                })
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    if (data.deleted) {
                        // Remove wine from DOM
                        const wineItem = desktopQuantityElement.closest('.wine-item');
                        if (wineItem) wineItem.remove();
                        if (mobileQuantityElement) {
                            const mobileWineItem = mobileQuantityElement.closest('.wine-item');
                            if (mobileWineItem) mobileWineItem.remove();
                        }
                    } else {
                        desktopQuantityElement.textContent = data.quantity;
                        if (mobileQuantityElement) {
                            mobileQuantityElement.textContent = data.quantity;
                        }
                    }
                } else {
                    throw new Error('Update failed');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                // Revert the quantity display to its previous value
                const currentQuantity = parseInt(desktopQuantityElement.textContent);
                desktopQuantityElement.textContent = currentQuantity;
                if (mobileQuantityElement) {
                    mobileQuantityElement.textContent = currentQuantity;
                }
                alert('Failed to update quantity. Please try again.');
            });
        }

        // Desktop Search and Filter functionality
        const searchInputDesktop = document.getElementById('searchInputDesktop');
        const wineList = document.getElementById('wineList');
        const wineItems = document.querySelectorAll('.wine-item');

        function handleDesktopFilter() {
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
                search: searchInputDesktop?.value || '',
                sort_by: document.getElementById('sort_by')?.value || '',
                sort_direction: document.getElementById('sort_direction')?.value || ''
            };
            
            // Filter wines first
            const visibleWines = [];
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
                
                // Show/hide item based on filters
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
                    visibleWines.push(item);
                } else {
                    item.style.display = 'none';
                }
            });
            
            // Sort visible wines if sorting is enabled, or apply default Preserve-at-bottom sorting
            if (filters.sort_by && filters.sort_direction && visibleWines.length > 0) {
                sortWines(visibleWines, filters.sort_by, filters.sort_direction);
            } else if (visibleWines.length > 0) {
                // Default sorting: Preserve wines at bottom, then by Name
                sortWines(visibleWines, 'Name', 'asc');
            }
        }

        function sortWines(wines, sortBy, direction) {
            const wineContainer = document.getElementById('wineList');
            if (!wineContainer) return;
            
            // Sort the wines array
            wines.sort((a, b) => {
                // First priority: Always put Preserve wines at the bottom
                const storageA = a.dataset.storage || '';
                const storageB = b.dataset.storage || '';
                
                if (storageA === 'Preserve' && storageB !== 'Preserve') {
                    return 1; // A goes after B (A is Preserve, B is not)
                }
                if (storageB === 'Preserve' && storageA !== 'Preserve') {
                    return -1; // B goes after A (B is Preserve, A is not)
                }
                
                // If both are Preserve or both are not Preserve, sort by the selected criteria
                let valueA, valueB;
                
                switch(sortBy) {
                    case 'Name':
                        valueA = a.querySelector('h2').textContent.toLowerCase();
                        valueB = b.querySelector('h2').textContent.toLowerCase();
                        break;
                    case 'Year':
                        valueA = parseInt(a.dataset.year) || 0;
                        valueB = parseInt(b.dataset.year) || 0;
                        break;
                    case 'Price':
                        valueA = parseFloat(a.dataset.price) || 0;
                        valueB = parseFloat(b.dataset.price) || 0;
                        break;
                    case 'Quantity':
                        valueA = parseInt(a.querySelector(`#quantity-${a.dataset.wineId}`).textContent) || 0;
                        valueB = parseInt(b.querySelector(`#quantity-${b.dataset.wineId}`).textContent) || 0;
                        break;
                    default:
                        valueA = (a.dataset[sortBy.toLowerCase()] || '').toLowerCase();
                        valueB = (b.dataset[sortBy.toLowerCase()] || '').toLowerCase();
                }
                
                if (typeof valueA === 'string' && typeof valueB === 'string') {
                    return direction === 'asc' ? valueA.localeCompare(valueB) : valueB.localeCompare(valueA);
                } else {
                    return direction === 'asc' ? valueA - valueB : valueB - valueA;
                }
            });
            
            // Reorder DOM elements
            wines.forEach(wine => {
                wineContainer.appendChild(wine);
            });
        }

        // Add event listeners for desktop filter inputs
        function addDesktopFilterListeners() {
            const filterInputs = document.querySelectorAll('#filterForm input, #filterForm select');
            filterInputs.forEach(input => {
                input.addEventListener('input', () => {
                    handleDesktopFilter();
                    // Update active filters display if modal is open
                    if (!document.getElementById('presetFiltersModal').classList.contains('hidden')) {
                        updateActiveFiltersDisplay();
                    }
                });
                if (input.tagName === 'SELECT') {
                    input.addEventListener('change', () => {
                        handleDesktopFilter();
                        // Update active filters display if modal is open
                        if (!document.getElementById('presetFiltersModal').classList.contains('hidden')) {
                            updateActiveFiltersDisplay();
                        }
                    });
                }
            });
        }

        // Initialize desktop filter listeners
        if (searchInputDesktop) {
            searchInputDesktop.addEventListener('input', () => {
                handleDesktopFilter();
                // Update active filters display if modal is open
                if (!document.getElementById('presetFiltersModal').classList.contains('hidden')) {
                    updateActiveFiltersDisplay();
                }
            });
        }
        addDesktopFilterListeners();

        // Functions to update sort direction options based on category
        function updateSortDirectionOptions() {
            const sortBy = document.getElementById('sort_by').value;
            const sortDirection = document.getElementById('sort_direction');
            
            // Clear existing options
            sortDirection.innerHTML = '<option value="">None</option>';
            
            if (sortBy) {
                const isNumeric = ['Year', 'Price', 'Quantity'].includes(sortBy);
                
                if (isNumeric) {
                    sortDirection.innerHTML += '<option value="desc">Highest to Lowest</option>';
                    sortDirection.innerHTML += '<option value="asc">Lowest to Highest</option>';
                } else {
                    sortDirection.innerHTML += '<option value="asc">A to Z</option>';
                    sortDirection.innerHTML += '<option value="desc">Z to A</option>';
                }
            }
        }

        function updateMobileSortDirectionOptions() {
            const sortBy = document.getElementById('mobile_sort_by').value;
            const sortDirection = document.getElementById('mobile_sort_direction');
            
            // Clear existing options
            sortDirection.innerHTML = '<option value="">None</option>';
            
            if (sortBy) {
                const isNumeric = ['Year', 'Price', 'Quantity'].includes(sortBy);
                
                if (isNumeric) {
                    sortDirection.innerHTML += '<option value="desc">Highest to Lowest</option>';
                    sortDirection.innerHTML += '<option value="asc">Lowest to Highest</option>';
                } else {
                    sortDirection.innerHTML += '<option value="asc">A to Z</option>';
                    sortDirection.innerHTML += '<option value="desc">Z to A</option>';
                }
            }
        }

        function getSortDisplayText(category, direction) {
            if (!category || !direction) return '';
            
            const isNumeric = ['Year', 'Price', 'Quantity'].includes(category);
            let directionText = '';
            
            if (isNumeric) {
                directionText = direction === 'asc' ? 'Lowest to Highest' : 'Highest to Lowest';
            } else {
                directionText = direction === 'asc' ? 'A to Z' : 'Z to A';
            }
            
            return `${category}: ${directionText}`;
        }

        // Mobile Search functionality
        const searchInputMobile = document.getElementById('searchInput');
        if (searchInputMobile) {
            searchInputMobile.addEventListener('input', function() {
                const searchTerm = this.value.toLowerCase();
                const mobileWineItems = document.querySelectorAll('#mobileWineList .wine-item');
                
                mobileWineItems.forEach(item => {
                    const wineName = item.querySelector('h2').textContent.toLowerCase();
                    const matchesSearch = searchTerm === '' || 
                        wineName.includes(searchTerm) || 
                        item.dataset.year?.toLowerCase().includes(searchTerm) || 
                        item.dataset.kind?.toLowerCase().includes(searchTerm) ||
                        item.dataset.winery?.toLowerCase().includes(searchTerm) ||
                        item.dataset.grape?.toLowerCase().includes(searchTerm) ||
                        item.dataset.region?.toLowerCase().includes(searchTerm) ||
                        item.dataset.country?.toLowerCase().includes(searchTerm);
                    
                    item.style.display = matchesSearch ? '' : 'none';
                });
            });
        }

        function resetFilters() {
            // Clear desktop filters
            const desktopForm = document.getElementById('filterForm');
            if (desktopForm) {
                const inputs = desktopForm.querySelectorAll('input, select');
                inputs.forEach(input => {
                    if (input.type === 'checkbox') {
                        input.checked = false;
                    } else {
                        input.value = '';
                    }
                });
            }

            // Clear mobile filters
            const mobileForm = document.getElementById('mobileFilterForm');
            if (mobileForm) {
                const inputs = mobileForm.querySelectorAll('input, select');
                inputs.forEach(input => {
                    if (input.type === 'checkbox') {
                        input.checked = false;
                    } else {
                        input.value = '';
                    }
                });
            }

            // Clear search input
            if (searchInputDesktop) {
                searchInputDesktop.value = '';
            }

            // Trigger filter update
            handleDesktopFilter();
            handleFilter();
            updateActiveFiltersSummary();
        }

        // Mobile specific functions
        function toggleFilterCategory(categoryId) {
            const category = document.getElementById(categoryId);
            const icon = document.getElementById(categoryId + 'Icon');
            category.classList.toggle('hidden');
            icon.classList.toggle('rotate-180');
        }

        function updateActiveFiltersSummary() {
            const desktopList = document.getElementById('activeFiltersList');
            const mobileList = document.getElementById('mobileActiveFiltersList');
            const clearFiltersButton = document.getElementById('clearFiltersButton');
            const mobileClearFiltersButton = document.getElementById('mobileClearFiltersButton');
            const activeFilters = [];

            // Get sorting values from both desktop and mobile
            const desktopSortBy = document.getElementById('sort_by')?.value || '';
            const desktopSortDirection = document.getElementById('sort_direction')?.value || '';
            const mobileSortBy = document.getElementById('mobile_sort_by')?.value || '';
            const mobileSortDirection = document.getElementById('mobile_sort_direction')?.value || '';
            
            // Use desktop values if available, otherwise mobile values
            const sortBy = desktopSortBy || mobileSortBy;
            const sortDirection = desktopSortDirection || mobileSortDirection;

            // Get all desktop form inputs except sorting
            const desktopForm = document.getElementById('filterForm');
            if (desktopForm) {
                const desktopInputs = desktopForm.querySelectorAll('input, select');
                desktopInputs.forEach(input => {
                    if (input.value && input.value !== '' && 
                        input.name !== 'sort_by' && input.name !== 'sort_direction') {
                        let label = input.previousElementSibling?.textContent || input.name;
                        let value = input.value;
                        
                        activeFilters.push({
                            name: label,
                            value: value,
                            input: input,
                            inputId: input.id
                        });
                    }
                });
            }

            // Get mobile form inputs except sorting (if desktop didn't have values)
            const mobileForm = document.getElementById('mobileFilterForm');
            if (mobileForm && activeFilters.length === 0) {
                const mobileInputs = mobileForm.querySelectorAll('input, select');
                mobileInputs.forEach(input => {
                    if (input.value && input.value !== '' && 
                        input.name !== 'sort_by' && input.name !== 'sort_direction') {
                        let label = input.previousElementSibling?.textContent || input.name;
                        let value = input.value;
                        
                        activeFilters.push({
                            name: label,
                            value: value,
                            input: input,
                            inputId: input.id
                        });
                    }
                });
            }

            // Check for search input
            const searchInputDesktop = document.getElementById('searchInputDesktop');
            if (searchInputDesktop && searchInputDesktop.value) {
                activeFilters.push({
                    name: 'Search',
                    value: searchInputDesktop.value,
                    input: searchInputDesktop,
                    inputId: 'searchInputDesktop'
                });
            }

            // Add combined sorting filter if both category and direction are selected
            if (sortBy && sortDirection) {
                const sortDisplayText = getSortDisplayText(sortBy, sortDirection);
                activeFilters.push({
                    name: 'Sort',
                    value: sortDisplayText,
                    input: null, // Special handling for combined sort
                    isSortFilter: true
                });
            }

            // Update filter tags
            const filterTags = activeFilters.map(filter => {
                if (filter.isSortFilter) {
                    return `
                        <div class="flex items-center space-x-2 px-3 py-1 bg-[#722F37] text-white rounded-full text-sm">
                            <span>${filter.value}</span>
                            <button onclick="clearSortFilter()" class="text-gray-200 hover:text-white">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                            </button>
                        </div>
                    `;
                } else {
                    return `
                        <div class="flex items-center space-x-2 px-3 py-1 bg-[#3D3D3D] text-white rounded-full text-sm">
                            <span>${filter.name}: ${filter.value}</span>
                            <button onclick="removeFilter('${filter.inputId}')" class="text-gray-400 hover:text-white">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                            </button>
                        </div>
                    `;
                }
            }).join('');

            if (desktopList) desktopList.innerHTML = filterTags;
            if (mobileList) mobileList.innerHTML = filterTags;

            // Show/hide clear filters button based on active filters
            if (activeFilters.length > 0) {
                if (clearFiltersButton) clearFiltersButton.classList.remove('hidden');
                if (mobileClearFiltersButton) mobileClearFiltersButton.classList.remove('hidden');
            } else {
                if (clearFiltersButton) clearFiltersButton.classList.add('hidden');
                if (mobileClearFiltersButton) mobileClearFiltersButton.classList.add('hidden');
            }
        }

        function clearSortFilter() {
            // Clear both desktop and mobile sort filters
            const desktopSortBy = document.getElementById('sort_by');
            const desktopSortDirection = document.getElementById('sort_direction');
            const mobileSortBy = document.getElementById('mobile_sort_by');
            const mobileSortDirection = document.getElementById('mobile_sort_direction');
            
            if (desktopSortBy) desktopSortBy.value = '';
            if (desktopSortDirection) desktopSortDirection.value = '';
            if (mobileSortBy) mobileSortBy.value = '';
            if (mobileSortDirection) mobileSortDirection.value = '';
            
            // Update direction options
            updateSortDirectionOptions();
            updateMobileSortDirectionOptions();
            
            // Trigger filter update
            handleDesktopFilter();
            handleFilter();
            updateActiveFiltersSummary();
        }

        function removeFilter(inputId) {
            const input = document.getElementById(inputId);
            if (input) {
                input.value = '';
                
                // Also clear the corresponding mobile/desktop input
                if (inputId.startsWith('mobile_')) {
                    const desktopId = inputId.replace('mobile_', '');
                    const desktopInput = document.getElementById(desktopId);
                    if (desktopInput) desktopInput.value = '';
                } else if (inputId === 'searchInputDesktop') {
                    // Handle search input
                } else {
                    const mobileId = 'mobile_' + inputId;
                    const mobileInput = document.getElementById(mobileId);
                    if (mobileInput) mobileInput.value = '';
                }
                
                handleDesktopFilter();
                handleFilter();
                updateActiveFiltersSummary();
                
                // Update active filters display if modal is open
                if (!document.getElementById('presetFiltersModal').classList.contains('hidden')) {
                    updateActiveFiltersDisplay();
                }
            }
        }

        // Add these new functions for panel dragging
        let isDragging = false;
        let startY;
        let startX;
        let startTranslateY;
        let currentTranslateY = 0;
        const filterPanel = document.getElementById('filterPanel');
        const filterModal = document.getElementById('filterModal');
        
        // Create Panel Touch Variables
        let isCreateDragging = false;
        let createStartY;
        let createStartX;
        const createPanel = document.getElementById('createPanel');

        // Define snap positions
        const SNAP_POSITIONS = {
            BOTTOM: 0
        };

        function initDrag() {
            if (!filterPanel) return;

            filterPanel.addEventListener('touchstart', handleTouchStart, { passive: false });
            filterPanel.addEventListener('touchmove', handleTouchMove, { passive: false });
            filterPanel.addEventListener('touchend', handleTouchEnd);
        }

        function handleTouchStart(e) {
            if (e.target.tagName === 'INPUT' || e.target.tagName === 'SELECT') return;
            
            isDragging = true;
            startY = e.touches[0].clientY;
            startX = e.touches[0].clientX;
            startTranslateY = currentTranslateY;
            
            // Only disable panel movement transition when expanded (allow dragging)
            if (!isCollapsed) {
                filterPanel.style.transition = 'none';
            }
        }

        function handleTouchMove(e) {
            if (!isDragging) return;
            e.preventDefault();

            const currentY = e.touches[0].clientY;
            const diff = currentY - startY;
            
            // Only allow visual movement when expanded
            if (!isCollapsed) {
                currentTranslateY = Math.min(Math.max(startTranslateY + diff, -window.innerHeight * 0.8), SNAP_POSITIONS.BOTTOM);
                filterPanel.style.transform = `translateY(${currentTranslateY}px)`;
            }
        }

        function handleTouchEnd(e) {
            if (!isDragging) return;
            isDragging = false;
            filterPanel.style.transition = 'transform 0.3s ease-out';
            
            // Calculate swipe velocity and direction
            const currentY = e.changedTouches ? e.changedTouches[0].clientY : startY;
            const currentX = e.changedTouches ? e.changedTouches[0].clientX : startX;
            const swipeDistanceY = currentY - startY;
            const swipeDistanceX = currentX - startX;
            const swipeThreshold = 50; // Minimum distance for a swipe
            
            // Check for horizontal left swipe first (priority to close)
            if (Math.abs(swipeDistanceX) > swipeThreshold && swipeDistanceX < 0) {
                // Swiped left - close filter panel
                closeFilterModal();
                return;
            }
            
            // Detect vertical swipe gestures and trigger collapse/expand
            if (Math.abs(swipeDistanceY) > swipeThreshold) {
                if (swipeDistanceY > 0 && !isCollapsed) {
                    // Swiped down - collapse when expanded
                    toggleFilterCollapse();
                } else if (swipeDistanceY < 0 && isCollapsed) {
                    // Swiped up - expand when collapsed
                    toggleFilterCollapse();
                }
            }
            
            // Always snap to bottom position
            currentTranslateY = SNAP_POSITIONS.BOTTOM;
            filterPanel.style.transform = `translateY(${currentTranslateY}px)`;
        }

        let isCollapsed = false;

        function toggleFilterCollapse() {
            const filterContent = document.getElementById('filterContent');
            const collapseButton = document.getElementById('collapseButton');
            const filterPanel = document.getElementById('filterPanel');
            const filterInputs = document.querySelectorAll('.filter-input');
            
            isCollapsed = !isCollapsed;
            
            if (isCollapsed) {
                // Collapse
                filterContent.style.maxHeight = '0';
                filterContent.style.opacity = '0';
                filterContent.style.overflow = 'hidden';
                filterPanel.style.paddingBottom = '0.5rem';
                collapseButton.style.transform = 'rotate(180deg)';
                
                // Hide all inputs immediately
                filterInputs.forEach(input => {
                    input.style.opacity = '0';
                    input.style.transform = 'translateY(4px)';
                });
            } else {
                // Expand
                filterContent.style.maxHeight = filterContent.scrollHeight + 'px';
                filterContent.style.opacity = '1';
                filterContent.style.overflow = 'hidden';
                filterPanel.style.paddingBottom = '1rem';
                collapseButton.style.transform = 'rotate(0deg)';
                
                // Animate inputs line by line (2 at a time)
                filterInputs.forEach((input, index) => {
                    setTimeout(() => {
                        input.style.opacity = '1';
                        input.style.transform = 'translateY(0)';
                    }, 20 * Math.floor(index / 2)); // Show 2 inputs at a time
                });
            }
        }

        function openFilterModal() {
            const modal = document.getElementById('filterModal');
            const filterButton = document.getElementById('filterButton');
            const addWineButton = document.getElementById('addWineButton');
            const buttonRect = filterButton.getBoundingClientRect();
            const filterContent = document.getElementById('filterContent');
            const collapseButton = document.getElementById('collapseButton');
            const filterInputs = document.querySelectorAll('.filter-input');
            
            // Add haptic feedback
            if (navigator.vibrate && window.innerWidth < 768) {
                navigator.vibrate(50);
            }
            
            // Reset collapse state
            isCollapsed = false;
            filterContent.style.maxHeight = filterContent.scrollHeight + 'px';
            filterContent.style.opacity = '1';
            filterContent.style.overflow = 'hidden';
            collapseButton.style.transform = 'rotate(0deg)';
            
            // Animate inputs with staggered effect
            filterInputs.forEach((input, index) => {
                input.style.opacity = '0';
                input.style.transform = 'translateY(20px) scale(0.9)';
                setTimeout(() => {
                    input.style.opacity = '1';
                    input.style.transform = 'translateY(0) scale(1)';
                    input.style.transition = 'all 0.3s cubic-bezier(0.4, 0, 0.2, 1)';
                }, 50 + (index * 30)); // Staggered animation
            });
            
            // Reset transform to bottom position
            currentTranslateY = SNAP_POSITIONS.BOTTOM;
            if (filterPanel) {
                filterPanel.style.transform = `translateY(${currentTranslateY}px)`;
            }
            
            // Position the modal at the filter button's position
            modal.style.left = `${buttonRect.left}px`;
            modal.style.bottom = `${window.innerHeight - buttonRect.bottom}px`;
            
            // Transform the filter button into the modal with bounce effect
            filterButton.style.transform = 'scale(0) rotate(180deg)';
            filterButton.style.opacity = '0';
            filterButton.style.pointerEvents = 'none';
            filterButton.style.transition = 'all 0.4s cubic-bezier(0.68, -0.55, 0.265, 1.55)';
            
            // Hide add wine button with slide animation
            addWineButton.style.transform = 'translateX(100%) scale(0.8)';
            addWineButton.style.opacity = '0';
            addWineButton.style.pointerEvents = 'none';
            addWineButton.style.transition = 'all 0.3s cubic-bezier(0.4, 0, 0.2, 1)';
            
            // Show modal with spring animation
            modal.classList.remove('scale-0', 'opacity-0');
            modal.classList.add('scale-100', 'opacity-100');
            modal.style.transition = 'all 0.4s cubic-bezier(0.68, -0.55, 0.265, 1.55)';

            // Initialize drag functionality
            initDrag();

            // Add click outside listener
            document.addEventListener('click', handleClickOutside);
        }

        function handleClickOutside(event) {
            const filterPanel = document.getElementById('mobileFilterPanel');
            const filterButton = document.getElementById('filterButton');
            
            if (filterPanel && filterButton && 
                !filterPanel.contains(event.target) && 
                !filterButton.contains(event.target)) {
                closeFilter();
            }
        }

        function closeFilterModal() {
            const modal = document.getElementById('filterModal');
            const filterButton = document.getElementById('filterButton');
            const addWineButton = document.getElementById('addWineButton');
            const filterContent = document.getElementById('filterContent');
            const collapseButton = document.getElementById('collapseButton');
            const filterInputs = document.querySelectorAll('.filter-input');
            
            // Reset collapse state
            isCollapsed = false;
            filterContent.style.maxHeight = filterContent.scrollHeight + 'px';
            filterContent.style.opacity = '1';
            filterContent.style.overflow = 'hidden';
            collapseButton.style.transform = 'rotate(0deg)';
            
            // Reset inputs
            filterInputs.forEach(input => {
                input.style.opacity = '0';
                input.style.transform = 'translateY(4px)';
            });
            
            // Reset transform to bottom position
            currentTranslateY = SNAP_POSITIONS.BOTTOM;
            if (filterPanel) {
                filterPanel.style.transform = `translateY(${currentTranslateY}px)`;
            }
            
            // Hide modal with animation
            modal.classList.remove('scale-100', 'opacity-100');
            modal.classList.add('scale-0', 'opacity-0');
            
            // Transform the filter button back
            filterButton.style.transform = 'scale(1)';
            filterButton.style.opacity = '1';
            filterButton.style.pointerEvents = 'auto';
            
            // Show add wine button
            addWineButton.style.transform = 'translateX(0)';
            addWineButton.style.opacity = '1';
            addWineButton.style.pointerEvents = 'auto';
            
            // Remove click outside listener
            document.removeEventListener('click', handleClickOutside);
        }

        // Initialize active filters summary
        document.addEventListener('DOMContentLoaded', function() {
            updateActiveFiltersSummary();
        });

        // Add event listeners to all filter inputs
        function addFilterListeners() {
            const filterInputs = document.querySelectorAll('#mobileFilterForm input, #mobileFilterForm select');
            if (filterInputs.length === 0) return;
            
            filterInputs.forEach(input => {
                // Remove change event and add input event for instant filtering
                input.addEventListener('input', () => {
                    handleFilter();
                    updateActiveFiltersSummary();
                    // Update active filters display if modal is open
                    if (!document.getElementById('presetFiltersModal').classList.contains('hidden')) {
                        updateActiveFiltersDisplay();
                    }
                });
                
                // For select elements, we still need the change event
                if (input.tagName === 'SELECT') {
                    input.addEventListener('change', () => {
                        handleFilter();
                        updateActiveFiltersSummary();
                        // Update active filters display if modal is open
                        if (!document.getElementById('presetFiltersModal').classList.contains('hidden')) {
                            updateActiveFiltersDisplay();
                        }
                    });
                }
            });
        }

        // Create Panel Touch Handlers
        function initCreateDrag() {
            if (!createPanel) return;

            createPanel.addEventListener('touchstart', handleCreateTouchStart, { passive: false });
            createPanel.addEventListener('touchmove', handleCreateTouchMove, { passive: false });
            createPanel.addEventListener('touchend', handleCreateTouchEnd);
        }

        function handleCreateTouchStart(e) {
            if (e.target.tagName === 'INPUT' || e.target.tagName === 'SELECT' || e.target.tagName === 'TEXTAREA') return;
            
            isCreateDragging = true;
            createStartY = e.touches[0].clientY;
            createStartX = e.touches[0].clientX;
        }

        function handleCreateTouchMove(e) {
            if (!isCreateDragging) return;
            // Don't prevent default to allow normal scrolling within the panel
        }

        function handleCreateTouchEnd(e) {
            if (!isCreateDragging) return;
            isCreateDragging = false;
            
            // Calculate swipe velocity and direction
            const currentY = e.changedTouches ? e.changedTouches[0].clientY : createStartY;
            const currentX = e.changedTouches ? e.changedTouches[0].clientX : createStartX;
            const swipeDistanceY = currentY - createStartY;
            const swipeDistanceX = currentX - createStartX;
            const swipeThreshold = 50; // Minimum distance for a swipe
            
            // Check for horizontal right swipe to close
            if (Math.abs(swipeDistanceX) > swipeThreshold && swipeDistanceX > 0) {
                // Swiped right - close create panel
                closeCreateModal();
                return;
            }
        }

        // Create Panel Functions
        function openCreateModal() {
            const modal = document.getElementById('createModal');
            const addWineButton = document.getElementById('addWineButton');
            const filterButton = document.getElementById('filterButton');
            const buttonRect = addWineButton.getBoundingClientRect();
            const createContent = document.getElementById('createContent');
            const createInputs = document.querySelectorAll('.create-input');
            
            // Add haptic feedback
            if (navigator.vibrate && window.innerWidth < 768) {
                navigator.vibrate(50);
            }
            
            // Reset transform to bottom position
            currentTranslateY = SNAP_POSITIONS.BOTTOM;
            if (createPanel) {
                createPanel.style.transform = `translateY(${currentTranslateY}px)`;
            }
            
            // Position the modal at the add wine button's position
            modal.style.right = `${window.innerWidth - buttonRect.right}px`;
            modal.style.bottom = `${window.innerHeight - buttonRect.bottom}px`;
            
            // Transform the add wine button into the modal
            addWineButton.style.transform = 'scale(0)';
            addWineButton.style.opacity = '0';
            addWineButton.style.pointerEvents = 'none';
            
            // Hide filter button
            filterButton.style.transform = 'translateX(-100%)';
            filterButton.style.opacity = '0';
            filterButton.style.pointerEvents = 'none';
            
            // Show modal with animation
            modal.classList.remove('scale-0', 'opacity-0');
            modal.classList.add('scale-100', 'opacity-100');

            // Animate inputs with staggered effect
            createInputs.forEach((input, index) => {
                input.style.opacity = '0';
                input.style.transform = 'translateY(20px) scale(0.9)';
                setTimeout(() => {
                    input.style.opacity = '1';
                    input.style.transform = 'translateY(0) scale(1)';
                    input.style.transition = 'all 0.3s cubic-bezier(0.4, 0, 0.2, 1)';
                }, 50 + (index * 30)); // Staggered animation
            });

            // Initialize create panel drag functionality
            initCreateDrag();

            // Add click outside listener
            document.addEventListener('click', handleCreateClickOutside);
        }

        function handleCreateClickOutside(event) {
            const createPanel = document.getElementById('createPanel');
            const addWineButton = document.getElementById('addWineButton');
            
            if (createPanel && addWineButton && 
                !createPanel.contains(event.target) && 
                !addWineButton.contains(event.target)) {
                closeCreateModal();
            }
        }

        function closeCreateModal() {
            const modal = document.getElementById('createModal');
            const addWineButton = document.getElementById('addWineButton');
            const filterButton = document.getElementById('filterButton');
            const createInputs = document.querySelectorAll('.create-input');
            
            // Reset inputs
            createInputs.forEach(input => {
                input.style.opacity = '0';
                input.style.transform = 'translateY(4px)';
            });
            
            // Hide modal with animation
            modal.classList.remove('scale-100', 'opacity-100');
            modal.classList.add('scale-0', 'opacity-0');
            
            // Transform the add wine button back
            addWineButton.style.transform = 'scale(1)';
            addWineButton.style.opacity = '1';
            addWineButton.style.pointerEvents = 'auto';
            
            // Show filter button
            filterButton.style.transform = 'translateX(0)';
            filterButton.style.opacity = '1';
            filterButton.style.pointerEvents = 'auto';
            
            // Remove click outside listener
            document.removeEventListener('click', handleCreateClickOutside);
        }

        // Initialize create panel animations
        document.addEventListener('DOMContentLoaded', function() {
            const createInputs = document.querySelectorAll('.create-input');
            createInputs.forEach(input => {
                input.style.opacity = '0';
                input.style.transform = 'translateY(4px)';
            });
        });

        function toggleEditMode(form) {
            const viewModeElements = form.querySelectorAll('.view-mode');
            const editModeElements = form.querySelectorAll('.edit-mode');
            const filterButton = document.getElementById('filterButton');
            const editIcon = filterButton.querySelector('#editIcon');
            const editButton = form.querySelector('.edit-button');
            const editModeButtons = form.querySelector('.edit-mode-buttons');
            const addWineButton = document.getElementById('addWineButton');
            const wineDetails = form.closest('.wine-details');
            
            // Update form state
            form.classList.add('editing');
            
            // Show edit mode
            viewModeElements.forEach(el => el.classList.add('hidden'));
            editModeElements.forEach(el => el.classList.remove('hidden'));
            
            // Expand the details container for edit mode
            if (wineDetails) {
                setTimeout(() => {
                    wineDetails.style.maxHeight = (wineDetails.scrollHeight + 200) + 'px';
                }, 50);
            }
            
            if (window.innerWidth < 768) {
                // Mobile view - update filter button to cancel button
                editIcon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />';
                
                // Transform add wine button to save button
                addWineButton.onclick = function() {
                    form.requestSubmit();
                };
                
                // Update add wine button icon to checkmark
                const addWineIcon = addWineButton.querySelector('svg');
                addWineIcon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />';
            } else {
                // Desktop view - show edit mode buttons
                editButton.classList.add('hidden');
                editModeButtons.classList.remove('hidden');
            }
        }

        function cancelEdit(form) {
            const viewModeElements = form.querySelectorAll('.view-mode');
            const editModeElements = form.querySelectorAll('.edit-mode');
            const filterButton = document.getElementById('filterButton');
            const editIcon = filterButton.querySelector('#editIcon');
            const editButton = form.querySelector('.edit-button');
            const editModeButtons = form.querySelector('.edit-mode-buttons');
            const addWineButton = document.getElementById('addWineButton');
            const wineDetails = form.closest('.wine-details');
            
            // Update form state
            form.classList.remove('editing');
            
            // Show view mode
            viewModeElements.forEach(el => el.classList.remove('hidden'));
            editModeElements.forEach(el => el.classList.add('hidden'));
            
            // Resize the details container back to view mode
            if (wineDetails) {
                setTimeout(() => {
                    wineDetails.style.maxHeight = (wineDetails.scrollHeight + 50) + 'px';
                }, 50);
            }
            
            if (window.innerWidth < 768) {
                // Mobile view - reset filter button to edit icon
                editIcon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />';
                
                // Reset add wine button
                addWineButton.onclick = openCreateModal;
                
                // Reset add wine button icon
                const addWineIcon = addWineButton.querySelector('svg');
                addWineIcon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>';
            } else {
                // Desktop view - show edit button
                editButton.classList.remove('hidden');
                editModeButtons.classList.add('hidden');
            }
        }

        async function handleWineUpdate(event) {
            event.preventDefault();
            const form = event.target;
            const wineId = form.dataset.wineId;
            const formData = new FormData(form);
            const data = {};
            
            // Convert FormData to object and handle empty values
            for (let [key, value] of formData.entries()) {
                if (value === '') {
                    data[key] = null;
                } else if (key === 'Price') {
                    data[key] = value ? parseFloat(value) : null;
                } else if (key === 'Year' || key === 'Quantity') {
                    data[key] = value ? parseInt(value) : null;
                } else {
                    data[key] = value;
                }
            }
            
            try {
                const response = await fetch(`/wines/${wineId}`, {
                    method: 'PUT',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json',
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(data)
                });

                if (!response.ok) {
                    const errorData = await response.json();
                    throw new Error(errorData.message || 'Network response was not ok');
                }

                const updatedWine = await response.json();
                
                // Update the main display elements
                const wineItem = form.closest('.wine-item');
                const nameElement = wineItem.querySelector('h2');
                const yearElement = wineItem.querySelector('.text-gray-300');
                const quantityElement = wineItem.querySelector(`#quantity-${wineId}`);
                const kindBadge = wineItem.querySelector('.inline-flex');
                
                if (nameElement) nameElement.textContent = updatedWine.Name;
                if (yearElement) yearElement.textContent = updatedWine.Year;
                if (quantityElement) quantityElement.textContent = updatedWine.Quantity;
                if (kindBadge && (updatedWine.Storage === 'Standard' || !updatedWine.Storage)) {
                    kindBadge.textContent = updatedWine.Kind;
                }
                
                // Update the view mode elements with new values
                const viewModeContainer = form.querySelector('.view-mode');
                if (viewModeContainer) {
                    // Find and update each field by looking for the label text
                    const fieldMappings = {
                        'Grape': updatedWine.Grape,
                        'Type': updatedWine.Type,
                        'Storage': updatedWine.Storage,
                        'Price': updatedWine.Price,
                        'Winery': updatedWine.Winery,
                        'Region': updatedWine.Region,
                        'Country': updatedWine.Country,
                        'Comment': updatedWine.Comment
                    };
                    
                    Object.entries(fieldMappings).forEach(([fieldName, value]) => {
                        // Find the div containing the field label
                        const fieldDivs = viewModeContainer.querySelectorAll('div');
                        fieldDivs.forEach(div => {
                            const label = div.querySelector('span.font-medium');
                            if (label && label.textContent.trim() === fieldName) {
                                const valueSpan = div.querySelector('span.text-gray-300');
                                if (valueSpan) {
                                    if (fieldName === 'Price') {
                                        valueSpan.textContent = value ? '€' + parseFloat(value).toFixed(2) : '-';
                                    } else {
                                        valueSpan.textContent = value || '-';
                                    }
                                }
                            }
                        });
                    });
                }

                // Switch back to view mode
                cancelEdit(form);
                
            } catch (error) {
                console.error('Error:', error);
                alert(error.message || 'Error updating wine. Please try again.');
            }

            return false;
        }

        // Preset Filters Functionality
        let presetFilters = [];

        async function openPresetFiltersModal() {
            document.getElementById('presetFiltersModal').classList.remove('hidden');
            await loadPresetFilters();
            updateActiveFiltersDisplay();
        }

        function closePresetFiltersModal() {
            document.getElementById('presetFiltersModal').classList.add('hidden');
            document.getElementById('newPresetName').value = '';
            document.getElementById('setAsDefault').checked = false;
        }

        async function loadPresetFilters() {
            try {
                const response = await fetch('/preset-filters');
                presetFilters = await response.json();
                renderPresetFilters();
            } catch (error) {
                console.error('Error loading preset filters:', error);
            }
        }

        function renderPresetFilters() {
            const presetsList = document.getElementById('presetsList');
            const noPresetsMessage = document.getElementById('noPresetsMessage');

            if (presetFilters.length === 0) {
                presetsList.innerHTML = '';
                noPresetsMessage.classList.remove('hidden');
                return;
            }

            noPresetsMessage.classList.add('hidden');
            presetsList.innerHTML = presetFilters.map(preset => `
                <div onclick="applyPresetFilter(${preset.id})" class="preset-item bg-[#2D2D2D] rounded-lg shadow-lg p-6 transform transition-all duration-300 hover:scale-[1.02] hover:shadow-xl cursor-pointer relative border border-gray-700 hover:border-[#722F37]">
                    <!-- Delete X button -->
                    <button onclick="event.stopPropagation(); showDeletePresetModal(${preset.id})" 
                        class="absolute top-3 right-3 text-gray-400 hover:text-white transition-colors duration-200 z-10">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                    
                    <!-- Preset Name -->
                    <div class="mb-4 pr-8">
                        <h2 class="text-xl sm:text-2xl font-semibold text-white">
                            ${preset.name}
                        </h2>
                    </div>
                    
                    <!-- Bottom Row: Default badge, separator, and filter tags -->
                    <div class="flex items-center space-x-4">
                        ${preset.is_default ? `
                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-[#722F37] text-white">
                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                                Default
                            </span>
                            <div class="w-px h-4 bg-gray-600"></div>
                        ` : ''}
                        <div class="flex flex-wrap gap-2">
                            ${getFilterTags(preset.filters)}
                        </div>
                    </div>
                </div>
            `).join('');
        }

        function getFilterSummary(filters) {
            const activeFilters = [];
            
            Object.entries(filters).forEach(([key, value]) => {
                if (value && value !== '') {
                    if (key === 'sort_by' && filters.sort_direction) {
                        const sortText = getSortDisplayText(value, filters.sort_direction);
                        activeFilters.push(sortText);
                    } else if (key !== 'sort_direction') {
                        const displayKey = key.charAt(0).toUpperCase() + key.slice(1).replace('_', ' ');
                        activeFilters.push(`${displayKey}: ${value}`);
                    }
                }
            });
            
            return activeFilters.length > 0 ? activeFilters.join(', ') : 'No filters applied';
        }

        function getFilterTags(filters) {
            const filterTags = [];
            
            Object.entries(filters).forEach(([key, value]) => {
                if (value && value !== '') {
                    if (key === 'sort_by' && filters.sort_direction) {
                        const sortText = getSortDisplayText(value, filters.sort_direction);
                        filterTags.push(`<div class="flex items-center space-x-2 px-3 py-1 bg-[#722F37] text-white rounded-full text-sm">${sortText}</div>`);
                    } else if (key !== 'sort_direction') {
                        const displayKey = key.charAt(0).toUpperCase() + key.slice(1).replace('_', ' ');
                        filterTags.push(`<div class="flex items-center space-x-2 px-3 py-1 bg-[#3D3D3D] text-white rounded-full text-sm">${displayKey}: ${value}</div>`);
                    }
                }
            });
            
            return filterTags.join('');
        }

        function getCurrentFilters() {
            const filters = {};
            
            // Desktop filters
            const desktopInputs = document.querySelectorAll('#filterForm input, #filterForm select');
            desktopInputs.forEach(input => {
                if (input.value && input.value !== '') {
                    filters[input.name] = input.value;
                }
            });
            
            // Search input
            const searchInput = document.getElementById('searchInputDesktop');
            if (searchInput && searchInput.value) {
                filters.search = searchInput.value;
            }
            
            // If no desktop filters, check mobile filters
            if (Object.keys(filters).length === 0) {
                const mobileInputs = document.querySelectorAll('#mobileFilterForm input, #mobileFilterForm select');
                mobileInputs.forEach(input => {
                    if (input.value && input.value !== '') {
                        filters[input.name] = input.value;
                    }
                });
            }
            
            return filters;
        }

        function updateActiveFiltersDisplay() {
            const filters = getCurrentFilters();
            const activeFiltersDisplay = document.getElementById('activeFiltersDisplay');
            
            if (Object.keys(filters).length === 0) {
                activeFiltersDisplay.innerHTML = '<span class="text-gray-500 italic">No filters currently active</span>';
                return;
            }
            
            const filterTags = [];
            Object.entries(filters).forEach(([key, value]) => {
                if (value && value !== '') {
                    if (key === 'sort_by' && filters.sort_direction) {
                        const sortText = getSortDisplayText(value, filters.sort_direction);
                        filterTags.push(`<span class="inline-block px-2 py-1 bg-[#722F37] text-white rounded text-xs mr-1 mb-1">${sortText}</span>`);
                    } else if (key !== 'sort_direction') {
                        const displayKey = key.charAt(0).toUpperCase() + key.slice(1).replace('_', ' ');
                        filterTags.push(`<span class="inline-block px-2 py-1 bg-[#3D3D3D] text-white rounded text-xs mr-1 mb-1">${displayKey}: ${value}</span>`);
                    }
                }
            });
            
            activeFiltersDisplay.innerHTML = filterTags.length > 0 ? filterTags.join('') : '<span class="text-gray-500 italic">No filters currently active</span>';
        }

        async function saveCurrentFilters() {
            const name = document.getElementById('newPresetName').value.trim();
            const isDefault = document.getElementById('setAsDefault').checked;
            
            if (!name) {
                showNotification('Please enter a name for the preset filter.', 'error');
                return;
            }
            
            const filters = getCurrentFilters();
            
            // Check if there are any active filters
            if (Object.keys(filters).length === 0) {
                showNotification('No filters are currently active. Please apply some filters before saving a preset.', 'error');
                return;
            }
            
            try {
                const response = await fetch('/preset-filters', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({
                        name: name,
                        filters: filters,
                        is_default: isDefault
                    })
                });
                
                if (response.ok) {
                    document.getElementById('newPresetName').value = '';
                    document.getElementById('setAsDefault').checked = false;
                    await loadPresetFilters();
                    updateActiveFiltersDisplay();
                    
                    // Show success message
                    showNotification('Preset filter saved successfully!', 'success');
                } else {
                    throw new Error('Failed to save preset filter');
                }
            } catch (error) {
                console.error('Error saving preset filter:', error);
                showNotification('Failed to save preset filter. Please try again.', 'error');
            }
        }

        async function applyPresetFilter(presetId) {
            const preset = presetFilters.find(p => p.id === presetId);
            if (!preset) return;
            
            // Clear current filters first
            resetFilters();
            
            // Apply preset filters in two passes to handle sort dependencies
            // First pass: Apply all filters except sort_direction
            Object.entries(preset.filters).forEach(([key, value]) => {
                if (key === 'sort_direction') return; // Skip sort_direction in first pass
                
                const desktopInput = document.querySelector(`#filterForm [name="${key}"]`);
                const mobileInput = document.querySelector(`#mobileFilterForm [name="${key}"]`);
                const searchInput = document.getElementById('searchInputDesktop');
                
                if (key === 'search' && searchInput) {
                    searchInput.value = value;
                } else if (desktopInput) {
                    desktopInput.value = value;
                    if (desktopInput.tagName === 'SELECT' && key === 'sort_by') {
                        updateSortDirectionOptions();
                    }
                }
                
                if (mobileInput) {
                    mobileInput.value = value;
                    if (mobileInput.tagName === 'SELECT' && key === 'sort_by') {
                        updateMobileSortDirectionOptions();
                    }
                }
            });
            
            // Second pass: Apply sort_direction after sort_by options are updated
            if (preset.filters.sort_direction) {
                const desktopSortDirection = document.getElementById('sort_direction');
                const mobileSortDirection = document.getElementById('mobile_sort_direction');
                
                if (desktopSortDirection) {
                    desktopSortDirection.value = preset.filters.sort_direction;
                }
                if (mobileSortDirection) {
                    mobileSortDirection.value = preset.filters.sort_direction;
                }
            }
            
            // Add a small delay to ensure all DOM updates are complete
            setTimeout(() => {
                // Trigger filter update
                handleDesktopFilter();
                handleFilter();
                updateActiveFiltersSummary();
            }, 50);
            
            closePresetFiltersModal();
            showNotification(`Applied preset: ${preset.name}`, 'success');
        }

        async function setDefaultPreset(presetId) {
            try {
                const response = await fetch(`/preset-filters/${presetId}/default`, {
                    method: 'PATCH',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    }
                });
                
                if (response.ok) {
                    await loadPresetFilters();
                    showNotification('Default preset updated!', 'success');
                } else {
                    throw new Error('Failed to set default preset');
                }
            } catch (error) {
                console.error('Error setting default preset:', error);
                showNotification('Failed to set default preset. Please try again.', 'error');
            }
        }

        async function clearDefaultPreset() {
            try {
                const response = await fetch('/preset-filters-default', {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    }
                });
                
                if (response.ok) {
                    await loadPresetFilters();
                    showNotification('Default preset cleared!', 'success');
                } else {
                    throw new Error('Failed to clear default preset');
                }
            } catch (error) {
                console.error('Error clearing default preset:', error);
                showNotification('Failed to clear default preset. Please try again.', 'error');
            }
        }

        // Variables for delete preset confirmation
        let pendingDeletePresetId = null;
        let pendingDeletePresetName = null;

        function showDeletePresetModal(presetId) {
            const preset = presetFilters.find(p => p.id === presetId);
            if (!preset) return;
            
            pendingDeletePresetId = presetId;
            pendingDeletePresetName = preset.name;
            
            // Update modal content with preset name
            document.getElementById('deletePresetName').textContent = preset.name;
            document.getElementById('deletePresetModal').classList.remove('hidden');
        }

        function hideDeletePresetModal() {
            document.getElementById('deletePresetModal').classList.add('hidden');
            pendingDeletePresetId = null;
            pendingDeletePresetName = null;
        }

        async function confirmDeletePreset() {
            if (pendingDeletePresetId === null) return;
            
            try {
                const response = await fetch(`/preset-filters/${pendingDeletePresetId}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    }
                });
                
                if (response.ok) {
                    await loadPresetFilters();
                    showNotification('Preset filter deleted!', 'success');
                } else {
                    throw new Error('Failed to delete preset filter');
                }
            } catch (error) {
                console.error('Error deleting preset filter:', error);
                showNotification('Failed to delete preset filter. Please try again.', 'error');
            }
            
            hideDeletePresetModal();
        }

        async function deletePresetFilter(presetId) {
            showDeletePresetModal(presetId);
        }

        function showNotification(message, type = 'info') {
            // Simple console log instead of toast notifications
            console.log(`${type.toUpperCase()}: ${message}`);
        }

        // Load default preset on page load
        async function loadDefaultPreset() {
            try {
                const response = await fetch('/preset-filters');
                const presets = await response.json();
                const defaultPreset = presets.find(p => p.is_default);
                
                if (defaultPreset) {
                    // Apply default preset filters in two passes to handle sort dependencies
                    // First pass: Apply all filters except sort_direction
                    Object.entries(defaultPreset.filters).forEach(([key, value]) => {
                        if (key === 'sort_direction') return; // Skip sort_direction in first pass
                        
                        const desktopInput = document.querySelector(`#filterForm [name="${key}"]`);
                        const mobileInput = document.querySelector(`#mobileFilterForm [name="${key}"]`);
                        const searchInput = document.getElementById('searchInputDesktop');
                        
                        if (key === 'search' && searchInput) {
                            searchInput.value = value;
                        } else if (desktopInput) {
                            desktopInput.value = value;
                            if (desktopInput.tagName === 'SELECT' && key === 'sort_by') {
                                updateSortDirectionOptions();
                            }
                        }
                        
                        if (mobileInput) {
                            mobileInput.value = value;
                            if (mobileInput.tagName === 'SELECT' && key === 'sort_by') {
                                updateMobileSortDirectionOptions();
                            }
                        }
                    });
                    
                    // Second pass: Apply sort_direction after sort_by options are updated
                    if (defaultPreset.filters.sort_direction) {
                        const desktopSortDirection = document.getElementById('sort_direction');
                        const mobileSortDirection = document.getElementById('mobile_sort_direction');
                        
                        if (desktopSortDirection) {
                            desktopSortDirection.value = defaultPreset.filters.sort_direction;
                        }
                        if (mobileSortDirection) {
                            mobileSortDirection.value = defaultPreset.filters.sort_direction;
                        }
                    }
                    
                    // Trigger filter update
                    setTimeout(() => {
                        handleDesktopFilter();
                        handleFilter();
                        updateActiveFiltersSummary();
                    }, 100);
                }
            } catch (error) {
                console.error('Error loading default preset:', error);
            }
        }

        // Coming Soon popup for Settings
        function showComingSoonPopup() {
            document.getElementById('comingSoonModal').classList.remove('hidden');
        }

        function hideComingSoonPopup() {
            document.getElementById('comingSoonModal').classList.add('hidden');
        }


    </script>
    @endpush

    <!-- Preset Filters Modal -->
    <div id="presetFiltersModal" class="fixed inset-0 flex items-center justify-center z-50 bg-black bg-opacity-60 transition-opacity duration-200 hidden">
        <div class="bg-[#2D2D2D] rounded-lg shadow-2xl p-4 sm:p-6 max-w-4xl w-full mx-2 sm:mx-4 max-h-[95vh] overflow-y-auto">
            <div class="flex justify-between items-center mb-4 sm:mb-6">
                <h2 class="text-xl sm:text-2xl font-bold text-white flex items-center">
                    <svg class="w-5 h-5 sm:w-6 sm:h-6 mr-2 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/>
                    </svg>
                    <span class="hidden sm:inline">Preset Filters</span>
                    <span class="sm:hidden">Presets</span>
                </h2>
                <button onclick="closePresetFiltersModal()" class="text-gray-400 hover:text-white transition-colors duration-200">
                    <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <!-- Active Filters Display -->
            <div class="mb-6 p-3 sm:p-4 bg-[#3D3D3D]/50 rounded-lg border border-gray-600/50">
                <h3 class="text-sm sm:text-base font-medium text-gray-200 mb-2 flex items-center">
                    <svg class="w-4 h-4 mr-2 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    Active Filters to Save
                </h3>
                <div id="activeFiltersDisplay" class="text-sm text-gray-400">
                    <!-- Active filters will be displayed here -->
                </div>
            </div>

            <!-- Save Current Filters Section -->
            <div class="mb-6 sm:mb-8 p-3 sm:p-4 bg-[#3D3D3D]/50 rounded-lg border border-gray-600/50">
                <h3 class="text-base sm:text-lg font-semibold text-white mb-3 flex items-center">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5 mr-2 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    Save Current Filters
                </h3>
                <div class="space-y-3">
                    <input type="text" id="newPresetName" placeholder="Enter preset name..." 
                        class="w-full bg-[#2D2D2D] text-white rounded-lg px-3 sm:px-4 py-2 border border-gray-600 focus:outline-none focus:ring-2 focus:ring-[#722F37] focus:border-[#722F37] text-sm sm:text-base">
                    
                    <div class="flex items-center">
                        <input type="checkbox" id="setAsDefault" class="mr-2 rounded border-gray-600 bg-[#2D2D2D] text-[#722F37] focus:ring-[#722F37]">
                        <label for="setAsDefault" class="text-gray-300 text-xs sm:text-sm">Set as default filter on login</label>
                    </div>
                    
                    <button onclick="saveCurrentFilters()" 
                        class="w-full px-4 sm:px-6 py-2 bg-[#722F37] text-white rounded-lg hover:bg-[#8B3A44] transition-colors duration-200 flex items-center justify-center space-x-2 text-sm sm:text-base">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        <span>Save</span>
                    </button>
                </div>
            </div>

            <!-- Existing Presets Section -->
            <div>
                <h3 class="text-base sm:text-lg font-semibold text-white mb-4 flex items-center">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5 mr-2 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                    </svg>
                    Your Presets
                </h3>
                <div id="presetsList" class="space-y-3">
                    <!-- Presets will be loaded here -->
                </div>
                <div id="noPresetsMessage" class="text-center py-6 sm:py-8 text-gray-400 hidden">
                    <svg class="w-10 h-10 sm:w-12 sm:h-12 mx-auto mb-3 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/>
                    </svg>
                    <p class="text-sm sm:text-base">No preset filters saved yet.</p>
                    <p class="text-xs sm:text-sm mt-1">Save your current filters above to get started!</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Zero Quantity Warning Modal -->
    <div id="zeroQuantityModal" class="fixed inset-0 flex items-center justify-center z-50 bg-black bg-opacity-60 transition-opacity duration-200 hidden">
        <div class="bg-[#2D2D2D] rounded-2xl shadow-2xl p-8 max-w-md w-full mx-4 flex flex-col items-center border border-[#722F37] relative animate-fade-in"
             style="box-shadow: 0 10px 40px 0 rgba(0,0,0,0.5);">
            <div class="flex flex-col items-center w-full">
                <div class="flex items-center justify-center w-16 h-16 rounded-full bg-[#722F37]/20 mb-4">
                    <svg class="w-10 h-10 text-[#722F37]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M21 12c0 4.97-4.03 9-9 9s-9-4.03-9-9 4.03-9 9-9 9z" />
                    </svg>
                </div>
                <h3 class="text-2xl font-bold text-white mb-2 text-center">Delete Wine?</h3>
                <p class="text-gray-300 mb-6 text-center text-base sm:text-lg">Setting the quantity to <span class="font-semibold text-[#722F37]">0</span> will <span class="font-semibold text-[#722F37]">delete</span> this wine from your collection.<br>Are you sure you want to continue?</p>
            </div>
            <div class="flex flex-col sm:flex-row justify-end gap-3 w-full mt-2">
                <button onclick="hideZeroQuantityModal()" class="px-5 py-2 bg-[#3D3D3D] text-white rounded-lg hover:bg-[#4D4D4D] transition-colors duration-200 w-full sm:w-auto">
                    Cancel
                </button>
                <button onclick="confirmZeroQuantity()" class="px-5 py-2 bg-[#722F37] text-white rounded-lg hover:bg-[#8B3A44] transition-colors duration-200 w-full sm:w-auto">
                    Yes, Delete
                </button>
            </div>
        </div>
    </div>

    <!-- Coming Soon Modal -->
    <div id="comingSoonModal" class="fixed inset-0 flex items-center justify-center z-50 bg-black bg-opacity-60 transition-opacity duration-200 hidden">
        <div class="bg-[#2D2D2D] rounded-2xl shadow-2xl p-8 max-w-md w-full mx-4 flex flex-col items-center border border-[#722F37] relative animate-fade-in"
             style="box-shadow: 0 10px 40px 0 rgba(0,0,0,0.5);">
            <div class="flex flex-col items-center w-full">
                <div class="flex items-center justify-center w-16 h-16 rounded-full bg-[#722F37]/20 mb-4">
                    <svg class="w-10 h-10 text-[#722F37]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </div>
                <h3 class="text-2xl font-bold text-white mb-2 text-center">Coming Soon!</h3>
                <p class="text-gray-300 mb-6 text-center text-base sm:text-lg">Settings functionality is currently under development and will be available in a future update.</p>
            </div>
            <div class="flex justify-center w-full">
                <button onclick="hideComingSoonPopup()" class="px-6 py-2 bg-[#722F37] text-white rounded-lg hover:bg-[#8B3A44] transition-colors duration-200">
                    Got it
                </button>
            </div>
        </div>
    </div>

    <!-- Delete Preset Filter Modal -->
    <div id="deletePresetModal" class="fixed inset-0 flex items-center justify-center z-50 bg-black bg-opacity-60 transition-opacity duration-200 hidden">
        <div class="bg-[#2D2D2D] rounded-2xl shadow-2xl p-8 max-w-md w-full mx-4 flex flex-col items-center border border-[#722F37] relative animate-fade-in"
             style="box-shadow: 0 10px 40px 0 rgba(0,0,0,0.5);">
            <div class="flex flex-col items-center w-full">
                <div class="flex items-center justify-center w-16 h-16 rounded-full bg-[#722F37]/20 mb-4">
                    <svg class="w-10 h-10 text-[#722F37]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                    </svg>
                </div>
                <h3 class="text-2xl font-bold text-white mb-2 text-center">Delete Preset Filter?</h3>
                <p class="text-gray-300 mb-6 text-center text-base sm:text-lg">Are you sure you want to delete the preset filter <span class="font-semibold text-[#722F37]" id="deletePresetName"></span>?<br>This action cannot be undone.</p>
            </div>
            <div class="flex flex-col sm:flex-row justify-end gap-3 w-full mt-2">
                <button onclick="hideDeletePresetModal()" class="px-5 py-2 bg-[#3D3D3D] text-white rounded-lg hover:bg-[#4D4D4D] transition-colors duration-200 w-full sm:w-auto">
                    Cancel
                </button>
                <button onclick="confirmDeletePreset()" class="px-5 py-2 bg-[#722F37] text-white rounded-lg hover:bg-[#8B3A44] transition-colors duration-200 w-full sm:w-auto">
                    Yes, Delete
                </button>
            </div>
        </div>
    </div>
</x-app-layout> 