<x-app-layout>
    <div class="min-h-screen bg-[#1A1A1A]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div class="bg-[#2D2D2D] rounded-lg shadow-lg p-6 relative">
                <!-- Close Button -->
                <button onclick="checkFormChanges()" class="absolute top-4 right-4 text-gray-400 hover:text-white transition-colors duration-200">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>

                <h2 class="text-2xl font-semibold text-white mb-6">Add New Wine</h2>

                <form id="wineForm" action="{{ route('wines.store') }}" method="POST" class="space-y-6">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Required Fields -->
                        <div>
                            <label for="Name" class="block text-sm font-medium text-gray-300">Name *</label>
                            <input type="text" name="Name" id="Name" required
                                class="mt-1 block w-full bg-[#3D3D3D] text-white rounded-md border-gray-600 focus:border-gray-500 focus:ring-gray-500">
                        </div>

                        <div>
                            <label for="Year" class="block text-sm font-medium text-gray-300">Year *</label>
                            <input type="number" name="Year" id="Year" required min="1900" max="{{ date('Y') + 1 }}"
                                class="mt-1 block w-full bg-[#3D3D3D] text-white rounded-md border-gray-600 focus:border-gray-500 focus:ring-gray-500">
                        </div>

                        <div>
                            <label for="Quantity" class="block text-sm font-medium text-gray-300">Quantity *</label>
                            <input type="number" name="Quantity" id="Quantity" required min="0"
                                class="mt-1 block w-full bg-[#3D3D3D] text-white rounded-md border-gray-600 focus:border-gray-500 focus:ring-gray-500">
                        </div>

                        <div>
                            <label for="Kind" class="block text-sm font-medium text-gray-300">Kind *</label>
                            <select name="Kind" id="Kind" required
                                class="mt-1 block w-full bg-[#3D3D3D] text-white rounded-md border-gray-600 focus:border-gray-500 focus:ring-gray-500">
                                <option value="">Select Kind</option>
                                <option value="Red">Red</option>
                                <option value="White">White</option>
                                <option value="Rose">Rose</option>
                            </select>
                        </div>

                        <!-- Optional Fields -->
                        <div>
                            <label for="Winery" class="block text-sm font-medium text-gray-300">Winery</label>
                            <input type="text" name="Winery" id="Winery"
                                class="mt-1 block w-full bg-[#3D3D3D] text-white rounded-md border-gray-600 focus:border-gray-500 focus:ring-gray-500">
                        </div>

                        <div>
                            <label for="Grape" class="block text-sm font-medium text-gray-300">Grape</label>
                            <input type="text" name="Grape" id="Grape"
                                class="mt-1 block w-full bg-[#3D3D3D] text-white rounded-md border-gray-600 focus:border-gray-500 focus:ring-gray-500">
                        </div>

                        <div>
                            <label for="Price" class="block text-sm font-medium text-gray-300">Price</label>
                            <input type="number" name="Price" id="Price" step="0.01" min="0"
                                class="mt-1 block w-full bg-[#3D3D3D] text-white rounded-md border-gray-600 focus:border-gray-500 focus:ring-gray-500">
                        </div>

                        <div>
                            <label for="Shop" class="block text-sm font-medium text-gray-300">Shop</label>
                            <input type="text" name="Shop" id="Shop"
                                class="mt-1 block w-full bg-[#3D3D3D] text-white rounded-md border-gray-600 focus:border-gray-500 focus:ring-gray-500">
                        </div>

                        <div>
                            <label for="Qualification" class="block text-sm font-medium text-gray-300">Qualification</label>
                            <input type="text" name="Qualification" id="Qualification"
                                class="mt-1 block w-full bg-[#3D3D3D] text-white rounded-md border-gray-600 focus:border-gray-500 focus:ring-gray-500">
                        </div>

                        <div>
                            <label for="Type" class="block text-sm font-medium text-gray-300">Type</label>
                            <select name="Type" id="Type"
                                class="mt-1 block w-full bg-[#3D3D3D] text-white rounded-md border-gray-600 focus:border-gray-500 focus:ring-gray-500">
                                <option value="Standard">Standard</option>
                                <option value="Dessert">Dessert</option>
                                <option value="Port">Port</option>
                                <option value="Sparkling">Sparkling</option>
                            </select>
                        </div>

                        <div>
                            <label for="Size" class="block text-sm font-medium text-gray-300">Size</label>
                            <input type="text" name="Size" id="Size"
                                class="mt-1 block w-full bg-[#3D3D3D] text-white rounded-md border-gray-600 focus:border-gray-500 focus:ring-gray-500">
                        </div>

                        <div>
                            <label for="ShelfLifeStart" class="block text-sm font-medium text-gray-300">Shelf Life Start</label>
                            <input type="date" name="ShelfLifeStart" id="ShelfLifeStart"
                                class="mt-1 block w-full bg-[#3D3D3D] text-white rounded-md border-gray-600 focus:border-gray-500 focus:ring-gray-500">
                        </div>

                        <div>
                            <label for="ShelfLifeEnd" class="block text-sm font-medium text-gray-300">Shelf Life End</label>
                            <input type="date" name="ShelfLifeEnd" id="ShelfLifeEnd"
                                class="mt-1 block w-full bg-[#3D3D3D] text-white rounded-md border-gray-600 focus:border-gray-500 focus:ring-gray-500">
                        </div>

                        <div>
                            <label for="Region" class="block text-sm font-medium text-gray-300">Region</label>
                            <input type="text" name="Region" id="Region"
                                class="mt-1 block w-full bg-[#3D3D3D] text-white rounded-md border-gray-600 focus:border-gray-500 focus:ring-gray-500">
                        </div>

                        <div>
                            <label for="Country" class="block text-sm font-medium text-gray-300">Country</label>
                            <input type="text" name="Country" id="Country"
                                class="mt-1 block w-full bg-[#3D3D3D] text-white rounded-md border-gray-600 focus:border-gray-500 focus:ring-gray-500">
                        </div>

                        <div>
                            <label for="Storage" class="block text-sm font-medium text-gray-300">Storage</label>
                            <select name="Storage" id="Storage"
                                class="mt-1 block w-full bg-[#3D3D3D] text-white rounded-md border-gray-600 focus:border-gray-500 focus:ring-gray-500">
                                <option value="Standard">Standard</option>
                                <option value="Preserve">Preserve</option>
                                <option value="Archive">Archive</option>
                            </select>
                        </div>

                        <div class="md:col-span-2">
                            <label for="Comment" class="block text-sm font-medium text-gray-300">Comment</label>
                            <textarea name="Comment" id="Comment" rows="3"
                                class="mt-1 block w-full bg-[#3D3D3D] text-white rounded-md border-gray-600 focus:border-gray-500 focus:ring-gray-500"></textarea>
                        </div>
                    </div>

                    <!-- Form Actions -->
                    <div class="flex justify-end space-x-4 mt-6">
                        <a href="{{ route('wines.index') }}"
                            class="px-4 py-2 bg-[#3D3D3D] text-white rounded-lg hover:bg-[#4D4D4D] transition-colors duration-200">
                            Cancel
                        </a>
                        <button type="submit"
                            class="px-4 py-2 bg-[#4CAF50] text-white rounded-lg hover:bg-[#45a049] transition-colors duration-200">
                            Save Wine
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
                <a href="{{ route('wines.index') }}" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors duration-200">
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
                window.location.href = "{{ route('wines.index') }}";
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