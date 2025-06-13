<x-app-layout>
    <div class="min-h-screen bg-[#1A1A1A]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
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
                    <div class="bg-[#2D2D2D] rounded-lg shadow-lg p-6 sticky top-24">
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
                            <div class="wine-item bg-[#2D2D2D] rounded-lg shadow-lg p-6 transform transition-all duration-300 hover:scale-[1.02] hover:shadow-xl"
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
                                <div class="wine-details hidden mt-4 pt-4 border-t border-gray-700 overflow-hidden transition-all duration-300 ease-in-out" style="max-height: 0; opacity: 0; transform: translateY(-10px);">
                                    <form class="wine-edit-form" data-wine-id="{{ $wine->WineId }}" onsubmit="return handleWineUpdate(event)">
                                        <div class="grid grid-cols-2 gap-4 text-sm">
                                            <!-- Grape field spans 2 columns -->
                                            <div class="col-span-2 p-4 bg-[#3D3D3D]/50 rounded-lg border border-gray-600/50 hover:bg-[#3D3D3D]/70 transition-colors duration-200">
                                                <span class="block font-medium text-gray-200 mb-1.5">Grape</span>
                                                <div class="view-mode">
                                                    <span class="text-gray-300">{{ $wine->Grape ?: '-' }}</span>
                                                </div>
                                                <div class="edit-mode hidden">
                                                    <input type="text" name="Grape" value="{{ $wine->Grape }}" class="w-full bg-[#2D2D2D] text-white rounded-md border-gray-600 focus:border-gray-500 focus:ring-gray-500">
                                                </div>
                                            </div>

                                            <!-- Regular single-column fields -->
                                            <div class="p-4 bg-[#3D3D3D]/50 rounded-lg border border-gray-600/50 hover:bg-[#3D3D3D]/70 transition-colors duration-200">
                                                <span class="block font-medium text-gray-200 mb-1.5">Type</span>
                                                <div class="view-mode">
                                                    <span class="text-gray-300">{{ $wine->Type ?: '-' }}</span>
                                                </div>
                                                <div class="edit-mode hidden">
                                                    <select name="Type" class="w-full bg-[#2D2D2D] text-white rounded-md border-gray-600 focus:border-gray-500 focus:ring-gray-500">
                                                        <option value="">Select Type</option>
                                                        <option value="Standard" {{ $wine->Type == 'Standard' ? 'selected' : '' }}>Standard</option>
                                                        <option value="Dessert" {{ $wine->Type == 'Dessert' ? 'selected' : '' }}>Dessert</option>
                                                        <option value="Sparkling" {{ $wine->Type == 'Sparkling' ? 'selected' : '' }}>Sparkling</option>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="p-4 bg-[#3D3D3D]/50 rounded-lg border border-gray-600/50 hover:bg-[#3D3D3D]/70 transition-colors duration-200">
                                                <span class="block font-medium text-gray-200 mb-1.5">Storage</span>
                                                <div class="view-mode">
                                                    <span class="text-gray-300">{{ $wine->Storage ?: '-' }}</span>
                                                </div>
                                                <div class="edit-mode hidden">
                                                    <select name="Storage" class="w-full bg-[#2D2D2D] text-white rounded-md border-gray-600 focus:border-gray-500 focus:ring-gray-500">
                                                        <option value="Standard" {{ $wine->Storage == 'Standard' ? 'selected' : '' }}>Standard</option>
                                                        <option value="Preserve" {{ $wine->Storage == 'Preserve' ? 'selected' : '' }}>Preserve</option>
                                                        <option value="Archive" {{ $wine->Storage == 'Archive' ? 'selected' : '' }}>Archive</option>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="p-4 bg-[#3D3D3D]/50 rounded-lg border border-gray-600/50 hover:bg-[#3D3D3D]/70 transition-colors duration-200">
                                                <span class="block font-medium text-gray-200 mb-1.5">Price</span>
                                                <div class="view-mode">
                                                    <span class="text-gray-300">{{ $wine->Price ? '€' . number_format($wine->Price, 2) : '-' }}</span>
                                                </div>
                                                <div class="edit-mode hidden">
                                                    <input type="number" step="0.01" name="Price" value="{{ $wine->Price }}" class="w-full bg-[#2D2D2D] text-white rounded-md border-gray-600 focus:border-gray-500 focus:ring-gray-500">
                                                </div>
                                            </div>

                                            <div class="p-4 bg-[#3D3D3D]/50 rounded-lg border border-gray-600/50 hover:bg-[#3D3D3D]/70 transition-colors duration-200">
                                                <span class="block font-medium text-gray-200 mb-1.5">Winery</span>
                                                <div class="view-mode">
                                                    <span class="text-gray-300">{{ $wine->Winery ?: '-' }}</span>
                                                </div>
                                                <div class="edit-mode hidden">
                                                    <input type="text" name="Winery" value="{{ $wine->Winery }}" class="w-full bg-[#2D2D2D] text-white rounded-md border-gray-600 focus:border-gray-500 focus:ring-gray-500">
                                                </div>
                                            </div>

                                            <div class="p-4 bg-[#3D3D3D]/50 rounded-lg border border-gray-600/50 hover:bg-[#3D3D3D]/70 transition-colors duration-200">
                                                <span class="block font-medium text-gray-200 mb-1.5">Region</span>
                                                <div class="view-mode">
                                                    <span class="text-gray-300">{{ $wine->Region ?: '-' }}</span>
                                                </div>
                                                <div class="edit-mode hidden">
                                                    <input type="text" name="Region" value="{{ $wine->Region }}" class="w-full bg-[#2D2D2D] text-white rounded-md border-gray-600 focus:border-gray-500 focus:ring-gray-500">
                                                </div>
                                            </div>

                                            <div class="p-4 bg-[#3D3D3D]/50 rounded-lg border border-gray-600/50 hover:bg-[#3D3D3D]/70 transition-colors duration-200">
                                                <span class="block font-medium text-gray-200 mb-1.5">Country</span>
                                                <div class="view-mode">
                                                    <span class="text-gray-300">{{ $wine->Country ?: '-' }}</span>
                                                </div>
                                                <div class="edit-mode hidden">
                                                    <input type="text" name="Country" value="{{ $wine->Country }}" class="w-full bg-[#2D2D2D] text-white rounded-md border-gray-600 focus:border-gray-500 focus:ring-gray-500">
                                                </div>
                                            </div>

                                            <!-- Comment field spans 2 columns -->
                                            <div class="col-span-2 p-4 bg-[#3D3D3D]/50 rounded-lg border border-gray-600/50 hover:bg-[#3D3D3D]/70 transition-colors duration-200">
                                                <span class="block font-medium text-gray-200 mb-1.5">Comment</span>
                                                <div class="view-mode">
                                                    <span class="text-gray-300">{{ $wine->Comment ?: '-' }}</span>
                                                </div>
                                                <div class="edit-mode hidden">
                                                    <textarea name="Comment" rows="3" class="w-full bg-[#2D2D2D] text-white rounded-md border-gray-600 focus:border-gray-500 focus:ring-gray-500">{{ $wine->Comment }}</textarea>
                                                </div>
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
                        <div class="wine-item bg-[#2D2D2D] rounded-lg shadow-lg p-6 transform transition-all duration-300 hover:scale-[1.02] hover:shadow-xl opacity-0 translate-y-4 animate-fade-in-up"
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
                            <div class="wine-details hidden mt-4 pt-4 border-t border-gray-700 overflow-hidden transition-all duration-300 ease-in-out" style="max-height: 0; opacity: 0; transform: translateY(-10px);">
                                <form class="wine-edit-form" data-wine-id="{{ $wine->WineId }}" onsubmit="return handleWineUpdate(event)">
                                    <div class="grid grid-cols-2 gap-4 text-sm">
                                        <!-- Grape field spans 2 columns -->
                                        <div class="col-span-2 p-4 bg-[#3D3D3D]/50 rounded-lg border border-gray-600/50 hover:bg-[#3D3D3D]/70 transition-colors duration-200">
                                            <span class="block font-medium text-gray-200 mb-1.5">Grape</span>
                                            <div class="view-mode">
                                                <span class="text-gray-300">{{ $wine->Grape ?: '-' }}</span>
                                            </div>
                                            <div class="edit-mode hidden">
                                                <input type="text" name="Grape" value="{{ $wine->Grape }}" class="w-full bg-[#2D2D2D] text-white rounded-md border-gray-600 focus:border-gray-500 focus:ring-gray-500">
                                            </div>
                                        </div>

                                        <!-- Regular single-column fields -->
                                        <div class="p-4 bg-[#3D3D3D]/50 rounded-lg border border-gray-600/50 hover:bg-[#3D3D3D]/70 transition-colors duration-200">
                                            <span class="block font-medium text-gray-200 mb-1.5">Type</span>
                                            <div class="view-mode">
                                                <span class="text-gray-300">{{ $wine->Type ?: '-' }}</span>
                                            </div>
                                            <div class="edit-mode hidden">
                                                <select name="Type" class="w-full bg-[#2D2D2D] text-white rounded-md border-gray-600 focus:border-gray-500 focus:ring-gray-500">
                                                    <option value="">Select Type</option>
                                                    <option value="Standard" {{ $wine->Type == 'Standard' ? 'selected' : '' }}>Standard</option>
                                                    <option value="Dessert" {{ $wine->Type == 'Dessert' ? 'selected' : '' }}>Dessert</option>
                                                    <option value="Sparkling" {{ $wine->Type == 'Sparkling' ? 'selected' : '' }}>Sparkling</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="p-4 bg-[#3D3D3D]/50 rounded-lg border border-gray-600/50 hover:bg-[#3D3D3D]/70 transition-colors duration-200">
                                            <span class="block font-medium text-gray-200 mb-1.5">Storage</span>
                                            <div class="view-mode">
                                                <span class="text-gray-300">{{ $wine->Storage ?: '-' }}</span>
                                            </div>
                                            <div class="edit-mode hidden">
                                                <select name="Storage" class="w-full bg-[#2D2D2D] text-white rounded-md border-gray-600 focus:border-gray-500 focus:ring-gray-500">
                                                    <option value="Standard" {{ $wine->Storage == 'Standard' ? 'selected' : '' }}>Standard</option>
                                                    <option value="Preserve" {{ $wine->Storage == 'Preserve' ? 'selected' : '' }}>Preserve</option>
                                                    <option value="Archive" {{ $wine->Storage == 'Archive' ? 'selected' : '' }}>Archive</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="p-4 bg-[#3D3D3D]/50 rounded-lg border border-gray-600/50 hover:bg-[#3D3D3D]/70 transition-colors duration-200">
                                            <span class="block font-medium text-gray-200 mb-1.5">Price</span>
                                            <div class="view-mode">
                                                <span class="text-gray-300">{{ $wine->Price ? '€' . number_format($wine->Price, 2) : '-' }}</span>
                                            </div>
                                            <div class="edit-mode hidden">
                                                <input type="number" step="0.01" name="Price" value="{{ $wine->Price }}" class="w-full bg-[#2D2D2D] text-white rounded-md border-gray-600 focus:border-gray-500 focus:ring-gray-500">
                                            </div>
                                        </div>

                                        <div class="p-4 bg-[#3D3D3D]/50 rounded-lg border border-gray-600/50 hover:bg-[#3D3D3D]/70 transition-colors duration-200">
                                            <span class="block font-medium text-gray-200 mb-1.5">Winery</span>
                                            <div class="view-mode">
                                                <span class="text-gray-300">{{ $wine->Winery ?: '-' }}</span>
                                            </div>
                                            <div class="edit-mode hidden">
                                                <input type="text" name="Winery" value="{{ $wine->Winery }}" class="w-full bg-[#2D2D2D] text-white rounded-md border-gray-600 focus:border-gray-500 focus:ring-gray-500">
                                            </div>
                                        </div>

                                        <div class="p-4 bg-[#3D3D3D]/50 rounded-lg border border-gray-600/50 hover:bg-[#3D3D3D]/70 transition-colors duration-200">
                                            <span class="block font-medium text-gray-200 mb-1.5">Region</span>
                                            <div class="view-mode">
                                                <span class="text-gray-300">{{ $wine->Region ?: '-' }}</span>
                                            </div>
                                            <div class="edit-mode hidden">
                                                <input type="text" name="Region" value="{{ $wine->Region }}" class="w-full bg-[#2D2D2D] text-white rounded-md border-gray-600 focus:border-gray-500 focus:ring-gray-500">
                                            </div>
                                        </div>

                                        <div class="p-4 bg-[#3D3D3D]/50 rounded-lg border border-gray-600/50 hover:bg-[#3D3D3D]/70 transition-colors duration-200">
                                            <span class="block font-medium text-gray-200 mb-1.5">Country</span>
                                            <div class="view-mode">
                                                <span class="text-gray-300">{{ $wine->Country ?: '-' }}</span>
                                            </div>
                                            <div class="edit-mode hidden">
                                                <input type="text" name="Country" value="{{ $wine->Country }}" class="w-full bg-[#2D2D2D] text-white rounded-md border-gray-600 focus:border-gray-500 focus:ring-gray-500">
                                            </div>
                                        </div>

                                        <!-- Comment field spans 2 columns -->
                                        <div class="col-span-2 p-4 bg-[#3D3D3D]/50 rounded-lg border border-gray-600/50 hover:bg-[#3D3D3D]/70 transition-colors duration-200">
                                            <span class="block font-medium text-gray-200 mb-1.5">Comment</span>
                                            <div class="view-mode">
                                                <span class="text-gray-300">{{ $wine->Comment ?: '-' }}</span>
                                            </div>
                                            <div class="edit-mode hidden">
                                                <textarea name="Comment" rows="3" class="w-full bg-[#2D2D2D] text-white rounded-md border-gray-600 focus:border-gray-500 focus:ring-gray-500">{{ $wine->Comment }}</textarea>
                                            </div>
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
            <div id="filterModal" class="fixed bottom-6 left-6 transform scale-0 opacity-0 transition-all duration-300 ease-out z-50 sm:hidden origin-bottom-left">
                <div id="filterPanel" class="bg-[#722F37] p-4 w-[calc(100vw-3rem)] rounded-2xl shadow-2xl touch-none">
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
            <div id="createModal" class="fixed bottom-6 right-6 transform scale-0 opacity-0 transition-all duration-300 ease-out z-50 sm:hidden origin-bottom-right">
                <div id="createPanel" class="bg-[#722F37] p-4 w-[calc(100vw-3rem)] rounded-2xl shadow-2xl touch-none">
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
                    class="w-14 h-14 bg-[#722F37] text-white rounded-full shadow-lg hover:bg-[#8B3A44] transition-all duration-300 ease-out flex items-center justify-center">
                    <svg id="filterIcon" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                    </svg>
                    <svg id="editIcon" class="w-6 h-6 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg>
                </button>

                <!-- Add Wine Button -->
                <button id="addWineButton" onclick="openCreateModal()" 
                    class="w-14 h-14 bg-[#722F37] text-white rounded-full shadow-lg hover:bg-[#8B3A44] transition-all duration-300 ease-out flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                </button>
            </div>
        </div>
        <div class="text-center text-gray-500 text-sm mt-8 mb-4">
            Joost Wine App V2-beta4
        </div>
    </div>
</x-app-layout> 