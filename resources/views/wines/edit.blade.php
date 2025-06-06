<x-app-layout>
    <div class="min-h-screen bg-[#1A1A1A]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div class="bg-[#2D2D2D] rounded-lg shadow-lg p-6 relative">
                <!-- Action Buttons -->
                <div class="absolute top-4 right-4 flex space-x-4">
                    <a href="{{ route('wines.edit', $wine) }}" class="text-gray-400 hover:text-white transition-colors duration-200">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                        </svg>
                    </a>
                    <button onclick="checkFormChanges()" class="text-gray-400 hover:text-white transition-colors duration-200">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <h2 class="text-2xl font-semibold text-white mb-6">Edit Wine</h2>

                <form id="wineForm" action="{{ route('wines.update', $wine) }}" method="POST" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Required Fields -->
                        <div>
                            <label for="Name" class="block text-sm font-medium text-gray-300">Name *</label>
                            <input type="text" name="Name" id="Name" value="{{ old('Name', $wine->Name) }}" required
                                class="mt-1 block w-full bg-[#3D3D3D] text-white rounded-md border-gray-600 focus:border-gray-500 focus:ring-gray-500">
                        </div>

                        <div>
                            <label for="Year" class="block text-sm font-medium text-gray-300">Year *</label>
                            <input type="number" name="Year" id="Year" value="{{ old('Year', $wine->Year) }}" required min="1900" max="{{ date('Y') + 1 }}"
                                class="mt-1 block w-full bg-[#3D3D3D] text-white rounded-md border-gray-600 focus:border-gray-500 focus:ring-gray-500">
                        </div>

                        <div>
                            <label for="Quantity" class="block text-sm font-medium text-gray-300">Quantity *</label>
                            <input type="number" name="Quantity" id="Quantity" value="{{ old('Quantity', $wine->Quantity) }}" required min="0"
                                class="mt-1 block w-full bg-[#3D3D3D] text-white rounded-md border-gray-600 focus:border-gray-500 focus:ring-gray-500">
                        </div>

                        <div>
                            <label for="Kind" class="block text-sm font-medium text-gray-300">Kind *</label>
                            <select name="Kind" id="Kind" required
                                class="mt-1 block w-full bg-[#3D3D3D] text-white rounded-md border-gray-600 focus:border-gray-500 focus:ring-gray-500">
                                <option value="">Select Kind</option>
                                <option value="Red" {{ old('Kind', $wine->Kind) == 'Red' ? 'selected' : '' }}>Red</option>
                                <option value="White" {{ old('Kind', $wine->Kind) == 'White' ? 'selected' : '' }}>White</option>
                                <option value="Rose" {{ old('Kind', $wine->Kind) == 'Rose' ? 'selected' : '' }}>Rose</option>
                            </select>
                        </div>

                        <!-- Optional Fields -->
                        <div>
                            <label for="Winery" class="block text-sm font-medium text-gray-300">Winery</label>
                            <input type="text" name="Winery" id="Winery" value="{{ old('Winery', $wine->Winery) }}"
                                class="mt-1 block w-full bg-[#3D3D3D] text-white rounded-md border-gray-600 focus:border-gray-500 focus:ring-gray-500">
                        </div>

                        <div>
                            <label for="Grape" class="block text-sm font-medium text-gray-300">Grape</label>
                            <input type="text" name="Grape" id="Grape" value="{{ old('Grape', $wine->Grape) }}"
                                class="mt-1 block w-full bg-[#3D3D3D] text-white rounded-md border-gray-600 focus:border-gray-500 focus:ring-gray-500">
                        </div>

                        <div>
                            <label for="Price" class="block text-sm font-medium text-gray-300">Price</label>
                            <input type="number" name="Price" id="Price" value="{{ old('Price', $wine->Price) }}" step="0.01" min="0"
                                class="mt-1 block w-full bg-[#3D3D3D] text-white rounded-md border-gray-600 focus:border-gray-500 focus:ring-gray-500">
                        </div>

                        <div>
                            <label for="Shop" class="block text-sm font-medium text-gray-300">Shop</label>
                            <input type="text" name="Shop" id="Shop" value="{{ old('Shop', $wine->Shop) }}"
                                class="mt-1 block w-full bg-[#3D3D3D] text-white rounded-md border-gray-600 focus:border-gray-500 focus:ring-gray-500">
                        </div>

                        <div>
                            <label for="Qualification" class="block text-sm font-medium text-gray-300">Qualification</label>
                            <input type="text" name="Qualification" id="Qualification" value="{{ old('Qualification', $wine->Qualification) }}"
                                class="mt-1 block w-full bg-[#3D3D3D] text-white rounded-md border-gray-600 focus:border-gray-500 focus:ring-gray-500">
                        </div>

                        <div>
                            <label for="Type" class="block text-sm font-medium text-gray-300">Type</label>
                            <select name="Type" id="Type"
                                class="mt-1 block w-full bg-[#3D3D3D] text-white rounded-md border-gray-600 focus:border-gray-500 focus:ring-gray-500">
                                <option value="Standard" {{ old('Type', $wine->Type) == 'Standard' ? 'selected' : '' }}>Standard</option>
                                <option value="Dessert" {{ old('Type', $wine->Type) == 'Dessert' ? 'selected' : '' }}>Dessert</option>
                                <option value="Port" {{ old('Type', $wine->Type) == 'Port' ? 'selected' : '' }}>Port</option>
                                <option value="Sparkling" {{ old('Type', $wine->Type) == 'Sparkling' ? 'selected' : '' }}>Sparkling</option>
                            </select>
                        </div>

                        <div>
                            <label for="Size" class="block text-sm font-medium text-gray-300">Size</label>
                            <input type="text" name="Size" id="Size" value="{{ old('Size', $wine->Size) }}"
                                class="mt-1 block w-full bg-[#3D3D3D] text-white rounded-md border-gray-600 focus:border-gray-500 focus:ring-gray-500">
                        </div>

                        <div>
                            <label for="ShelfLifeStart" class="block text-sm font-medium text-gray-300">Shelf Life Start</label>
                            <input type="date" name="ShelfLifeStart" id="ShelfLifeStart" value="{{ old('ShelfLifeStart', $wine->ShelfLifeStart ? $wine->ShelfLifeStart->format('Y-m-d') : '') }}"
                                class="mt-1 block w-full bg-[#3D3D3D] text-white rounded-md border-gray-600 focus:border-gray-500 focus:ring-gray-500">
                        </div>

                        <div>
                            <label for="ShelfLifeEnd" class="block text-sm font-medium text-gray-300">Shelf Life End</label>
                            <input type="date" name="ShelfLifeEnd" id="ShelfLifeEnd" value="{{ old('ShelfLifeEnd', $wine->ShelfLifeEnd ? $wine->ShelfLifeEnd->format('Y-m-d') : '') }}"
                                class="mt-1 block w-full bg-[#3D3D3D] text-white rounded-md border-gray-600 focus:border-gray-500 focus:ring-gray-500">
                        </div>

                        <div>
                            <label for="Region" class="block text-sm font-medium text-gray-300">Region</label>
                            <input type="text" name="Region" id="Region" value="{{ old('Region', $wine->Region) }}"
                                class="mt-1 block w-full bg-[#3D3D3D] text-white rounded-md border-gray-600 focus:border-gray-500 focus:ring-gray-500">
                        </div>

                        <div>
                            <label for="Country" class="block text-sm font-medium text-gray-300">Country</label>
                            <input type="text" name="Country" id="Country" value="{{ old('Country', $wine->Country) }}"
                                class="mt-1 block w-full bg-[#3D3D3D] text-white rounded-md border-gray-600 focus:border-gray-500 focus:ring-gray-500">
                        </div>

                        <div>
                            <label for="Storage" class="block text-sm font-medium text-gray-300">Storage</label>
                            <select name="Storage" id="Storage"
                                class="mt-1 block w-full bg-[#3D3D3D] text-white rounded-md border-gray-600 focus:border-gray-500 focus:ring-gray-500">
                                <option value="Standard" {{ old('Storage', $wine->Storage) == 'Standard' ? 'selected' : '' }}>Standard</option>
                                <option value="Preserve" {{ old('Storage', $wine->Storage) == 'Preserve' ? 'selected' : '' }}>Preserve</option>
                                <option value="Archive" {{ old('Storage', $wine->Storage) == 'Archive' ? 'selected' : '' }}>Archive</option>
                            </select>
                        </div>

                        <div class="md:col-span-2">
                            <label for="Comment" class="block text-sm font-medium text-gray-300">Comment</label>
                            <textarea name="Comment" id="Comment" rows="3"
                                class="mt-1 block w-full bg-[#3D3D3D] text-white rounded-md border-gray-600 focus:border-gray-500 focus:ring-gray-500">{{ old('Comment', $wine->Comment) }}</textarea>
                        </div>
                    </div>

                    <!-- Form Actions -->
                    <div class="flex justify-end space-x-4 mt-6">
                        <a href="{{ route('wines.show', $wine) }}"
                            class="px-4 py-2 bg-[#3D3D3D] text-white rounded-lg hover:bg-[#4D4D4D] transition-colors duration-200">
                            Cancel
                        </a>
                        <button type="submit"
                            class="px-4 py-2 bg-[#4CAF50] text-white rounded-lg hover:bg-[#45a049] transition-colors duration-200">
                            Update Wine
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Confirmation Modal -->
    <div id="confirmationModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
        <div class="bg-[#2D2D2D] rounded-lg p-6 max-w-md w-full mx-4">
            <h3 class="text-xl font-semibold text-white mb-4">Discard Changes?</h3>
            <p class="text-gray-300 mb-6">You have unsaved changes. Are you sure you want to leave this page? Your changes will be lost.</p>
            <div class="flex justify-end space-x-4">
                <button onclick="closeModal()" class="px-4 py-2 bg-[#3D3D3D] text-white rounded-lg hover:bg-[#4D4D4D] transition-colors duration-200">
                    Cancel
                </button>
                <a href="{{ route('wines.show', $wine) }}" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors duration-200">
                    Discard Changes
                </a>
            </div>
        </div>
    </div>

    <!-- JavaScript for form change detection and modal -->
    <script>
        let formChanged = false;
        const form = document.getElementById('wineForm');
        const modal = document.getElementById('confirmationModal');

        // Track form changes
        form.addEventListener('input', () => {
            formChanged = true;
        });

        // Check for changes before leaving
        function checkFormChanges() {
            if (formChanged) {
                modal.classList.remove('hidden');
                modal.classList.add('flex');
            } else {
                window.location.href = "{{ route('wines.show', $wine) }}";
            }
        }

        // Close modal
        function closeModal() {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        // Close modal when clicking outside
        modal.addEventListener('click', (e) => {
            if (e.target === modal) {
                closeModal();
            }
        });
    </script>
</x-app-layout> 