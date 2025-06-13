async function updateQuantity(wineId, change) {
    try {
        // Get current quantity and calculate new quantity
        const quantityElement = document.getElementById(`quantity-${wineId}`);
        const currentQuantity = parseInt(quantityElement.textContent);
        const newQuantity = Math.max(0, currentQuantity + change);
        
        // Update UI immediately
        quantityElement.textContent = newQuantity;
        
        const formData = new FormData();
        formData.append('_method', 'PATCH');
        formData.append('quantity', newQuantity);
        
        const response = await fetch(`/wines/${wineId}/quantity`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json'
            },
            body: formData
        });

        if (response.ok) {
            const data = await response.json();
            if (data.deleted) {
                // Wine was deleted because quantity reached 0
                const wineItem = quantityElement.closest('.wine-item');
                if (wineItem) {
                    wineItem.remove();
                }
            }
        } else {
            // Revert the quantity if the server update failed
            quantityElement.textContent = currentQuantity;
            const errorData = await response.json();
            console.error('Failed to update quantity:', errorData);
            alert('Failed to update quantity. Please try again.');
        }
    } catch (error) {
        // Revert the quantity if there was an error
        const quantityElement = document.getElementById(`quantity-${wineId}`);
        const currentQuantity = parseInt(quantityElement.textContent);
        quantityElement.textContent = currentQuantity;
        console.error('Error updating quantity:', error);
        alert('Error updating quantity. Please try again.');
    }
} 